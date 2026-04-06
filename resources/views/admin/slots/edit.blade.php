@extends('layouts.app')

@section('title','Edit Slot')

@section('content')
<section class="max-w-2xl mx-auto px-6 py-16">
  <h1 class="text-2xl font-bold mb-4">Edit Slot {{ $slot->slot_number }}</h1>

  <form method="POST" action="{{ route('admin.slots.update', $slot->id) }}" class="bg-white rounded p-6">
    @csrf
    @method('PUT')
    <div class="mb-4">
      <label class="block text-sm text-gray-600">Nomor Slot</label>
      <input type="text" name="slot_number" value="{{ old('slot_number', $slot->slot_number) }}" class="w-full rounded border-gray-200 px-3 py-2" required>
    </div>

    <div class="mb-4">
      <label class="block text-sm text-gray-600">Tipe (optional)</label>
      <select name="type" class="w-full rounded border-gray-200 px-3 py-2">
        <option value="" {{ $slot->type === null ? 'selected' : '' }}>Semua</option>
        <option value="motor" {{ $slot->type === 'motor' ? 'selected' : '' }}>Motor</option>
        <option value="mobil" {{ $slot->type === 'mobil' ? 'selected' : '' }}>Mobil</option>
      </select>
    </div>

    <div class="mb-4">
      <label class="block text-sm text-gray-600">Status</label>
      <select name="status" class="w-full rounded border-gray-200 px-3 py-2">
        <option value="available" {{ $slot->status === 'available' ? 'selected' : '' }}>Available</option>
        <option value="occupied" {{ $slot->status === 'occupied' ? 'selected' : '' }}>Occupied</option>
        <option value="disabled" {{ $slot->status === 'disabled' ? 'selected' : '' }}>Disabled</option>
      </select>
    </div>

    <button class="px-4 py-2 bg-luxuryPink text-white rounded">Simpan</button>
    <a href="{{ route('admin.slots.index') }}" class="ml-3 px-4 py-2 bg-gray-100 rounded">Batal</a>
  </form>
</section>
@endsection
