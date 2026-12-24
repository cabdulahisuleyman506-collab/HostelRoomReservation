<?php
declare(strict_types=1);

$tls = filter_var(Env::get('DB_REQUIRE_TLS', 'true'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
if ($tls === null) throw new RuntimeException('DB_REQUIRE_TLS must be true or false.');
return [
    'host'=>Env::get('DB_HOST'), 'port'=>Env::get('DB_PORT', '3306'),
    'database'=>Env::get('DB_DATABASE'), 'username'=>Env::get('DB_USERNAME'), 'password'=>Env::get('DB_PASSWORD'),
    'require_tls'=>$tls, 'ssl_ca'=>Env::get('DB_SSL_CA'),
    'local_hosts'=>['localhost', '127.0.0.1', '::1'],
    'railway_private_host'=>'mysql.railway.internal',
    'railway_private_allowed'=>getenv('RAILWAY_ENVIRONMENT_ID') !== false && getenv('DB_ALLOW_RAILWAY_PRIVATE') === 'true',
];
