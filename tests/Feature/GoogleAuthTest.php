<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function mockGoogleUser(string $id, string $name, string $email, string $avatar): void
    {
        $googleUser = (new SocialiteUser)->setRaw([])->map([
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'avatar' => $avatar,
        ]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($googleUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_google_redirect_goes_to_google(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')->once()->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get(route('auth.google'))
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_new_google_user_is_created_with_user_role_and_logged_in(): void
    {
        $this->mockGoogleUser('google-123', 'Raka Pratama', 'raka@example.com', 'https://lh3.googleusercontent.com/avatar.png');

        $this->get('/auth/google/callback')
            ->assertRedirect('/dashboard');

        $user = User::where('email', 'raka@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('Raka Pratama', $user->name);
        $this->assertSame('google-123', $user->google_id);
        $this->assertSame('https://lh3.googleusercontent.com/avatar.png', $user->avatar);
        $this->assertSame('user', $user->role);
        $this->assertNotSame('', $user->password);
        $this->assertTrue(Hash::check('wrong-password', $user->password) === false);
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_user_matched_by_email_is_updated_and_keeps_role(): void
    {
        $existing = User::factory()->create([
            'name' => 'Admin Kafe',
            'email' => 'admin@tes.com',
            'role' => 'admin',
            'google_id' => null,
            'avatar' => null,
        ]);
        $passwordHash = $existing->password;

        $this->mockGoogleUser('google-admin', 'Admin Kafe', 'admin@tes.com', 'https://lh3.googleusercontent.com/admin.png');

        $this->get('/auth/google/callback')
            ->assertRedirect('/dashboard');

        $existing->refresh();

        $this->assertSame('google-admin', $existing->google_id);
        $this->assertSame('https://lh3.googleusercontent.com/admin.png', $existing->avatar);
        $this->assertSame('admin', $existing->role);
        $this->assertSame($passwordHash, $existing->password);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_existing_google_user_is_logged_in_by_google_id(): void
    {
        $existing = User::factory()->create([
            'email' => 'lama@example.com',
            'role' => 'user',
            'google_id' => 'google-lama',
            'avatar' => 'https://lh3.googleusercontent.com/old.png',
        ]);

        $this->mockGoogleUser('google-lama', 'Nama Baru', 'baru@example.com', 'https://lh3.googleusercontent.com/new.png');

        $this->get('/auth/google/callback')
            ->assertRedirect('/dashboard');

        $existing->refresh();

        $this->assertSame('https://lh3.googleusercontent.com/new.png', $existing->avatar);
        $this->assertSame('lama@example.com', $existing->email);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_login_and_register_pages_link_to_google(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk dengan Google')
            ->assertSee(route('auth.google'), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar dengan Google')
            ->assertSee(route('auth.google'), false);
    }
}
