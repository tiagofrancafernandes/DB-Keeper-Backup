<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\BackupStatus;
use App\Models\BackupRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class ProcessDatabaseBackup implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private int $backupRequestId;

    public function __construct(int $backupRequestId)
    {
        $this->backupRequestId = $backupRequestId;
    }

    public function handle(): void
    {
        $backupRequest = BackupRequest::find($this->backupRequestId);

        if (!$backupRequest) {
            return;
        }

        $backupRequest->update(['status' => BackupStatus::IN_PROGRESS]);

        $connections = $backupRequest->connections_requested;
        $errors = [];
        $files = [];

        foreach ($connections as $connKey) {
            $config = config("backup.connections.{$connKey}");

            if (!$config || !($config['active'] ?? false)) {
                $errors[] = "Connection {$connKey} is missing or inactive.";

                continue;
            }

            try {
                $file = $this->runBackup($config, $connKey);
                $files[] = $file;
            } catch (\Exception $e) {
                $errors[] = "Error on {$connKey}: " . $e->getMessage();
            }
        }

        if (empty($files) && !empty($errors)) {
            $backupRequest->update([
                'status' => BackupStatus::FAILED,
                'error_log' => implode("\n", $errors),
            ]);
            $this->executeActions($backupRequest->actions_requested['on_fail'] ?? [], $backupRequest, $files, $errors);

            return;
        }

        $backupRequest->update([
            'status' => BackupStatus::SUCCESS,
            'file_path' => implode(',', $files),
            'error_log' => implode("\n", $errors),
        ]);

        $this->executeActions($backupRequest->actions_requested['on_success'] ?? [], $backupRequest, $files, $errors);
    }

    private function runBackup(array $config, string $connKey): string
    {
        $driver = $config['driver'];
        $host = $config['host'];
        $port = $config['port'];
        $user = $config['username'];
        $pass = $config['password'];
        $db = $config['database'];

        $fileName = "{$connKey}_" . date('Y_m_d_H_i_s') . '.sql';
        $tempPath = storage_path("app/temp/{$fileName}");

        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        if ($driver === 'mysql') {
            $process = new Process([
                'mysqldump',
                '-h', $host,
                '-P', $port,
                '-u', $user,
                "--password={$pass}",
                $db
            ]);
        } elseif ($driver === 'pgsql') {
            $process = Process::fromShellCommandline(
                "PGPASSWORD='{$pass}' pg_dump -h {$host} -p {$port} -U {$user} -F c -d {$db} -f {$tempPath}"
            );
        } else {
            throw new \Exception("Unsupported driver: {$driver}");
        }

        $process->setTimeout(600); // 10 minutes

        if ($driver === 'mysql') {
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception("Dump failed: " . $process->getErrorOutput());
            }
            file_put_contents($tempPath, $process->getOutput());
        } else {
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception("Dump failed: " . $process->getErrorOutput());
            }
        }

        // Compress
        $gzPath = $tempPath . '.gz';
        $gzFile = gzopen($gzPath, 'w9');
        gzwrite($gzFile, file_get_contents($tempPath));
        gzclose($gzFile);

        unlink($tempPath); // remove uncompressed

        return $gzPath;
    }

    private function executeActions(array $actions, BackupRequest $request, array $files, array $errors): void
    {
        $availableActions = config('backup.available_actions', []);

        foreach ($actions as $actionKey) {
            $actionConfig = $availableActions[$actionKey] ?? null;

            if (!$actionConfig || !($actionConfig['active'] ?? false)) {
                continue;
            }

            $type = $actionConfig['type'] ?? '';

            if ($type === 'storage') {
                $disk = $actionConfig['disk'] ?? 'local';
                $path = $actionConfig['path'] ?? 'backups';

                foreach ($files as $file) {
                    $basename = basename($file);
                    Storage::disk($disk)->putFileAs($path, new \Illuminate\Http\File($file), $basename);
                }
            }

            if ($type === 'email') {
                $recipients = $actionConfig['recipients'] ?? [];
                $status = $request->status->value;
                $msg = "Backup process finished with status: {$status}.\n" . implode("\n", $errors);

                foreach ($recipients as $recipient) {
                    Mail::raw($msg, function ($message) use ($recipient) {
                        $message->to($recipient)->subject('Database Backup Notification');
                    });
                }
            }

            if ($type === 'webhook') {
                $urls = $actionConfig['urls'] ?? [];
                $payload = [
                    'request_id' => $request->id,
                    'status' => $request->status->value,
                    'errors' => $errors,
                ];

                foreach ($urls as $url) {
                    try {
                        Http::post($url, $payload);
                    } catch (\Exception $e) {
                        Log::error("Webhook failed to {$url}: " . $e->getMessage());
                    }
                }
            }
        }
    }
}
