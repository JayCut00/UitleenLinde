<?php

namespace Tests\Feature;

use Database\Seeders\VolunteerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdatePasswordTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = 'nieuw-wachtwoord';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(VolunteerSeeder::class);

        $this->withHeader('Referer', 'http://localhost');
    }

    public function test_a_wrong_current_password_is_refused(): void
    {
        $this->logIn('password')->assertOk();

        $this->putJson('/api/wachtwoord', $this->passwords(current: 'fout'))
            ->assertUnprocessable()
            ->assertOnlyJsonValidationErrors('current_password');

        $this->logOut();
        $this->logIn(self::NEW_PASSWORD)->assertUnprocessable();
        $this->logIn('password')->assertOk();
    }

    public function test_a_volunteer_can_change_the_password_and_log_in_with_it(): void
    {
        $this->logIn('password')->assertOk();

        $this->putJson('/api/wachtwoord', $this->passwords())->assertOk();

        $this->logOut();
        $this->logIn('password')->assertUnprocessable();
        $this->assertGuest('web');

        $this->logIn(self::NEW_PASSWORD)->assertOk();
        $this->assertAuthenticated('web');
    }

    public function test_a_guest_cannot_change_a_password(): void
    {
        $this->putJson('/api/wachtwoord', $this->passwords())->assertUnauthorized();
    }

    private function logIn(string $password)
    {
        return $this->postJson('/api/login', ['email' => 'ria@linde.nl', 'password' => $password]);
    }

    private function logOut(): void
    {
        $this->postJson('/api/logout')->assertNoContent();

        // Binnen een test blijft de auth-status tussen requests bestaan: vergeet de
        // gebruiker en zet de standaardguard terug, die auth:sanctum heeft gewijzigd.
        $this->app['auth']->forgetGuards();
        $this->app['auth']->shouldUse('web');
    }

    /**
     * @return array<string, string>
     */
    private function passwords(string $current = 'password'): array
    {
        return [
            'current_password' => $current,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ];
    }
}
