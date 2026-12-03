<?php
require_once 'config.php';

if (isset($_SESSION['owner']) && $_SESSION['owner'] === true) {
    header('Location: owner.php');
    exit;
}

$message = '';
$messageType = '';

$ownerUsername = 'owner';
$ownerPassword = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === $ownerUsername && $password === $ownerPassword) {

        $_SESSION['owner'] = true;

        header('Location: owner.php');
        exit;

    } else {

        $message = 'Incorrect owner username or password.';
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Login | Flight & Focus</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="owner-login-page">

    <div class="owner-login-container">

        <div class="owner-login-card">

            <div class="owner-login-logo">
                ✦
            </div>

            <p class="owner-login-label">
                FLIGHT & FOCUS
            </p>

            <h1>Owner Login</h1>

            <p class="owner-login-subtitle">
                Login to manage appointments.
            </p>

            <?php if ($message): ?>

                <div class="owner-login-message <?= htmlspecialchars($messageType) ?>">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="owner-input-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Enter username"
                        required
                    >

                </div>

                <div class="owner-input-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="owner-login-button"
                >
                    Login as Owner
                </button>

            </form>

            <a href="index.php" class="owner-back-link">
                ← Back to website
            </a>

        </div>

    </div>

</body>
</html>