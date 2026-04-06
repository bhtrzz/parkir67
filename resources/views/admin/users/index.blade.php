@extends('layouts.app')

@section('title', 'Admin - Manajemen User')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">
  <div class="mb-8">
    <h1 class="text-4xl font-extrabold mb-2">
      Manajemen <span class="text-luxuryPink">User</span>
    </h1>
    <p class="text-gray-600">Kelola semua pengguna sistem parkir</p>
  </div>

  {{-- FLASH MESSAGES --}}
  @if(session('success'))
  <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg">
    ✓ {{ session('success') }}
  </div>
  @endif
  @if(session('error'))
  <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
    ✗ {{ session('error') }}
  </div>
  @endif

  {{-- FILTERS --}}
  <div class="mb-8 bg-white rounded-lg shadow-lg p-6">
    <form method="GET" class="grid md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-2">Cari User</label>
        <input type="text" name="q" placeholder="Nama atau email..." value="{{ request('q') }}" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-luxuryPink">
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-2">Role</label>
        <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-luxuryPink">
          <option value="">-- Semua Role --</option>
          <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
          <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User Biasa</option>
        </select>
      </div>

      <div class="flex items-end gap-2">
        <button type="submit" class="flex-1 px-4 py-2 bg-luxuryPink hover:bg-pink-600 text-white font-semibold rounded-lg transition">
          🔍 Filter
        </button>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold rounded-lg transition">
          Reset
        </a>
      </div>
    </form>
  </div>

  {{-- USERS TABLE --}}
  <div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-100 border-b border-gray-200">
        <tr class="text-left text-sm font-semibold text-gray-700">
          <th class="px-6 py-4">ID</th>
          <th class="px-6 py-4">Nama</th>
          <th class="px-6 py-4">Email</th>
          <th class="px-6 py-4">Role</th>
          <th class="px-6 py-4">Parkir</th>
          <th class="px-6 py-4">Bergabung</th>
          <th class="px-6 py-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
        <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
          <td class="px-6 py-4 text-sm font-semibold text-gray-900">#{{ $u->id }}</td>
          <td class="px-6 py-4">
            <div class="font-semibold text-gray-900">{{ $u->name }}</div>
            <p class="text-xs text-gray-500">{{ $u->email }}</p>
          </td>
          <td class="px-6 py-4 text-sm text-gray-600">{{ $u->email }}</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 rounded-full text-xs font-semibold
              @if($u->is_admin)
                bg-blue-100 text-blue-800
              @else
                bg-gray-100 text-gray-800
              @endif
            ">
              {{ $u->is_admin ? '👑 Admin' : '👤 User' }}
            </span>
          </td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 rounded-full text-xs font-bold
              @if($u->parkirs_count > 0)
                bg-green-100 text-green-800
              @else
                bg-gray-100 text-gray-600
              @endif
            ">
              {{ $u->parkirs_count }} kali
            </span>
          </td>
          <td class="px-6 py-4 text-sm text-gray-500">
            {{ $u->created_at->format('d M Y') }}
          </td>
          <td class="px-6 py-4">
            <div class="flex gap-2">
              <a href="{{ route('admin.users.show', $u->id) }}" class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded text-xs font-medium transition">
                Lihat
              </a>
              <a href="{{ route('admin.users.edit', $u->id) }}" class="px-3 py-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded text-xs font-medium transition">
                Edit
              </a>
              @if(auth()->id() !== $u->id)
              <form method="POST" action="{{ route('admin.users.toggle_admin', $u->id) }}" class="inline" onsubmit="return confirm('Ubah role user ini?');">
                @csrf
                <button type="submit" class="px-3 py-1 bg-amber-100 hover:bg-amber-200 text-amber-700 rounded text-xs font-medium transition">
                  {{ $u->is_admin ? 'Lepas Admin' : 'Jadikan Admin' }}
                </button>
              </form>
              <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="inline" onsubmit="return confirm('Hapus user ini? Ini tidak dapat dibatalkan!');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded text-xs font-medium transition">
                  Hapus
                </button>
              </form>
              @else
              <span class="text-xs text-gray-500 italic">Akun Anda</span>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td class="px-6 py-8 text-center text-gray-500 col-span-7" colspan="7">
            <p class="text-lg">Tidak ada user ditemukan</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- PAGINATION --}}
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
      {{ $users->links() }}
    </div>
    @endif
  </div>

</section>
@endsection
