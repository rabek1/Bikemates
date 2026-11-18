@extends('layouts.app')
@section('title', 'My profile')
@section('content')
<div class="panel mx-auto max-w-xl p-8">
  <h1 class="text-2xl font-bold">My profile</h1>
  <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">@csrf @method('PUT')
    @foreach([['name','Full name','text'],['email','Email','email'],['phone','Mobile number','tel'],['password','New password (leave blank to keep)','password'],['password_confirmation','Confirm new password','password']] as [$n,$l,$t])
      <div><label for="{{ $n }}" class="label">{{ $l }}</label>
        <input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" @if($t!=='password') value="{{ old($n, auth()->user()->$n) }}" @endif class="field">
        @error($n)<p class="mt-1 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror</div>
    @endforeach
    <button class="btn-primary">Save changes</button>
  </form>
</div>
@endsection
