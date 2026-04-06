@extends('layouts.app')

@section('title','Admin - Slots')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Slot Parkir</h1>
    <a href="{{ route('admin.slots.create') }}" class="px-4 py-2 bg-luxuryPink text-white rounded">Buat Slot</a>
  </div>

  @if(session('success'))
  <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('success') }}</div>
  @endif

  <div class="bg-white rounded p-4">
    <table class="w-full text-left">
      <thead>
        <tr class="text-sm text-gray-600">
          <th class="px-3 py-2">#</th>
          <th class="px-3 py-2">Slot</th>
          <th class="px-3 py-2">Type</th>
          <th class="px-3 py-2">Status</th>
          <th class="px-3 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($slots as $s)
        <tr class="border-t">
          <td class="px-3 py-2">{{ $s->id }}</td>
          <td class="px-3 py-2">{{ $s->slot_number }}</td>
          <td class="px-3 py-2">{{ $s->type ?? '-' }}</td>
          <td class="px-3 py-2">{{ ucfirst($s->status) }}</td>
          <td class="px-3 py-2">
            <a href="{{ route('admin.slots.edit', $s->id) }}" class="px-2 py-1 bg-gray-100 rounded">Edit</a>
            <form method="POST" action="{{ route('admin.slots.destroy', $s->id) }}" class="inline" onsubmit="return confirm('Hapus slot?');">
              @csrf
              @method('DELETE')
              <button class="px-2 py-1 bg-red-100 text-red-700 rounded">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td class="px-3 py-6 text-center text-gray-500" colspan="5">Belum ada slot.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
