@extends('layouts.app', ['title' => 'PM Dashboard'])

@section('content')
  <div class="page-head">
    <div>
      <h1 class="h1">Hello, PM!</h1>
      <p class="muted">Manage user’s tasks below</p>
    </div>

    <a class="btn btn-primary" href="{{ route('pm.tasks.create') }}">Create Task</a>
  </div>

  <div class="card">
    <div class="table-head">
      <div class="table-title">Tasks Assigned</div>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID Tugas</th>
            <th>Nama Tugas</th>
            <th>PIC (Dev)</th>
            <th>Deadline</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tasks as $t)
            <tr>
              <td>#{{ $t->id }}</td>
              <td>{{ $t->title }}</td>
              <td>{{ $t->picDev->name }}</td>
              <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d/m/Y') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="empty">Belum ada task yang dibuat.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
