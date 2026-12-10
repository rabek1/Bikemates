{{-- Small POST button. Params: action (url), label, method (default PATCH), class, confirm (text without apostrophes). --}}
<form method="POST" action="{{ $action }}" class="inline" @if(!empty($confirm)) onsubmit="return confirm('{{ $confirm }}')" @endif>
  @csrf
  @method($method ?? 'PATCH')
  <button class="{{ $class ?? 'btn-outline' }} !px-3 !py-1.5 text-xs">{{ $label }}</button>
</form>
