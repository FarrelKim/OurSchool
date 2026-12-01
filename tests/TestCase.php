<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Disable CSRF validation in tests to allow form POST requests
        // using Laravel Breeze-like feature tests without explicit tokens.
        if (method_exists($this, 'withoutMiddleware')) {
            $this->withoutMiddleware(ValidateCsrfToken::class);
        }
    }
}
