@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
  $fmt = fn ($b) => $b->start_date->format('d M') . ' to ' . $b->end_date->format('d M Y');
  $stats = [
    ['My listings', $listings->count()],
    ['Awaiting approval', $listings->where('status', 'pending')->count()],
    ['Requests to answer', $requests->where('status', 'pending')->count()],
    ['My bookings', $bookings->count()],
  ];
@endphp
<div class="flex flex-wrap items-end justify-between gap-3">
  <div>
    <h1 class="text-3xl font-extrabold">Hello, {{ auth()->user()->name }}</h1>
    <p class="mt-1 text-sm text-navy-soft">Your listings, booking requests and enquiries in one place.</p>
  </div>
  <a href="{{ route('sell') }}" class="btn-accent px-5 py-3">Add a listing</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  @foreach($stats as [$label, $n])
    <div class="panel p-5"><p class="text-3xl font-extrabold">{{ $n }}</p><p class="mt-1 text-sm text-navy-soft">{{ $label }}</p></div>
  @endforeach
</div>

{{-- My listings --}}
<section class="panel mt-8 overflow-hidden" id="listings">
  <h2 class="border-b border-line px-5 py-4 font-bold">My listings</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Type</th><th class="th">Price</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      @forelse($listings as $i => $l)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold"><a href="{{ route('bikes.show', $l) }}" class="hover:underline">{{ $l->bike->title }}</a></td>
          <td class="td">{{ $l->type === 'sale' ? 'For sale' : 'For rent' }}</td>
          <td class="td">{{ $l->price_label }}</td>
          <td class="td">@include('partials.status', ['status' => $l->status])</td>
          <td class="td"><div class="flex flex-wrap gap-2">
            <a href="{{ route('listings.edit', $l) }}" class="btn-outline !px-3 !py-1.5 text-xs">Edit</a>
            @if($l->type === 'sale' && $l->status === 'active')
              @include('partials.action', ['action' => route('listings.sold', $l), 'label' => 'Mark sold', 'confirm' => 'Mark this bike as sold?'])
            @endif
            @include('partials.action', ['action' => route('listings.destroy', $l), 'method' => 'DELETE', 'label' => 'Delete', 'confirm' => 'Delete this listing permanently?'])
          </div></td>
        </tr>
      @empty
        <tr><td colspan="5" class="td text-navy-soft">No listings yet. <a href="{{ route('sell') }}" class="font-semibold underline">Publish your first one.</a></td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>

{{-- Booking requests for my bikes --}}
<section class="panel mt-8 overflow-hidden" id="requests">
  <h2 class="border-b border-line px-5 py-4 font-bold">Booking requests for my bikes</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Renter</th><th class="th">Dates</th><th class="th">Total</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      @forelse($requests as $i => $r)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold">{{ $r->bike->title }}</td>
          <td class="td">{{ $r->renter->name }}<span class="block text-xs text-navy-soft">{{ $r->renter->phone ?: $r->renter->email }}</span></td>
          <td class="td">{{ $fmt($r) }}<span class="block text-xs text-navy-soft">{{ $r->days }} day(s)</span></td>
          <td class="td">৳ {{ number_format($r->total_price) }}</td>
          <td class="td">@include('partials.status', ['status' => $r->status])</td>
          <td class="td"><div class="flex flex-wrap gap-2">
            @if($r->status === 'pending')
              @include('partials.action', ['action' => route('bookings.confirm', $r), 'label' => 'Confirm', 'class' => 'btn-primary'])
              @include('partials.action', ['action' => route('bookings.reject', $r), 'label' => 'Reject', 'confirm' => 'Reject this request?'])
            @elseif($r->status === 'confirmed')
              @include('partials.action', ['action' => route('bookings.cancel', $r), 'label' => 'Cancel', 'confirm' => 'Cancel this confirmed booking?'])
            @endif
          </div></td>
        </tr>
      @empty
        <tr><td colspan="6" class="td text-navy-soft">No booking requests yet.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>

{{-- My bookings (as renter) --}}
<section class="panel mt-8 overflow-hidden" id="bookings">
  <h2 class="border-b border-line px-5 py-4 font-bold">My bookings</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Owner</th><th class="th">Dates</th><th class="th">Total</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      @forelse($bookings as $i => $b)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold">{{ $b->bike->title }}</td>
          <td class="td">{{ $b->bike->owner->name }}@if($b->status === 'confirmed')<span class="block text-xs text-navy-soft">{{ $b->bike->owner->phone ?: $b->bike->owner->email }}</span>@endif</td>
          <td class="td">{{ $fmt($b) }}</td>
          <td class="td">৳ {{ number_format($b->total_price) }}</td>
          <td class="td">@include('partials.status', ['status' => $b->status])</td>
          <td class="td">
            @if(in_array($b->status, ['pending', 'confirmed']))
              @include('partials.action', ['action' => route('bookings.cancel', $b), 'label' => 'Cancel', 'confirm' => 'Cancel this booking?'])
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="td text-navy-soft">No bookings yet. <a href="{{ route('rent') }}" class="font-semibold underline">Find a bike to rent.</a></td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>

{{-- Enquiries received --}}
<section class="panel mt-8 overflow-hidden" id="enquiries">
  <h2 class="border-b border-line px-5 py-4 font-bold">Enquiries about my bikes</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">From</th><th class="th">Bike</th><th class="th">Message</th><th class="th">Sent</th></tr></thead>
    <tbody>
      @forelse($enquiries as $i => $e)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold">{{ $e->sender->name }}<span class="block text-xs font-normal text-navy-soft">{{ $e->sender->phone ?: $e->sender->email }}</span></td>
          <td class="td">{{ $e->listing->bike->title }}</td>
          <td class="td max-w-md">{{ $e->message }}</td>
          <td class="td whitespace-nowrap">{{ $e->created_at->format('d M Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="td text-navy-soft">No enquiries yet.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>
@endsection
