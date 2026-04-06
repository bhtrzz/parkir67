@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">
  <h1 class="text-4xl font-extrabold mb-10">
    Dashboard <span class="text-luxuryPink">Parkeren Area</span>
  </h1>

  <!-- STATISTIK -->
  <div class="grid md:grid-cols-4 gap-8 mb-14">
    <div class="bg-white rounded-3xl p-6 shadow hover-lift fade-up">
      <h3 class="text-sm text-gray-500">Total Slot</h3>
      <p class="text-4xl font-bold text-luxuryPink">{{ $totalSlotCount }}</p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow hover-lift fade-up delay-1">
      <h3 class="text-sm text-gray-500">Slot Terisi</h3>
      <p class="text-4xl font-bold text-red-600">{{ $occupiedSlotCount }}</p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow hover-lift fade-up delay-2">
      <h3 class="text-sm text-gray-500">Slot Kosong</h3>
      <p class="text-4xl font-bold text-green-600">{{ $availableSlotCount }}</p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow hover-lift fade-up delay-3">
      <h3 class="text-sm text-gray-500">Today's Entry</h3>
      <p class="text-4xl font-bold text-blue-600">{{ $todayCount }}</p>
    </div>
  </div>

  <!-- STATUS PARKIR -->
  <h2 class="text-2xl font-bold mb-6">Status Slot Parkir</h2>

  <div class="grid sm:grid-cols-2 md:grid-cols-5 gap-4">
    @forelse ($slots as $slot)
      <div class="rounded-2xl p-4 text-center font-semibold transition-all
        @if ($slot->status === 'occupied')
          bg-red-100 text-red-600 border-2 border-red-300
        @elseif ($slot->status === 'available')
          bg-green-100 text-green-700 border-2 border-green-300
        @else
          bg-gray-100 text-gray-600 border-2 border-gray-300
        @endif
        hover-lift fade-up">
        <div class="font-bold">{{ $slot->slot_number }}</div>
        <div class="text-xs mt-1 opacity-75">{{ $slot->type ? ucfirst($slot->type) : 'N/A' }}</div>
        <div class="text-sm mt-2">
          @if ($slot->status === 'occupied')
            <span class="inline-block bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">Terisi</span>
          @elseif ($slot->status === 'available')
            <span class="inline-block bg-green-500 text-white px-2 py-1 rounded text-xs font-semibold">Kosong</span>
          @else
            <span class="inline-block bg-gray-500 text-white px-2 py-1 rounded text-xs font-semibold">Disabled</span>
          @endif
        </div>
      </div>
    @empty
      <div class="col-span-5 text-center py-8 text-gray-500">
        <p>Belum ada slot yang tersedia. Silakan jalankan seeding terlebih dahulu.</p>
      </div>
    @endforelse
  </div>

  <!-- DETAIL BREAKDOWN -->
  <div class="mt-14">
    <h2 class="text-2xl font-bold mb-6">Detail Breakdown</h2>
    <div class="grid md:grid-cols-2 gap-8">
      <!-- Mobil -->
      <div class="bg-white rounded-2xl p-6 shadow">
        <h3 class="text-lg font-bold text-luxuryPink mb-4">Mobil</h3>
        <div class="space-y-2">
          <div class="flex justify-between">
            <span>Total</span>
            <span class="font-bold">{{ $totalByType->get('mobil', 0) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Terisi</span>
            <span class="font-bold text-red-600">{{ $occupiedByType->get('mobil', 0) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Kosong</span>
            <span class="font-bold text-green-600">{{ $availableByType->get('mobil', 0) }}</span>
          </div>
        </div>
      </div>

      <!-- Motor -->
      <div class="bg-white rounded-2xl p-6 shadow">
        <h3 class="text-lg font-bold text-blue-600 mb-4">Motor</h3>
        <div class="space-y-2">
          <div class="flex justify-between">
            <span>Total</span>
            <span class="font-bold">{{ $totalByType->get('motor', 0) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Terisi</span>
            <span class="font-bold text-red-600">{{ $occupiedByType->get('motor', 0) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Kosong</span>
            <span class="font-bold text-green-600">{{ $availableByType->get('motor', 0) }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
