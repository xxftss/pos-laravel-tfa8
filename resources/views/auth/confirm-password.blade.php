@extends('layouts.app')
@section('title', 'Confirm password')
@section('content')
<div class="auth-wrap"><p class="eyebrow">POS FOUNDATIONS</p><h1>Confirm password<span class="dot">.</span></h1><p class="muted">Confirm your password before continuing.</p><section class="panel auth-panel">@if(session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
<form method="POST" action="{{ route('password.confirm', [], false) }}" novalidate>@csrf<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>@error('password')<p class="field-error" role="alert">{{ $message }}</p>@enderror</div><button class="button button-primary full" type="submit">Confirm</button></form></section></div>
@endsection
