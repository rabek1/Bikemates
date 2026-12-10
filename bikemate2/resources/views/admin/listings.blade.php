@extends('layouts.app')
@section('title', 'Moderate listings')
@section('content')
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Approve, reject or remove listings.</p>
@include('admin._nav')

<form method="GET" class="mb-4 flex flex-wrap items-center gap-3">
  <label for="status" class="text-sm font-semibold">Show</label>
  <select id="status" name="status" onchange="this.form.submit()" class="field max-w-[12rem]">
    @foreach(['pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected', 'sold' => 'Sold', 'all' => 'All'] as $k => $l)
      <option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>
    @endforeach
  </select>
  <noscript><button class="btn-primary">Filter</button></noscript>
</form>

<section class="panel overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Owner</th><th class="th">Type</th><th class="th">Price</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      @forelse($listings as $i => $l)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold"><a href="{{ route('bikes.show', $l) }}" class="hover:underline">{{ $l->bike->title }}</a><span class="block text-xs font-normal text-navy-soft">{{ $l->bike->location }}</span></td>
          <td class="td">{{ $l->bike->owner->name }}</td>
          <td class="td">{{ $l->type === 'sale' ? 'For sale' : 'For rent' }}</td>
          <td class="td">{{ $l->price_label }}</td>
          <td class="td">@include('partials.status', ['status' => $l->status])</td>
          <td class="td"><div class="flex flex-wrap gap-2">
            @if($l->status !== 'active')
              @include('partials.action', ['action' => route('admin.listings.approve', $l), 'label' => 'Approve', 'class' => 'btn-primary'])
            @endif
            @if($l->status !== 'rejected')
              @include('partials.action', ['action' => route('admin.listings.reject', $l), 'label' => 'Reject', 'confirm' => 'Reject this listing?'])
            @endif
            @include('partials.action', ['action' => route('admin.listings.destroy', $l), 'method' => 'DELETE', 'label' => 'Delete', 'confirm' => 'Delete this listing permanently?'])
          </div></td>
        </tr>
      @empty
        <tr><td colspan="6" class="td text-navy-soft">No listings with this status.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>
{{ $listings->links() }}
@endsection
