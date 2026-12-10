@extends('layouts.app')
@section('title', 'Sell or rent out a bike')
@section('content')
<div class="mx-auto max-w-3xl">
  <h1 class="text-3xl font-extrabold">Publish a listing</h1>
  <p class="mt-1 mb-6 text-navy-soft">Sell your motorcycle or rent it out by the day.</p>
  @include('listings._form', ['listing' => null])
</div>
@endsection
