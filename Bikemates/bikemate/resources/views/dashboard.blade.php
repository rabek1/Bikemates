@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-bold">Hello, {{ auth()->user()->name }}</h1>
<p class="mt-1 text-sm text-navy-soft">Your listings and rental bookings in one place.</p>

@foreach([['My listings', $listings, ['Bike','Type','Price','Status']], ['My bookings', $bookings, ['Bike','Dates','Total','Status']]] as [$title, $rows, $cols])
  <section class="panel mt-8 overflow-hidden">
    <h2 class="border-b border-line px-5 py-4 font-bold">{{ $title }}</h2>
    <table class="w-full">
      <thead><tr>@foreach($cols as $c)<th class="th">{{ $c }}</th>@endforeach</tr></thead>
      <tbody>
        @forelse($rows as $i => $r)
          <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
            @if($title === 'My listings')
              <td class="td font-semibold">{{ $r->bike->title }}</td><td class="td">{{ ucfirst($r->type) }}</td><td class="td">{{ $r->price_label }}</td><td class="td">{{ ucfirst($r->status) }}</td>
            @else
              <td class="td font-semibold">{{ $r->bike->title }}</td><td class="td">{{ $r->start_date->format('d M') }} to {{ $r->end_date->format('d M Y') }}</td><td class="td">৳ {{ number_format($r->total_price) }}</td><td class="td">{{ ucfirst($r->status) }}</td>
            @endif
          </tr>
        @empty
          <tr><td colspan="4" class="td text-navy-soft">Nothing here yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </section>
@endforeach
@endsection
