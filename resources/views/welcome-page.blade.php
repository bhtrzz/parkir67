@extends('layouts.app')

@section('title', 'Welcome - Parkeren Area')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-20 min-h-screen flex items-center">
  
  <div class="grid md:grid-cols-2 gap-16 items-center w-full">
    
    <!-- Left: Welcome Message & CTA -->
    <div class="fade-up">
      <span class="inline-block mb-4 px-4 py-1 rounded-full bg-softPink text-luxuryPink text-sm font-semibold">
        Selamat Datang
      </span>

      <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight font-brand bg-gradient-to-r from-luxuryPink to-darkInk bg-clip-text text-transparent">
        Parkir Tanpa Ribet
      </h1>

      <p class="text-lg text-gray-700 mb-8 leading-relaxed">
        Nikmati pengalaman parkir yang lebih mudah dan aman di area 67. Sistem digital kami memastikan setiap kendara Anda terlindungi dengan teknologi terkini.
      </p>

      <div class="flex flex-col sm:flex-row gap-4">
        @auth
          <a href="{{ route('dashboard') }}"
             class="px-7 py-4 rounded-full bg-luxuryPink text-white font-bold shadow-glow hover:scale-105 transition text-center">
            Buka Dashboard
          </a>
          <a href="{{ route('parkir') }}"
             class="px-7 py-4 rounded-full border-2 border-luxuryPink text-luxuryPink font-bold hover:bg-luxuryPink hover:text-white transition text-center">
            Mulai Parkir
          </a>
        @else
          <a href="{{ route('login') }}"
             class="px-7 py-4 rounded-full bg-luxuryPink text-white font-bold shadow-glow hover:scale-105 transition text-center">
            Masuk Sekarang
          </a>
          <a href="{{ route('register') }}"
             class="px-7 py-4 rounded-full border-2 border-luxuryPink text-luxuryPink font-bold hover:bg-luxuryPink hover:text-white transition text-center">
            Daftar Gratis
          </a>
        @endauth
      </div>
    </div>

    <!-- Right: Features Highlight -->
    <div class="space-y-6">
      <div class="bg-white rounded-3xl p-6 shadow-xl hover-lift fade-up delay-1">
        <div class="flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-softPink flex items-center justify-center flex-shrink-0">
            <span class="text-2xl">🚗</span>
          </div>
          <div>
            <h3 class="font-bold text-lg mb-2">Lokasi Strategis</h3>
            <p class="text-gray-600 text-sm">Parkir di pusat area 67 dengan akses mudah ke semua fasilitas utama.</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-3xl p-6 shadow-xl hover-lift fade-up delay-2">
        <div class="flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-softPink flex items-center justify-center flex-shrink-0">
            <span class="text-2xl">🔒</span>
          </div>
          <div>
            <h3 class="font-bold text-lg mb-2">Aman & Terpercaya</h3>
            <p class="text-gray-600 text-sm">Keamanan kendaraan Anda adalah prioritas utama dengan sistem monitoring 24/7.</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-3xl p-6 shadow-xl hover-lift fade-up delay-3">
        <div class="flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-softPink flex items-center justify-center flex-shrink-0">
            <span class="text-2xl">💳</span>
          </div>
          <div>
            <h3 class="font-bold text-lg mb-2">Pembayaran Digital</h3>
            <p class="text-gray-600 text-sm">Bayar dengan mudah menggunakan berbagai metode pembayaran digital.</p>
          </div>
        </div>
      </div>
    </div>

  </div>

</section>
@endsection
