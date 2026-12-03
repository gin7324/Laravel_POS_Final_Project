@extends('layouts.app')
@section('title', 'Customers')
@section('heading', 'Customers')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">PEOPLE / CUSTOMER DIRECTORY</p><h2>Customers</h2><p class="muted">Keep customer details organized in one place.</p></div><a class="button primary" href="{{ route('customers.create') }}">＋ Add customer</a></div>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">CUSTOMER DIRECTORY</span><h3>{{ $customers->total() }} customers</h3></div></div>
        @if($customers->isEmpty())<div class="empty-state"><span class="empty-icon">◎</span><strong>No customers yet</strong><p>Add a customer or keep a sale as walk-in.</p><a href="{{ route('customers.create') }}" class="button primary">Add customer</a></div>
        @else<div class="table-wrap"><table><thead><tr><th>CUSTOMER</th><th>EMAIL</th><th>PHONE</th><th>ADDED</th><th></th></tr></thead><tbody>
            @foreach($customers as $customer)<tr><td><div class="entity-cell"><span class="avatar avatar-fallback">{{ strtoupper(substr($customer->full_name, 0, 1)) }}</span><strong>{{ $customer->full_name }}</strong></div></td><td>{{ $customer->email }}</td><td>{{ $customer->phone ?: '—' }}</td><td>{{ $customer->created_at->format('M j, Y') }}</td><td><div class="row-actions"><a class="action-link" href="{{ route('customers.show', $customer) }}">View</a><a class="action-link" href="{{ route('customers.edit', $customer) }}">Edit</a><form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer? Their sale records will remain.')">@csrf @method('DELETE')<button class="action-link danger-link" type="submit">Delete</button></form></div></td></tr>@endforeach
        </tbody></table></div><div class="pagination">{{ $customers->links() }}</div>@endif
    </section>
@endsection
