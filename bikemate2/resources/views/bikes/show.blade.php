@extends('layouts.app')
@section('title', $listing->bike->title)
@section('content')
@php
  $b = $listing->bike;
  $imgs = $b->images;
  $isOwner = auth()->check() && $b->owner_id === auth()->id();
  $fmt = fn ($d) => $d->format('d M Y');
@endphp
<a href="{{ route($listing->type === 'sale' ? 'buy' : 'rent') }}" class="text-sm font-semibold underline">Back to listings</a>

@if($listing->status !== 'active')
  <div class="mt-4 rounded-md border border-accent bg-accent/10 px-4 py-3 text-sm font-semibold">
    This listing is <strong>{{ $listing->status }}</strong>, so only you and administrators can see this page.
  </div>
@endif

<div class="mt-4 grid gap-8 lg:grid-cols-3">
  <div class="lg:col-span-2">
    @if($imgs->isNotEmpty())
      <img src="{{ asset('storage/'.$imgs->first()->image_path) }}" alt="{{ $b->title }}" class="h-80 w-full rounded-lg object-cover">
      @if($imgs->count() > 1)
        <div class="mt-3 grid grid-cols-4 gap-3 sm:grid-cols-5">
          @foreach($imgs->skip(1) as $img)
            <a href="{{ asset('storage/'.$img->image_path) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/'.$img->image_path) }}" alt="" class="h-20 w-full rounded-md object-cover"></a>
          @endforeach
        </div>
      @endif
    @else
      <div class="flex h-80 items-center justify-center rounded-lg bg-navy text-7xl font-bold text-white/90" aria-hidden="true">{{ strtoupper(substr($b->brand,0,1).substr($b->model,0,1)) }}</div>
    @endif

    <h1 class="mt-6 text-3xl font-bold">{{ $b->title }}</h1>
    <p class="mt-1 text-navy-soft">{{ $b->location }}</p>
    @if($listing->description)<p class="mt-4 max-w-prose leading-relaxed">{{ $listing->description }}</p>@endif

    <table class="panel mt-6 w-full overflow-hidden">
      <thead><tr><th class="th w-1/3">Specification</th><th class="th">Detail</th></tr></thead>
      <tbody>
        @foreach([['Brand',$b->brand],['Model',$b->model],['Year',$b->year],['Mileage',number_format($b->mileage).' km'],['Engine',$b->engine_cc ? $b->engine_cc.' cc' : 'N/A'],['Condition',ucfirst($b->condition)]] as $i => [$k,$val])
          <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}"><td class="td font-semibold">{{ $k }}</td><td class="td">{{ $val }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <aside class="space-y-6">
    <div class="panel p-6">
      <p class="text-2xl font-bold">{{ $listing->price_label }}</p>

      @if($isManager)
        <a href="{{ route('listings.edit', $listing) }}" class="btn-outline mt-4 w-full">Edit this listing</a>
      @endif

      {{-- Rental booking (Task 5) --}}
      @if($listing->type === 'rent' && $listing->status === 'active')
        @auth
          @if($isOwner)
            <p class="mt-5 rounded-md bg-mist px-3 py-2.5 text-sm">This is your bike. Booking requests appear on your dashboard.</p>
          @else
            <form method="POST" action="{{ route('bookings.store', $listing) }}" data-estimate data-rate="{{ (float) $listing->price }}" class="mt-5 space-y-3">
              @csrf
              <div><label for="start_date" class="label">Pickup date</label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}" required class="field">
                @error('start_date')<p class="mt-1 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror</div>
              <div><label for="end_date" class="label">Return date</label>
                <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}" required class="field">
                @error('end_date')<p class="mt-1 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror</div>
              <p id="estimate_out" class="rounded-md bg-mist px-3 py-2.5 text-sm font-semibold">Select dates to see the estimate</p>
              <button class="btn-primary w-full">Request booking</button>
              <p class="text-xs text-navy-soft">The owner must confirm your request. No payment is taken online.</p>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn-primary mt-5 w-full">Log in to request a booking</a>
        @endauth

        @if($booked->isNotEmpty())
          <div class="mt-5 border-t border-line pt-4 text-sm">
            <p class="font-bold">Already booked</p>
            <ul class="mt-2 space-y-1 text-navy-soft">
              @foreach($booked as $bk)<li>{{ $bk->start_date->format('d M') }} to {{ $fmt($bk->end_date) }}</li>@endforeach
            </ul>
          </div>
        @endif
      @endif

      {{-- Seller contact + enquiry (FR-13) --}}
      <div class="mt-6 border-t border-line pt-5 text-sm">
        <p class="font-bold">{{ $listing->type === 'sale' ? 'Seller' : 'Rental provider' }}</p>
        <p class="mt-1">{{ $b->owner->name }}</p>
        @auth
          <p class="mt-1">{{ $b->owner->phone ?: 'No phone provided' }}</p>
        @else
          <p class="mt-1 text-navy-soft"><a href="{{ route('login') }}" class="font-semibold underline">Log in</a> to see contact details.</p>
        @endauth
      </div>

      @if($listing->type === 'sale' && $listing->status === 'active' && auth()->check() && ! $isOwner)
        <form method="POST" action="{{ route('enquiries.store', $listing) }}" class="mt-5 space-y-3 border-t border-line pt-5">
          @csrf
          <label for="message" class="label">Send an enquiry</label>
          <textarea id="message" name="message" rows="3" required minlength="10" maxlength="1000" class="field" placeholder="Hi, is this bike still available?">{{ old('message') }}</textarea>
          @error('message')<p class="text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
          <button class="btn-accent w-full">Send enquiry</button>
        </form>
      @endif
    </div>

    {{-- Report (FR-14) --}}
    @if(auth()->check() && ! $isOwner && $listing->status === 'active')
      <details class="panel p-4 text-sm">
        <summary class="cursor-pointer font-semibold">Report this listing</summary>
        <form method="POST" action="{{ route('reports.store', $listing) }}" class="mt-3 space-y-3">
          @csrf
          <textarea name="reason" rows="3" required minlength="10" maxlength="500" class="field" placeholder="What looks wrong or suspicious?">{{ old('reason') }}</textarea>
          @error('reason')<p class="text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
          <button class="btn-outline w-full">Submit report</button>
        </form>
      </details>
    @endif
  </aside>
</div>
@endsection
