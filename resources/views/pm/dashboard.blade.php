@extends('layouts.app', ['title' => 'PM Dashboard'])

@section('content')
  {{-- Header: judul + tombol Create Task --}}
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Hello, PM!</h1>
      <p class="text-gray-500 mt-1">Manage user's tasks below</p>
    </div>
    <a href="{{ route('pm.tasks.create') }}"
       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-emerald-800 hover:bg-emerald-700 text-white font-semibold shadow-sm transition-colors">
      Create Task
    </a>
  </div>

  {{-- Card tabel --}}
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
      <h2 class="font-semibold text-gray-900">Tasks Assigned</h2>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-emerald-900">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">ID Tugas</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Nama Tugas</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">PIC (Dev)</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Deadline</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse($tasks as $t)
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-4 py-3 text-sm text-gray-900 font-medium">#{{ $t->id }}</td>
              <td class="px-4 py-3 text-sm text-gray-900">{{ $t->title }}</td>
              <td class="px-4 py-3 text-sm text-gray-900">{{ $t->picDev->name }}</td>
              <td class="px-4 py-3 text-sm text-gray-900">{{ \Carbon\Carbon::parse($t->deadline)->format('d/m/Y') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-4 py-8 text-center text-gray-500 text-sm">Belum ada task yang dibuat.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
