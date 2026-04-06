@extends('layouts.app')

@section('title', 'Lokasi - Parkeren Area')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">

  {{-- JUDUL --}}
  <div class="text-center mb-14 fade-up">
    <h1 class="text-4xl font-extrabold mb-4">
      Lokasi <span class="text-luxuryPink">Parkir Cafe</span>
    </h1>
    <p class="text-gray-600 text-lg">
      Area parkir khusus pengunjung Parkeren Area
    </p>
  </div>

  {{-- KONTEN --}}
  <div class="grid md:grid-cols-2 gap-10 items-center">

    {{-- INFO LOKASI --}}
    <div class="bg-white rounded-3xl p-8 shadow hover-lift fade-up delay-1">
      <h3 class="text-2xl font-bold mb-4">📍 Parkeren Area</h3>

      <ul class="space-y-3 text-gray-700">
        <li>📌 Alamat: RT.5/RW.1, Senayan, Kec. Kby. Baru, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12190</li>
        <li>🕒 Jam Operasional: 10.00 – 04.00</li>
        <li>🚗 Kapasitas: 80 mobil, 100 motor</li>
        <li>🔐 Keamanan: CCTV & Petugas</li>
      </ul>

      <a href="https://www.google.com/maps/search/?api=1&query=RT.5%2FRW.1%2C+Senayan%2C+Kec.+Kby.+Baru%2C+Kota+Jakarta+Selatan%2C+Daerah+Khusus+Ibukota+Jakarta+12190" target="_blank" rel="noopener" class="mt-6 inline-block px-6 py-3 rounded-full bg-luxuryPink text-white font-semibold shadow-glow hover:scale-105 transition">
        Buka di Google Maps
      </a>
    </div>

    {{-- MAP DUMMY --}}
    <div class="relative fade-up delay-2">
      <div class="absolute inset-0 bg-luxuryPink/20 blur-2xl rounded-3xl"></div>
      <div class="relative bg-white rounded-3xl overflow-hidden shadow-xl">
        <!-- embed google map iframe -->
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.3817193650687!2d106.81000031537012!3d-6.22712159551219!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f740c40f9a3d%3A0x5c1bdab8e6e2a8e6!2sRT.5%2FRW.1%2C%20Senayan%2C%20Kebayoran%20Baru%2C%20South%20Jakarta%20City%2C%20Jakarta%2012190%2C%20Indonesia!5e0!3m2!1sen!2sus!4v1700000000000" 
          width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>

  </div>
</section>
@endsection
