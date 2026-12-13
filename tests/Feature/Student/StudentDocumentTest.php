<?php

declare(strict_types=1);

namespace Tests\Feature\Student;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_dado_invitado_o_otro_rol_cuando_descarga_documentos_de_apoyo_entonces_se_deniega(): void
    {
        $this->get(route('student.docs.download', 'reglamento'))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('student.docs.download', 'reglamento'))
            ->assertForbidden();
    }

    public function test_dado_alumno_cuando_descarga_reglamento_y_formato_entonces_descarga_archivos_permitidos(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('docs/Reglamento.pdf', '%PDF-1.4 reglamento');
        Storage::disk('local')->put('docs/Ejemplo.pdf', '%PDF-1.4 ejemplo');

        $student = Student::factory()->create();

        $this->actingAs($student->user)
            ->get(route('student.docs.download', 'reglamento'))
            ->assertOk()
            ->assertDownload('Reglamento-Practica-Profesional.pdf');

        $this->actingAs($student->user)
            ->get(route('student.docs.download', 'formato'))
            ->assertOk()
            ->assertDownload('Formato-Informe-Practica.pdf');
    }

    public function test_dado_alumno_cuando_solicita_documento_invalido_o_path_traversal_entonces_recibe_404(): void
    {
        $student = Student::factory()->create();

        $this->actingAs($student->user)
            ->get(route('student.docs.download', 'otro-archivo'))
            ->assertNotFound();

        $this->actingAs($student->user)
            ->get('/alumno/documentos/..%2F..%2F.env')
            ->assertNotFound();
    }
}
