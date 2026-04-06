@extends('layouts.app')

@section('title', 'Edit User - ' . $user->name)

@section('content')
<section class="max-w-2xl mx-auto px-6 py-16">
  
  {{-- BACK BUTTON --}}
  <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center gap-2 text-luxuryPink hover:text-pink-600 mb-6 font-semibold">
    ← Kembali
  </a>

  <div class="bg-white rounded-lg shadow-lg p-8">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Edit User</h1>
    <p class="text-gray-600 mb-8">{{ $user->email }}</p>

    {{-- ERROR MESSAGES --}}
    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
      <p class="font-semibold mb-2">Ada kesalahan:</p>
      <ul class="list-disc pl-5 space-y-1">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- NAMA --}}
      <div>
        <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">
          Nama Lengkap <span class="text-red-500">*</span>
        </label>
        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-luxuryPink @error('name') border-red-500 @enderror">
        @error('name')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      {{-- EMAIL --}}
      <div>
        <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
          Email <span class="text-red-500">*</span>
        </label>
        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-luxuryPink @error('email') border-red-500 @enderror">
        @error('email')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      {{-- PASSWORD SECTION --}}
      <div class="border-t pt-6">
        <p class="text-sm text-gray-600 mb-4">Biarkan kosong jika tidak ingin mengubah password</p>
        
        <div class="mb-4">
          <label for="password" class="block text-sm font-semibold text-gray-900 mb-2">
            Password Baru
          </label>
          <input type="password" name="password" id="password"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-luxuryPink @error('password') border-red-500 @enderror"
                 placeholder="Minimal 6 karakter">
          @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password_confirmation" class="block text-sm font-semibold text-gray-900 mb-2">
            Konfirmasi Password
          </label>
          <input type="password" name="password_confirmation" id="password_confirmation"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-luxuryPink"
                 placeholder="Konfirmasi password baru">
        </div>
      </div>

      {{-- ACTION BUTTONS --}}
      <div class="flex gap-3 border-t pt-6">
        <button type="submit" class="px-6 py-2 bg-luxuryPink hover:bg-pink-600 text-white font-semibold rounded-lg transition">
          💾 Simpan Perubahan
        </button>
        <a href="{{ route('admin.users.show', $user->id) }}" class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold rounded-lg transition">
          Batal
        </a>
      </div>
    </form>
  </div>

</section>
@endsection
