<?php

namespace Database\Seeders;

use App\Models\Slot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlotSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the slots table.
     */
    public function run(): void
    {
        // Create 180 parking slots: 80 for mobil, 100 for motor
        $slots = [];

        // Create mobil slots (Slot 1-80)
        for ($i = 1; $i <= 80; $i++) {
            $slots[] = [
                'slot_number' => 'SLOT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'type' => 'mobil',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Create motor slots (Slot 81-180)
        for ($i = 81; $i <= 180; $i++) {
            $slots[] = [
                'slot_number' => 'SLOT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'type' => 'motor',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert slots if they don't already exist
        foreach ($slots as $slot) {
            Slot::updateOrCreate(
                ['slot_number' => $slot['slot_number']],
                [
                    'type' => $slot['type'],
                    'status' => $slot['status'],
                ]
            );
        }
    }
}
