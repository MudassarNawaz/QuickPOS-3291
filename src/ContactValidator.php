<?php

declare(strict_types=1);

/**
 * QuickPOS contact-form validation.
 *
 * Kept free of $_POST, sessions and HTML so it can be unit-tested
 * directly (see tests/ContactValidatorTest.php) without filling in the form.
 */

const CONTACT_NAME_MAX = 100;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;

/**
 * Trim a raw form value. Non-string values (e.g. arrays sent by a
 * tampered form) are treated as empty.
 */
function clean_input(mixed $value): string
{
    return is_string($value) ? trim($value) : '';
}

/**
 * Validate the contact form fields.
 *
 * @param array<string, mixed> $input Usually $_POST.
 * @return array{valid: bool, errors: array<string, string>, data: array{name: string, email: string, message: string}}
 */
function validate_contact(array $input): array
{
    $name = clean_input($input['name'] ?? '');
    $email = clean_input($input['email'] ?? '');
    $message = clean_input($input['message'] ?? '');

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (strlen($name) > CONTACT_NAME_MAX) {
        $errors['name'] = 'Name must be ' . CONTACT_NAME_MAX . ' characters or fewer.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address, for example name@example.com.';
    }

    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (strlen($message) < CONTACT_MESSAGE_MIN) {
        $errors['message'] = 'Your message should be at least ' . CONTACT_MESSAGE_MIN . ' characters long.';
    } elseif (strlen($message) > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'Your message must be ' . CONTACT_MESSAGE_MAX . ' characters or fewer.';
    }

    return [
        'valid' => $errors === [],
        'errors' => $errors,
        'data' => ['name' => $name, 'email' => $email, 'message' => $message],
    ];
}

/** Escape a value for safe output inside HTML. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
