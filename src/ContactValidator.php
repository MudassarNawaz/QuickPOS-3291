<?php

declare(strict_types=1);

/** Escape a value for safe output inside HTML. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}