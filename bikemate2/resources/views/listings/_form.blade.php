{{-- Shared by create and edit. $listing is null when creating. --}}
@php
  $editing = $listing !== null;
  $bike = $listing?->bike;
  $v = fn ($key, $fallback = '') => old($key, $bike?->{$key} ?? $fallback);
  $type = $editing ? $listing->type : old('type', $type ?? 'sale');
  $max = config('bikemate.max_images', 5);
  $err = fn ($key) => $errors->first($key);
@endphp
<form method="POST" action="{{ $editing ? route('listings.update', $listing) : route('listings.store') }}" enctype="multipart/form-data" class="space-y-8">
  @csrf
  @if($editing) @method('PUT') @endif

  <section class="panel p-6">
    <h2 class="text-lg font-bold">Listing type</h2>
    @if($editing)
      <p class="mt-2 text-sm">This is a <strong>{{ $listing->type === 'sale' ? 'bike for sale' : 'bike for rent' }}</strong> listing. The type cannot be changed after publishing.</p>
    @else
      <select name="type" data-type-select class="field mt-3 max-w-xs">
        <option value="sale" @selected($type === 'sale')>Sell my bike</option>
        <option value="rent" @selected($type === 'rent')>Rent out my bike</option>
      </select>
      @if($err('type'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('type') }}</p>@endif
    @endif
  </section>

  <section class="panel p-6">
    <h2 class="text-lg font-bold">Bike details</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
      <div><label for="brand" class="label">Brand</label>
        <input id="brand" name="brand" list="brand-list" value="{{ $v('brand') }}" required class="field" placeholder="Yamaha">
        <datalist id="brand-list">@foreach(config('bikemate.brands', []) as $b)<option value="{{ $b }}">@endforeach</datalist>
        @if($err('brand'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('brand') }}</p>@endif</div>
      <div><label for="model" class="label">Model</label>
        <input id="model" name="model" value="{{ $v('model') }}" required class="field" placeholder="R15 V3">
        @if($err('model'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('model') }}</p>@endif</div>
      <div><label for="year" class="label">Year</label>
        <input id="year" name="year" type="number" value="{{ $v('year') }}" required class="field" placeholder="2021">
        @if($err('year'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('year') }}</p>@endif</div>
      <div><label for="mileage" class="label">Mileage (km)</label>
        <input id="mileage" name="mileage" type="number" min="0" value="{{ $v('mileage') }}" required class="field">
        @if($err('mileage'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('mileage') }}</p>@endif</div>
      <div><label for="engine_cc" class="label">Engine (cc, optional)</label>
        <input id="engine_cc" name="engine_cc" type="number" min="50" value="{{ $v('engine_cc') }}" class="field">
        @if($err('engine_cc'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('engine_cc') }}</p>@endif</div>
      <div><label for="condition" class="label">Condition</label>
        <select id="condition" name="condition" class="field">
          @foreach(['new' => 'New', 'excellent' => 'Excellent', 'good' => 'Good', 'fair' => 'Fair'] as $k => $l)
            <option value="{{ $k }}" @selected($v('condition', 'good') === $k)>{{ $l }}</option>
          @endforeach
        </select>
        @if($err('condition'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('condition') }}</p>@endif</div>
      <div><label for="location" class="label">Location</label>
        <input id="location" name="location" value="{{ $v('location') }}" required class="field" placeholder="Sylhet">
        @if($err('location'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('location') }}</p>@endif</div>
      <div><label for="price" class="label"><span data-price-label>{{ $type === 'rent' ? 'Daily rental rate (৳ per day)' : 'Asking price (৳)' }}</span></label>
        <input id="price" name="price" type="number" min="1" step="1" value="{{ old('price', $listing ? (int) $listing->price : '') }}" required class="field">
        @if($err('price'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('price') }}</p>@endif</div>
    </div>
    <div class="mt-4"><label for="description" class="label">Description (optional)</label>
      <textarea id="description" name="description" rows="4" maxlength="2000" class="field" placeholder="Service history, extras, rental conditions...">{{ old('description', $listing?->description) }}</textarea>
      @if($err('description'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('description') }}</p>@endif</div>
  </section>

  <section class="panel p-6">
    <h2 class="text-lg font-bold">Photos</h2>
    <p class="mt-1 text-sm text-navy-soft">Up to {{ $max }} photos, JPG, PNG or WebP, 2 MB each. The first photo is the cover.</p>
    @if($editing && $bike->images->isNotEmpty())
      <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-5">
        @foreach($bike->images as $img)
          <label class="block text-xs">
            <img src="{{ asset('storage/'.$img->image_path) }}" alt="" class="h-24 w-full rounded-md object-cover">
            <span class="mt-1 flex items-center gap-1.5"><input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> Remove</span>
          </label>
        @endforeach
      </div>
    @endif
    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="field mt-4">
    @if($err('images') || $err('images.0'))<p class="mt-1 text-sm font-semibold text-red-700">{{ $err('images') ?: $err('images.0') }}</p>@endif
  </section>

  <div class="flex flex-wrap gap-3">
    <button class="btn-primary px-6 py-3">{{ $editing ? 'Save changes' : 'Publish listing' }}</button>
    <a href="{{ route('dashboard') }}" class="btn-outline px-6 py-3">Cancel</a>
  </div>
  @if(! $editing && config('bikemate.moderation', true))
    <p class="text-sm text-navy-soft">New listings are reviewed by an administrator before they appear publicly.</p>
  @endif
</form>
