<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\Career;
use App\Models\CareerHead;
use App\Models\Company;
use App\Models\Logbook;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitado_es_redirigido_a_login_al_acceder_a_gestion_de_usuarios(): void
    {
        $user = User::factory()->student()->create();

        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.users.edit', $user))->assertRedirect(route('login'));
        $this->put(route('admin.users.update', $user), [])->assertRedirect(route('login'));
        $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('login'));
    }

    public function test_usuario_con_otro_rol_recibe_403_en_rutas_de_administrador(): void
    {
        $student = User::factory()->student()->create();
        $supervisor = User::factory()->supervisor()->create();
        $careerHead = User::factory()->careerHead()->create();

        foreach ([$student, $supervisor, $careerHead] as $nonAdmin) {
            $this->actingAs($nonAdmin)
                ->get(route('admin.users.index'))
                ->assertForbidden();

            $this->actingAs($nonAdmin)
                ->post(route('admin.users.store'), [])
                ->assertForbidden();
        }
    }

    public function test_administrador_lista_usuarios_y_puede_buscar_y_filtrar_por_rol(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Carlos',
            'last_name' => 'Admin',
            'email' => 'carlos.admin@demo.test',
        ]);
        $studentUser = User::factory()->student()->create([
            'name' => 'Camila',
            'last_name' => 'Soto',
            'rut' => '19.111.222-3',
            'email' => 'camila.soto@demo.test',
        ]);
        Student::factory()->create(['user_id' => $studentUser->id]);

        $supervisorUser = User::factory()->supervisor()->create([
            'name' => 'Pedro',
            'last_name' => 'Rojas',
            'rut' => '14.333.444-5',
            'email' => 'pedro.rojas@demo.test',
        ]);
        Supervisor::factory()->create(['user_id' => $supervisorUser->id]);

        // Listado completo
        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Camila Soto')
            ->assertSee('Pedro Rojas')
            ->assertSee('Alumno')
            ->assertSee('Tutor')
            ->assertDontSee($studentUser->password);

        // Búsqueda por texto (RUT o nombre)
        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => '19.111.222-3']))
            ->assertOk()
            ->assertSee('Camila Soto')
            ->assertDontSee('Pedro Rojas');

        // Filtro por rol
        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => Role::Supervisor->value]))
            ->assertOk()
            ->assertSee('Pedro Rojas')
            ->assertDontSee('Camila Soto');
    }

    public function test_administrador_crea_usuario_administrador_con_contrasena_hasheada(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => Role::Admin->value,
                'name' => 'Ana',
                'last_name' => 'Gomez',
                'mother_last_name' => 'Silva',
                'rut' => '15.222.333-4',
                'email' => 'ana.admin@demo.test',
                'password' => 'secreta123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'ana.admin@demo.test')->firstOrFail();

        $this->assertSame(Role::Admin, $created->role);
        $this->assertNotSame('secreta123', $created->password);
        $this->assertTrue(Hash::check('secreta123', $created->password));
    }

    public function test_administrador_crea_alumno_con_carrera_y_centro_y_sin_tutor_asignado(): void
    {
        $admin = User::factory()->admin()->create();
        $career = Career::factory()->create(['name' => 'Ingeniería Civil Informática']);
        $company = Company::factory()->create(['description' => 'Tech SpA']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => Role::Student->value,
                'name' => 'Lucas',
                'last_name' => 'Pinto',
                'mother_last_name' => 'Diaz',
                'rut' => '20.123.456-7',
                'email' => 'lucas.pinto@demo.test',
                'password' => 'clave1234',
                'career_id' => $career->id,
                'company_id' => $company->id,
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'lucas.pinto@demo.test')->firstOrFail();
        $this->assertSame(Role::Student, $created->role);
        $this->assertDatabaseHas('students', [
            'user_id' => $created->id,
            'career_id' => $career->id,
            'company_id' => $company->id,
            'supervisor_id' => null,
        ]);
    }

    public function test_administrador_crea_tutor_correctamente(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => Role::Supervisor->value,
                'name' => 'Marcela',
                'last_name' => 'Vega',
                'mother_last_name' => 'Mora',
                'rut' => '13.456.789-0',
                'email' => 'marcela.vega@demo.test',
                'password' => 'tutor1234',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'marcela.vega@demo.test')->firstOrFail();
        $this->assertSame(Role::Supervisor, $created->role);
        $this->assertDatabaseHas('supervisors', ['user_id' => $created->id]);
    }

    public function test_administrador_crea_jefe_de_carrera_y_lo_asigna_a_la_carrera_elegida(): void
    {
        $admin = User::factory()->admin()->create();
        $career = Career::factory()->create(['name' => 'Ingeniería Comercial', 'career_head_id' => null]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => Role::CareerHead->value,
                'name' => 'Roberto',
                'last_name' => 'Fuentes',
                'mother_last_name' => 'Lagos',
                'rut' => '11.222.333-K',
                'email' => 'roberto.fuentes@demo.test',
                'password' => 'jefe12345',
                'career_id' => $career->id,
                'campus' => 'Viña del Mar',
                'faculty' => 'Economía y Negocios',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'roberto.fuentes@demo.test')->firstOrFail();
        $careerHead = CareerHead::query()->where('user_id', $created->id)->firstOrFail();

        $this->assertSame(Role::CareerHead, $created->role);
        $this->assertSame('Viña del Mar', $careerHead->campus);
        $this->assertSame('Economía y Negocios', $careerHead->faculty);
        $this->assertSame($careerHead->id, $career->fresh()->career_head_id);
    }

    public function test_validaciones_al_crear_usuario_rechazan_datos_invalidos_o_faltantes(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'duplicado@demo.test', 'rut' => '10.000.000-1']);

        // Alumno sin carrera ni centro, correo/rut duplicado y clave corta
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => Role::Student->value,
                'name' => 'Test',
                'last_name' => 'Uno',
                'mother_last_name' => 'Dos',
                'rut' => '10.000.000-1',
                'email' => 'duplicado@demo.test',
                'password' => '123',
            ])
            ->assertSessionHasErrors(['rut', 'email', 'password', 'career_id']);

        // Jefe de carrera sin sede, facultad ni carrera
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => Role::CareerHead->value,
                'name' => 'Test',
                'last_name' => 'Uno',
                'mother_last_name' => 'Dos',
                'rut' => '18.000.000-2',
                'email' => 'jefe.incompleto@demo.test',
                'password' => 'clave1234',
            ])
            ->assertSessionHasErrors(['career_id', 'campus', 'faculty']);
    }

    public function test_administrador_edita_alumno_conservando_contrasena_si_se_deja_vacia(): void
    {
        $admin = User::factory()->admin()->create();
        $oldCareer = Career::factory()->create();
        $newCareer = Career::factory()->create();
        $oldCompany = Company::factory()->create();
        $newCompany = Company::factory()->create();

        $studentUser = User::factory()->student()->create([
            'password' => 'original123',
        ]);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'career_id' => $oldCareer->id,
            'company_id' => $oldCompany->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $studentUser))
            ->assertOk()
            ->assertSee($studentUser->email);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $studentUser), [
                'name' => 'Nombre Editado',
                'last_name' => 'Paterno Editado',
                'mother_last_name' => 'Materno Editado',
                'rut' => $studentUser->rut,
                'email' => $studentUser->email,
                'password' => '',
                'career_id' => $newCareer->id,
                'company_id' => $newCompany->id,
            ])
            ->assertRedirect(route('admin.users.index'));

        $studentUser->refresh();
        $student->refresh();

        $this->assertSame('Nombre Editado', $studentUser->name);
        $this->assertTrue(Hash::check('original123', $studentUser->password));
        $this->assertSame($newCareer->id, $student->career_id);
        $this->assertSame($newCompany->id, $student->company_id);
    }

    public function test_administrador_edita_jefe_de_carrera_y_reasigna_su_carrera(): void
    {
        $admin = User::factory()->admin()->create();
        $careerHeadUser = User::factory()->careerHead()->create();
        $careerHead = CareerHead::factory()->create([
            'user_id' => $careerHeadUser->id,
            'campus' => 'Santiago',
            'faculty' => 'Ingeniería',
        ]);
        $oldCareer = Career::factory()->create(['career_head_id' => $careerHead->id]);
        $newCareer = Career::factory()->create(['career_head_id' => null]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $careerHeadUser), [
                'name' => $careerHeadUser->name,
                'last_name' => $careerHeadUser->last_name,
                'mother_last_name' => $careerHeadUser->mother_last_name,
                'rut' => $careerHeadUser->rut,
                'email' => $careerHeadUser->email,
                'password' => 'nuevaClave99',
                'campus' => 'Concepción',
                'faculty' => 'Ciencias',
                'career_id' => $newCareer->id,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('nuevaClave99', $careerHeadUser->fresh()->password));
        $this->assertSame('Concepción', $careerHead->fresh()->campus);
        $this->assertSame('Ciencias', $careerHead->fresh()->faculty);
        $this->assertNull($oldCareer->fresh()->career_head_id);
        $this->assertSame($careerHead->id, $newCareer->fresh()->career_head_id);
    }

    public function test_eliminar_jefe_de_carrera_deja_sus_carreras_sin_jefe(): void
    {
        $admin = User::factory()->admin()->create();
        $careerHeadUser = User::factory()->careerHead()->create();
        $careerHead = CareerHead::factory()->create(['user_id' => $careerHeadUser->id]);
        $career = Career::factory()->create(['career_head_id' => $careerHead->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $careerHeadUser))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $careerHeadUser->id]);
        $this->assertDatabaseMissing('career_heads', ['id' => $careerHead->id]);
        $this->assertNull($career->fresh()->career_head_id);
    }

    public function test_eliminar_alumno_elimina_sus_datos_relacionados_por_cascada(): void
    {
        $admin = User::factory()->admin()->create();
        $student = Student::factory()->create();
        $logbook = Logbook::factory()->create(['student_id' => $student->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $student->user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $student->user_id]);
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('logbooks', ['id' => $logbook->id]);
    }

    public function test_eliminar_tutor_desasigna_sus_alumnos_y_elimina_su_perfil(): void
    {
        $admin = User::factory()->admin()->create();
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $supervisor->user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $supervisor->user_id]);
        $this->assertDatabaseMissing('supervisors', ['id' => $supervisor->id]);
        $this->assertNull($student->fresh()->supervisor_id);
    }

    public function test_administrador_no_puede_eliminarse_a_si_mismo(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
