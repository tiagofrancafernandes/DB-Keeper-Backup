<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BackupStatus;
use App\Models\BackupRequest;
use App\Jobs\ProcessDatabaseBackup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BackupTriggerController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $connections = $this->parseParam($request->input('connections'), config('backup.default.connections'));
        $onSuccess = $this->parseParam($request->input('on_success'), config('backup.default.actions.on_success'));
        $onFail = $this->parseParam($request->input('on_fail'), config('backup.default.actions.on_fail'));

        $backupRequest = BackupRequest::create([
            'connections_requested' => $connections,
            'actions_requested' => [
                'on_success' => $onSuccess,
                'on_fail' => $onFail,
            ],
            'status' => BackupStatus::PENDING,
        ]);

        // Dispatch the job
        ProcessDatabaseBackup::dispatch($backupRequest->id);

        return response()->json([
            'message' => 'Backup process started successfully.',
            'request_id' => $backupRequest->id,
            'status' => $backupRequest->status->value,
            'connections' => $connections,
        ]);
    }

    /**
     * Parse and fallback request parameters.
     *
     * @param mixed $input
     * @param array $default
     * @return array
     */
    private function parseParam(mixed $input, array $default): array
    {
        if ($input === null || $input === 'default') {
            return $default;
        }

        if (is_array($input)) {
            return $input;
        }

        if (is_string($input)) {
            $input = trim($input);

            if ($input === '') {
                return [];
            }

            return array_map('trim', explode(',', $input));
        }

        return [];
    }
}
