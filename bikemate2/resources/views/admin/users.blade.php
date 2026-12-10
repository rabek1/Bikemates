@extends('layouts.app')
@section('title', 'Manage users')
@section('content')
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Suspend or reactivate accounts. Suspended users are signed out immediately.</p>
@include('admin._nav')

<form method="GET" class="mb-4 flex max-w-md gap-2">
  <input name="q" value="{{ request('q') }}" placeholder="Search name or email" class="field" aria-label="Search users">
  <button class="btn-primary">Search</button>
</form>

<section class="panel overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Name</th><th class="th">Contact</th><th class="th">Role</th><th class="th">Bikes</th><th class="th">Status</th><th class="th">Action</th></tr></thead>
    <tbody>
      @forelse($users as $i => $u)
        <tr class="{{ $i % 2 ? 'bg-mist' : 'bg-white' }}">
          <td class="td font-semibold">{{ $u->name }}</td>
          <td class="td">{{ $u->email }}<span class="block text-xs text-navy-soft">{{ $u->phone }}</span></td>
          <td class="td">{{ ucfirst($u->role) }}</td>
          <td class="td">{{ $u->bikes_count }}</td>
          <td class="td">@include('partials.status', ['status' => $u->status])</td>
          <td class="td">
            @if(! $u->is(auth()->user()))
              @include('partials.action', [
                'action' => route('admin.users.toggle', $u),
                'label' => $u->isActive() ? 'Suspend' : 'Reactivate',
                'confirm' => $u->isActive() ? 'Suspend this account?' : 'Reactivate this account?',
              ])
            @else
              <span class="text-xs text-navy-soft">You</span>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="td text-navy-soft">No users found.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</section>
{{ $users->links() }}
@endsection
