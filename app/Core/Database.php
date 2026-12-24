<?php

declare(strict_types=1);

final class Database
{
    public static function connect(array $config): PDO
    {
        if (!extension_loaded('pdo_mysql')) {
            throw new RuntimeException('The PDO MySQL extension is required.');
        }
        foreach (['host', 'database', 'username'] as $key) {
            if ($config[$key] === '' || strpbrk($config[$key], ";\r\n") !== false) {
                throw new RuntimeException('Set the database host, name and username in .env.');
            }
        }
        $port = filter_var($config['port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        if ($port === false) {
            throw new RuntimeException('Set a valid database port in .env.');
        }
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 10,
        ];
        if ($config['require_tls']) {
            if (!defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT') || !defined('PDO::MYSQL_ATTR_SSL_CA')) {
                throw new RuntimeException('This PHP MySQL driver lacks the required TLS options.');
            }
            $ca = $config['ssl_ca'];
            if ($ca !== '' && !preg_match('~^(?:[A-Za-z]:[\\\\/]|/|\\\\\\\\)~', $ca)) {
                $ca = PROJECT_ROOT . DIRECTORY_SEPARATOR . $ca;
            }
            if ($ca === '' || !is_readable($ca) || !is_file($ca)) {
                throw new RuntimeException('Set DB_SSL_CA to a readable trusted CA certificate file.');
            }
            $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        } elseif (!in_array($config['host'], ['localhost', '127.0.0.1', '::1'], true)
            && !(getenv('RAILWAY_ENVIRONMENT_ID') !== false
                && getenv('DB_ALLOW_RAILWAY_PRIVATE') === 'true'
                && strtolower($config['host']) === 'mysql.railway.internal')) {
            throw new RuntimeException('TLS is required for a remote database.');
        }
        $dsn = "mysql:host={$config['host']};port={$port};dbname={$config['database']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
        if ($config['require_tls']) {
            $statement = $pdo->prepare("SHOW SESSION STATUS LIKE 'Ssl_cipher'");
            $statement->execute();
            $cipher = $statement->fetch();
            if (empty($cipher['Value'])) {
                throw new RuntimeException('The database connection did not negotiate TLS.');
            }
        }
        return $pdo;
    }
}
