<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertOk()->assertSee('Inicio de sesión');
    }

    public function test_wrong_credentials_are_rejected(): void
    {
        $user = User::factory()->admin()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sql_injection_attempt_does_not_authenticate(): void
    {
        User::factory()->admin()->create();
        $this->post('/login', ['email' => "x' OR '1'='1", 'password' => "x' OR '1'='1"]);
        $this->assertGuest();
    }

    public function test_factories_build_a_consistent_student(): void
    {
        $student = Student::factory()->create();
        $this->assertNotNull($student->user->email);
        $this->assertNotNull($student->career);
    }
}
