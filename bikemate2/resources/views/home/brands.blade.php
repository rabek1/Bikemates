{{-- Premium brands marquee. Edit the list in config/bikemate.php. --}}
<section id="brands" class="bg-paper py-16">
  <div class="mx-auto max-w-7xl px-4">
    <h2 class="text-4xl font-extrabold text-navy-deep">Premium Brands</h2>
    <p class="mt-6 text-lg text-navy-soft">Unveil the Finest Selection of High-End Vehicles</p>

    @php $brands = config('bikemate.brands'); @endphp
    <div class="brand-marquee mt-8 overflow-hidden">
      <div class="brand-marquee-track flex w-max">
        @foreach([false, true] as $duplicate)
          <div class="flex gap-4 pr-4" @if($duplicate) aria-hidden="true" @endif>
            @foreach($brands as $brand)
              @php
                $slug = \Illuminate\Support\Str::slug($brand);
                $logo = collect(['svg', 'png', 'webp'])->first(fn ($e) => file_exists(public_path("images/brands/{$slug}.{$e}")));
              @endphp
              <a href="{{ route('buy', ['brand' => $brand]) }}" class="grid h-44 w-56 shrink-0 place-items-center rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg" @if($duplicate) tabindex="-1" @endif>
                @if($logo)
                  <img src="{{ asset("images/brands/{$slug}.{$logo}") }}" alt="{{ $brand }}" class="max-h-20 w-auto object-contain">
                @else
                  <span class="text-center text-xl font-extrabold uppercase tracking-wide text-navy-deep">{{ $brand }}</span>
                @endif
              </a>
            @endforeach
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
