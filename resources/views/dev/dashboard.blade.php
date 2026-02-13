@extends('layouts.app', ['title' => 'Dev Dashboard'])

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-950 to-emerald-700 py-10 px-6 rounded mb-8">

  <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-2xl p-5 mb-8 flex items-center justify-between"> 
    <div>
      <h1 class="text-3xl font-bold text-gray-800">Hello, Dev!</h1>
      <p class="text-red-900 font-semibold mt-1">Tasks you need to work on</p>
    </div>
  </div>

  <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden">
    <div class="min-w-full text-sm text-left">
      <div class="items-center p-4 bg-gray-100 rounded-t-2xl text-center font-bold text-red-900">My Tasks</div>
    </div>

      <table class="min-w-full text-sm text-center">
        <thead class="bg-gray-100 text-black font-semibold uppercase text-xs rounded-3xl tracking-wider">
          <tr class="hover:bg-gray-300 transition-duration-200">
            <th>ID Tugas</th>
            <th>Nama Tugas</th>
            <th>Assigned By (PM)</th>
            <th>Deadline</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tasks as $t)
            <tr>
              <td>#{{ $t->id }}</td>
              <td>{{ $t->title }}</td>
              <td>{{ $t->assignerPm->name }}</td>
              <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d/m/Y') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="empty">Belum ada task untuk kamu.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
