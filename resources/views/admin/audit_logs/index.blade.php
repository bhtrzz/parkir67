@extends('layouts.app')

@section('title','Admin - Audit Logs')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-16">
  <h1 class="text-2xl font-bold mb-4">Audit Logs</h1>

  <form method="GET" class="mb-4 flex gap-2 items-end">
    <div>
      <label class="text-sm text-gray-600">Action</label>
      <select name="action" class="rounded-md border-gray-200">
        <option value="">All</option>
        <option value="mark_paid" {{ request('action')=='mark_paid' ? 'selected' : '' }}>mark_paid</option>
        <option value="deleted" {{ request('action')=='deleted' ? 'selected' : '' }}>deleted</option>
      </select>
    </div>
    <div>
      <button class="px-3 py-2 bg-luxuryPink text-white rounded">Filter</button>
    </div>
  </form>

  <div class="bg-white rounded p-4">
    <table class="w-full text-left">
      <thead>
        <tr class="text-sm text-gray-600">
          <th class="px-3 py-2">ID</th>
          <th class="px-3 py-2">Action</th>
          <th class="px-3 py-2">Parkir ID</th>
          <th class="px-3 py-2">User</th>
          <th class="px-3 py-2">When</th>
          <th class="px-3 py-2">Detail</th>
        </tr>
      </thead>
      <tbody>
        @forelse($logs as $l)
        <tr class="border-t">
          <td class="px-3 py-2">{{ $l->id }}</td>
          <td class="px-3 py-2">{{ $l->action }}</td>
          <td class="px-3 py-2">{{ $l->parkir_id }}</td>
          <td class="px-3 py-2">{{ $l->user ?? '-' }}</td>
          <td class="px-3 py-2">{{ $l->created_at?->diffForHumans() }}</td>
          <td class="px-3 py-2"><a href="{{ route('admin.audit_logs.show', $l->id) }}" class="text-luxuryPink">View</a></td>
        </tr>
        @empty
        <tr>
          <td class="px-3 py-6 text-center text-gray-500" colspan="6">No logs found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-4">{{ $logs->links() }}</div>
  </div>
</section>
@endsection
