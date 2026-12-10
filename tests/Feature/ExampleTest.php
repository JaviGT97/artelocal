<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_la_pagina_principal_responde(): void
    {
        $respuesta = $this->get('/');

        $respuesta->assertStatus(200);
    }
}
