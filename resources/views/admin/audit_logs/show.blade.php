@extends('layouts.app')

@section('title','Admin - Audit Log Detail')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-16">
  <h1 class="text-2xl font-bold mb-4">Audit Log #{{ $log->id }}</h1>

  <div class="bg-white rounded p-6">
    <dl class="grid grid-cols-1 gap-3">
      <div>
        <dt class="text-sm text-gray-600">Action</dt>
        <dd class="font-semibold">{{ $log->action }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Parkir ID</dt>
        <dd class="font-semibold">{{ $log->parkir_id ?? '-' }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">User</dt>
        <dd class="font-semibold">{{ $log->user ?? '-' }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">Meta</dt>
        <dd class="font-mono text-sm bg-gray-50 p-2 rounded">{{ json_encode($log->meta, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</dd>
      </div>

      <div>
        <dt class="text-sm text-gray-600">When</dt>
        <dd class="font-semibold">{{ $log->created_at?->format('d M Y H:i:s') }}</dd>
      </div>
    </dl>

    <div class="mt-4">
      <a href="{{ route('admin.audit_logs') }}" class="px-3 py-2 bg-gray-100 rounded">Back</a>
    </div>
  </div>
</section>
@endsection
