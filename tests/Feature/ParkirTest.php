<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Parkir;

class ParkirTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_start_and_stop_parkir()
    {
        // Start parkir (motor)
        $response = $this->post('/parkir/mulai', [
            'jenis_kendaraan' => 'motor',
            'plat_nomor' => 'AB 1234 CD',
        ]);

        $response->assertRedirect('/parkir');

        $parkir = Parkir::first();
        $this->assertNotNull($parkir);
        $this->assertEquals('motor', $parkir->jenis_kendaraan);
        $this->assertEquals(2000, $parkir->tarif);
        $this->assertEquals('parkir', $parkir->status);

        // Move waktu_mulai 1 hour back to ensure at least 1 hour duration
        $parkir->waktu_mulai = now()->subHour();
        $parkir->save();

        // Call selesai with session
        $response2 = $this->withSession(['parkir_id' => $parkir->id])->post('/parkir/selesai');
        $response2->assertRedirect('/parkir');
        $response2->assertSessionHas('done');

        $parkir->refresh();
        $this->assertEquals('selesai', $parkir->status);
        $this->assertEquals(2000, $parkir->total_biaya);
    }

    public function test_stop_without_session_shows_error()
    {
        $response = $this->post('/parkir/selesai');

        $response->assertRedirect('/parkir');
        $response->assertSessionHas('error');
    }
}
