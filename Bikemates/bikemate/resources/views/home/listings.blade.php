{{-- Latest listings for sale and for rent. --}}
<section class="bg-white py-16">
  <div class="mx-auto max-w-7xl space-y-14 px-4">
    @foreach([['Bikes for sale', 'Inspected, ready-to-ride motorcycles from trusted sellers.', $forSale, 'buy'], ['Bikes for rent', 'Rent by the day. Pick your dates and send a request.', $forRent, 'rent']] as [$heading, $sub, $items, $route])
      <div>
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
          <div><h2 class="text-3xl font-extrabold text-navy-deep">{{ $heading }}</h2><p class="mt-1 text-navy-soft">{{ $sub }}</p></div>
          <a href="{{ route($route) }}" class="inline-flex items-center gap-2 font-bold text-navy-deep hover:underline">See all @include('icons.arrow-right', ['class' => 'h-4 w-4'])</a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          @forelse($items as $listing) @include('bikes._card') @empty
            <p class="text-sm text-navy-soft">No listings yet.</p>
          @endforelse
        </div>
      </div>
    @endforeach
  </div>
</section>
