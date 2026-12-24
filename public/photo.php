<?php
declare(strict_types=1);

$name = $_GET['file'] ?? '';
if (!is_string($name) || !preg_match('/^[a-f0-9]{48}\.(jpg|png)$/D', $name, $matches)) { http_response_code(404); exit; }
$path = dirname(__DIR__) . '/storage/uploads/' . $name;
if (!is_file($path) || !is_readable($path)) { http_response_code(404); exit; }
header('Content-Type: ' . ($matches[1] === 'jpg' ? 'image/jpeg' : 'image/png'));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline');
header('Cache-Control: public, max-age=86400');
header('Content-Length: ' . filesize($path));
readfile($path);
