<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Slot;
use App\Models\Parkir;
use App\Models\AuditLog;

class SlotManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_slots()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.slots.store'), [
                'slot_number' => 'A-01',
                'type' => 'motor',
            ])
            ->assertRedirect(route('admin.slots.index'));

        $this->assertDatabaseHas('slots', ['slot_number' => 'A-01', 'type' => 'motor']);

        $slot = Slot::where('slot_number', 'A-01')->first();

        $this->actingAs($admin)
            ->put(route('admin.slots.update', $slot->id), [
                'slot_number' => 'A-01',
                'type' => 'motor',
                'status' => 'disabled',
            ])
            ->assertRedirect(route('admin.slots.index'));

        $this->assertDatabaseHas('slots', ['id' => $slot->id, 'status' => 'disabled']);

        $this->actingAs($admin)
            ->delete(route('admin.slots.destroy', $slot->id))
            ->assertRedirect(route('admin.slots.index'));

        $this->assertDatabaseMissing('slots', ['id' => $slot->id]);
    }

    public function test_slot_is_assigned_on_mulai_and_freed_on_selesai()
    {
        $slot = Slot::create([
            'slot_number' => 'B-01',
            'type' => 'motor',
            'status' => 'available',
        ]);

        // start parkir
        $this->post(route('parkir.mulai'), [
            'jenis_kendaraan' => 'motor',
            'plat_nomor' => 'Z 9999 XX',
        ])->assertRedirect(route('parkir'));

        $parkir = Parkir::first();
        $this->assertNotNull($parkir->slot_id);
        $this->assertEquals($slot->id, $parkir->slot_id);

        $slot->refresh();
        $this->assertEquals('occupied', $slot->status);

        // ensure at least 1 hour duration for billing
        $parkir->waktu_mulai = now()->subHour();
        $parkir->save();

        // finish parkir
        $this->withSession(['parkir_id' => $parkir->id])->post(route('parkir.selesai'))
            ->assertRedirect(route('parkir'));

        $slot->refresh();
        $this->assertEquals('available', $slot->status);

        // audit logs should contain slot_assigned and slot_freed
        $this->assertDatabaseHas('audit_logs', ['action' => 'slot_assigned', 'parkir_id' => $parkir->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'slot_freed', 'parkir_id' => $parkir->id]);
    }
}
