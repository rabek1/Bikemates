@extends('layouts.app')
@section('title', $type === 'sale' ? 'Buy Bikes' : 'Rent Bikes')
@section('content')
@php $route = $type === 'sale' ? 'buy' : 'rent'; @endphp
<h1 class="text-2xl font-bold">{{ $type === 'sale' ? 'Bikes for sale' : 'Bikes for rent' }}</h1>

<form method="GET" action="{{ route($route) }}" class="panel mt-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6">
  <div><label for="brand" class="label">Brand</label>
    <select id="brand" name="brand" class="field"><option value="">All</option>@foreach($brands as $b)<option @selected(request('brand')===$b)>{{ $b }}</option>@endforeach</select></div>
  <div><label for="model" class="label">Model</label><input id="model" name="model" value="{{ request('model') }}" class="field"></div>
  <div><label for="location" class="label">Location</label>
    <select id="location" name="location" class="field"><option value="">All</option>@foreach($locations as $l)<option @selected(request('location')===$l)>{{ $l }}</option>@endforeach</select></div>
  <div><label for="min_price" class="label">Min ৳</label><input id="min_price" name="min_price" type="number" min="0" value="{{ request('min_price') }}" class="field"></div>
  <div><label for="max_price" class="label">Max ৳</label><input id="max_price" name="max_price" type="number" min="0" value="{{ request('max_price') }}" class="field"></div>
  @if($type === 'rent')
    <div><label for="start_date" class="label">Pickup date</label><input id="start_date" type="date" name="start_date" value="{{ request('start_date') }}" class="field"></div>
    <div><label for="end_date" class="label">Return date</label><input id="end_date" type="date" name="end_date" value="{{ request('end_date') }}" class="field"></div>
  @endif
  <div><label for="sort" class="label">Sort</label>
    <select id="sort" name="sort" class="field">
      <option value="">Newest</option>
      <option value="price_asc" @selected(request('sort')==='price_asc')>Price: low to high</option>
      <option value="price_desc" @selected(request('sort')==='price_desc')>Price: high to low</option>
    </select></div>
  <div class="flex gap-2 sm:col-span-2 lg:col-span-6">
    <button class="btn-primary">Apply filters</button>
    <a href="{{ route($route) }}" class="btn-outline">Reset</a>
  </div>
</form>

<p class="mt-6 text-sm text-navy-soft">{{ $listings->total() }} {{ \Illuminate\Support\Str::plural('result', $listings->total()) }}</p>
<div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
  @forelse($listings as $listing) @include('bikes._card') @empty
    <p class="panel col-span-full p-8 text-center text-sm">No bikes match your filters. Try widening your search.</p>
  @endforelse
</div>
{{ $listings->links() }}
@endsection
