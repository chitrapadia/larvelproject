@extends('layouts.auth')
@section('title', 'Create your account')
@section('content')
<p class="auth-eyebrow">A PLACE FOR YOUR STUDIO</p>
<h1 id="auth-title">Let’s get settled.</h1>
<p class="auth-intro">Create your account to start keeping the daybook in order.</p>

@if($errors->any())
    <div class="auth-error-summary" role="alert"><strong>Please check these details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form class="auth-form register-form" method="POST" action="{{ route('register.store') }}">
    @csrf
    <label class="auth-field"><span>Your name <b>*</b></span><input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Aditi Sharma" autocomplete="name" minlength="2" maxlength="100" pattern="[\p{L}\p{M}][\p{L}\p{M}\s.'’\-]{1,99}" title="Use at least 2 letters. Spaces, apostrophes, periods, and hyphens are welcome." required autofocus aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"></label>
    <label class="auth-field"><span>Email address <b>*</b></span><input type="email" name="email" value="{{ old('email') }}" placeholder="you@yourstudio.com" autocomplete="email" maxlength="255" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"></label>
    <label class="auth-field"><span>Create a password <b>*</b></span><input type="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" minlength="8" maxlength="72" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"><small>Use 8–72 characters.</small></label>
    <label class="auth-field"><span>Confirm password <b>*</b></span><input type="password" name="password_confirmation" placeholder="Enter it once more" autocomplete="new-password" minlength="8" maxlength="72" required></label>
    <button class="auth-submit" type="submit">Create my account <span aria-hidden="true">↗</span></button>
</form>
<p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection
