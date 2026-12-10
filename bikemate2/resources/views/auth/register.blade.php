@extends('layouts.app')
@section('title', 'Sign up')
@section('content')
<div class="panel mx-auto max-w-md p-8">
  <h1 class="text-2xl font-bold">Create your account</h1>
  <p class="mt-1 text-sm text-navy-soft">Buy, sell and rent with one account.</p>
  <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">@csrf
    @foreach([['name','Full name','text'],['email','Email','email'],['phone','Mobile number (optional)','tel'],['password','Password (min 8 characters)','password'],['password_confirmation','Confirm password','password']] as [$n,$l,$t])
      <div><label for="{{ $n }}" class="label">{{ $l }}</label>
        <input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" @if($t!=='password') value="{{ old($n) }}" @endif @if($n!=='phone') required @endif class="field">
        @error($n)<p class="mt-1 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror</div>
    @endforeach
    <button class="btn-primary w-full">Sign up</button>
  </form>
  <p class="mt-6 text-center text-sm">Already registered? <a href="{{ route('login') }}" class="font-semibold underline">Log in</a></p>
</div>
@endsection
