{{-- "Mobile app coming soon" banner. --}}
<section class="bg-white py-16">
  <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 lg:grid-cols-2">
    <div>
      <span class="inline-block rounded-2xl bg-accent px-6 py-3.5 font-bold text-navy-deep">Coming Soon</span>
      <h2 class="mt-8 text-4xl font-extrabold leading-tight text-navy-deep sm:text-5xl">A Smarter Way to Rent Bikes is Coming Soon</h2>
      <p class="mt-6 text-lg text-navy-soft">Install App</p>
      <div class="mt-3 flex flex-wrap gap-3">
        @foreach([['GET IT ON', 'Google Play'], ['Download on the', 'App Store']] as [$small, $store])
          <span class="inline-flex min-w-[11rem] cursor-not-allowed flex-col rounded-xl bg-black px-5 py-3 text-white opacity-90" title="Coming soon">
            <span class="text-[11px] uppercase tracking-wide text-white/80">{{ $small }}</span>
            <span class="text-xl font-bold leading-tight">{{ $store }}</span>
          </span>
        @endforeach
      </div>
    </div>
    <div class="h-72 overflow-hidden rounded-3xl bg-accent lg:h-80">
      <img src="{{ asset('images/cafe-racer.png') }}" alt="Cafe racer motorcycle" class="h-full w-full object-cover">
    </div>
  </div>
</section>
