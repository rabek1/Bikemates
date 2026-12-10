@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Listings reported by users as suspicious or misleading.</p>
@include('admin._nav')

<form method="GET" class="mb-4 flex flex-wrap items-center gap-3">
  <label for="status" class="text-sm font-semibold">Show</label>
  <select id="status" name="status" onchange="this.form.submit()" class="field max-w-[12rem]">
    @foreach(['open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed', 'all' => 'All'] as $k => $l)
      <option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>
    @endforeach
  </select>
  <noscript><button class="btn-primary">Filter</button></noscript>
</form>

<section class="panel overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Listing</th><th class="th">Reported by</th><th class="th">Reason</th><th class="th">Date</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      @forelse($reports as $i => $r)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold"><a href="{{ route('bikes.show', $r->listing) }}" class="hover:underline">{{ $r->listing->bike->title }}</a></td>
          <td class="td">{{ $r->reporter->name }}</td>
          <td class="td max-w-md">{{ $r->reason }}</td>
          <td class="td whitespace-nowrap">{{ $r->created_at->format('d M Y') }}</td>
          <td class="td">@include('partials.status', ['status' => $r->status])</td>
          <td class="td">
            @if($r->status === 'open')
              <div class="flex flex-wrap gap-2">
                @include('partials.action', ['action' => route('admin.reports.resolve', $r), 'label' => 'Take down listing', 'class' => 'btn-primary', 'confirm' => 'Reject the listing and close all its reports?'])
                @include('partials.action', ['action' => route('admin.reports.dismiss', $r), 'label' => 'Dismiss'])
              </div>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="td text-navy-soft">No reports with this status.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>
{{ $reports->links() }}
@endsection
