@php $b = $listing->bike; $img = $b->images->first(); @endphp
<a href="{{ route('bikes.show', $listing) }}" class="panel group block overflow-hidden transition-shadow hover:shadow-md">
  @if($img)
    <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $b->title }}" class="h-44 w-full object-cover">
  @else
    <div class="flex h-44 items-center justify-center bg-navy text-5xl font-bold text-white/90" aria-hidden="true">{{ strtoupper(substr($b->brand, 0, 1).substr($b->model, 0, 1)) }}</div>
  @endif
  <div class="p-4">
    <h3 class="font-bold group-hover:underline">{{ $b->brand }} {{ $b->model }}</h3>
    <p class="mt-1 text-sm text-navy-soft">{{ $b->year }} · {{ number_format($b->mileage) }} km · {{ ucfirst($b->condition) }}</p>
    <div class="mt-3 flex items-center justify-between border-t border-line pt-3">
      <span class="font-bold">{{ $listing->price_label }}</span>
      <span class="text-sm text-navy-soft">{{ $b->location }}</span>
    </div>
  </div>
</a>
