@extends('layouts.app')

@section('content')
    <div class="login-box" role="main">
        <h1>Login</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" placeholder="Enter your CPF" aria-label="CPF"
                    value="{{ old('cpf') }}" required />
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password"
                    aria-label="Password" required />
            </div>
            <button type="submit" class="login-button">Login</button>
        </form>
        <div class="login-footer-links">
            <a href="#" class="forgot-password-link">
                Forgot password?
            </a>
        </div>
        <div class="signup-prompt">
            <p>Don't have an account? <a href="{{ route('signup') }}" class="signup-link">Sign Up</a></p>
        </div>
    </div>
@endsection
