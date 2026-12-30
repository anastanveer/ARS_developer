<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->legacy('', '');
    }

    protected function tearDown(): void
    {
        $this->legacy('', '');
        parent::tearDown();
    }

    private function legacy(string $email, string $password): void
    {
        foreach (['ADMIN_PANEL_EMAIL' => $email, 'ADMIN_PANEL_PASSWORD' => $password] as $name => $value) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }

    private function account(string $role = AdminUser::ROLE_SUPER, bool $active = true): AdminUser
    {
        return AdminUser::create([
            'name' => 'Fictional QA Owner', 'email' => 'owner@example.test',
            'role' => $role, 'password' => Hash::make('Fictional-test-password-2026'),
            'is_active' => $active,
        ]);
    }

    private function attempt(string $password = 'Wrong-fictional-password', string $email = 'owner@example.test', string $role = AdminUser::ROLE_SUPER)
    {
        return $this->from('https://arsdeveloper.co.uk/admin/login')->post('https://arsdeveloper.co.uk/admin/login', compact('email', 'password', 'role'));
    }

    public function test_repeated_failed_login_is_limited_with_retry_after_and_no_authentication(): void
    {
        $this->account();
        for ($i = 0; $i < 5; $i++) $this->attempt()->assertRedirect()->assertSessionHas('error', 'Invalid admin credentials.');
        $this->attempt()->assertStatus(429)->assertHeader('Retry-After');
        $this->assertFalse(session('admin_authenticated', false));
    }

    public function test_rate_limit_expires_without_changing_credentials(): void
    {
        $this->account();
        for ($i = 0; $i < 5; $i++) $this->attempt();
        $this->attempt()->assertStatus(429);
        $this->travel(61)->seconds();
        $this->attempt('Fictional-test-password-2026')->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(session('admin_authenticated'));
    }

    public function test_success_resets_the_failed_identity_budget(): void
    {
        $this->account();
        for ($i = 0; $i < 4; $i++) $this->attempt();
        $this->attempt('Fictional-test-password-2026')->assertRedirect(route('admin.dashboard'));
        $this->post('https://arsdeveloper.co.uk/admin/logout')->assertRedirect();
        $this->attempt()->assertRedirect()->assertSessionHas('error');
    }

    public function test_rotating_email_addresses_cannot_avoid_the_ip_budget(): void
    {
        for ($i = 0; $i < 30; $i++) $this->attempt(email: 'missing-' . $i . '@example.test')->assertRedirect();
        $this->attempt(email: 'another@example.test')->assertStatus(429)->assertHeader('Retry-After');
    }

    public function test_a_different_client_is_not_blocked_by_another_client_failures(): void
    {
        $this->account();
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10']);
        for ($i = 0; $i < 5; $i++) $this->attempt();
        $this->attempt()->assertStatus(429);
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.11']);
        $this->attempt('Fictional-test-password-2026')->assertRedirect(route('admin.dashboard'));
    }

    public function test_all_existing_database_roles_rotate_session_and_keep_their_redirect(): void
    {
        foreach (AdminUser::roles() as $role) {
            $user = $this->account($role);
            $this->withSession(['unrelated_marker' => 'keep']);
            $before = session()->getId();
            $expected = $role === AdminUser::ROLE_BLOG ? 'admin.blog-posts.index' : 'admin.dashboard';
            $this->attempt('Fictional-test-password-2026', role: $role)->assertRedirect(route($expected));
            $this->assertNotSame($before, session()->getId());
            $this->assertSame($user->id, session('admin_user_id'));
            $this->assertSame($role, session('admin_role'));
            $this->assertSame('keep', session('unrelated_marker'));
            $this->post('https://arsdeveloper.co.uk/admin/logout')->assertRedirect();
            $this->assertFalse(session('admin_authenticated', false));
            $user->delete();
        }
    }

    public function test_inactive_database_account_cannot_fall_through_to_legacy_credentials(): void
    {
        $this->account(active: false);
        $this->legacy('owner@example.test', 'Fictional-test-password-2026');
        $this->attempt('Fictional-test-password-2026')->assertRedirect()->assertSessionHas('error', 'Invalid admin credentials.');
        $this->assertFalse(session('admin_authenticated', false));
    }

    public function test_explicit_legacy_login_keeps_working_and_rotates_its_session(): void
    {
        $this->legacy('legacy@example.test', 'Explicit-fictional-secret-2026');
        $this->withSession(['unrelated_marker' => 'keep']);
        $before = session()->getId();
        $this->attempt('Explicit-fictional-secret-2026', 'legacy@example.test')->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(session('admin_authenticated'));
        $this->assertSame(AdminUser::ROLE_SUPER, session('admin_role'));
        $this->assertNotSame($before, session()->getId());
    }

    public function test_incorrect_explicit_legacy_password_returns_generic_error_not_server_error(): void
    {
        $this->legacy('legacy@example.test', 'Explicit-fictional-secret-2026');
        $this->attempt(email: 'legacy@example.test')->assertRedirect()->assertSessionHas('error', 'Invalid admin credentials.');
        $this->assertFalse(session('admin_authenticated', false));
    }

    public function test_explicit_hashed_legacy_password_is_supported(): void
    {
        $this->legacy('legacy@example.test', Hash::make('Explicit-fictional-secret-2026'));
        $this->attempt('Explicit-fictional-secret-2026', 'legacy@example.test')->assertRedirect(route('admin.dashboard'));
    }

    public function test_unconfigured_legacy_login_fails_closed(): void
    {
        $this->attempt(email: 'missing@example.test')->assertRedirect()->assertSessionHas('error', 'Invalid admin credentials.');
        $this->assertFalse(session('admin_authenticated', false));
    }

    public function test_oversized_credentials_are_rejected_before_password_processing(): void
    {
        $this->attempt(str_repeat('x', 4097))->assertSessionHasErrors('password');
        $this->assertFalse(session('admin_authenticated', false));
    }
}
