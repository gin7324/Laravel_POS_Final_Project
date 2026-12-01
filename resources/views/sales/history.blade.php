@extends('layouts.app')
@section('title', 'Sales history')
@section('heading', 'Sales history')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">TRANSACTIONS / ACTIVITY LOG</p><h2>Sales history</h2><p class="muted">A complete record of transactions processed by your team.</p></div><a href="{{ route('sales.create') }}" class="button primary">＋ Record a sale</a></div>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">ALL TRANSACTIONS</span><h3>{{ $sales->total() }} transactions</h3></div></div>
        @if($sales->isEmpty())<div class="empty-state"><span class="empty-icon">↗</span><strong>No transactions yet</strong><p>Completed sales will be listed here.</p><a href="{{ route('sales.create') }}" class="button primary">Record a sale</a></div>
        @else<div class="table-wrap"><table><thead><tr><th>PRODUCT</th><th>CUSTOMER</th><th>STAFF MEMBER</th><th>QTY</th><th>TOTAL</th><th>DATE</th></tr></thead><tbody>
            @foreach($sales as $sale)<tr><td><strong>{{ $sale->product->name }}</strong></td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->staff->full_name }}</td><td>{{ $sale->quantity }}</td><td class="amount">${{ number_format((float) $sale->total_price, 2) }}</td><td>{{ $sale->created_at->format('M j, Y · g:i A') }}</td></tr>@endforeach
        </tbody></table></div><div class="pagination">{{ $sales->links() }}</div>@endif
    </section>
@endsection
