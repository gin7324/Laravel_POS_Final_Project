@extends('layouts.app')
@section('title', 'Staff accounts')
@section('heading', 'Staff accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">PEOPLE / TEAM ACCESS</p><h2>Staff accounts</h2><p class="muted">Manage the people who can access your workspace.</p></div><a class="button primary" href="{{ route('staff.create') }}">＋ Add staff</a></div>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">TEAM DIRECTORY</span><h3>{{ $staff->total() }} staff members</h3></div></div>
        @if($staff->isEmpty())<div class="empty-state"><span class="empty-icon">♙</span><strong>No staff accounts yet</strong><p>Add a staff account to give someone secure access.</p><a href="{{ route('staff.create') }}" class="button primary">Add staff</a></div>
        @else<div class="table-wrap"><table><thead><tr><th>STAFF MEMBER</th><th>USERNAME</th><th>JOINED</th><th></th></tr></thead><tbody>
            @foreach($staff as $member)<tr><td><div class="entity-cell">@if($member->avatar)<img class="avatar" src="{{ Storage::url($member->avatar) }}" alt="">@else<span class="avatar avatar-fallback">{{ strtoupper(substr($member->full_name, 0, 1)) }}</span>@endif<strong>{{ $member->full_name }} @if($member->is(auth()->user()))<span class="you-badge">YOU</span>@endif</strong></div></td><td>{{ '@'.$member->username }}</td><td>{{ $member->created_at->format('M j, Y') }}</td><td><div class="row-actions"><a class="action-link" href="{{ route('staff.edit', $member) }}">Edit</a><form method="POST" action="{{ route('staff.destroy', $member) }}" onsubmit="return confirm('Delete this staff account?')">@csrf @method('DELETE')<button class="action-link danger-link" type="submit">Delete</button></form></div></td></tr>@endforeach
        </tbody></table></div><div class="pagination">{{ $staff->links() }}</div>@endif
    </section>
@endsection
