@extends('layouts.app')

@section('title', 'Home - Parkeren Area')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">

  {{-- KIRI : TEXT --}}
  <div class="fade-up delay-1">
    <span class="inline-block mb-4 px-4 py-1 rounded-full bg-white/70 text-sm font-semibold">
    </span>

    <h1 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight font-brand bg-gradient-to-r from-luxuryPink to-darkInk bg-clip-text text-transparent">
      PARKIR ANTI RIBET  
      <span class="text-luxuryPink">67 AREA</span>
    </h1>

    <p class="text-lg text-gray-700 mb-8">
      Sistem parkir digital khusus pengunjung 67.
    </p>

    <div class="flex gap-4">
      <a href="{{ route('fitur') }}"
         class="px-7 py-3 rounded-full bg-luxuryPink text-white font-bold shadow-glow hover:scale-105 transition">
        Lihat Fitur
      </a>

      <a href="{{ route('lokasi') }}"
         class="px-7 py-3 rounded-full border-2 border-luxuryPink text-luxuryPink font-bold hover:bg-luxuryPink hover:text-white transition">
        Lokasi
      </a>
    </div>
  </div>

  <div class="bg-white rounded-3xl p-8 shadow-xl flex flex-col gap-6">
  
  <div class="flex items-center justify-between">
    <h3 class="font-bold text-lg">Status Parkir</h3>
    <span class="px-3 py-1 rounded-full bg-softPink text-luxuryPink text-sm font-semibold">
      Live
    </span>
  </div>

  {{-- show parkir per hari --}}
  @isset($todayCount)
    <p class="text-sm text-gray-600">Parkir hari ini: <strong>{{ $todayCount }}</strong></p>
  @endisset

  <div class="grid grid-cols-2 gap-4">
    <div class="bg-softPink rounded-2xl p-4">
      <p class="text-sm text-gray-600">Slot Tersedia</p>
      <p class="text-3xl font-extrabold text-luxuryPink">{{ $availableCount ?? '—' }}</p>
    </div>

    <div class="bg-softPink rounded-2xl p-4">
      <p class="text-sm text-gray-600">Terisi</p>
      <p class="text-3xl font-extrabold">{{ $occupiedCount ?? '—' }}</p>
    </div>
  </div>

  {{-- breakdown by vehicle type --}}
  @isset($occupiedByType)
    <div class="mt-4">
      <h4 class="text-sm font-semibold text-gray-700">Rincian per jenis kendaraan</h4>
      <ul class="text-xs text-gray-600">
        <li>Mobil: {{ $occupiedByType['mobil'] ?? 0 }} terisi / {{ $availableByType['mobil'] ?? 0 }} tersedia</li>
        <li>Motor: {{ $occupiedByType['motor'] ?? 0 }} terisi / {{ $availableByType['motor'] ?? 0 }} tersedia</li>
      </ul>
      @isset($todayByType)
        <p class="text-xs text-gray-500 mt-2">Parkir hari ini — mobil: {{ $todayByType['mobil'] ?? 0 }}, motor: {{ $todayByType['motor'] ?? 0 }}</p>
      @endisset
    </div>
  @endisset

  {{-- show total capacity breakdown --}}
  @isset($totalSlots)
    <p class="text-xs text-gray-500 mt-2">
      Kapasitas: {{ $totalSlots['mobil'] }} mobil, {{ $totalSlots['motor'] }} motor
    </p>
  @endisset

  <!-- TOMBOL AMAN (TIDAK NUMPUK) -->
  <a href="{{ route('parkir') }}"
     class="w-fit px-6 py-3 rounded-xl bg-luxuryPink text-white font-bold shadow-glow hover:scale-105 transition">
    Parkir Sekarang
  </a>

</div>



</section>
@endsection
