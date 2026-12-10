<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/src/ContactValidator.php';

// One-time ("flash") values set by contact.php after a failed submission.
$errors = $_SESSION['contact_errors'] ?? [];
$old = $_SESSION['contact_old'] ?? ['name' => '', 'email' => '', 'message' => ''];
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

// A pricing CTA links here with ?plan=pro etc. to pre-fill the message.
$plans = ['basic' => 'Basic', 'pro' => 'Pro', 'enterprise' => 'Enterprise'];
$plan = $_GET['plan'] ?? '';
if ($old['message'] === '' && is_string($plan) && isset($plans[$plan])) {
    $old['message'] = "Hi QuickPOS team, I'm interested in the {$plans[$plan]} plan for my store.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuickPOS | Point of Sale for growing stores</title>
    <meta name="description" content="QuickPOS is a fast, simple point-of-sale system with inventory, analytics and customer tools built in.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main id="main">
        <?php
        // Each section lives in its own partial (one Jira Epic each).
        // A section appears as soon as its file exists, so sections can be merged one PR at a time.
        foreach (['hero', 'features', 'pricing', 'contact'] as $section) {
            $file = __DIR__ . "/partials/{$section}.php";
            if (is_file($file)) {
                require $file;
            }
        }
        ?>
    </main>

    <?php if (is_file(__DIR__ . '/partials/footer.php')) {
        require __DIR__ . '/partials/footer.php';
    } ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
