@extends('layouts.app')
@section('title', $listing->bike->title)
@section('content')
@php $b = $listing->bike; $img = $b->images->first(); @endphp
<a href="{{ route($listing->type === 'sale' ? 'buy' : 'rent') }}" class="text-sm font-semibold underline">Back to listings</a>
<div class="mt-4 grid gap-8 lg:grid-cols-3">
  <div class="lg:col-span-2">
    @if($img)<img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $b->title }}" class="h-80 w-full rounded-lg object-cover">
    @else<div class="flex h-80 items-center justify-center rounded-lg bg-navy text-7xl font-bold text-white/90" aria-hidden="true">{{ strtoupper(substr($b->brand,0,1).substr($b->model,0,1)) }}</div>@endif
    <h1 class="mt-6 text-3xl font-bold">{{ $b->title }}</h1>
    <p class="mt-1 text-navy-soft">{{ $b->location }}</p>
    <p class="mt-4 max-w-prose leading-relaxed">{{ $listing->description }}</p>

    <table class="panel mt-6 w-full overflow-hidden">
      <thead><tr><th class="th w-1/3">Specification</th><th class="th">Detail</th></tr></thead>
      <tbody>
        @foreach([['Brand',$b->brand],['Model',$b->model],['Year',$b->year],['Mileage',number_format($b->mileage).' km'],['Engine',$b->engine_cc ? $b->engine_cc.' cc' : 'N/A'],['Condition',ucfirst($b->condition)]] as $i => [$k,$v])
          <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}"><td class="td font-semibold">{{ $k }}</td><td class="td">{{ $v }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <aside class="panel h-fit p-6">
    <p class="text-2xl font-bold">{{ $listing->price_label }}</p>
    @if($listing->type === 'rent')
      <div data-estimate data-rate="{{ (float) $listing->price }}" class="mt-5 space-y-3">
        <div><label for="start_date" class="label">Pickup date</label><input id="start_date" type="date" class="field"></div>
        <div><label for="end_date" class="label">Return date</label><input id="end_date" type="date" class="field"></div>
        <p id="estimate_out" class="rounded-md bg-mist px-3 py-2.5 text-sm font-semibold">Select dates to see the estimate</p>
        <button disabled class="btn-primary w-full cursor-not-allowed opacity-50">Request booking</button>
        <p class="text-xs text-navy-soft">Booking requests go live in Task 5. Owner confirmation is required.</p>
      </div>
    @endif
    <div class="mt-6 border-t border-line pt-5 text-sm">
      <p class="font-bold">{{ $listing->type === 'sale' ? 'Seller' : 'Rental provider' }}</p>
      <p class="mt-1">{{ $b->owner->name }}</p>
      @auth
        <p class="mt-1">{{ $b->owner->phone ?: 'No phone provided' }}</p>
      @else
        <p class="mt-1 text-navy-soft"><a href="{{ route('login') }}" class="font-semibold underline">Log in</a> to see contact details.</p>
      @endauth
    </div>
  </aside>
</div>
@endsection
