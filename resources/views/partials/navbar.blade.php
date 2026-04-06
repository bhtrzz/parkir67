<nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between fade-up font-brand">
  <div class="flex items-center gap-2 font-extrabold text-xl">
    <span class="w-9 h-9 rounded-xl bg-luxuryPink text-white grid place-items-center shadow-glow">
      67
    </span>
    <span class="bg-gradient-to-r from-luxuryPink to-darkInk bg-clip-text text-transparent">PARKEREN</span>
  </div>

  <div class="hidden md:flex gap-8 font-medium">
    <a href="{{ route('home') }}"
   class="{{ request()->routeIs('home') ? 'text-luxuryPink font-bold' : 'hover:text-luxuryPink' }}">
   Home
</a>

<a href="{{ route('fitur') }}"
   class="{{ request()->routeIs('fitur') ? 'text-luxuryPink font-bold' : 'hover:text-luxuryPink' }}">
   Fitur
</a>

<a href="{{ route('lokasi') }}"
   class="{{ request()->routeIs('lokasi') ? 'text-luxuryPink font-bold' : 'hover:text-luxuryPink' }}">
   Lokasi
</a>

<a href="{{ route('kontak') }}"
   class="{{ request()->routeIs('kontak') ? 'text-luxuryPink font-bold' : 'hover:text-luxuryPink' }}">
   Kontak
</a>
  </div>

@auth
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="px-5 py-2 rounded-full bg-red-500 text-white font-semibold shadow-glow hover:scale-105 transition">Keluar</button>
  </form>
@else
  <div class="flex gap-3">
    <a href="{{ route('register') }}"
       class="px-5 py-2 rounded-full border-2 border-luxuryPink text-luxuryPink font-semibold hover:bg-luxuryPink hover:text-white transition">
       Daftar
    </a>
    <a href="{{ route('login') }}"
       class="px-5 py-2 rounded-full bg-luxuryPink text-white font-semibold shadow-glow hover:scale-105 transition">
       Masuk
    </a>
  </div>
@endauth

</nav>
