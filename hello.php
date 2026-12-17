<?php
$greeting = 'Hello from PHP!';
$now = date('l, F j, Y H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $greeting ?></title>
    <style>
        body { font-family: sans-serif; max-width: 40rem; margin: 4rem auto; padding: 0 1rem; line-height: 1.6; }
        code { background: #f2f2f2; padding: 0.15rem 0.3rem; }
    </style>
</head>
<body>
    <h1><?= $greeting ?></h1>
    <p>This page is a standalone PHP file at <code>public/hello.php</code>, rendered through a small Laravel route.</p>
    <p>Server time: <?= $now ?></p>
    <p>PHP version: <?= PHP_VERSION ?></p>
    <p><a href="/">Back to the Plant Guide</a></p>
</body>
</html>
