<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BerkasControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_requires_authentication()
    {
        $response = $this->get('/berkas');
        $response->assertRedirect('/login');
    }

    public function test_index_for_authenticated_user_returns_ok()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/berkas');
        $response->assertStatus(200);
    }
}
