<?php

declare(strict_types=1);

namespace Tests\Feature\Supervisor;

use App\Models\Inquiry;
use App\Models\Reply;
use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupervisorInquiriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dado_un_tutor_cuando_lista_consultas_entonces_solo_ve_las_de_sus_alumnos_con_estado_pendiente_o_respondida(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();

        $myStudent = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $otherStudent = Student::factory()->create(['supervisor_id' => $otherSupervisor->id]);

        $pendingInquiry = Inquiry::factory()->create([
            'student_id' => $myStudent->id,
            'description' => 'Consulta pendiente sobre formato',
        ]);
        $answeredInquiry = Inquiry::factory()->create([
            'student_id' => $myStudent->id,
            'description' => 'Consulta ya respondida sobre horario',
        ]);
        Reply::factory()->create([
            'inquiry_id' => $answeredInquiry->id,
            'description' => 'Debes cumplir 360 horas.',
        ]);
        $otherInquiry = Inquiry::factory()->create([
            'student_id' => $otherStudent->id,
            'description' => 'Consulta privada de otro alumno',
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.inquiries.index'))
            ->assertOk()
            ->assertSee($pendingInquiry->description)
            ->assertSee('Pendiente')
            ->assertSee($answeredInquiry->description)
            ->assertSee('Respondida')
            ->assertDontSee($otherInquiry->description);
    }

    public function test_dado_una_consulta_sin_respuesta_cuando_el_tutor_responde_entonces_crea_el_reply_y_puede_editarlo(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $inquiry = Inquiry::factory()->create([
            'student_id' => $student->id,
            'description' => '¿Cuándo se entrega el informe final?',
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee($inquiry->description)
            ->assertSee('Pendiente');

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.inquiries.reply', $inquiry), [
                'description' => 'Al completar las 360 horas de práctica.',
            ])
            ->assertRedirect(route('supervisor.inquiries.index'));

        $this->assertDatabaseHas('replies', [
            'inquiry_id' => $inquiry->id,
            'description' => 'Al completar las 360 horas de práctica.',
        ]);

        // Editar respuesta actualiza el mismo Reply sin duplicar
        $this->actingAs($supervisor->user)
            ->post(route('supervisor.inquiries.reply', $inquiry), [
                'description' => 'Al completar las 360 horas y subir las 15 bitácoras.',
            ])
            ->assertRedirect(route('supervisor.inquiries.index'));

        $this->assertSame(1, Reply::query()->where('inquiry_id', $inquiry->id)->count());
        $this->assertDatabaseHas('replies', [
            'inquiry_id' => $inquiry->id,
            'description' => 'Al completar las 360 horas y subir las 15 bitácoras.',
        ]);
    }

    public function test_responder_consulta_valida_descripcion_y_bloquea_tutor_ajeno(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $inquiry = Inquiry::factory()->create(['student_id' => $student->id]);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.inquiries.reply', $inquiry), ['description' => ''])
            ->assertSessionHasErrors('description');

        $this->actingAs($otherSupervisor->user)
            ->get(route('supervisor.inquiries.show', $inquiry))
            ->assertForbidden();

        $this->actingAs($otherSupervisor->user)
            ->post(route('supervisor.inquiries.reply', $inquiry), ['description' => 'Intento IDOR'])
            ->assertForbidden();

        $this->assertDatabaseCount('replies', 0);
    }
}
