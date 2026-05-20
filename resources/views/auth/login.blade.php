@extends('layouts.sms')

@section('title', 'Login')

@section('content')
<div class="card" style="max-width:420px;margin:2rem auto;">
    <h1>Storekeeper login</h1>
    <p class="muted">Enter your username and password. Passwords are stored encrypted (bcrypt).</p>
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
        @error('username')<div class="error">{{ $message }}</div>@enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        @error('password')<div class="error">{{ $message }}</div>@enderror

        <label style="display:flex;align-items:center;gap:0.5rem;max-width:none;">
            <input type="checkbox" name="remember" style="width:auto;margin:0;"> Remember me
        </label>

        <button type="submit">Sign in</button>
    </form>
</div>
@endsection
