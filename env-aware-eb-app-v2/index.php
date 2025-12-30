<?php
$appEnv = getenv('APP_ENV') ?: 'unknown';
$newUI = getenv('FEATURE_FLAG_NEW_UI') ?: 'false';
$fail = getenv('FAILURE_SIMULATION') ?: 'false';

if ($_SERVER['REQUEST_URI'] === '/health') {
    if ($fail === 'true') {
        http_response_code(500);
        echo "UNHEALTHY";
        exit;
    }
    echo "OK";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Env-Aware Elastic Beanstalk App</title>
</head>
<body>
    <h1>Elastic Beanstalk – Environment-Aware App</h1>

    <p><strong>Environment:</strong> <?= htmlspecialchars($appEnv) ?></p>
    <p><strong>Owner:</strong> <?= htmlspecialchars(getenv('OWNER')) ?></p>

    <?php if ($newUI === 'true'): ?>
        <div style="padding:15px;margin-top:20px;background:#e3f2fd;border-left:6px solid #2196f3;">
            🚀 New UI Feature Enabled via Environment Variable
        </div>
    <?php endif; ?>

    <p style="margin-top:30px;color:#666;">
        Health endpoint: <code>/health</code>
    </p>
</body>
</html>
