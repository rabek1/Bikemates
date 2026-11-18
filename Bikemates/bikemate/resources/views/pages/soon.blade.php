@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="panel mx-auto max-w-lg p-10 text-center">
  <h1 class="text-2xl font-bold">{{ $title }}</h1>
  <p class="mt-2 text-sm text-navy-soft"> cooming soon {{ $task }} of the project plan.</p>
  <a href="{{ route('home') }}" class="btn-primary mt-6">Back to home</a>
</div>
@endsection
