<?php

namespace Database\Seeders;

use App\Actions\Practice\PracticeWorkflow;
use App\Enums\Role;
use App\Models\Career;
use App\Models\CareerHead;
use App\Models\Company;
use App\Models\CompanyEvaluation;
use App\Models\Practice;
use App\Models\PracticeReport;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;

/** Datos ficticios, un alumno por cada etapa del proceso. Clave de todos: demo1234 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Mail::fake();
        $workflow = app(PracticeWorkflow::class);

        $this->user('admin', 'Ana', Role::Admin);
        $headUser = $this->user('jefe', 'Jorge', Role::CareerHead);
        $head = CareerHead::create(['user_id' => $headUser->id, 'campus' => 'Santiago', 'faculty' => 'Ingeniería']);
        $tutor = Supervisor::create(['user_id' => $this->user('tutor', 'Teresa', Role::Supervisor)->id]);

        $career = Career::create(['code' => 'ICINF1100', 'name' => 'Ing. en Computación e Informática', 'career_head_id' => $head->id]);
        $type = $career->practiceTypes()->create(['name' => 'Práctica Profesional', 'required_hours' => 360]);
        $civil = Career::create(['code' => 'ICCI1000', 'name' => 'Ing. Civil en Computación e Informática', 'career_head_id' => $head->id]);
        $civil->practiceTypes()->create(['name' => 'Práctica Preprofesional I', 'required_hours' => 320]);
        $civil->practiceTypes()->create(['name' => 'Práctica Preprofesional II', 'required_hours' => 320]);

        $company = Company::create(['rut' => '76000000-0', 'description' => 'Empresa Demo SpA', 'email' => 'contacto@empresa.test', 'boss_name' => 'Persona Demo', 'boss_phone' => '+56 2 0000 0000']);

        foreach (['nuevo' => 'Nicolás', 'solicitud' => 'Sofía', 'curso' => 'Camila', 'revision' => 'Raúl', 'correccion' => 'Carla', 'aprobado' => 'Andrés'] as $key => $name) {
            $user = $this->user($key, $name, Role::Student);
            $student = $user->student()->create(['career_id' => $career->id]);

            if ($key === 'nuevo') {
                continue;
            }

            $practice = $workflow->request($student, [
                'practice_type_id' => $type->id, 'company_id' => $company->id,
                'start_date' => today()->subDays(70), 'end_date' => today()->subDays(2),
                'supervisor_name' => 'Supervisora Demo', 'supervisor_email' => 'supervisora@empresa.test',
                'functions' => 'Desarrollo y soporte de aplicaciones web.',
            ]);

            if ($key === 'solicitud') {
                continue;
            }

            $workflow->decide($practice, $headUser, true, null, $tutor->id);

            foreach (range(1, 5) as $day) {
                $student->logbooks()->create(['practice_id' => $practice->id, 'logbook_date' => today()->subDays($day + 5), 'description' => "Actividades del día {$day}: reuniones, desarrollo y pruebas."]);
            }

            if ($key === 'curso') {
                $student->inquiries()->create(['description' => '¿Puedo incluir capturas del sistema en el informe?']);
                $student->inquiries()->create(['description' => '¿Cuándo debo entregar el informe final?'])
                    ->reply()->create(['description' => 'Tienes una semana desde que termina tu práctica.']);

                continue;
            }

            $this->report($workflow, $practice);

            if ($key === 'revision') {
                $this->companyEvaluation($practice);
            }

            if ($key === 'correccion') {
                $workflow->evaluate($practice, $headUser, PracticeReport::PENDING, 'Falta el organigrama de la empresa.');
            }

            if ($key === 'aprobado') {
                $this->companyEvaluation($practice);
                $workflow->evaluate($practice, $headUser, PracticeReport::APPROVED, 'Buen trabajo.');
            }
        }
    }

    private function user(string $alias, string $name, Role $role): User
    {
        return User::create(['name' => $name, 'last_name' => 'Demo', 'mother_last_name' => 'Prueba', 'rut' => 'D-'.substr(md5($alias), 0, 8), 'email' => "{$alias}@demo.test", 'password' => 'demo1234', 'role' => $role]);
    }

    private function report(PracticeWorkflow $workflow, Practice $practice): void
    {
        $workflow->submitReport($practice, UploadedFile::fake()->createWithContent('informe.pdf', "%PDF-1.4\n% Informe de demostración\n%%EOF"));
    }

    private function companyEvaluation(Practice $practice): void
    {
        $practice->companyEvaluation()->create(['ratings' => array_fill_keys(array_keys(CompanyEvaluation::ITEMS), 'B'), 'functions' => 'Desarrollo web.']);
    }
}
