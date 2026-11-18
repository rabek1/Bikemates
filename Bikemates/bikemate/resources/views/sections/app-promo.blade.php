@php $img = config('bikemate.images.app'); $appUrl = $img && file_exists(public_path($img)) ? asset($img) : null; @endphp
<section class="bg-mist py-16">
  <div class="container-x grid items-center gap-10 lg:grid-cols-2">
    <div>
      <span class="inline-block rounded-2xl bg-accent px-6 py-3 text-lg font-bold text-navy-deep">Coming soon</span>
      <h2 class="mt-8 text-3xl font-extrabold leading-tight sm:text-5xl">A smarter way to rent bikes is coming soon</h2>
      <p class="mt-6 text-navy-soft">Install app</p>
      <div class="mt-3 flex flex-wrap gap-3">
        @foreach([['GET IT ON', 'Google Play'], ['Download on the', 'App Store']] as [$small, $big])
          <span aria-disabled="true" class="inline-flex min-w-44 cursor-not-allowed flex-col rounded-xl bg-black px-5 py-3 text-white">
            <span class="text-[11px] uppercase tracking-wider text-white/70">{{ $small }}</span>
            <span class="text-xl font-bold leading-tight">{{ $big }}</span>
          </span>
        @endforeach
      </div>
    </div>
    @if($appUrl)
      <img src="{{ $appUrl }}" alt="{{ config('bikemate.name') }} app coming soon" class="w-full rounded-2xl object-cover">
    @else
      <div class="rounded-2xl bg-accent p-8 sm:p-10">
        <div class="max-w-xs rounded-xl bg-navy-deep p-6 text-white">
          <p class="text-xs font-bold uppercase tracking-widest text-accent">{{ config('bikemate.name') }} app</p>
          <p class="mt-2 text-2xl font-extrabold leading-tight">Book your ride anytime, anywhere</p>
          <p class="mt-3 text-sm text-white/70">Easy booking · Secure · 24/7 support</p>
        </div>
      </div>
    @endif
  </div>
</section>
