@extends('layouts.app')

@section('title', 'Detail User - ' . $user->name)

@section('content')
<section class="max-w-5xl mx-auto px-6 py-16">

  {{-- BACK BUTTON --}}
  <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-luxuryPink hover:text-pink-600 mb-6 font-semibold">
    ← Kembali ke Daftar User
  </a>

  {{-- USER INFO CARD --}}
  <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
    <div class="flex items-start justify-between mb-6">
      <div>
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $user->name }}</h1>
        <p class="text-gray-600">{{ $user->email }}</p>
      </div>
      <span class="px-4 py-2 rounded-full text-sm font-semibold
        @if($user->is_admin)
          bg-blue-100 text-blue-800
        @else
          bg-gray-100 text-gray-800
        @endif
      ">
        {{ $user->is_admin ? '👑 Admin' : '👤 User Biasa' }}
      </span>
    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-3 gap-4 mb-8 p-4 bg-gray-50 rounded-lg">
      <div class="text-center">
        <p class="text-3xl font-extrabold text-luxuryPink">{{ $user->parkirs->count() }}</p>
        <p class="text-sm text-gray-600 mt-1">Total Parkir</p>
      </div>
      <div class="text-center">
        <p class="text-3xl font-extrabold text-green-600">
          Rp {{ number_format($user->parkirs->sum('total_biaya') ?? 0, 0, ',', '.') }}
        </p>
        <p class="text-sm text-gray-600 mt-1">Total Bayar</p>
      </div>
      <div class="text-center">
        <p class="text-3xl font-extrabold text-blue-600">{{ $user->created_at->diffInDays(now()) }}</p>
        <p class="text-sm text-gray-600 mt-1">Hari Terdaftar</p>
      </div>
    </div>

    {{-- DETAIL INFO --}}
    <div class="grid md:grid-cols-2 gap-6 mb-8 border-t pt-6">
      <div>
        <label class="block text-sm font-semibold text-gray-600 mb-2">Nama Lengkap</label>
        <p class="text-gray-900">{{ $user->name }}</p>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-600 mb-2">Email</label>
        <p class="text-gray-900">{{ $user->email }}</p>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-600 mb-2">Bergabung Sejak</label>
        <p class="text-gray-900">{{ $user->created_at->format('d M Y H:i') }}</p>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-600 mb-2">Terakhir Update</label>
        <p class="text-gray-900">{{ $user->updated_at->format('d M Y H:i') }}</p>
      </div>
    </div>

    {{-- ACTION BUTTONS --}}
    <div class="flex gap-3 border-t pt-6">
      <a href="{{ route('admin.users.edit', $user->id) }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition">
        ✏️ Edit
      </a>
      @if(auth()->id() !== $user->id)
      <form method="POST" action="{{ route('admin.users.toggle_admin', $user->id) }}" class="inline" onsubmit="return confirm('Ubah role user ini?');">
        @csrf
        <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition">
          {{ $user->is_admin ? '👤 Lepas Admin' : '👑 Jadikan Admin' }}
        </button>
      </form>
      <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="inline" onsubmit="return confirm('Hapus user ini? Ini tidak dapat dibatalkan!');">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition">
          🗑️ Hapus
        </button>
      </form>
      @endif
    </div>
  </div>

  {{-- PARKIR HISTORY --}}
  <div class="bg-white rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-extrabold text-gray-900 mb-6">
      📋 Riwayat Parkir ({{ $user->parkirs->count() }})
    </h2>

    @if($user->parkirs->count() > 0)
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-100 border-b border-gray-200">
            <tr class="text-left text-sm font-semibold text-gray-700">
              <th class="px-4 py-3">Plat Nomor</th>
              <th class="px-4 py-3">Kendaraan</th>
              <th class="px-4 py-3">Mulai</th>
              <th class="px-4 py-3">Selesai</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($user->parkirs as $parkir)
            <tr class="border-b border-gray-200 hover:bg-gray-50">
              <td class="px-4 py-3 font-semibold text-gray-900">{{ $parkir->plat_nomor }}</td>
              <td class="px-4 py-3 text-gray-600">
                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                  {{ ucfirst($parkir->jenis_kendaraan) }}
                </span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600">
                {{ $parkir->waktu_mulai->format('d M Y H:i') }}
              </td>
              <td class="px-4 py-3 text-sm text-gray-600">
                {{ $parkir->waktu_selesai?->format('d M Y H:i') ?? '-' }}
              </td>
              <td class="px-4 py-3">
                <span class="px-2 py-1 rounded-full text-xs font-semibold
                  @if($parkir->status === 'parkir')
                    bg-yellow-100 text-yellow-800
                  @elseif($parkir->status === 'selesai')
                    bg-green-100 text-green-800
                  @else
                    bg-gray-100 text-gray-800
                  @endif
                ">
                  {{ ucfirst($parkir->status) }}
                </span>
              </td>
              <td class="px-4 py-3 font-semibold text-gray-900">
                Rp {{ number_format($parkir->total_biaya ?? 0, 0, ',', '.') }}
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="text-center py-12">
        <p class="text-gray-500 text-lg">User belum melakukan parkir apapun</p>
      </div>
    @endif
  </div>

</section>
@endsection
