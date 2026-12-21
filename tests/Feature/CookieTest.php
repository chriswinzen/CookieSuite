<?php

namespace Tests\Feature;

use App\Mail\CookieCreated;
use App\Models\Cookie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CookieTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.admin_user' => 'admin',
            'app.admin_password_hash' => Hash::make('secret'),
        ]);
        $this->withHeader('Authorization', 'Basic '.base64_encode('admin:secret'));
    }

    /** @return array<string, mixed> */
    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Chocolate Chip',
            'quantity' => 120,
            'production_date' => '2026-12-01',
        ], $override);
    }

    public function test_root_redirects_to_index(): void
    {
        $this->get('/')->assertRedirect('/cookies');
    }

    public function test_index_lists_cookies_paginated(): void
    {
        Cookie::factory()->count(20)->create();
        Cookie::factory()->create(['name' => 'Unique Oatmeal']);

        $this->get(route('cookies.index'))->assertOk()->assertSee('page-item', false);
    }

    public function test_store_creates_cookie_and_queues_mail(): void
    {
        Mail::fake();

        $this->post(route('cookies.store'), $this->payload())
            ->assertRedirect(route('cookies.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cookies', ['name' => 'Chocolate Chip', 'quantity' => 120]);
        Mail::assertQueued(CookieCreated::class, fn ($m) => $m->hasTo(config('app.admin_email')));
    }

    public function test_store_ignores_unknown_fields(): void
    {
        Mail::fake();

        $this->post(route('cookies.store'), $this->payload(['id' => 999]));

        $this->assertDatabaseMissing('cookies', ['id' => 999]);
    }

    #[DataProvider('invalidPayloads')]
    public function test_store_validates_input(array $override, string $field): void
    {
        Mail::fake();

        $this->post(route('cookies.store'), $this->payload($override))->assertSessionHasErrors($field);

        $this->assertDatabaseCount('cookies', 0);
        Mail::assertNothingQueued();
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function invalidPayloads(): array
    {
        return [
            'missing name' => [['name' => ''], 'name'],
            'name too long' => [['name' => str_repeat('a', 256)], 'name'],
            'negative quantity' => [['quantity' => -1], 'quantity'],
            'huge quantity' => [['quantity' => 99999999999], 'quantity'],
            'non-integer quantity' => [['quantity' => 'abc'], 'quantity'],
            'invalid date' => [['production_date' => 'nope'], 'production_date'],
        ];
    }

    public function test_show_and_edit_render(): void
    {
        $cookie = Cookie::factory()->create(['name' => 'Snickerdoodle']);

        $this->get(route('cookies.show', $cookie))->assertOk()->assertSee('Snickerdoodle');
        $this->get(route('cookies.edit', $cookie))->assertOk()->assertSee('Snickerdoodle');
    }

    public function test_unknown_cookie_returns_404(): void
    {
        $this->get(route('cookies.show', 12345))->assertNotFound();
    }

    public function test_update_changes_cookie(): void
    {
        $cookie = Cookie::factory()->create();

        $this->put(route('cookies.update', $cookie), $this->payload(['name' => 'Updated', 'quantity' => 5]))
            ->assertRedirect(route('cookies.index'));

        $this->assertDatabaseHas('cookies', ['id' => $cookie->id, 'name' => 'Updated', 'quantity' => 5]);
    }

    public function test_update_validates_input(): void
    {
        $cookie = Cookie::factory()->create();

        $this->put(route('cookies.update', $cookie), $this->payload(['quantity' => -5]))
            ->assertSessionHasErrors('quantity');
    }

    public function test_destroy_deletes_cookie(): void
    {
        $cookie = Cookie::factory()->create();

        $this->delete(route('cookies.destroy', $cookie))->assertRedirect(route('cookies.index'));

        $this->assertModelMissing($cookie);
    }
}
