@extends('layouts.app')

@section('title', 'Struk Parkir')

@section('content')
<section class="max-w-md mx-auto p-6">
  <div class="bg-white p-4 rounded shadow">
    <div class="text-center mb-4">
      <h2 class="text-xl font-bold">607 Cafe Parkir</h2>
      <div class="text-sm text-gray-600">Struk Parkir</div>
    </div>

    <dl class="text-sm">
      <div class="flex justify-between"><dt>Nomor Struk</dt><dd>#{{ $parkir->id }}</dd></div>
      <div class="flex justify-between"><dt>Plat Nomor</dt><dd>{{ $parkir->plat_nomor }}</dd></div>
      <div class="flex justify-between"><dt>Jenis</dt><dd>{{ ucfirst($parkir->jenis_kendaraan) }}</dd></div>
      <div class="flex justify-between"><dt>Mulai</dt><dd>{{ $parkir->waktu_mulai?->format('d M Y H:i') ?? '-' }}</dd></div>
      <div class="flex justify-between"><dt>Selesai</dt><dd>{{ $parkir->waktu_selesai?->format('d M Y H:i') ?? '-' }}</dd></div>
      <div class="flex justify-between"><dt>Tarif / jam</dt><dd>Rp {{ number_format($parkir->tarif ?? 0,0,',','.') }}</dd></div>
      <div class="flex justify-between"><dt>Total</dt><dd class="font-semibold">Rp {{ number_format($parkir->total_biaya ?? 0,0,',','.') }}</dd></div>
    </dl>

    <div class="mt-6 flex gap-3 no-print">
      <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded">Print</button>
      <a href="{{ route('parkir.receipt.pdf', $parkir->id) }}" class="px-4 py-2 bg-green-600 text-white rounded">Download PDF</a>
      <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-100 rounded">Back</a>
    </div>
  </div>
</section>

<style>
  @media print { body { -webkit-print-color-adjust: exact; } .no-print { display:none } }
</style>

@endsection

@push('scripts')
<script>
  // Auto open print dialog when receipt loads
  window.addEventListener('load', function() {
    setTimeout(function() {
      try { window.print(); } catch(e) { /* ignore */ }
    }, 250);
  });
</script>
@endpush
@if(session('pdf_unavailable'))
  <div class="fixed bottom-4 right-4 bg-yellow-100 border-l-4 border-yellow-400 text-yellow-700 p-3 rounded">PDF library not installed; opened HTML receipt instead.</div>
@endif
@if(session('pdf_error'))
  <div class="fixed bottom-4 right-4 bg-red-100 border-l-4 border-red-400 text-red-700 p-3 rounded">PDF generation failed: {{ session('pdf_error') }}</div>
@endif
