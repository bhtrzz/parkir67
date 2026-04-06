<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class LocationPageTest extends TestCase
{
    use RefreshDatabase;
    public function test_location_page_displays_updated_address_and_map_link()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/lokasi');
        $response->assertStatus(200);
        $response->assertSee('RT.5/RW.1, Senayan');
        $response->assertSee('80 mobil, 100 motor');
        $response->assertSee('Buka di Google Maps');
        // iframe src should appear
        $response->assertSee('maps/embed');
    }
}
