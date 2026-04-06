<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slot;

class SlotController extends Controller
{
    public function index()
    {
        $slots = Slot::orderBy('slot_number')->get();

        return view('admin.slots.index', compact('slots'));
    }

    public function create()
    {
        return view('admin.slots.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'slot_number' => 'required|string|unique:slots,slot_number',
            'type' => 'nullable|in:motor,mobil',
        ]);

        Slot::create($data + ['status' => 'available']);

        return redirect()->route('admin.slots.index')->with('success', 'Slot dibuat.');
    }

    public function edit($id)
    {
        $slot = Slot::findOrFail($id);
        return view('admin.slots.edit', compact('slot'));
    }

    public function update(Request $request, $id)
    {
        $slot = Slot::findOrFail($id);
        $data = $request->validate([
            'slot_number' => 'required|string|unique:slots,slot_number,'.$slot->id,
            'type' => 'nullable|in:motor,mobil',
            'status' => 'required|in:available,occupied,disabled'
        ]);

        $slot->update($data);

        return redirect()->route('admin.slots.index')->with('success', 'Slot diupdate.');
    }

    public function destroy($id)
    {
        $slot = Slot::findOrFail($id);
        $slot->delete();

        return redirect()->route('admin.slots.index')->with('success', 'Slot dihapus.');
    }
}
