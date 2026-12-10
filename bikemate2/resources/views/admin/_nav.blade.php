@php
  $tabs = [
    ['admin', 'Overview', null],
    ['admin.listings', 'Listings', \App\Models\Listing::where('status', 'pending')->count()],
    ['admin.users', 'Users', null],
    ['admin.reports', 'Reports', \App\Models\Report::where('status', 'open')->count()],
  ];
@endphp
<div class="mb-6 flex flex-wrap gap-2 border-b border-line pb-4">
  @foreach($tabs as [$route, $label, $count])
    <a href="{{ route($route) }}" class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-semibold {{ request()->routeIs($route) ? 'bg-navy-deep text-white' : 'bg-white text-navy hover:bg-mist border border-line' }}">
      {{ $label }}
      @if($count)<span class="rounded-full bg-accent px-2 py-0.5 text-xs font-bold text-navy-deep">{{ $count }}</span>@endif
    </a>
  @endforeach
</div>
