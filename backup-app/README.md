# Gerador de Backup de Banco MySQL/PgSQL

Uma aplicação Laravel unificada para automatizar e gerenciar backups de bancos de dados MySQL e PostgreSQL, com suporte a background jobs, UI de histórico e notificações variadas.

## 🚀 Funcionalidades

- **Múltiplos Bancos:** Suporte nativo para gerar dumps de `mysql` e `pgsql`.
- **Compressão Automática:** Todos os arquivos de log e backups são automaticamente comprimidos em `.gz` para otimização de disco.
- **Ações Pós-Backup:** Envio do arquivo gerado para armazenamento (Local ou AWS S3), notificação por E-mail ou disparo de requisições de sucesso/erro via Webhooks.
- **Acionamento Flexível:** Inicie backups através de uma rota HTTP (API) flexível ou via linha de comando (CLI/Cron).
- **Dashboard UI:** Interface administrativa moderna construída com **Tailwind CSS v4** para você acompanhar o histórico e status dos backups gerados.
- **Fail Fast & Else-less:** Código padronizado e modular que garante manutenibilidade e controle rígido de falhas de arquitetura e conexão.

## 🛠️ Requisitos do Sistema

- **PHP 8.1+**
- **Extensões PHP obrigatórias:** `pdo`, `pdo_mysql` (ou `pdo_pgsql`), `curl`, `xml`, `mbstring`, `zip`, entre outras padrão.
  - Para facilitar, um comando foi embutido no projeto. Basta rodar: `php artisan check:extensions` para validar todo o ambiente.
- **Banco de Dados Master:** MySQL ou SQLite para armazenar as requisições e a fila de processamento.
- **Utilitários do Sistema:** É estritamente necessário ter os binários clientes de banco instalados no servidor onde a aplicação está rodando (e disponíveis na variável PATH):
  - Para bancos MySQL: `mysqldump`
  - Para bancos PostgreSQL: `pg_dump`

---

## 📦 Instalação e Configuração

1. Clone o repositório e acesse a pasta da aplicação:
   ```bash
   cd backup-app
   ```

2. Instale as dependências via Composer e instale as dependências Node (para o TailwindCSS):
   ```bash
   composer install
   npm install
   npm run build
   ```

3. Configure o ambiente principal:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Edite o `.env` com as configurações da aplicação, as filas de processamento (`QUEUE_CONNECTION=database`) e credenciais base de E-mail ou S3:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=backup_db
   DB_USERNAME=root
   DB_PASSWORD=secret

   QUEUE_CONNECTION=database
   ```

5. Rode as migrations e os seeders para gerar as tabelas e o usuário inicial da Dashboard:
   ```bash
   php artisan migrate --seed
   ```

---

## ⚙️ Como Configurar Conexões e Ações

Toda a lógica a respeito de "quais bancos extrair" e "o que fazer com os arquivos extraídos" reside de forma extensível no arquivo `config/backup.php`.

### Configurando Conexões (Bancos Alvos)
Em `config/backup.php`, na chave `connections`, adicione os bancos. Você pode habilitar/desabilitar cada conexão pela flag `'active' => true/false`. Se uma conexão estiver configurada como *inactive*, ela será ignorada durante o backup, evitando falhas em bancos temporários.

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

### Configurando Ações (Destinos e Notificações)
Em `config/backup.php`, na chave `available_actions`, configure as ações. Para que uma ação funcione e não seja ignorada, certifique-se de manter `'active' => true`.

```php
'available_actions' => [
    'local_storage' => [
        'active' => true,
        'type' => 'storage',
        'disk' => 'local', // Armazena em storage/app/backups/db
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

## 🎯 Como Executar um Backup

### 1. Via Rota / API (Webhook Trigger)
Faça uma requisição GET ou POST para `/api/backup/trigger`. 
Se passar os parâmetros em branco, a aplicação assumirá os `defaults` definidos na configuração, executando as ações e bancos globais.

Exemplo em JSON especificando conexões e webhooks customizados (apenas as configuradas lá no config):
```bash
curl -X POST http://localhost:8000/api/backup/trigger \
  -H "Content-Type: application/json" \
  -d '{
    "connections": ["prod_mysql"],
    "on_success": ["local_storage", "webhook_success"],
    "on_fail": ["email_devs"]
  }'
```

### 2. Via Linha de Comando (Cronjob)
Um utilitário muito eficiente para se acoplar nativamente com o **Crontab** do Linux ou Laravel Task Scheduling:

```bash
# Executa usando os padrões definidos globalmente em config/backup.php
php artisan backup:trigger

# Executa limitando quais bancos processar e para onde enviar:
php artisan backup:trigger \
  --connections=prod_mysql \
  --on-success=local_storage,s3_storage \
  --on-fail=email_devs
```

### 3. Fila (Queue Worker)
Por usar o componente Symfony Process internamente, backups podem demorar até 10 minutos por tabela/banco (de acordo com o tamanho dos logs).
Portanto, o Trigger **SÓ** envia a requisição pra fila.
Certifique-se de que sua fila de processamento está ativa:
```bash
php artisan queue:work
```

---

## 🛠️ Comandos Úteis da Aplicação

- **Verificar Compatibilidade (Novo)**
  Uma ferramenta para verificar se sua versão do PHP possui as extensões exigidas pelo ambiente:
  ```bash
  php artisan check:extensions
  ```
- **Limpando Jobs Falhos:**
  ```bash
  php artisan queue:flush
  ```
- **Acompanhar Logs na Interface Web:**
  Acesse `http://localhost:8000` via navegador, realize o login (Padrão: `admin@mail.com` | `power@123`) e veja os históricos e status processados de cada Backup.
