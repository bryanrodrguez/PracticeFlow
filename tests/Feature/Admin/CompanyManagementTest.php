<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Company;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitado_es_redirigido_a_login_al_acceder_a_centros_de_practica(): void
    {
        $company = Company::factory()->create();

        $this->get(route('admin.companies.index'))->assertRedirect(route('login'));
        $this->get(route('admin.companies.create'))->assertRedirect(route('login'));
        $this->post(route('admin.companies.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.companies.edit', $company))->assertRedirect(route('login'));
        $this->put(route('admin.companies.update', $company), [])->assertRedirect(route('login'));
        $this->delete(route('admin.companies.destroy', $company))->assertRedirect(route('login'));
    }

    public function test_usuario_sin_rol_admin_recibe_403_en_centros_de_practica(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('admin.companies.index'))
            ->assertForbidden();
    }

    public function test_administrador_lista_y_busca_centros_de_practica(): void
    {
        $admin = User::factory()->admin()->create();
        Company::factory()->create(['description' => 'Innovación Digital Ltda', 'rut' => '76.111.222-3']);
        Company::factory()->create(['description' => 'Constructora Sur SA', 'rut' => '77.444.555-6']);

        $this->actingAs($admin)
            ->get(route('admin.companies.index'))
            ->assertOk()
            ->assertSee('Innovación Digital Ltda')
            ->assertSee('Constructora Sur SA');

        $this->actingAs($admin)
            ->get(route('admin.companies.index', ['q' => '76.111.222-3']))
            ->assertOk()
            ->assertSee('Innovación Digital Ltda')
            ->assertDontSee('Constructora Sur SA');
    }

    public function test_administrador_crea_centro_de_practica_correctamente(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.companies.store'), [
                'rut' => '76.987.654-3',
                'description' => 'Soluciones Cloud SpA',
                'email' => 'contacto@cloudspa.cl',
                'boss_name' => 'María Fernández',
                'boss_phone' => '+56 9 8765 4321',
            ])
            ->assertRedirect(route('admin.companies.index'));

        $this->assertDatabaseHas('companies', [
            'rut' => '76.987.654-3',
            'description' => 'Soluciones Cloud SpA',
            'email' => 'contacto@cloudspa.cl',
            'boss_name' => 'María Fernández',
            'boss_phone' => '+56 9 8765 4321',
        ]);
    }

    public function test_validaciones_al_crear_centro_rechazan_rut_duplicado_y_campos_faltantes(): void
    {
        $admin = User::factory()->admin()->create();
        Company::factory()->create(['rut' => '76.111.222-3']);

        $this->actingAs($admin)
            ->post(route('admin.companies.store'), [
                'rut' => '76.111.222-3',
                'description' => '',
                'email' => 'no-es-un-correo',
                'boss_name' => '',
                'boss_phone' => '',
            ])
            ->assertSessionHasErrors(['rut', 'description', 'email', 'boss_name', 'boss_phone']);
    }

    public function test_administrador_edita_centro_de_practica(): void
    {
        $admin = User::factory()->admin()->create();
        $company = Company::factory()->create([
            'rut' => '76.222.333-4',
            'description' => 'Empresa Antigua',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.companies.edit', $company))
            ->assertOk()
            ->assertSee('Empresa Antigua');

        $this->actingAs($admin)
            ->put(route('admin.companies.update', $company), [
                'rut' => '76.222.333-4',
                'description' => 'Empresa Renovada SA',
                'email' => 'nuevo@empresa.cl',
                'boss_name' => 'Jorge Pérez',
                'boss_phone' => '+56 9 1111 2222',
            ])
            ->assertRedirect(route('admin.companies.index'));

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'description' => 'Empresa Renovada SA',
            'email' => 'nuevo@empresa.cl',
            'boss_name' => 'Jorge Pérez',
            'boss_phone' => '+56 9 1111 2222',
        ]);
    }

    public function test_eliminar_centro_de_practica_desasigna_alumnos_asociados(): void
    {
        $admin = User::factory()->admin()->create();
        $company = Company::factory()->create();
        $student = Student::factory()->create(['company_id' => $company->id]);

        $this->actingAs($admin)
            ->delete(route('admin.companies.destroy', $company))
            ->assertRedirect(route('admin.companies.index'));

        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
        $this->assertNull($student->fresh()->company_id);
    }
}
