<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\UnansweredLogbookAlert;
use App\Models\Career;
use App\Models\CareerHead;
use App\Models\Logbook;
use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotifyUnansweredLogbooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_envia_recordatorio_al_tutor_si_bitacora_lleva_entre_7_y_13_dias_sin_respuesta(): void
    {
        Mail::fake();

        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);
        Logbook::factory()->create([
            'student_id' => $student->id,
            'logbook_date' => now()->subDays(9)->toDateString(),
            'response' => null,
        ]);

        $this->artisan('practice:notify-unanswered-logbooks')->assertSuccessful();

        Mail::assertSent(UnansweredLogbookAlert::class, function (UnansweredLogbookAlert $mail) use ($supervisor) {
            return $mail->hasTo($supervisor->user->email)
                && $mail->escalatedToCareerHead === false
                && $mail->pendingCount === 1;
        });
    }

    public function test_escala_al_jefe_de_carrera_si_bitacora_lleva_14_o_mas_dias_sin_respuesta(): void
    {
        Mail::fake();

        $head = CareerHead::factory()->create();
        $career = Career::factory()->create(['career_head_id' => $head->id]);
        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create([
            'career_id' => $career->id,
            'supervisor_id' => $supervisor->id,
        ]);
        Logbook::factory()->create([
            'student_id' => $student->id,
            'logbook_date' => now()->subDays(15)->toDateString(),
            'response' => null,
        ]);

        $this->artisan('practice:notify-unanswered-logbooks')->assertSuccessful();

        Mail::assertSent(UnansweredLogbookAlert::class, function (UnansweredLogbookAlert $mail) use ($head) {
            return $mail->hasTo($head->user->email)
                && $mail->escalatedToCareerHead === true
                && $mail->pendingCount === 1;
        });
    }

    public function test_no_envia_correos_para_bitacoras_respondidas_o_recientes(): void
    {
        Mail::fake();

        $supervisor = Supervisor::factory()->create();
        $student = Student::factory()->create(['supervisor_id' => $supervisor->id]);

        Logbook::factory()->create([
            'student_id' => $student->id,
            'logbook_date' => now()->subDays(3)->toDateString(),
            'response' => null,
        ]);
        Logbook::factory()->create([
            'student_id' => $student->id,
            'logbook_date' => now()->subDays(20)->toDateString(),
            'response' => 'Bien documentado.',
        ]);

        $this->artisan('practice:notify-unanswered-logbooks')->assertSuccessful();

        Mail::assertNothingSent();
    }
}
