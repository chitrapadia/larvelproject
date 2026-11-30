@extends('layouts.auth')
@section('title', 'Log in')
@section('content')
<p class="auth-eyebrow">WELCOME BACK</p>
<h1 id="auth-title">Good to see you.</h1>
<p class="auth-intro">Sign in to pick up where your studio day left off.</p>

@if($errors->any())
    <div class="auth-error-summary" role="alert"><strong>Let’s try that again.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form class="auth-form" method="POST" action="{{ route('login.store') }}">
    @csrf
    <label class="auth-field"><span>Email address <b>*</b></span><input type="email" name="email" value="{{ old('email') }}" placeholder="you@yourstudio.com" autocomplete="email" maxlength="255" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"></label>
    <label class="auth-field"><span>Password <b>*</b></span><input type="password" name="password" placeholder="Your password" autocomplete="current-password" minlength="8" maxlength="72" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"></label>
    <div class="auth-form-options"><label class="remember-option"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Keep me signed in</span></label><span class="password-note">At least 8 characters</span></div>
    <button class="auth-submit" type="submit">Log in <span aria-hidden="true">↗</span></button>
</form>
<p class="auth-switch">New to Maison? <a href="{{ route('register') }}">Create your studio account</a></p>
@endsection
