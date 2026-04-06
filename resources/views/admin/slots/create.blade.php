@extends('layouts.app')

@section('title','Buat Slot')

@section('content')
<section class="max-w-2xl mx-auto px-6 py-16">
  <h1 class="text-2xl font-bold mb-4">Buat Slot Baru</h1>

  <form method="POST" action="{{ route('admin.slots.store') }}" class="bg-white rounded p-6">
    @csrf
    <div class="mb-4">
      <label class="block text-sm text-gray-600">Nomor Slot</label>
      <input type="text" name="slot_number" class="w-full rounded border-gray-200 px-3 py-2" required>
    </div>

    <div class="mb-4">
      <label class="block text-sm text-gray-600">Tipe (optional)</label>
      <select name="type" class="w-full rounded border-gray-200 px-3 py-2">
        <option value="">Semua</option>
        <option value="motor">Motor</option>
        <option value="mobil">Mobil</option>
      </select>
    </div>

    <button class="px-4 py-2 bg-luxuryPink text-white rounded">Buat Slot</button>
    <a href="{{ route('admin.slots.index') }}" class="ml-3 px-4 py-2 bg-gray-100 rounded">Batal</a>
  </form>
</section>
@endsection
