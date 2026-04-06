@extends('layouts.app')

@section('title', 'Parkir Sekarang')

@section('content')
<section class="max-w-5xl mx-auto px-6 py-16 fade-up">

  <h1 class="text-4xl font-extrabold mb-4">
    Parkir <span class="text-luxuryPink">Sekarang</span>
  </h1>

  <p class="text-gray-600 mb-4">
    Isi data kendaraan & mulai parkir di Cafe 67
  </p>

  {{-- FLASH MESSAGES --}}
  @if(session('success'))
  <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded">
    {{ session('success') }}
  </div>
  @endif

  @if(session('done'))
  <div class="mb-4 p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded">
    Parkir selesai. Total yang harus dibayar: <strong>Rp {{ number_format(session('done'), 0, ',', '.') }}</strong>
  </div>
  @if(session('last_parkir_id'))
  <div class="mb-4">
    <a href="{{ route('parkir.receipt', session('last_parkir_id')) }}" target="_blank" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded">Cetak Struk</a>
  </div>
  @endif
  @endif

  @if(session('error'))
  <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">
    {{ session('error') }}
  </div>
  @endif

  <div class="bg-white rounded-3xl p-8 shadow-xl">

    {{-- FORM MULAI PARKIR --}}
    <form method="POST" action="{{ route('parkir.mulai') }}"
          class="grid md:grid-cols-2 gap-6">
      @csrf

      <!-- JENIS KENDARAAN -->
      <div>
        <label class="block font-semibold mb-2">Jenis Kendaraan</label>
        <select id="kendaraan" name="jenis_kendaraan" required
          class="w-full rounded-xl border-gray-300 focus:border-luxuryPink focus:ring-luxuryPink">
          <option value="">Pilih kendaraan</option>
          <option value="motor">Motor</option>
          <option value="mobil">Mobil</option>
        </select>
      </div>

      <!-- PLAT NOMOR -->
      <div>
        <label class="block font-semibold mb-2">Plat Nomor</label>
        <input type="text" id="platNomorInput" name="plat_nomor" required
          placeholder="AB 1234 CD"
          class="w-full rounded-xl border-gray-300"
          style="text-transform: uppercase;">
      </div>

      <!-- TOTAL BIAYA (UI ONLY) -->
      <div class="md:col-span-2">
        <label class="block font-semibold mb-2">Estimasi Biaya</label>
        <input type="text" id="biaya"
          class="w-full rounded-xl bg-gray-100 font-bold text-luxuryPink"
          readonly value="Rp 0">
      </div>

      <!-- TOMBOL SUBMIT (PENTING) -->
      <div class="md:col-span-2">
        <button type="submit"
          class="w-full py-4 rounded-xl bg-luxuryPink text-white font-bold shadow-glow hover:scale-105 transition">
          Konfirmasi Parkir
        </button>
      </div>
    </form>

    {{-- TIMER (MUNCUL SETELAH SESSION ADA) --}}
    @if(session('parkir_id') && isset($parkir) && $parkir)
    <div class="mt-10 bg-softPink rounded-3xl p-6 text-center fade-up">
      <h3 class="text-xl font-bold mb-2">⏱️ Parkir Berjalan</h3>

      <p class="text-lg text-gray-700 mb-2">
        Plat: <span class="font-bold">{{ $parkir->plat_nomor }}</span>
      </p>

      @if($parkir->slot)
      <p class="text-lg text-gray-700 mb-2">
        Slot: <span class="inline-block ml-2 px-3 py-1 rounded-full bg-luxuryPink text-white font-semibold">{{ $parkir->slot->slot_number }}</span>
      </p>
      @endif

      <p class="text-4xl font-extrabold text-luxuryPink mb-4">
        Mulai: {{ $parkir->waktu_mulai?->format('d M Y H:i') ?? '-' }}
      </p>

      <form method="POST" action="{{ route('parkir.selesai') }}">
        @csrf
        <button
          class="w-full py-3 rounded-xl bg-darkInk text-white font-bold">
          Stop Parkir
        </button>
      </form>
    </div>
    @endif

  </div>
</section>

{{-- SCRIPT HITUNG BIAYA (UI SAJA) --}}
<script>
const kendaraan = document.getElementById('kendaraan');
const biaya = document.getElementById('biaya');
const platNomor = document.getElementById('platNomorInput');

kendaraan.addEventListener('change', () => {
  let tarif = kendaraan.value === 'motor' ? 2000 : 5000;
  biaya.value = tarif ? 'Rp ' + tarif.toLocaleString('id-ID') + ' / jam' : 'Rp 0';
});

// Otomatis uppercase plat nomor saat user mengetik
if (platNomor) {
  platNomor.addEventListener('input', () => {
    platNomor.value = platNomor.value.toUpperCase();
  });
}
</script>
@endsection
