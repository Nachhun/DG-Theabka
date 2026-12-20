<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        $connection = $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: null;

        if ($connection !== 'sqlite') {
            throw new RuntimeException(
                'Refusing to run tests against a non-sqlite database (DB_CONNECTION='.var_export($connection, true).'). Tests must use the in-memory sqlite connection configured in phpunit.xml.'
            );
        }

        parent::setUp();
    }
}
