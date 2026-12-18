<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // As telas usam @vite. Nos testes não precisamos dos arquivos
        // compilados de CSS/JS, então desligamos o Vite aqui.
        $this->withoutVite();
    }
}
