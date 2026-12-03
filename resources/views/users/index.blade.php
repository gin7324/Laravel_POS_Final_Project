@extends('layouts.app')
@section('title', 'User accounts')
@section('heading', 'User accounts')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">PEOPLE / TEAM ACCESS</p><h2>User accounts</h2><p class="muted">Manage the people who can access your workspace.</p></div><a class="button primary" href="{{ route('users.create') }}">＋ Add user</a></div>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">TEAM DIRECTORY</span><h3>{{ $users->total() }} users</h3></div></div>
        @if($users->isEmpty())<div class="empty-state"><span class="empty-icon">♙</span><strong>No user accounts yet</strong><p>Add an account to give someone secure access.</p><a href="{{ route('users.create') }}" class="button primary">Add user</a></div>
        @else<div class="table-wrap"><table><thead><tr><th>USER</th><th>USERNAME</th><th>JOINED</th><th></th></tr></thead><tbody>
            @foreach($users as $user)<tr><td><div class="entity-cell">@if($user->avatar)<img class="avatar" src="{{ Storage::url($user->avatar) }}" alt="">@else<span class="avatar avatar-fallback">{{ strtoupper(substr($user->full_name, 0, 1)) }}</span>@endif<strong>{{ $user->full_name }} @if($user->is(auth()->user()))<span class="you-badge">YOU</span>@endif</strong></div></td><td>{{ '@'.$user->username }}</td><td>{{ $user->created_at->format('M j, Y') }}</td><td><div class="row-actions"><a class="action-link" href="{{ route('users.show', $user) }}">View</a><a class="action-link" href="{{ route('users.edit', $user) }}">Edit</a><form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user account?')">@csrf @method('DELETE')<button class="action-link danger-link" type="submit">Delete</button></form></div></td></tr>@endforeach
        </tbody></table></div><div class="pagination">{{ $users->links() }}</div>@endif
    </section>
@endsection
