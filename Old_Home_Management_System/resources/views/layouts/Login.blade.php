@extends('layouts.header_footer')

@section('title', 'Login')

@section('content')
<div class="card" style="max-width: 450px; margin: 2rem auto;">
    <h2>Login</h2>

    @if ($errors->any())
        <div style="background-color: var(--danger); color: #fff; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn">Ok</button>
            <a href="/" class="btn" style="background-color: var(--border); color: var(--text-main); text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>
@endsection