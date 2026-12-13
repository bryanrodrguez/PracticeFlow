<?php

declare(strict_types=1);

namespace Tests\Feature\Supervisor;

use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupervisorDashboardAndStudentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitado_es_redirigido_al_login_al_acceder_al_panel_del_tutor(): void
    {
        $this->get(route('supervisor.dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('supervisor.students.index'))
            ->assertRedirect(route('login'));
    }

    public function test_usuario_con_otro_rol_recibe_403_en_rutas_del_tutor(): void
    {
        $studentUser = User::factory()->student()->create();
        $careerHeadUser = User::factory()->careerHead()->create();
        $adminUser = User::factory()->admin()->create();

        foreach ([$studentUser, $careerHeadUser, $adminUser] as $user) {
            $this->actingAs($user)
                ->get(route('supervisor.dashboard'))
                ->assertForbidden();
        }
    }

    public function test_dado_un_tutor_cuando_entra_al_dashboard_entonces_ve_su_panel_de_resumen(): void
    {
        $supervisor = Supervisor::factory()->create();
        Student::factory()->count(2)->create(['supervisor_id' => $supervisor->id]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.dashboard'))
            ->assertOk()
            ->assertSee($supervisor->user->fullName())
            ->assertSee('Mis alumnos');
    }

    public function test_dado_un_tutor_cuando_lista_sus_alumnos_entonces_solo_ve_los_suyos_y_no_ajenos(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();

        $myStudent = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $otherStudent = Student::factory()->create(['supervisor_id' => $otherSupervisor->id]);
        $unassignedStudent = Student::factory()->create(['supervisor_id' => null]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.students.index'))
            ->assertOk()
            ->assertSee($myStudent->user->fullName())
            ->assertDontSee($otherStudent->user->fullName())
            ->assertDontSee($unassignedStudent->user->fullName());
    }

    public function test_dado_un_tutor_cuando_busca_alumnos_disponibles_entonces_solo_ve_alumnos_sin_tutor_filtrados(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();

        $availableMatch = Student::factory()->create([
            'supervisor_id' => null,
            'user_id' => User::factory()->student()->create([
                'rut' => '19.111.222-3',
                'email' => 'disponible@demo.test',
            ])->id,
        ]);
        $availableOther = Student::factory()->create([
            'supervisor_id' => null,
            'user_id' => User::factory()->student()->create([
                'rut' => '18.999.888-7',
                'email' => 'otro@demo.test',
            ])->id,
        ]);
        $alreadyAssigned = Student::factory()->create([
            'supervisor_id' => $otherSupervisor->id,
            'user_id' => User::factory()->student()->create([
                'rut' => '19.111.999-K',
                'email' => 'asignado@demo.test',
            ])->id,
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.students.available', ['q' => '19.111']))
            ->assertOk()
            ->assertSee($availableMatch->user->email)
            ->assertDontSee($availableOther->user->email)
            ->assertDontSee($alreadyAssigned->user->email);
    }

    public function test_dado_un_alumno_sin_tutor_cuando_el_tutor_lo_vincula_por_seleccion_entonces_queda_asignado(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => null]);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.students.attach'), [
                'student_id' => $student->id,
            ])
            ->assertRedirect(route('supervisor.students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'supervisor_id' => $supervisor->id,
        ]);
    }

    public function test_dado_un_alumno_sin_tutor_cuando_el_tutor_lo_vincula_por_rut_o_correo_entonces_queda_asignado(): void
    {
        $supervisor = Supervisor::factory()->create();

        $studentByRut = Student::factory()->create([
            'supervisor_id' => null,
            'user_id' => User::factory()->student()->create(['rut' => '20.123.456-7'])->id,
        ]);
        $studentByEmail = Student::factory()->create([
            'supervisor_id' => null,
            'user_id' => User::factory()->student()->create(['email' => 'nuevo@demo.test'])->id,
        ]);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.students.attach'), ['identifier' => '20.123.456-7'])
            ->assertRedirect(route('supervisor.students.index'));

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.students.attach'), ['identifier' => 'nuevo@demo.test'])
            ->assertRedirect(route('supervisor.students.index'));

        $this->assertSame($supervisor->id, $studentByRut->fresh()->supervisor_id);
        $this->assertSame($supervisor->id, $studentByEmail->fresh()->supervisor_id);
    }

    public function test_dado_un_alumno_con_otro_tutor_cuando_un_tutor_intenta_vincularlo_entonces_es_rechazado(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();
        $takenStudent = Student::factory()->create(['supervisor_id' => $otherSupervisor->id]);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.students.attach'), [
                'student_id' => $takenStudent->id,
            ])
            ->assertSessionHasErrors('identifier');

        $this->assertSame($otherSupervisor->id, $takenStudent->fresh()->supervisor_id);
    }

    public function test_vincular_alumno_requiere_identificador_o_student_id_valido(): void
    {
        $supervisor = Supervisor::factory()->create();

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.students.attach'), [])
            ->assertSessionHasErrors(['identifier', 'student_id']);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.students.attach'), ['identifier' => 'no-existe@demo.test'])
            ->assertSessionHasErrors('identifier');
    }

    public function test_dado_un_alumno_propio_cuando_el_tutor_lo_desvincula_entonces_queda_sin_tutor(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        $this->actingAs($supervisor->user)
            ->delete(route('supervisor.students.detach', $student))
            ->assertRedirect(route('supervisor.students.index'));

        $this->assertNull($student->fresh()->supervisor_id);
    }

    public function test_un_tutor_no_puede_desvincular_a_un_alumno_de_otro_tutor(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();
        $otherStudent = Student::factory()->create(['supervisor_id' => $otherSupervisor->id]);

        $this->actingAs($supervisor->user)
            ->delete(route('supervisor.students.detach', $otherStudent))
            ->assertForbidden();

        $this->assertSame($otherSupervisor->id, $otherStudent->fresh()->supervisor_id);
    }
}
