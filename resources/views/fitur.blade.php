@extends('layouts.app')

@section('title', 'Fitur - Parkeren Area')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">

  {{-- JUDUL --}}
  <div class="text-center mb-14 fade-up">
    <h1 class="text-4xl font-extrabold mb-4">
      Fitur <span class="text-luxuryPink">Parkeren Area</span>
    </h1>
    <p class="text-gray-600 text-lg">
      Sistem parkir cafe yang modern, aman, dan praktis
    </p>
  </div>

  {{-- CARD FITUR --}}
  <div class="grid md:grid-cols-3 gap-8">

    {{-- CARD 1 --}}
    <a href="{{ route('home') }}" class="block bg-white rounded-3xl p-6 shadow hover-lift fade-up delay-1 hover:no-underline">
      <h3 class="font-bold text-xl mb-2">📍 Smart Location</h3>
      <p class="text-gray-600">
        Deteksi slot parkir kosong khusus pengunjung cafe secara real-time.
      </p>
    </a>

    {{-- CARD 2 --}}
    <a href="{{ route('parkir') }}" class="block bg-white rounded-3xl p-6 shadow hover-lift fade-up delay-2 hover:no-underline">
      <h3 class="font-bold text-xl mb-2">💳 Cashless Payment</h3>
      <p class="text-gray-600">
        Pembayaran parkir non-tunai langsung dari aplikasi.
      </p>
    </a>

    {{-- CARD 3 --}}
    <a href="{{ route('parkir') }}" class="block bg-white rounded-3xl p-6 shadow hover-lift fade-up delay-3 hover:no-underline">
      <h3 class="font-bold text-xl mb-2">🔒 Keamanan Kendaraan</h3>
      <p class="text-gray-600">
        Pantau kendaraan kamu selama nongkrong di cafe.
      </p>
    </a>

  </div>
</section>
@endsection
