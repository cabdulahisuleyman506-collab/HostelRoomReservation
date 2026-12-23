# 09 — Railway MySQL setup

## Prepare the local environment

Run commands from the Git repository root. The database check loads the root `.env` via `config/bootstrap.php`, independently of the shell's current directory. Process environment variables override `.env` entries.

For an established Railway SSH tunnel listening on `127.0.0.1:13306`, set `DB_HOST=127.0.0.1`, `DB_PORT=13306`, `DB_REQUIRE_TLS=false`, and leave `DB_SSL_CA` empty in the root `.env`. Fill in the database name, username, and password locally. The tunnel must be running before the connection check. Use this TLS setting only for the local tunnel; direct remote connections require verified TLS as described below.

1. Install PHP with `pdo_mysql` enabled. Check `php -v` and `php -m` in the VS Code terminal. If PHP is not on PATH, use the full path to your PHP executable.
2. If the root `.env` does not exist, run `Copy-Item .env.example .env` from the project root. Preserve an existing `.env`.
3. In Railway, open the MySQL service and find its public connection details under Variables. The public URL contains a password. Do not share it or commit it.
4. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env` using the public connection details. Use the public proxy port, which can differ from 3306. Internal Railway hostnames work only inside Railway's private network.
5. Configure TLS for the MySQL server and obtain a trusted CA certificate that validates the server identity for the public hostname. Place the CA file in `storage/certs/mysql-ca.pem` or set `DB_SSL_CA` to its path. The connection check requires verified TLS for remote hosts. Railway's default template may not provide a suitable certificate. If it does not, configure server TLS or use a secure tunnel before connecting.
6. Run `php config/check-database.php` when the settings are ready. It reports success or a short error without printing the password.

The `.env` parser accepts one `KEY=value` entry per line, optional matching outer quotes and full-line comments. It does not expand variables or interpret inline comments. System environment variables take precedence.

## Create the tables

Connect with a MySQL client that supports the server's TLS settings. Select the database named in `DB_DATABASE` before running `database/schema.sql`, followed by `database/seed.sql`. These scripts use the selected database and do not create or switch databases. The seed adds four fictional rooms and leaves matching names unchanged.

Use a dedicated database user with the permissions needed by the application. Admin account creation will be added with the login feature using PHP password hashing.

## Run the starter page

From the project root, run `php -S localhost:8000 -t public` and open http://localhost:8000. The starter page does not connect to MySQL automatically.

Keep `.env`, credentials and local certificate files out of Git. The public TCP proxy makes the database reachable over the internet. Restrict access where supported and disable public access when it is no longer needed.
