<?php

declare(strict_types=1);

namespace Tests\Feature\Student;

use App\Enums\PracticeStatus;
use App\Models\Logbook;
use App\Models\Practice;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentDashboardAndLogbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_dado_invitado_cuando_accede_a_rutas_de_alumno_entonces_redirige_a_login(): void
    {
        $logbook = Logbook::factory()->create();

        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
        $this->get(route('student.logbooks.index'))->assertRedirect(route('login'));
        $this->post(route('student.logbooks.store'))->assertRedirect(route('login'));
        $this->get(route('student.logbooks.download', $logbook))->assertRedirect(route('login'));
    }

    public function test_dado_usuario_con_otro_rol_cuando_accede_a_modulo_alumno_entonces_recibe_403(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $careerHead = User::factory()->careerHead()->create();
        $admin = User::factory()->admin()->create();

        foreach ([$supervisor, $careerHead, $admin] as $user) {
            $this->actingAs($user)->get(route('student.dashboard'))->assertForbidden();
            $this->actingAs($user)->get(route('student.logbooks.index'))->assertForbidden();
        }
    }

    public function test_dado_alumno_sin_informe_final_cuando_entra_al_dashboard_entonces_ve_formulario_de_bitacora(): void
    {
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        $this->actingAs($student->user)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Registrar bitácora diaria')
            ->assertSee($supervisor->user->fullName());
    }

    public function test_dado_alumno_sin_practica_en_curso_cuando_envia_bitacora_entonces_se_bloquea(): void
    {
        $withoutPractice = Student::factory()->create();
        $underReview = Student::factory()->create();
        Practice::factory()->status(PracticeStatus::UnderReview)->create(['student_id' => $underReview->id]);

        foreach ([$withoutPractice, $underReview] as $student) {
            $this->actingAs($student->user)
                ->post(route('student.logbooks.store'), ['logbook_date' => now()->toDateString(), 'description' => 'Intento'])
                ->assertForbidden();
        }
    }

    public function test_dado_alumno_cuando_envia_bitacora_sin_archivo_entonces_se_guarda_correctamente(): void
    {
        $student = Student::factory()->inPractice()->create();
        $today = now()->toDateString();

        $this->actingAs($student->user)
            ->post(route('student.logbooks.store'), [
                'logbook_date' => $today,
                'description' => 'Configuré el entorno de desarrollo y revisé los requerimientos.',
            ])
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('status');

        $logbook = Logbook::query()->where('student_id', $student->id)->first();
        $this->assertNotNull($logbook);
        $this->assertSame($today, $logbook->logbook_date->toDateString());
        $this->assertSame('Configuré el entorno de desarrollo y revisé los requerimientos.', $logbook->description);
        $this->assertNull($logbook->file_path);
        $this->assertNull($logbook->response);
    }

    public function test_dado_alumno_cuando_envia_bitacora_con_archivo_entonces_se_guarda_en_disco_privado(): void
    {
        Storage::fake('local');
        $student = Student::factory()->inPractice()->create();
        $today = now()->toDateString();
        $file = UploadedFile::fake()->create('evidencia.pdf', 120, 'application/pdf');

        $this->actingAs($student->user)
            ->post(route('student.logbooks.store'), [
                'logbook_date' => $today,
                'description' => 'Adjunto evidencia semanal.',
                'attachment' => $file,
            ])
            ->assertRedirect(route('student.dashboard'));

        $logbook = Logbook::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertNotNull($logbook->file_path);
        $this->assertGreaterThan(0, $logbook->file_size);
        Storage::disk('local')->assertExists($logbook->file_path);
    }

    public function test_dado_bitacora_existente_respondida_para_una_fecha_cuando_alumno_reenvia_entonces_reemplaza_y_limpia_respuesta(): void
    {
        Storage::fake('local');
        $student = Student::factory()->inPractice()->create();
        $date = now()->subDay()->toDateString();
        $oldPath = "logbooks/{$student->id}/viejo.pdf";
        Storage::disk('local')->put($oldPath, 'contenido antiguo');

        $existing = Logbook::factory()->create([
            'student_id' => $student->id,
            'logbook_date' => $date,
            'description' => 'Versión anterior',
            'file_path' => $oldPath,
            'file_size' => 17,
            'response' => 'Buen trabajo esta semana',
        ]);

        $newFile = UploadedFile::fake()->create('nuevo.pdf', 50, 'application/pdf');

        $this->actingAs($student->user)
            ->post(route('student.logbooks.store'), [
                'logbook_date' => $date,
                'description' => 'Versión actualizada de la bitácora',
                'attachment' => $newFile,
            ])
            ->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseCount('logbooks', 1);
        $existing->refresh();
        $this->assertSame('Versión actualizada de la bitácora', $existing->description);
        $this->assertNull($existing->response);
        $this->assertNotSame($oldPath, $existing->file_path);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($existing->file_path);
    }

    public function test_dado_datos_invalidos_cuando_alumno_envia_bitacora_entonces_falla_validacion(): void
    {
        $student = Student::factory()->inPractice()->create();
        $futureDate = now()->addDay()->toDateString();
        $badFile = UploadedFile::fake()->create('script.php', 10, 'application/x-php');

        $this->actingAs($student->user)
            ->post(route('student.logbooks.store'), [
                'logbook_date' => $futureDate,
                'description' => '',
                'attachment' => $badFile,
            ])
            ->assertSessionHasErrors(['logbook_date', 'description', 'attachment']);

        $this->assertDatabaseCount('logbooks', 0);
    }

    public function test_dado_dos_alumnos_cuando_alumno_ve_sus_bitacoras_entonces_solo_ve_las_propias_y_sus_respuestas(): void
    {
        $studentA = Student::factory()->create();
        $studentB = Student::factory()->create();

        Logbook::factory()->create([
            'student_id' => $studentA->id,
            'description' => 'Bitácora propia del alumno A',
            'response' => 'Excelente avance A',
        ]);
        Logbook::factory()->create([
            'student_id' => $studentB->id,
            'description' => 'Bitácora secreta del alumno B',
            'response' => 'Respuesta secreta B',
        ]);

        $this->actingAs($studentA->user)
            ->get(route('student.logbooks.index'))
            ->assertOk()
            ->assertSee('Bitácora propia del alumno A')
            ->assertSee('Excelente avance A')
            ->assertDontSee('Bitácora secreta del alumno B')
            ->assertDontSee('Respuesta secreta B');
    }

    public function test_dado_alumno_cuando_descarga_adjunto_propio_entonces_descarga_y_ajeno_recibe_403(): void
    {
        Storage::fake('local');
        $studentA = Student::factory()->create();
        $studentB = Student::factory()->create();

        $pathA = "logbooks/{$studentA->id}/adjunto-a.pdf";
        $pathB = "logbooks/{$studentB->id}/adjunto-b.pdf";
        Storage::disk('local')->put($pathA, '%PDF-1.4 A');
        Storage::disk('local')->put($pathB, '%PDF-1.4 B');

        $logbookA = Logbook::factory()->create([
            'student_id' => $studentA->id,
            'logbook_date' => '2026-05-10',
            'file_path' => $pathA,
        ]);
        $logbookB = Logbook::factory()->create([
            'student_id' => $studentB->id,
            'logbook_date' => '2026-05-10',
            'file_path' => $pathB,
        ]);
        $logbookWithoutFile = Logbook::factory()->create([
            'student_id' => $studentA->id,
            'file_path' => null,
        ]);

        $this->actingAs($studentA->user)
            ->get(route('student.logbooks.download', $logbookA))
            ->assertOk()
            ->assertDownload('bitacora-2026-05-10.pdf');

        $this->actingAs($studentA->user)
            ->get(route('student.logbooks.download', $logbookB))
            ->assertForbidden();

        $this->actingAs($studentA->user)
            ->get(route('student.logbooks.download', $logbookWithoutFile))
            ->assertNotFound();
    }
}
