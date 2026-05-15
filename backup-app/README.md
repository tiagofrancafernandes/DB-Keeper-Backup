# DB Keeper - Backup Generator

[Versão em Português (PT-BR)](README.pt-BR.md)

A unified Laravel application to automate and manage MySQL and PostgreSQL database backups, featuring background jobs, a history UI, and various notification channels.

## 🚀 Features

- **Multi-Database Support:** Native support for `mysql` and `pgsql` dumps.
- **Auto Compression:** All logs and backup files are automatically compressed into `.gz` for disk optimization.
- **Post-Backup Actions:** Send generated files to storage (Local or AWS S3), notify via Email, or trigger success/error Webhooks.
- **Flexible Triggers:** Start backups via a flexible HTTP API route or through the command line (CLI/Cron).
- **Dashboard UI:** A modern administrative interface built with **Tailwind CSS v4** to track backup history and status.
- **Fail Fast & Else-less:** Standardized and modular code ensuring maintainability and strict control over architecture and connection failures.

## 🛠️ System Requirements

- **PHP 8.1+**
- **Required PHP Extensions:** `pdo`, `pdo_mysql` (or `pdo_pgsql`), `curl`, `xml`, `mbstring`, `zip`, among other standard ones.
  - To make it easier, a built-in command is included. Just run: `php artisan check:extensions` to validate your entire environment.
- **Master Database:** MySQL or SQLite to store requests and the processing queue.
- **System Utilities:** You must have the database client binaries installed on the server where the application runs (and available in the PATH):
  - For MySQL databases: `mysqldump`
  - For PostgreSQL databases: `pg_dump`

---

## 📦 Installation and Configuration

1. Clone the repository and enter the application folder:
   ```bash
   cd backup-app
   ```

2. Install Composer dependencies and Node dependencies (for TailwindCSS):
   ```bash
   composer install
   npm install
   npm run build
   ```

3. Configure the environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Edit `.env` with the application settings, processing queues (`QUEUE_CONNECTION=database`), and base Email or S3 credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=backup_db
   DB_USERNAME=root
   DB_PASSWORD=secret

   QUEUE_CONNECTION=database
   ```

5. Run migrations and seeders to generate tables and the initial Dashboard user:
   ```bash
   php artisan migrate --seed
   ```

---

## ⚙️ Configuring Connections and Actions

All logic regarding "which databases to extract" and "what to do with the extracted files" resides extensibly in the `config/backup.php` file.

### Configuring Connections (Target Databases)
In `config/backup.php`, under the `connections` key, add your databases. You can enable/disable each connection with the `'active' => true/false` flag. If a connection is set to *inactive*, it will be ignored during backup, avoiding failures in temporary databases.

```php
'connections' => [
    'prod_mysql' => [
        'active' => true,
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'production_db',
        'username' => 'root',
        'password' => 'secret',
    ],
]
```

### Configuring Actions (Destinations and Notifications)
In `config/backup.php`, under the `available_actions` key, configure the actions. To ensure an action works and isn't ignored, make sure to keep `'active' => true`.

```php
'available_actions' => [
    'local_storage' => [
        'active' => true,
        'type' => 'storage',
        'disk' => 'local', // Stores in storage/app/backups/db
        'path' => 'backups/db',
    ],
    'email_devs' => [
        'active' => true,
        'type' => 'email',
        'recipients' => ['devteam@example.com'],
    ],
]
```

---

## 🎯 How to Run a Backup

### 1. Via Route / API (Webhook Trigger)
Make a GET or POST request to `/api/backup/trigger`.
If you leave the parameters blank, the application will assume the `defaults` defined in the configuration, executing global actions and databases.

JSON example specifying custom connections and webhooks (only those configured in the config file):
```bash
curl -X POST http://localhost:8000/api/backup/trigger \
  -H "Content-Type: application/json" \
  -d '{
    "connections": ["prod_mysql"],
    "on_success": ["local_storage", "webhook_success"],
    "on_fail": ["email_devs"]
  }'
```

### 2. Via Command Line (Cronjob)
A highly efficient utility for native integration with Linux **Crontab** or Laravel Task Scheduling:

```bash
# Executes using the defaults defined globally in config/backup.php
php artisan backup:trigger

# Executes limiting which databases to process and where to send:
php artisan backup:trigger \
  --connections=prod_mysql \
  --on-success=local_storage,s3_storage \
  --on-fail=email_devs
```

### 3. Queue (Queue Worker)
Since it uses the Symfony Process component internally, backups can take up to 10 minutes per table/database (depending on log size).
Therefore, the Trigger **ONLY** sends the request to the queue.
Ensure your processing queue is active:
```bash
php artisan queue:work
```

---

## 🛠️ Useful Application Commands

- **Check Compatibility**
  A tool to verify if your PHP version has the extensions required by the environment:
  ```bash
  php artisan check:extensions
  ```
- **Clearing Failed Jobs:**
  ```bash
  php artisan queue:flush
  ```
- **Track Logs in the Web Interface:**
  Access `http://localhost:8000` via your browser, log in (Default: `admin@mail.com` | `power@123`), and view the processed history and status of each Backup.
