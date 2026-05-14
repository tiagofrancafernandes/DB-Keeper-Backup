<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use App\Http\Controllers\BackupTriggerController;

class TriggerBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:trigger
                            {--connections= : Connections to backup (comma separated)}
                            {--on_success= : Actions to perform on success (comma separated)}
                            {--on_fail= : Actions to perform on fail (comma separated)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Triggers a database backup process (can be used in CRON)';

    /**
     * Execute the console command.
     */
    public function handle(BackupTriggerController $controller): int
    {
        $this->info('Starting backup trigger...');

        $request = new Request([
            'connections' => $this->option('connections'),
            'on_success' => $this->option('on_success'),
            'on_fail' => $this->option('on_fail'),
        ]);

        $response = $controller->__invoke($request);
        $data = json_decode($response->getContent(), true);

        if (isset($data['request_id'])) {
            $this->info("Backup request {$data['request_id']} has been queued successfully.");
            $this->line("Connections: " . implode(', ', $data['connections']));

            return Command::SUCCESS;
        }

        $this->error('Failed to trigger backup.');

        return Command::FAILURE;
    }
}
