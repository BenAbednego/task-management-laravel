@extends('layouts.app', ['title' => 'Dev Dashboard'])

@section('content')
  <div class="page-head">
    <div>
      <h1 class="h1">Hello, Dev!</h1>
      <p class="muted">Tasks you need to work on</p>
    </div>
  </div>

  <div class="card">
    <div class="table-head">
      <div class="table-title">My Tasks</div>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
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
