<?php

namespace Tests\Feature;

use Tests\TestCase;

class LugarTest extends TestCase
{
    public function test_el_listado_carga_y_muestra_lugares(): void
    {
        $this->get('/lugares')->assertOk()->assertSee('Ruta de las Flores');
    }

    public function test_el_detalle_muestra_la_informacion_del_lugar(): void
    {
        $this->get('/lugares/1')->assertOk()->assertSee('Sonsonate')->assertSee('Precios');
    }

    public function test_un_lugar_inexistente_devuelve_404(): void
    {
        $this->get('/lugares/9999')->assertNotFound();
    }

    public function test_el_formulario_de_contacto_valida_los_datos(): void
    {
        $this->post('/contacto', [])->assertSessionHasErrors(['nombre', 'email', 'mensaje']);
    }
}
