<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Backup Settings
    |--------------------------------------------------------------------------
    |
    | Estas configurações serão utilizadas se nenhuma outra for fornecida
    | via query param ou body da requisição na hora de disparar o backup.
    |
    */
    'default' => [
        'connections' => ['mysql_main'],
        'actions' => [
            'on_success' => ['local_storage'],
            'on_fail' => ['email_admin'],
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Configurações das Conexões de Banco
    |--------------------------------------------------------------------------
    |
    | Define as conexões disponíveis para realizar o backup. Cada chave é
    | um identificador que pode ser chamado pela API.
    |
    */
    'connections' => [
        'mysql_main' => [
            'active' => env('BACKUP_MYSQL_MAIN_ACTIVE', true),
            'driver' => 'mysql',
            'host' => env('BACKUP_MYSQL_MAIN_HOST', '127.0.0.1'),
            'port' => env('BACKUP_MYSQL_MAIN_PORT', '3306'),
            'database' => env('BACKUP_MYSQL_MAIN_DB', 'main_db'),
            'username' => env('BACKUP_MYSQL_MAIN_USER', 'root'),
            'password' => env('BACKUP_MYSQL_MAIN_PASS', ''),
            // Sobrescrita de ações para esta conexão específica (opcional)
            'actions' => [
                // 'on_success' => ['s3_storage', 'webhook_success'],
                // 'on_fail' => ['email_devs'],
            ]
        ],
        'pgsql_secondary' => [
            'active' => env('BACKUP_PGSQL_SEC_ACTIVE', false),
            'driver' => 'pgsql',
            'host' => env('BACKUP_PGSQL_SEC_HOST', '127.0.0.1'),
            'port' => env('BACKUP_PGSQL_SEC_PORT', '5432'),
            'database' => env('BACKUP_PGSQL_SEC_DB', 'sec_db'),
            'username' => env('BACKUP_PGSQL_SEC_USER', 'postgres'),
            'password' => env('BACKUP_PGSQL_SEC_PASS', ''),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configurações de Ações de Backup
    |--------------------------------------------------------------------------
    |
    | Define as ações que podem ser executadas após o backup (sucesso ou falha).
    |
    */
    'available_actions' => [
        'local_storage' => [
            'active' => true,
            'type' => 'storage',
            'disk' => 'local',
            'path' => 'backups/db', // Vai para storage/app/backups/db
        ],
        's3_storage' => [
            'active' => env('BACKUP_S3_ACTIVE', false),
            'type' => 'storage',
            'disk' => 's3',
            'path' => 'backups/db',
        ],
        'email_admin' => [
            'active' => true,
            'type' => 'email',
            'recipients' => ['admin@example.com'],
        ],
        'email_devs' => [
            'active' => true,
            'type' => 'email',
            'recipients' => ['devteam@example.com'],
        ],
        'webhook_success' => [
            'active' => true,
            'type' => 'webhook',
            'urls' => ['https://webhook.site/success-endpoint'],
        ],
    ],
];
