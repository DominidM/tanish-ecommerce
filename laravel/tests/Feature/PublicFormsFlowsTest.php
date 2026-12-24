<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFormsFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_validates_required_fields(): void
    {
        $this->post(route('contacto.store'), [
            'nombres' => '',
            'correo' => 'no-es-correo',
        ])->assertSessionHasErrors(['nombres', 'apellidos', 'correo', 'tipo', 'descripcion']);

        $this->assertDatabaseCount('form_submissions', 0);
    }

    public function test_claim_form_validates_fields_and_sequential_references(): void
    {
        $payload = $this->claimPayload();

        $this->post(route('reclamaciones.store'), array_merge($payload, ['declaracion' => null]))
            ->assertSessionHasErrors(['declaracion']);

        $this->assertDatabaseCount('form_submissions', 0);

        $this->post(route('reclamaciones.store'), $payload)
            ->assertRedirect(route('reclamaciones'))
            ->assertSessionHasNoErrors();

        $this->post(route('reclamaciones.store'), array_merge($payload, ['detalle' => 'Segundo reclamo distinto.']))
            ->assertRedirect(route('reclamaciones'))
            ->assertSessionHasNoErrors();

        $year = now()->year;

        $this->assertDatabaseHas('form_submissions', ['type' => 'reclamo', 'reference' => "{$year}-0001"]);
        $this->assertDatabaseHas('form_submissions', ['type' => 'reclamo', 'reference' => "{$year}-0002"]);
        $this->assertSame(2, FormSubmission::query()->count());
    }

    public function test_login_rejects_wrong_credentials_and_accepts_email(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'username' => 'staff',
            'password' => 'secret-password',
            'role' => User::ROLE_VENTAS,
        ]);

        $this->post(route('acceso.login'), [
            'log' => 'staff',
            'pwd' => 'incorrecta',
        ])->assertSessionHasErrors('log');

        $this->assertGuest();

        $this->post(route('acceso.login'), [
            'log' => 'staff@example.com',
            'pwd' => 'secret-password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_is_redirected_from_access_and_can_logout(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($user)->get(route('acceso'))->assertRedirect('/admin');

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('storefront.home'));

        $this->assertGuest();
    }

    /**
     * @return array<string, mixed>
     */
    private function claimPayload(): array
    {
        return [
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
        ];
    }
}
