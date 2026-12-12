<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_principal_responde(): void
    {
        $respuesta = $this->get('/');

        $respuesta->assertStatus(200);
    }
}
