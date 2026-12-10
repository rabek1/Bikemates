@extends('layouts.app')
@section('title', 'Admin panel')
@section('content')
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Moderate listings, manage users and review reports.</p>
@include('admin._nav')

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  @foreach($stats as $label => $n)
    <div class="panel p-5"><p class="text-3xl font-extrabold">{{ $n }}</p><p class="mt-1 text-sm text-navy-soft">{{ $label }}</p></div>
  @endforeach
</div>

<section class="panel mt-8 overflow-hidden">
  <div class="flex items-center justify-between border-b border-line px-5 py-4">
    <h2 class="font-bold">Waiting for approval</h2>
    <a href="{{ route('admin.listings') }}" class="text-sm font-semibold underline">Review all</a>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Owner</th><th class="th">Type</th><th class="th">Price</th><th class="th">Actions</th></tr></thead>
    <tbody>
      @forelse($pending as $i => $l)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold"><a href="{{ route('bikes.show', $l) }}" class="hover:underline">{{ $l->bike->title }}</a></td>
          <td class="td">{{ $l->bike->owner->name }}</td>
          <td class="td">{{ $l->type === 'sale' ? 'For sale' : 'For rent' }}</td>
          <td class="td">{{ $l->price_label }}</td>
          <td class="td"><div class="flex gap-2">
            @include('partials.action', ['action' => route('admin.listings.approve', $l), 'label' => 'Approve', 'class' => 'btn-primary'])
            @include('partials.action', ['action' => route('admin.listings.reject', $l), 'label' => 'Reject', 'confirm' => 'Reject this listing?'])
          </div></td>
        </tr>
      @empty
        <tr><td colspan="5" class="td text-navy-soft">Nothing is waiting. All caught up.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>
@endsection
