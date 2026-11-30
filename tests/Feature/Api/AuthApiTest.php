<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_sanctum_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Alya Putri',
            'email' => 'alya@cargotrace.test',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'phone' => '+62 812 3456 7890',
            'company_name' => 'PT Samudera Oto',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'alya@cargotrace.test')
            ->assertJsonPath('data.user.role', 'customer')
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'role', 'phone', 'company_name'],
                    'token',
                    'token_type',
                ],
            ]);

        $user = User::where('email', 'alya@cargotrace.test')->firstOrFail();
        $this->assertTrue(Hash::check('SecurePass123!', $user->password));
        $this->assertNotEquals('SecurePass123!', $user->password);
    }

    public function test_register_returns_422_validation_error_without_stack_trace(): void
    {
        config(['app.debug' => false]);

        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['name', 'email', 'password'])
            ->assertJsonMissingPath('trace')
            ->assertJsonMissingPath('exception');
    }

    public function test_user_can_login_with_valid_credentials_and_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'ops@cargotrace.test',
            'password' => Hash::make('secret-password'),
            'role' => 'operator',
        ]);

        $this->postJson('/api/login', [
            'email' => 'ops@cargotrace.test',
            'password' => 'wrong-password',
        ])->assertStatus(401)
            ->assertJsonPath('success', false);

        $login = $this->postJson('/api/login', [
            'email' => 'ops@cargotrace.test',
            'password' => 'secret-password',
        ]);

        $login->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'ops@cargotrace.test')
            ->assertJsonPath('data.user.role', 'operator')
            ->assertJsonStructure(['success', 'message', 'data' => ['user', 'token', 'token_type']]);
    }

    public function test_protected_endpoints_return_401_without_token(): void
    {
        config(['app.debug' => false]);

        $this->getJson('/api/user')->assertStatus(401)->assertJsonPath('success', false)->assertJsonMissingPath('trace');
        $this->getJson('/api/shipments')->assertStatus(401)->assertJsonPath('success', false);
        $this->getJson('/api/carriers')->assertStatus(401)->assertJsonPath('success', false);
        $this->getJson('/api/locations')->assertStatus(401)->assertJsonPath('success', false);
        $this->postJson('/api/logout')->assertStatus(401)->assertJsonPath('success', false);
    }

    public function test_authenticated_user_can_fetch_profile_and_logout_revokes_token(): void
    {
        $user = User::factory()->create([
            'email' => 'profile@cargotrace.test',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $token = $user->createToken('test-device')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'profile@cargotrace.test')
            ->assertJsonPath('data.role', 'customer');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_api_docs_page_and_postman_download_work_for_authenticated_users(): void
    {
        $this->get('/api-docs')->assertRedirect('/login');

        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get('/api-docs')
            ->assertStatus(200)
            ->assertSee('/api/shipments')
            ->assertSee('/api/login')
            ->assertSee('Sanctum Bearer Token');

        $download = $this->actingAs($user)->get('/api-docs/postman');
        $download->assertStatus(200);
        $this->assertStringContainsString('application/json', (string) $download->headers->get('content-type'));
    }
}
