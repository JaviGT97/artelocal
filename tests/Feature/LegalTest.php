<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalTest extends TestCase
{
    public function test_el_aviso_legal_responde_y_muestra_su_titulo(): void
    {
        $respuesta = $this->get(route('aviso-legal'));

        $respuesta->assertOk();
        $respuesta->assertSee('Aviso legal');
    }

    public function test_la_privacidad_responde_y_muestra_su_titulo(): void
    {
        $respuesta = $this->get(route('privacidad'));

        $respuesta->assertOk();
        $respuesta->assertSee('Privacidad');
    }

    public function test_los_terminos_responden_y_muestran_su_titulo(): void
    {
        $respuesta = $this->get(route('terminos'));

        $respuesta->assertOk();
        $respuesta->assertSee('Términos y condiciones');
    }

    public function test_las_cookies_responden_y_muestran_su_titulo(): void
    {
        $respuesta = $this->get(route('cookies'));

        $respuesta->assertOk();
        $respuesta->assertSee('Política de cookies');
    }
}
