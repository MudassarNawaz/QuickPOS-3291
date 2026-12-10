<?php

declare(strict_types=1);

/**
 * Handles the contact form POST.
 * Invalid input  -> back to index.php#contact with error messages and the values the user typed.
 * Valid input    -> simulated submission, then redirect to thank-you.php (Post/Redirect/Get).
 * No database or real email is used, as the brief requires.
 */

session_start();
require __DIR__ . '/src/ContactValidator.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

$result = validate_contact($_POST);

if (!$result['valid']) {
    $_SESSION['contact_errors'] = $result['errors'];
    $_SESSION['contact_old'] = $result['data'];
    header('Location: index.php#contact');
    exit;
}

// Simulated successful submission: we only keep the first name for the thank-you message.
$_SESSION['contact_success_name'] = $result['data']['name'];
header('Location: thank-you.php');
exit;
