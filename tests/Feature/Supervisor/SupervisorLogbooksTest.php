<?php

declare(strict_types=1);

namespace Tests\Feature\Supervisor;

use App\Models\Logbook;
use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SupervisorLogbooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_dado_un_alumno_propio_cuando_el_tutor_abre_sus_bitacoras_entonces_ve_el_listado(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $logbook = Logbook::factory()->create([
            'student_id' => $student->id,
            'description' => 'Avance semanal en backend Laravel',
            'response' => null,
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.students.logbooks.index', $student))
            ->assertOk()
            ->assertSee($student->user->fullName())
            ->assertSee($logbook->description)
            ->assertSee('Pendiente');
    }

    public function test_un_tutor_no_puede_ver_bitacoras_de_un_alumno_ajeno(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();
        $otherStudent = Student::factory()->create(['supervisor_id' => $otherSupervisor->id]);
        $otherLogbook = Logbook::factory()->create(['student_id' => $otherStudent->id]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.students.logbooks.index', $otherStudent))
            ->assertForbidden();

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.logbooks.show', $otherLogbook))
            ->assertForbidden();
    }

    public function test_dado_una_bitacora_de_su_alumno_cuando_el_tutor_la_responde_entonces_se_guarda_la_respuesta(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $logbook = Logbook::factory()->create([
            'student_id' => $student->id,
            'response' => null,
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.logbooks.show', $logbook))
            ->assertOk()
            ->assertSee($logbook->description);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.logbooks.respond', $logbook), [
                'response' => 'Buen progreso, continuar con las pruebas.',
            ])
            ->assertRedirect(route('supervisor.students.logbooks.index', $student));

        $this->assertDatabaseHas('logbooks', [
            'id' => $logbook->id,
            'response' => 'Buen progreso, continuar con las pruebas.',
        ]);
    }

    public function test_responder_bitacora_valida_texto_obligatorio_y_bloquea_tutor_ajeno(): void
    {
        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $logbook = Logbook::factory()->create(['student_id' => $student->id]);

        $this->actingAs($supervisor->user)
            ->post(route('supervisor.logbooks.respond', $logbook), ['response' => ''])
            ->assertSessionHasErrors('response');

        $this->actingAs($otherSupervisor->user)
            ->post(route('supervisor.logbooks.respond', $logbook), ['response' => 'Intento IDOR'])
            ->assertForbidden();

        $this->assertNull($logbook->fresh()->response);
    }

    public function test_dado_una_bitacora_con_adjunto_cuando_el_tutor_la_descarga_entonces_recibe_el_archivo_privado(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('logbooks/evidencia.pdf', 'contenido-pdf-prueba');

        $supervisor = Supervisor::factory()->create();
        $otherSupervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $logbook = Logbook::factory()->create([
            'student_id' => $student->id,
            'file_path' => 'logbooks/evidencia.pdf',
            'file_size' => 20,
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.logbooks.download', $logbook))
            ->assertOk()
            ->assertDownload('bitacora-'.$logbook->id.'.pdf');

        $this->actingAs($otherSupervisor->user)
            ->get(route('supervisor.logbooks.download', $logbook))
            ->assertForbidden();
    }

    public function test_descargar_adjunto_de_bitacora_sin_archivo_devuelve_404(): void
    {
        Storage::fake('local');

        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        $logbook = Logbook::factory()->create([
            'student_id' => $student->id,
            'file_path' => null,
        ]);

        $this->actingAs($supervisor->user)
            ->get(route('supervisor.logbooks.download', $logbook))
            ->assertNotFound();
    }
}
