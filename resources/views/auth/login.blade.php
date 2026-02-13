@extends('layouts.app', ['title' => 'Login'])

@section('content')

  <div class="auth-wrap">
    <head><link rel="stylesheet" href="{{ asset('css/auth.css') }}"></head>
    <img src="images/picture.png" alt="Auth Image" class="auth-image">
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
      <h1 class="font-bold text-3xl text-center text-gray-800">Login</h1>
      <p class="font-normal text-gray-600">Masuk sebagai PM atau DEV menggunakan email & password.</p>

      <form method="POST" action="{{ route('login.post') }}" class="form">
        @csrf

        <label class="text-black font-semibold tracking-wider hover:text-gray-700">Email</label>
        <input class="input hover:bg-gray-100" type="email" name="email" value="{{ old('email') }}" placeholder="you@mail.com" required>

        <label class="text-black font-semibold tracking-wider hover:text-gray-700">Password</label>
        <input class="input hover:bg-gray-100" type="password" name="password" placeholder="••••••••" required>

        @error('email')
          <div class="error">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md transition duration-200" type="submit">Login</button>
      </form>

      <div class="hint">
        <div class="text-sm text-gray-600 font-semibold text-center text-red-600">Demo akun akan kita buat via seeder di langkah berikutnya.</div>
      </div>
    </div>
  </div>
@endsection
