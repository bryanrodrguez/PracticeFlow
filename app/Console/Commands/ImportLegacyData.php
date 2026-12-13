<?php

namespace App\Console\Commands;

use App\Enums\PracticeStatus;
use App\Enums\Role;
use App\Models\Career;
use App\Models\CareerHead;
use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Logbook;
use App\Models\Reply;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Signature('legacy:import {--database=usuarios : Base de datos del sistema original} {--legacy-path= : Ruta del sistema PHP original para copiar archivos} {--fresh : Vaciar las tablas nuevas antes de importar} {--force : No pedir confirmación}')]
#[Description('Importa los datos del sistema PHP original (MySQL) al nuevo esquema.')]
class ImportLegacyData extends Command
{
    private const ROLES = [1 => Role::Admin, 2 => Role::Student, 3 => Role::Supervisor, 4 => Role::CareerHead];

    /** Valores centinela que el sistema original usaba en lugar de NULL. */
    private const PLACEHOLDERS = ['', 'NA', 'NAJefe', 'P', '-', 'Sin Respuesta', 'Sin Archivo'];

    public function handle(): int
    {
        config(['database.connections.legacy' => array_merge(config('database.connections.mysql'), [
            'database' => $this->option('database'),
        ])]);
        $old = DB::connection('legacy');

        if ($this->option('fresh') && ! $this->option('force') && ! $this->confirm('Se borrarán TODOS los datos actuales. ¿Continuar?')) {
            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            $this->fresh();
        }

        DB::transaction(function () use ($old) {
            $users = $this->users($old);
            $companies = $this->companies($old);
            $heads = $this->careerHeads($old, $users);
            $careers = $this->careers($old, $heads);
            $supervisors = $this->supervisors($old, $users);
            $students = $this->students($old, $users, $careers, $supervisors, $companies);
            $this->logbooks($old, $students);
            $this->inquiries($old, $students);
            $this->finalReports($old, $students);
        });

        $this->info('Importación terminada.');

        return self::SUCCESS;
    }

    private function fresh(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach (['practice_events', 'company_evaluations', 'practice_reports', 'practices', 'practice_types', 'replies', 'inquiries', 'logbooks', 'students', 'supervisors', 'careers', 'career_heads', 'companies', 'users'] as $t) {
            DB::table($t)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function clean(?string $value): ?string
    {
        $value = $value === null ? null : trim($value);

        return in_array($value, self::PLACEHOLDERS, true) ? null : $value;
    }

    private function date(?string $value): ?string
    {
        return ($value === null || str_starts_with($value, '0000')) ? null : $value;
    }

    /** @return array<string,User> por correo */
    private function users($old): array
    {
        $ruts = [];
        foreach ($old->table('estudiantes')->get() as $r) {
            $ruts[$r->email] = $r->rutEstudiante;
        }
        foreach ($old->table('Supervisor')->get() as $r) {
            $ruts[$r->email] = $r->RutSupervisor;
        }
        foreach ($old->table('JefeCarrera')->get() as $r) {
            $ruts[$r->email] = $r->rutJefeCarrera;
        }

        $out = [];
        foreach ($old->table('usuarios')->get() as $u) {
            $role = self::ROLES[$u->idRol] ?? null;
            if ($role === null || in_array($u->email, ['NA', 'NAJefe'], true)) {
                continue; // usuarios "marcador" del sistema original
            }
            $info = $old->table('Informacion')->where('email', $u->email)->first();
            $out[$u->email] = User::create([
                'name' => $info->Nombre ?? $u->email,
                'last_name' => $info->ApellidoPat ?? '',
                'mother_last_name' => $info->ApellidoMat ?? '',
                'rut' => $ruts[$u->email] ?? null,
                'role' => $role,
                'email' => $u->email,
                'password' => $u->PASSWORD, // el cast "hashed" lo encripta
                'must_change_password' => true,
            ]);
        }
        $this->line(count($out).' usuarios');

        return $out;
    }

    private function companies($old): array
    {
        $out = [];
        foreach ($old->table('centro')->get() as $c) {
            $out[$c->rut_empresa] = Company::create([
                'rut' => $c->rut_empresa, 'email' => $c->email_empresa, 'description' => $c->descripcion_empresa,
                'boss_name' => $c->nombreJefe, 'boss_phone' => $c->telefonoJefe,
            ])->id;
        }
        $this->line(count($out).' centros de práctica');

        return $out;
    }

    private function careerHeads($old, array $users): array
    {
        $out = [];
        foreach ($old->table('JefeCarrera')->get() as $j) {
            if (! isset($users[$j->email])) {
                continue;
            }
            $out[$j->rutJefeCarrera] = CareerHead::create([
                'user_id' => $users[$j->email]->id, 'campus' => $j->sede, 'faculty' => $j->Facultad,
            ])->id;
        }

        return $out;
    }

    private function careers($old, array $heads): array
    {
        $out = [];
        foreach ($old->table('Carrera')->get() as $c) {
            $out[$c->CodigoCarrera] = Career::create([
                'code' => $c->CodigoCarrera, 'name' => $c->Carrera, 'career_head_id' => $heads[$c->Rutjefe] ?? null,
            ])->id;
        }
        $this->line(count($out).' carreras');

        return $out;
    }

    private function supervisors($old, array $users): array
    {
        $out = [];
        foreach ($old->table('Supervisor')->get() as $s) {
            if (! isset($users[$s->email])) {
                continue;
            }
            $out[$s->RutSupervisor] = Supervisor::create(['user_id' => $users[$s->email]->id])->id;
        }
        $this->line(count($out).' tutores');

        return $out;
    }

    private function students($old, array $users, array $careers, array $supervisors, array $companies): array
    {
        $out = [];
        foreach ($old->table('estudiantes')->get() as $e) {
            if (! isset($users[$e->email])) {
                continue;
            }
            $out[$e->rutEstudiante] = Student::create([
                'user_id' => $users[$e->email]->id,
                'career_id' => $careers[$e->CodigoCarrera] ?? null,
                'supervisor_id' => $supervisors[$e->rutSupervisor] ?? null,
                'company_id' => $companies[$e->rutEmpresa] ?? null,
            ])->id;
        }
        $this->line(count($out).' alumnos');

        return $out;
    }

    private function migrateFile(?string $legacyPath, string $targetDir): ?string
    {
        $clean = $this->clean($legacyPath);
        $base = rtrim((string) $this->option('legacy-path'), '/');
        if ($clean === null || $base === '') {
            return null;
        }

        $relative = ltrim(preg_replace('#^(\.\./)+#', '', $clean) ?? $clean, '/');
        $source = $base.'/'.$relative;

        if (! is_file($source)) {
            $this->warn("Archivo no encontrado: {$relative}");

            return null;
        }

        $ext = pathinfo($source, PATHINFO_EXTENSION) ?: 'pdf';
        $dest = $targetDir.'/'.Str::uuid().'.'.$ext;
        Storage::disk('local')->put($dest, (string) file_get_contents($source));

        return $dest;
    }

    private function logbooks($old, array $students): void
    {
        $n = 0;
        foreach ($old->table('Bitacora')->get() as $b) {
            if (! isset($students[$b->rutEstudiante])) {
                continue;
            }
            Logbook::create([
                'student_id' => $students[$b->rutEstudiante],
                'description' => $b->descripcionBitacora,
                'logbook_date' => $b->fechaBitacora,
                'file_path' => $this->migrateFile($b->ruta, 'logbooks'),
                'file_size' => is_numeric($b->Size) ? (int) $b->Size : null,
                'response' => $this->clean($b->respuestaBitacora),
            ]);
            $n++;
        }
        $this->line("$n bitácoras");
    }

    private function inquiries($old, array $students): void
    {
        $n = 0;
        foreach ($old->table('consultas')->get() as $c) {
            if (! isset($students[$c->rutEstudiante])) {
                continue;
            }
            $inquiry = Inquiry::unguarded(fn () => Inquiry::create([
                'student_id' => $students[$c->rutEstudiante], 'description' => $c->descripcionconsulta,
                'created_at' => $this->date($c->fecha), 'updated_at' => $this->date($c->fecha),
            ]));
            $r = $old->table('Respuestas')->where('idConsulta', $c->idconsultas)->first();
            if ($r && $this->clean($r->descripcionrespuestas)) {
                Reply::unguarded(fn () => Reply::create([
                    'inquiry_id' => $inquiry->id, 'description' => $r->descripcionrespuestas,
                    'created_at' => $this->date($r->fecha), 'updated_at' => $this->date($r->fecha),
                ]));
            }
            $n++;
        }
        $this->line("$n consultas");
    }

    /** Cada informe antiguo se convierte en una práctica con una entrega. */
    private function finalReports($old, array $students): void
    {
        $n = 0;
        foreach ($old->table('InformeFinal')->get() as $i) {
            if (! isset($students[$i->rutEstudiante])) {
                continue;
            }

            $final = $this->clean($i->calificacionFinal);
            $student = Student::findOrFail($students[$i->rutEstudiante]);

            $practice = $student->practices()->create([
                'company_id' => $student->company_id,
                'status' => match ($final) {
                    'A' => PracticeStatus::Passed,
                    'R' => PracticeStatus::Failed,
                    default => PracticeStatus::UnderReview,
                },
                'tutor_recommendation' => $this->clean($i->ObservacionSupervisor),
            ]);
            $practice->reports()->create([
                'version' => 1,
                'file_path' => $this->migrateFile($i->ruta, 'final-reports'),
                'delivered_on' => $i->fechaEntrega,
                'result' => $final,
                'notes' => $this->clean($i->ObservacionJefeCarrera),
                'evaluated_at' => $final !== null ? $this->date($i->fechaCalificacion) : null,
            ]);
            $student->logbooks()->update(['practice_id' => $practice->id]);
            $n++;
        }
        $this->line("$n informes finales");

        Student::query()->whereNotNull('supervisor_id')->doesntHave('practices')->get()->each(function (Student $student): void {
            $practice = $student->practices()->create(['company_id' => $student->company_id, 'status' => PracticeStatus::Approved]);
            $student->logbooks()->update(['practice_id' => $practice->id]);
        });
    }
}
