@php $c = config('bikemate.contact'); @endphp
<footer class="text-white/75" style="background:linear-gradient(135deg,#171717 0%,#252525 100%)">
  <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4">
    <div>
      <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-extrabold text-white">
        <span class="grid h-8 w-8 place-items-center rounded-lg bg-accent text-navy-deep">@include('icons.bike', ['class' => 'h-5 w-5'])</span>BikeMate
      </a>
      <p class="mt-4 max-w-xs text-sm leading-relaxed">Buy, sell and rent motorcycles across Bangladesh, all in one place.</p>
      <div class="mt-5 flex flex-wrap gap-2">
        @foreach(config('bikemate.socials') as $s)
          <a href="{{ $s['url'] }}" class="rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:border-accent hover:text-accent">{{ $s['label'] }}</a>
        @endforeach
      </div>
    </div>

    <div>
      <h3 class="text-sm font-bold uppercase tracking-wider text-white">Explore</h3>
      <ul class="mt-4 space-y-2.5 text-sm">
        <li><a class="transition hover:text-accent" href="{{ route('buy') }}">Buy Bikes</a></li>
        <li><a class="transition hover:text-accent" href="{{ route('rent') }}">Rent Bikes</a></li>
        <li><a class="transition hover:text-accent" href="{{ route('sell') }}">Sell a Bike</a></li>
        <li><a class="transition hover:text-accent" href="{{ route('home') }}#brands">Brands</a></li>
      </ul>
    </div>

    <div>
      <h3 class="text-sm font-bold uppercase tracking-wider text-white">Support</h3>
      <ul class="mt-4 space-y-2.5 text-sm">
        <li><a class="transition hover:text-accent" href="{{ route('home') }}#how-it-works">How it works</a></li>
        <li><a class="transition hover:text-accent" href="{{ route('home') }}#faq">FAQ</a></li>
        @guest
          <li><a class="transition hover:text-accent" href="{{ route('login') }}">Log in</a></li>
          <li><a class="transition hover:text-accent" href="{{ route('register') }}">Create account</a></li>
        @else
          <li><a class="transition hover:text-accent" href="{{ route('dashboard') }}">My dashboard</a></li>
        @endguest
      </ul>
    </div>

    <div>
      <h3 class="text-sm font-bold uppercase tracking-wider text-white">Contact</h3>
      <ul class="mt-4 space-y-3 text-sm">
        <li class="flex gap-2.5">@include('icons.map-pin', ['class' => 'mt-0.5 h-4 w-4 shrink-0 text-accent']) {{ $c['address'] }}</li>
        <li class="flex gap-2.5">@include('icons.phone', ['class' => 'mt-0.5 h-4 w-4 shrink-0 text-accent']) <a href="tel:{{ preg_replace('/\s+/', '', $c['phone']) }}" class="hover:text-accent">{{ $c['phone'] }}</a></li>
        <li class="flex gap-2.5">@include('icons.mail', ['class' => 'mt-0.5 h-4 w-4 shrink-0 text-accent']) <a href="mailto:{{ $c['email'] }}" class="hover:text-accent">{{ $c['email'] }}</a></li>
        <li class="pl-[26px] text-white/50">{{ $c['hours'] }}</li>
      </ul>
    </div>
  </div>
  <div class="border-t border-white/10">
    <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs sm:flex-row sm:justify-between">
      <span>&copy; {{ date('Y') }} BikeMate. All rights reserved.</span>
      <span>Prices in Bangladeshi taka (৳)</span>
    </div>
  </div>
</footer>
