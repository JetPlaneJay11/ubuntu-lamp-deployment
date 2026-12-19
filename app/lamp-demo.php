<?php
declare(strict_types=1);
// Portfolio reconstruction. Deploy only this file to the web root.
ini_set('display_errors', '0');
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
function html(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$records = null;
try {
    $secret = file_get_contents('/etc/lamp-demo/db-password');
    if ($secret === false || rtrim($secret, "\r\n") === '') {
        throw new RuntimeException('Missing database credential');
    }
    $db = new PDO('mysql:host=localhost;dbname=lamp_demo;charset=utf8mb4',
        'lamp_user', rtrim($secret, "\r\n"), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    unset($secret);
    $records = $db->query('SELECT component, status FROM deployment_status ORDER BY id')->fetchAll();
} catch (Throwable $error) {
    http_response_code(503);
    error_log('LAMP demo: database records unavailable');
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LAMP Stack Deployment | Jay Blank</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#edf1f7;color:#15263c;font:16px/1.5 Arial,sans-serif}
main{max-width:898px;padding:24px;margin:auto}header,section{border-radius:12px;padding:clamp(16px,4vw,32px)}
header{background:#16263c;color:#fff}header p{color:#d2dce9}h1{margin:8px 0;line-height:1.2}
section{background:#fff;box-shadow:0 5px 18px #15263c0a}h2{margin:8px 0 18px}
.notice{padding:15px 18px;margin:24px 0;border-radius:8px;font-weight:bold}
.ok{color:#12643e;background:#e1f4e9}.error{background:#ffe7e4;color:#85261b}
table{border-collapse:collapse;width:100%}th,td{text-align:left;padding:14px 8px;border-bottom:1px solid #ddd}
th,small,footer{font-size:13px}th{text-transform:uppercase}th,footer,section p{color:#53677b}
span{display:inline-block;padding:3px 12px;border-radius:18px;font-size:13px;font-weight:bold}
section p{font-size:13px;margin-bottom:0}footer{text-align:center;margin-top:24px}
@media(max-width:480px){main{padding:12px}th,td{padding:10px 4px}h1{font-size:26px}}
</style>
</head>
<body><main>
<header><small>LINUX SYSTEM ADMINISTRATION</small>
<h1>LAMP Stack Deployment</h1><p>Ubuntu Server | Apache | MySQL | PHP</p>
<p>Infrastructure Deployment &amp; Firewall Configuration</p></header>
<?php if ($records === null): ?>
<p class="notice error">Deployment records are temporarily unavailable.</p>
<?php else: ?>
<p class="notice ok">Database connection successful</p>
<section><h2>Deployment Verification</h2>
<table><thead><tr><th scope="col">Component</th><th scope="col">Recorded status</th></tr></thead>
<tbody>
<?php foreach ($records as $row): ?>
<tr><td><?= html($row['component']) ?></td>
<td><span class="<?= $row['status'] === 'Operational' ? 'ok' : '' ?>"><?= html($row['status']) ?></span></td></tr>
<?php endforeach; ?>
</tbody></table>
<p>These records show the results of deployment checks. The page does not monitor services continuously.</p>
</section>
<?php endif; ?>
<footer>Jay Blank | Infrastructure Deployment Portfolio</footer>
</main></body></html>
