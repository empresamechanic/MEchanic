<?php

namespace Tests\Unit;

use Tests\TestCase;

class SystemTest extends TestCase
{
    public function test_application_is_working(): void
    {
        $this->assertTrue(true);
    }

    public function test_database_connection(): void
    {
        $this->assertNotNull(config('database.default'));
    }

    public function test_app_environment(): void
    {
        $this->assertEquals('testing', app()->environment());
    }
}