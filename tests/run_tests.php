<?php

declare(strict_types=1);

/**
 * Tiny plain-PHP test runner (no Composer or PHPUnit needed).
 *
 * Run locally:   php tests/run_tests.php
 * Exit code 0 = all tests passed, 1 = at least one failed (this makes GitHub Actions fail).
 */

/** @var array<string, callable> $tests */
$tests = [];

function test(string $name, callable $fn): void
{
    global $tests;
    $tests[$name] = $fn;
}

function assert_true(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function assert_same(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            $message . "\n        expected: " . var_export($expected, true) . "\n        actual:   " . var_export($actual, true)
        );
    }
}

// Load every *Test.php file in this folder.
foreach (glob(__DIR__ . '/*Test.php') as $file) {
    require $file;
}

$failed = 0;
foreach ($tests as $name => $fn) {
    try {
        $fn();
        echo "PASS  {$name}\n";
    } catch (Throwable $e) {
        $failed++;
        echo "FAIL  {$name}\n      {$e->getMessage()}\n";
    }
}

$total = count($tests);
echo "\n{$total} tests, " . ($total - $failed) . " passed, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
