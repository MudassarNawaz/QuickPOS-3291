<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/src/ContactValidator.php';

$name = $_SESSION['contact_success_name'] ?? null;
unset($_SESSION['contact_success_name']);

// Someone opened thank-you.php directly without sending the form.
if ($name === null) {
    header('Location: index.php#contact');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank you | QuickPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="thanks-page">
    <main class="thanks-card" id="main">
        <div class="thanks-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </div>
        <h1>Thanks, <?= e($name) ?>!</h1>
        <p>Your message has reached the QuickPOS team. We usually reply within one business day.</p>
        <a class="btn btn-primary" href="index.php">Back to QuickPOS</a>
    </main>
</body>
</html>
