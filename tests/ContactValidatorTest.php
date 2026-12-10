<?php

declare(strict_types=1);

// Automated tests for validate_contact() in src/ContactValidator.php.
// Loaded by tests/run_tests.php.

require_once __DIR__ . '/../src/ContactValidator.php';

$valid = [
    'name' => 'Ayesha Khan',
    'email' => 'ayesha@example.com',
    'message' => 'I would like a demo of the Pro plan for my bakery.',
];

test('empty name is rejected', function () use ($valid): void {
    $result = validate_contact(array_merge($valid, ['name' => '']));
    assert_same(false, $result['valid'], 'Form with empty name should be invalid');
    assert_true(isset($result['errors']['name']), 'There should be an error for the name field');
});

test('name of only spaces is rejected', function () use ($valid): void {
    $result = validate_contact(array_merge($valid, ['name' => '    ']));
    assert_same(false, $result['valid'], 'Whitespace-only name should be invalid');
    assert_true(isset($result['errors']['name']), 'There should be an error for the name field');
});

test('missing email is rejected', function () use ($valid): void {
    $input = $valid;
    unset($input['email']);
    $result = validate_contact($input);
    assert_same(false, $result['valid'], 'Form without an email field should be invalid');
    assert_same('Please enter your email address.', $result['errors']['email'] ?? null, 'Missing email message');
});

test('invalid email format is rejected', function () use ($valid): void {
    foreach (['ayesha', 'ayesha@', 'ayesha@example', '@example.com', 'a b@example.com'] as $bad) {
        $result = validate_contact(array_merge($valid, ['email' => $bad]));
        assert_same(false, $result['valid'], "Email '{$bad}' should be invalid");
        assert_true(isset($result['errors']['email']), "There should be an email error for '{$bad}'");
    }
});

test('empty message is rejected', function () use ($valid): void {
    $result = validate_contact(array_merge($valid, ['message' => '']));
    assert_same(false, $result['valid'], 'Form with empty message should be invalid');
    assert_same('Please enter a message.', $result['errors']['message'] ?? null, 'Empty message text');
});

test('too short message is rejected', function () use ($valid): void {
    $result = validate_contact(array_merge($valid, ['message' => 'Hi']));
    assert_same(false, $result['valid'], 'A 2-character message should be invalid');
    assert_true(isset($result['errors']['message']), 'There should be an error for the message field');
});

test('valid input is accepted', function () use ($valid): void {
    $result = validate_contact($valid);
    assert_same(true, $result['valid'], 'Fully valid form should be accepted');
    assert_same([], $result['errors'], 'Valid form should have no errors');
});

test('input is trimmed before it is returned', function () use ($valid): void {
    $result = validate_contact(array_merge($valid, ['name' => '  Ayesha Khan  ', 'email' => ' ayesha@example.com ']));
    assert_same(true, $result['valid'], 'Surrounding spaces should not make the form invalid');
    assert_same('Ayesha Khan', $result['data']['name'], 'Name should be trimmed');
    assert_same('ayesha@example.com', $result['data']['email'], 'Email should be trimmed');
});

test('all three errors are reported together', function (): void {
    $result = validate_contact(['name' => '', 'email' => 'nope', 'message' => '']);
    assert_same(['name', 'email', 'message'], array_keys($result['errors']), 'Every invalid field should get its own message');
});
