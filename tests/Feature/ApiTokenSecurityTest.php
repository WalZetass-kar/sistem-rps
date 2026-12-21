<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTokenSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_token_is_stored_hashed_and_query_string_is_rejected(): void
    {
        $admin = $this->createUser('super_admin');

        $response = $this->actingAs($admin)->post(route('api-tokens.store'), [
            'nama' => 'Integration Token',
            'abilities' => ['stats:read'],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('new_token');

        $plainTextToken = session('new_token');
        $storedToken = ApiToken::firstOrFail();

        $this->assertNotSame($plainTextToken, $storedToken->token);
        $this->assertNotNull(ApiToken::findByPlainTextToken($plainTextToken));

        $this->getJson('/api/v1/stats?token=' . $plainTextToken)->assertUnauthorized();
        $this->withHeader('Authorization', 'Bearer ' . $plainTextToken)
            ->getJson('/api/v1/stats')
            ->assertOk();
    }

    public function test_api_token_ability_is_enforced_per_endpoint(): void
    {
        $token = ApiToken::generate($this->createUser('super_admin')->id, 'Read Stats', ['stats:read']);
        $plainTextToken = $token->plain_text_token;

        $this->withHeader('Authorization', 'Bearer ' . $plainTextToken)
            ->getJson('/api/v1/rps')
            ->assertForbidden();

        $this->withHeader('Authorization', 'Bearer ' . $plainTextToken)
            ->getJson('/api/v1/stats')
            ->assertOk();
    }
}
