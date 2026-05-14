<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckExtensionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:extensions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica se as extensões solicitadas do PHP estão instaladas e habilitadas.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $extensions = [
            'curl' => true,
            'opcache' => true,
            'pdo' => true,
            'xml' => true,
            'calendar' => true,
            'ctype' => true,
            'dom' => true,
            'exif' => true,
            'ffi' => true,
            'fileinfo' => true,
            'ftp' => true,
            'gettext' => true,
            'iconv' => true,
            'igbinary' => true,
            'mcrypt' => true,
            'msgpack' => true,
            'phar' => true,
            'posix' => true,
            'readline' => true,
            'shmop' => true,
            'simplexml' => true,
            'sockets' => true,
            'sysvmsg' => true,
            'sysvsem' => true,
            'sysvshm' => true,
            'tokenizer' => true,
            'xmlreader' => true,
            'xmlwriter' => true,
            'xsl' => true,
            'memcached' => true,
            'redis' => true,
            'sqlite3' => true,
            'mbstring' => true,
            //
        ];

        $extensions = array_keys(array_filter($extensions));

        $results = [];
        $missing = [];

        foreach ($extensions as $ext) {
            $isLoaded = extension_loaded($ext);
            $results[] = [
                'Extensão' => $ext,
                'Status' => $isLoaded ? '<info>✓ Instalada</info>' : '<error>✗ Faltando</error>',
            ];

            if (!$isLoaded) {
                $missing[] = $ext;
            }
        }

        $this->table(['Extensão', 'Status'], $results);

        if (!empty($missing)) {
            $this->warn("\nAlgumas extensões não estão instaladas ou habilitadas: ");
            $this->line(implode(', ', $missing));

            return Command::FAILURE;
        }

        $this->info("\nTodas as extensões estão instaladas e habilitadas com sucesso!");

        return Command::SUCCESS;
    }
}
