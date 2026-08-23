<?php
require_once __DIR__ . '/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');
    $hash = hash('sha256', $password);

    if (hash_equals(APP_PASSWORD_HASH, $hash)) {
        session_regenerate_id(true);
        $_SESSION['authed'] = true;
        header('Location: index.php');
        exit;
    }

    $error = 'Wrong password.';
}

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log in — Client Funnel</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">
<form class="login-card" method="post">
    <h1>Client Funnel</h1>
    <p class="login-sub">Enter your password to continue.</p>
    <?php if ($error): ?>
        <p class="login-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <input type="password" name="password" placeholder="Password" autofocus required>
    <button type="submit">Log in</button>
</form>
</body>
</html>
