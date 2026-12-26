<?php

// Shown to visitors while a deploy uploads files. The deploy workflow puts a copy at
// storage/framework/maintenance.php and removes it when every file has arrived.
// It switches itself off after an hour, in case a failed deploy leaves it behind.
if (time() > (int) '__UNTIL__') {
    return;
}

http_response_code(503);
header('Retry-After: 300');
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="60">
    <title>Updating, back soon</title>
    <style>body{margin:0;min-height:100vh;display:grid;place-content:center;padding:24px;box-sizing:border-box;background:#00463c;color:#fff;font:18px/1.6 system-ui,sans-serif}h1{margin:0 0 8px;font-size:36px;line-height:1.15}p{margin:0;max-width:46ch}</style>
</head>
<body>
    <main>
        <h1>This site is being updated</h1>
        <p>It should be back in a few minutes. This page reloads by itself.</p>
    </main>
</body>
</html>
<?php
exit;
