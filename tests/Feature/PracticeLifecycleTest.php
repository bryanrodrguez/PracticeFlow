<?php

namespace Tests\Feature;

use App\Enums\PracticeStatus;
use App\Models\Career;
use App\Models\CareerHead;
use App\Models\Company;
use App\Models\CompanyEvaluation;
use App\Models\Practice;
use App\Models\PracticeType;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PracticeLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private CareerHead $head;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Storage::fake('local');

        $this->head = CareerHead::factory()->create();
        $this->student = Student::factory()->create(['career_id' => Career::factory()->create(['career_head_id' => $this->head->id])->id]);
    }

    public function test_full_cycle_from_request_to_approval_with_one_correction(): void
    {
        $type = PracticeType::factory()->create(['career_id' => $this->student->career_id]);
        $tutor = Supervisor::factory()->create();

        $this->actingAs($this->student->user)->post(route('student.practice.store'), [
            'practice_type_id' => $type->id,
            'company_id' => Company::factory()->create()->id,
            'start_date' => today()->toDateString(),
            'end_date' => today()->addMonths(2)->toDateString(),
            'supervisor_name' => 'Persona',
            'supervisor_email' => 'persona@empresa.test',
            'functions' => 'Desarrollo',
        ])->assertSessionHasNoErrors();

        $practice = $this->student->practices()->sole();
        $this->assertSame(PracticeStatus::Requested, $practice->status);
        $this->get(route('practices.show', $practice))->assertOk();

        $this->actingAs($this->head->user)->get(route('practices.show', $practice))->assertOk()->assertSee('Resolver solicitud');
        $this->post(route('career-head.practices.decide', $practice), ['decision' => 'approve', 'supervisor_id' => $tutor->id])->assertSessionHasNoErrors();
        $this->assertSame($tutor->id, $this->student->fresh()->supervisor_id);
        $this->get(route('practices.letter', $practice))->assertOk();

        $this->deliverReport($practice);
        $this->actingAs($this->head->user)->post(route('career-head.practices.evaluate', $practice), ['result' => 'R', 'notes' => 'No'])->assertSessionHasErrors('result');
        $this->post(route('career-head.practices.evaluate', $practice), ['result' => 'P', 'notes' => 'Falta organigrama'])->assertSessionHasNoErrors();
        $this->assertSame(PracticeStatus::Correction, $practice->fresh()->status);

        $this->deliverReport($practice);
        $this->actingAs($this->head->user)->post(route('career-head.practices.evaluate', $practice), ['result' => 'A'])->assertSessionHasErrors('result');

        $this->post(route('company-evaluation.store', $practice->fresh()->evaluation_token), [
            'ratings' => array_fill_keys(array_keys(CompanyEvaluation::ITEMS), 'B'),
            'functions' => 'Desarrollo',
        ])->assertSessionHasNoErrors();

        $this->post(route('career-head.practices.evaluate', $practice), ['result' => 'A'])->assertSessionHasNoErrors();
        $this->assertSame(PracticeStatus::Passed, $practice->fresh()->status);
        $this->assertSame(2, $practice->reports()->count());
    }

    public function test_other_career_head_and_other_student_cannot_access_a_practice(): void
    {
        $practice = Practice::factory()->status(PracticeStatus::Requested)->create(['student_id' => $this->student->id]);

        $this->actingAs(CareerHead::factory()->create()->user)->post(route('career-head.practices.decide', $practice), ['decision' => 'reject', 'decision_notes' => 'x'])->assertForbidden();
        $this->actingAs(Student::factory()->create()->user)->get(route('practices.show', $practice))->assertForbidden();
    }

    public function test_replacement_career_head_inherits_pending_practices(): void
    {
        $practice = Practice::factory()->status(PracticeStatus::UnderReview)->create(['student_id' => $this->student->id]);
        $replacement = CareerHead::factory()->create();
        $this->student->career->update(['career_head_id' => $replacement->id]);

        $this->assertTrue($replacement->user->can('manage', $practice));
    }

    public function test_company_evaluation_is_deficient_only_above_half(): void
    {
        $keys = array_keys(CompanyEvaluation::ITEMS);
        $half = array_fill_keys(array_slice($keys, 0, 7), 'D') + array_fill_keys($keys, 'B');

        $this->assertFalse((new CompanyEvaluation(['ratings' => $half]))->isDeficient());
        $this->assertTrue((new CompanyEvaluation(['ratings' => [...$half, $keys[7] => 'D']]))->isDeficient());
    }

    public function test_student_csv_import_is_all_or_nothing_and_forces_password_change(): void
    {
        $admin = User::factory()->admin()->create();
        $code = $this->student->career->code;
        $header = "name,last_name,mother_last_name,rut,email,career_code\n";

        $bad = UploadedFile::fake()->createWithContent('a.csv', $header."Ana,Uno,Dos,1-9,ana@x.test,{$code}\nBeto,Uno,Dos,2-7,no-es-correo,{$code}\n");
        $this->actingAs($admin)->post(route('admin.import.store'), ['file' => $bad])->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('users', ['email' => 'ana@x.test']);

        $good = UploadedFile::fake()->createWithContent('a.csv', $header."Ana,Uno,Dos,1-9,ana@x.test,{$code}\n");
        $this->post(route('admin.import.store'), ['file' => $good])->assertSessionHasNoErrors();

        $this->actingAs(User::query()->where('email', 'ana@x.test')->sole())->get(route('student.dashboard'))->assertRedirect(route('password.edit'));
    }

    public function test_admin_screens_render_and_deadlines_are_editable(): void
    {
        Practice::factory()->status(PracticeStatus::UnderReview)->create(['student_id' => $this->student->id]);
        $this->actingAs(User::factory()->admin()->create());

        foreach (['admin.dashboard', 'admin.settings.index', 'admin.import.create', 'password.edit'] as $route) {
            $this->get(route($route))->assertOk();
        }

        $this->put(route('admin.settings.update'), ['request_response_days' => 3, 'report_days' => 10, 'correction_days' => 7, 'evaluation_days' => 15])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('settings', ['key' => 'report_days', 'value' => '10']);
    }

    private function deliverReport(Practice $practice): void
    {
        $this->actingAs($this->student->user)
            ->post(route('student.practice.report', $practice), ['report' => UploadedFile::fake()->create('i.pdf', 10, 'application/pdf')])
            ->assertSessionHasNoErrors();
    }
}
