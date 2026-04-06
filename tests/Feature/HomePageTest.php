<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Parkir;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_parking_status()
    {
        // create two active parkir entries (ongoing)
        Parkir::create([
            'jenis_kendaraan' => 'mobil',
            'plat_nomor' => 'ABC123',
            'tarif' => 0,
            'waktu_mulai' => now(),
            'status' => 'parkir',
        ]);

        Parkir::create([
            'jenis_kendaraan' => 'motor',
            'plat_nomor' => 'XYZ789',
            'tarif' => 0,
            'waktu_mulai' => now(),
            'status' => 'parkir',
        ]);

        // finished record should not count as occupied but still contributes to daily total
        Parkir::create([
            'jenis_kendaraan' => 'mobil',
            'plat_nomor' => 'FIN123',
            'tarif' => 0,
            'waktu_mulai' => now(),
            'status' => 'selesai',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        // two currently occupied slots
        $response->assertSeeText('Terisi');
        $response->assertSeeText('2');

        // available should be 180 - 2 = 178 (80+100 total)
        $response->assertSeeText('Slot Tersedia');
        $response->assertSeeText('178');

        // parkir per hari count (3 records created)
        $response->assertSeeText('Parkir hari ini');
        $response->assertSeeText('3');

        // capacity breakdown should appear
        $response->assertSeeText('Kapasitas');
        $response->assertSeeText('80 mobil');
        $response->assertSeeText('100 motor');

        // breakdown by vehicle type
        $response->assertSeeText('Mobil: 1 terisi');
        $response->assertSeeText('Motor: 1 terisi');
        $response->assertSeeText('mobil: 2'); // today's counts
        $response->assertSeeText('motor: 1');
    }
}
