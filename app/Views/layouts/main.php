<?php

declare(strict_types=1);
$title = htmlspecialchars(Env::get('APP_NAME', 'Hostel Room Reservation'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <?php require PROJECT_ROOT . '/app/Views/public/home.php'; ?>
</body>
</html>
