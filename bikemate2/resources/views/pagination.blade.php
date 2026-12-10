@if ($paginator->hasPages())
<nav class="mt-8 flex flex-wrap items-center justify-center gap-1.5 text-sm" aria-label="Pagination">
  @foreach ($elements as $element)
    @if (is_string($element)) <span class="px-2">{{ $element }}</span> @endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        <a href="{{ $url }}" class="rounded border px-3.5 py-2 {{ $page == $paginator->currentPage() ? 'border-navy bg-navy text-white font-semibold' : 'border-line bg-white hover:bg-mist' }}">{{ $page }}</a>
      @endforeach
    @endif
  @endforeach
</nav>
@endif
