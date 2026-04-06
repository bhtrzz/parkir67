<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminLoginRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_login_form()
    {
        $response = $this->get('/admin/login');
        $response->assertRedirect('/login');
    }

    public function test_login_page_accessible_when_not_authenticated()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login');
        $response->assertSee('Email');
    }

    public function test_login_page_also_available_when_authenticated()
    {
        // create a fake user
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login');
    }
}
