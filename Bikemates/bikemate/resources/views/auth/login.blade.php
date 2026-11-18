@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="panel mx-auto max-w-md p-8">
  <h1 class="text-2xl font-bold">Log in</h1>
  <p class="mt-1 text-sm text-navy-soft">Welcome back to BikeMate.</p>
  <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">@csrf
    <div><label for="email" class="label">Email</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="field">
      @error('email')<p class="mt-1 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror</div>
    <div><label for="password" class="label">Password</label>
      <input id="password" name="password" type="password" required class="field"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded border-line"> Keep me logged in</label>
    <button class="btn-primary w-full">Log in</button>
  </form>
  <p class="mt-6 text-center text-sm">New here? <a href="{{ route('register') }}" class="font-semibold underline">Create an account</a></p>
</div>
@endsection
