@extends('layouts.app')

@section('title', 'Admin - Parkir Records')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">
  <h1 class="text-3xl font-bold mb-6">Daftar Parkir</h1>
  {{-- FILTERS --}}
  <form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
    <div>
      <label class="block text-sm text-gray-600">Status</label>
      <select name="status" class="w-full rounded-md border-gray-200">
        <option value="">Semua</option>
        <option value="parkir" {{ request('status')=='parkir' ? 'selected' : '' }}>Parkir</option>
        <option value="selesai" {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
      </select>
    </div>

    <div>
      <label class="block text-sm text-gray-600">Dari (waktu mulai)</label>
      <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-md border-gray-200">
    </div>

    <div>
      <label class="block text-sm text-gray-600">Sampai (waktu mulai)</label>
      <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-md border-gray-200">
    </div>

    <div class="md:col-span-1">
      <button type="submit" class="px-4 py-2 bg-luxuryPink text-white rounded-md">Filter</button>
      <a href="{{ route('admin.parkirs') }}" class="ml-2 text-sm text-gray-600">Reset</a>
    </div>
  </form>

    <div class="bg-white rounded-2xl shadow p-4 overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="text-left text-sm text-gray-600">
          @php
            $makeSortLink = function($col, $label) {
                $current = request('sort_by');
                $dir = request('sort_dir', 'desc');
                $next = ($current === $col && $dir === 'asc') ? 'desc' : 'asc';
                $arrow = '';
                if ($current === $col) $arrow = $dir === 'asc' ? ' ▲' : ' ▼';
                return '<a href="' . e(request()->fullUrlWithQuery(['sort_by' => $col, 'sort_dir' => $next])) . '" class="hover:underline">' . e($label) . $arrow . '</a>';
            };
          @endphp

          <th class="px-4 py-2">{!! $makeSortLink('id','ID') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('plat_nomor','Plat') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('jenis_kendaraan','Jenis') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('waktu_mulai','Waktu Mulai') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('waktu_selesai','Waktu Selesai') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('total_biaya','Total Biaya') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('status','Status') !!}</th>
          <th class="px-4 py-2">{!! $makeSortLink('created_at','Created') !!}</th>
          <th class="px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($parkirs as $p)
        <tr class="border-t">
          <td class="px-4 py-3">{{ $p->id }}</td>
          <td class="px-4 py-3">{{ $p->plat_nomor }}</td>
          <td class="px-4 py-3">{{ ucfirst($p->jenis_kendaraan) }}</td>
          <td class="px-4 py-3">{{ $p->waktu_mulai?->format('d M Y H:i') ?? '-' }}</td>
          <td class="px-4 py-3">{{ $p->waktu_selesai?->format('d M Y H:i') ?? '-' }}</td>
          <td class="px-4 py-3">{{ $p->total_biaya ? 'Rp '.number_format($p->total_biaya,0,',','.') : '-' }}</td>
          <td class="px-4 py-3">{{ ucfirst($p->status) }}</td>
          <td class="px-4 py-3 text-sm text-gray-500">{{ $p->created_at?->diffForHumans() }}</td>
          <td class="px-4 py-3">
            <div class="flex gap-2">
              <a href="{{ route('admin.parkirs.show', $p->id) }}" class="px-3 py-1 bg-gray-100 rounded text-sm">View</a>

              @if($p->status !== 'selesai')
              <form method="POST" action="{{ route('admin.parkirs.mark_paid', $p->id) }}" onsubmit="return confirm('Tandai parkir ini selesai?');">
                @csrf
                <button type="submit" class="px-3 py-1 bg-amber-100 rounded text-sm">Mark Selesai</button>
              </form>
              @endif

              <form method="POST" action="{{ route('admin.parkirs.destroy', $p->id) }}" onsubmit="return confirm('Hapus record parkir?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm">Delete</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td class="px-4 py-6 text-center text-gray-500" colspan="8">Tidak ada data parkir.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    <div class="mt-4">
      {{ $parkirs->links() }}
    </div>
  </div>
</section>
@endsection
