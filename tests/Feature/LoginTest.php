<?php

namespace Tests\Feature;

use Database\Seeders\VolunteerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(VolunteerSeeder::class);

        $this->withHeader('Referer', 'http://localhost');
    }

    public function test_a_volunteer_can_log_in_and_is_then_recognised(): void
    {
        $this->postJson('/api/login', ['email' => 'ria@linde.nl', 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('email', 'ria@linde.nl')
            ->assertJsonMissingPath('password');

        $this->assertAuthenticated();

        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('name', 'Ria');
    }

    public function test_a_wrong_password_is_refused(): void
    {
        $this->postJson('/api/login', ['email' => 'ria@linde.nl', 'password' => 'fout'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'Het e-mailadres of wachtwoord klopt niet.']);

        $this->assertGuest();
    }

    public function test_an_unknown_email_is_refused(): void
    {
        $this->postJson('/api/login', ['email' => 'onbekend@linde.nl', 'password' => 'password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertGuest();
    }

    public function test_email_and_password_are_required(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_a_guest_is_not_recognised(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_a_volunteer_can_log_out(): void
    {
        $this->postJson('/api/login', ['email' => 'henk@linde.nl', 'password' => 'password'])->assertOk();

        $this->postJson('/api/logout')->assertNoContent();

        $this->assertGuest('web');

        $this->app['auth']->forgetGuards();
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_a_guest_cannot_log_out(): void
    {
        $this->postJson('/api/logout')->assertUnauthorized();
    }

    public function test_the_default_test_user_does_not_exist(): void
    {
        $this->seed();

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
        $this->postJson('/api/login', ['email' => 'test@example.com', 'password' => 'password'])
            ->assertUnprocessable();
    }
}
