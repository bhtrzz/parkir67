@extends('layouts.app')

@section('title', 'Login - Parkeren Area')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center px-6">

  <div class="bg-white rounded-3xl p-8 shadow-xl w-full max-w-md fade-up">

    <h2 class="text-3xl font-extrabold mb-2 text-center">
      Masuk
    </h2>


    <form method="POST" action="{{ route('login.process') }}" class="space-y-5">
      @csrf

      @if ($errors->has('email'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
          {{ $errors->first('email') }}
        </div>
      @endif

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
        <input type="email" name="email" placeholder="nama@example.com"
          value="{{ old('email') }}"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-luxuryPink focus:border-transparent focus:outline-none">
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
        <input type="password" name="password" placeholder="Masukkan password"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-luxuryPink focus:border-transparent focus:outline-none">
      </div>

      <button type="submit"
        class="w-full py-3 rounded-xl bg-luxuryPink text-white font-bold hover:scale-105 transition">
        Masuk
      </button>
    </form>

    <div class="border-t border-gray-200 mt-6 pt-6">
      <p class="text-center text-sm text-gray-600">
        Belum punya akun? 
        <a href="{{ route('register') }}" class="text-luxuryPink font-bold hover:underline">
          Daftar sekarang
        </a>
      </p>
    </div>

  </div>
</section>
@endsection
