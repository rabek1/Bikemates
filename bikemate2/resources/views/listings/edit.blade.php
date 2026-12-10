@extends('layouts.app')
@section('title', 'Edit listing')
@section('content')
<div class="mx-auto max-w-3xl">
  <h1 class="text-3xl font-extrabold">Edit listing</h1>
  <p class="mt-1 mb-6 text-navy-soft">{{ $listing->bike->title }} · @include('partials.status', ['status' => $listing->status])</p>
  @include('listings._form')
</div>
@endsection
