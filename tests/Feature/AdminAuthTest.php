<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function enableAuth(): void
    {
        config([
            'app.admin_user' => 'admin',
            'app.admin_password_hash' => Hash::make('secret'),
        ]);
    }

    public function test_requires_credentials_when_configured(): void
    {
        $this->enableAuth();

        $this->get(route('cookies.index'))->assertUnauthorized()->assertHeader('WWW-Authenticate');
    }

    public function test_rejects_wrong_password(): void
    {
        $this->enableAuth();

        $this->get(route('cookies.index'), ['Authorization' => 'Basic '.base64_encode('admin:wrong')])
            ->assertUnauthorized();
    }

    public function test_accepts_valid_credentials(): void
    {
        $this->enableAuth();

        $this->get(route('cookies.index'), ['Authorization' => 'Basic '.base64_encode('admin:secret')])
            ->assertOk();
    }

    #[DataProvider('environments')]
    public function test_without_hash_fails_closed_in_every_environment(string $env): void
    {
        $this->app['env'] = $env;
        config(['app.admin_password_hash' => null]);

        $this->get(route('cookies.index'))->assertStatus(503);
    }

    /** @return array<string, array{string}> */
    public static function environments(): array
    {
        return ['local' => ['local'], 'production' => ['production'], 'testing' => ['testing']];
    }
}
