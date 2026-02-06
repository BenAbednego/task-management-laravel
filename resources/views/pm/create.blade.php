@extends('layouts.app', ['title' => 'Create Task'])

@section('content')
  <div class="page-head">
    <div>
      <h1 class="h1">Create Task</h1>
      <p class="muted">Assign task ke developer.</p>
    </div>

    <a class="btn btn-ghost" href="{{ route('pm.dashboard') }}">Back</a>
  </div>

  <div class="card">
    <form method="POST" action="{{ route('pm.tasks.store') }}" class="form">
      @csrf

      <label class="label">Nama Tugas</label>
      <input class="input" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Dashboard UI" required>
      @error('title') <div class="error">{{ $message }}</div> @enderror

      <label class="label">PIC Developer</label>
      <select class="input" name="assigned_to" required>
        <option value="" disabled selected>-- Pilih Dev --</option>
        @foreach($devs as $dev)
          <option value="{{ $dev->id }}" {{ old('assigned_to') == $dev->id ? 'selected' : '' }}>
            {{ $dev->name }} ({{ $dev->email }})
          </option>
        @endforeach
      </select>
      @error('assigned_to') <div class="error">{{ $message }}</div> @enderror

      <label class="label">Deadline</label>
      <input class="input" type="date" name="deadline" value="{{ old('deadline') }}" required>
      @error('deadline') <div class="error">{{ $message }}</div> @enderror

      <button class="btn btn-primary" type="submit">Save Task</button>
    </form>
  </div>
@endsection
