@extends('layouts.app')

@section('title', 'Admin - Parkir Detail')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-16">
  <h1 class="text-2xl font-bold mb-4">Detail Parkir #{{ $parkir->id }}</h1>

  @if(session('success'))
  <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('success') }}</div>
  @endif

  <div class="bg-white rounded-2xl shadow p-6">
    <dl class="grid grid-cols-1 gap-4">
      <div>
        <dt class="text-sm text-gray-600">Plat Nomor</dt>
        <dd class="font-semibold">{{ $parkir->plat_nomor }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Jenis Kendaraan</dt>
        <dd class="font-semibold">{{ ucfirst($parkir->jenis_kendaraan) }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Waktu Mulai</dt>
        <dd class="font-semibold">{{ $parkir->waktu_mulai?->format('d M Y H:i') ?? '-' }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Waktu Selesai</dt>
        <dd class="font-semibold">{{ $parkir->waktu_selesai?->format('d M Y H:i') ?? '-' }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Total Biaya</dt>
        <dd class="font-semibold">{{ $parkir->total_biaya ? 'Rp '.number_format($parkir->total_biaya,0,',','.') : '-' }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Status</dt>
        <dd class="font-semibold">{{ ucfirst($parkir->status) }}</dd>
      </div>

    </dl>

    <div class="mt-6 flex gap-3">
      <a href="{{ route('admin.parkirs') }}" class="px-4 py-2 bg-gray-100 rounded">Back</a>

      <a href="{{ route('admin.parkirs.receipt', $parkir->id) }}" class="px-4 py-2 bg-indigo-100 rounded">Print Struk</a>
      <a href="{{ route('admin.parkirs.receipt.pdf', $parkir->id) }}" class="px-4 py-2 bg-green-100 rounded">Download PDF</a>

      @if($parkir->status !== 'selesai')
      <form method="POST" action="{{ route('admin.parkirs.mark_paid', $parkir->id) }}">
        @csrf
        <button class="px-4 py-2 bg-amber-100 rounded">Mark Selesai</button>
      </form>
      @endif

      <form method="POST" action="{{ route('admin.parkirs.destroy', $parkir->id) }}" onsubmit="return confirm('Hapus record parkir ini?');">
        @csrf
        @method('DELETE')
        <button class="px-4 py-2 bg-red-100 text-red-700 rounded">Delete</button>
      </form>
    </div>
  </div>
</section>
@endsection
