<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contact_form_stores_a_submission(): void
    {
        $response = $this->post(route('contacto.store'), [
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'telefono' => '+51 999 888 777',
            'correo' => 'ana@example.com',
            'tipo' => 'Consulta general',
            'descripcion' => 'Necesito información sobre cuadernos.',
        ]);

        $response->assertRedirect(route('contacto'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('form_submissions', [
            'type' => 'contacto',
            'email' => 'ana@example.com',
        ]);
    }

    public function test_the_claim_form_stores_a_submission_with_a_reference(): void
    {
        $response = $this->post(route('reclamaciones.store'), [
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'doc_tipo' => 'DNI',
            'doc_numero' => '12345678',
            'telefono' => '+51 999 888 777',
            'correo' => 'ana@example.com',
            'direccion' => 'Av. Siempre Viva 123',
            'departamento' => 'Lima',
            'tipo_tramite' => 'Reclamo',
            'fecha_compra' => now()->toDateString(),
            'pedido' => 'PED-001',
            'producto' => 'Cuaderno A4',
            'monto' => '12.90',
            'canal' => 'Tienda en línea',
            'medio_respuesta' => 'Correo electrónico',
            'detalle' => 'El producto llegó dañado.',
            'solucion' => 'Reposición del producto.',
            'declaracion' => '1',
        ]);

        $response->assertRedirect(route('reclamaciones'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('form_submissions', [
            'type' => 'reclamo',
            'reference' => now()->year.'-0001',
            'email' => 'ana@example.com',
        ]);
    }

    public function test_an_admin_can_log_in_from_the_public_access_page(): void
    {
        $user = User::factory()->create([
            'username' => 'tanish_admin',
            'password' => 'secret',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post(route('acceso.login'), [
            'log' => 'tanish_admin',
            'pwd' => 'secret',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }
}
