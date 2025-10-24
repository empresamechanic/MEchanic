<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Não desabilitar todos os middlewares para manter funcionalidade de sessão
        // $this->withoutMiddleware();
    }
}
