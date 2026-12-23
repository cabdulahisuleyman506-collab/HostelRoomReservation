<?php

declare(strict_types=1);

define('PROJECT_ROOT', dirname(__DIR__));
require_once PROJECT_ROOT . '/app/Core/Env.php';
require_once PROJECT_ROOT . '/app/Core/Database.php';
Env::load(PROJECT_ROOT . '/.env');
