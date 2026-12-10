@php
  $badge = [
    'pending' => 'bg-accent/20 text-navy-deep', 'open' => 'bg-accent/20 text-navy-deep',
    'active' => 'bg-emerald-100 text-emerald-800', 'confirmed' => 'bg-emerald-100 text-emerald-800', 'resolved' => 'bg-emerald-100 text-emerald-800',
    'rejected' => 'bg-red-100 text-red-800', 'cancelled' => 'bg-red-100 text-red-800', 'suspended' => 'bg-red-100 text-red-800',
    'sold' => 'bg-mist text-navy-soft', 'dismissed' => 'bg-mist text-navy-soft',
  ];
@endphp
<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge[$status] ?? 'bg-mist text-navy-soft' }}">{{ ucfirst($status) }}</span>
