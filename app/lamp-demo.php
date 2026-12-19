
<?php
ini_set('display_errors', '0');

try {
    $password = file_get_contents('/etc/lamp-demo/db-password');

    if ($password === false) {
        throw new RuntimeException('Credentials unavailable');
    }

    $pdo = new PDO(
        'mysql:host=localhost;dbname=lamp_demo;charset=utf8mb4',
        'lamp_user',
        rtrim($password, "\r\n"),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query(
        'SELECT component, status FROM deployment_status ORDER BY id'
    );

    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $e) {
    http_response_code(500);
    error_log('LAMP demonstration application failed.');
    exit('Application temporarily unavailable.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LAMP Stack Deployment | Jay Blank</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #edf1f7;
            color: #14253d;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        header {
            background: #14253d;
            color: white;
            padding: 35px;
            border-radius: 12px;
        }

        header p {
            color: #cfdaea;
        }

        h1 {
            margin: 12px 0;
        }

        .success {
            background: #e0f3e8;
            color: #166534;
            padding: 18px;
            border-radius: 8px;
            margin: 24px 0;
            font-weight: bold;
        }

        section {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 20px #14253d0d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 18px 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }

        .status {
            background: #e0f3e8;
            color: #166534;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .note, footer {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>
<div class="container">

    <header>
        <small>LINUX SYSTEM ADMINISTRATION</small>
        <h1>LAMP Stack Deployment</h1>
        <p>Ubuntu Server | Apache | MySQL | PHP</p>
        <p>Infrastructure Deployment &amp; Firewall Configuration</p>
    </header>

    <div class="success">
        Database connection successful
    </div>

    <section>
        <h2>Deployment Verification</h2>

        <table>
            <thead>
                <tr>
                    <th>Component</th>
                    <th>Recorded Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['component']) ?>
                    </td>
                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="note">
            Demonstration records retrieved from MySQL through PHP.
            Component statuses represent recorded deployment
            verification results, not continuous monitoring.
        </p>
    </section>

    <footer>
        Jay Blank | Infrastructure Deployment Portfolio
    </footer>

</div>
</body>
</html>
