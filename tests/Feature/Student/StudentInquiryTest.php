<?php

declare(strict_types=1);

namespace Tests\Feature\Student;

use App\Models\Inquiry;
use App\Models\Reply;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_dado_invitado_o_otro_rol_cuando_accede_a_consultas_de_alumno_entonces_se_deniega(): void
    {
        $this->get(route('student.inquiries.index'))->assertRedirect(route('login'));
        $this->post(route('student.inquiries.store'))->assertRedirect(route('login'));

        $supervisor = User::factory()->supervisor()->create();
        $this->actingAs($supervisor)->get(route('student.inquiries.index'))->assertForbidden();
        $this->actingAs($supervisor)->post(route('student.inquiries.store'), ['description' => 'Hola'])->assertForbidden();
    }

    public function test_dado_alumno_sin_tutor_cuando_ve_o_envia_consulta_entonces_ve_aviso_y_envio_da_403(): void
    {
        $student = Student::factory()->create(['supervisor_id' => null]);

        $this->actingAs($student->user)
            ->get(route('student.inquiries.index'))
            ->assertOk()
            ->assertSee('No tienes un tutor asignado')
            ->assertSee('solicita', false);

        $this->actingAs($student->user)
            ->post(route('student.inquiries.store'), [
                'description' => '¿Cuándo debo entregar la primera bitácora?',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_dado_alumno_con_tutor_cuando_envia_consulta_valida_entonces_se_registra(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        $this->actingAs($student->user)
            ->post(route('student.inquiries.store'), [
                'description' => '¿Puedo adjuntar capturas en la bitácora?',
            ])
            ->assertRedirect(route('student.inquiries.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('inquiries', [
            'student_id' => $student->id,
            'description' => '¿Puedo adjuntar capturas en la bitácora?',
        ]);
    }

    public function test_dado_alumno_con_tutor_cuando_envia_consulta_vacia_o_muy_larga_entonces_falla_validacion(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        $this->actingAs($student->user)
            ->post(route('student.inquiries.store'), ['description' => ''])
            ->assertSessionHasErrors('description');

        $this->actingAs($student->user)
            ->post(route('student.inquiries.store'), ['description' => str_repeat('a', 1001)])
            ->assertSessionHasErrors('description');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_dado_dos_alumnos_cuando_alumno_lista_consultas_entonces_solo_ve_las_suyas_y_sus_respuestas(): void
    {
        $supervisor = Supervisor::factory()->create();
        $studentA = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $studentB = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        $inquiryA = Inquiry::factory()->create([
            'student_id' => $studentA->id,
            'description' => 'Pregunta del alumno A',
        ]);
        Reply::factory()->create([
            'inquiry_id' => $inquiryA->id,
            'description' => 'Respuesta del tutor para A',
        ]);

        $inquiryB = Inquiry::factory()->create([
            'student_id' => $studentB->id,
            'description' => 'Pregunta privada del alumno B',
        ]);
        Reply::factory()->create([
            'inquiry_id' => $inquiryB->id,
            'description' => 'Respuesta privada para B',
        ]);

        $this->actingAs($studentA->user)
            ->get(route('student.inquiries.index'))
            ->assertOk()
            ->assertSee('Pregunta del alumno A')
            ->assertSee('Respuesta del tutor para A')
            ->assertDontSee('Pregunta privada del alumno B')
            ->assertDontSee('Respuesta privada para B');
    }
}
