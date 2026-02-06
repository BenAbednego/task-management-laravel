@extends('layouts.app', ['title' => 'Login'])

@section('content')
  <div class="auth-wrap">
    <div class="card auth-card">
      <h1 class="h1">Login</h1>
      <p class="muted">Masuk sebagai PM atau DEV menggunakan email & password.</p>

      <form method="POST" action="{{ route('login.post') }}" class="form">
        @csrf

        <label class="label">Email</label>
        <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="you@mail.com" required>

        <label class="label">Password</label>
        <input class="input" type="password" name="password" placeholder="••••••••" required>

        @error('email')
          <div class="error">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Login</button>
      </form>

      <div class="hint">
        <div><b>Demo akun</b> akan kita buat via seeder di langkah berikutnya.</div>
      </div>
    </div>
  </div>
@endsection
