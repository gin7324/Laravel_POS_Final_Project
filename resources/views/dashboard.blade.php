@extends('layouts.app')
@section('title', 'Overview')
@section('heading', 'Overview')
@section('content')
    <div class="welcome-row">
        <div><p class="eyebrow">YOUR STORE AT A GLANCE</p><h2>Good to see you, {{ Str::before(auth()->user()->full_name, ' ') }}.</h2><p class="muted">Here’s what’s happening across your store today.</p></div>
        <a href="{{ route('sales.create') }}" class="button primary">＋ Record a sale</a>
    </div>
    <div class="metric-grid">
        <article class="metric-card"><span class="metric-icon">▤</span><span class="metric-label">ACTIVE PRODUCTS</span><strong>{{ number_format($productCount) }}</strong><small>Items in your catalogue</small></article>
        <article class="metric-card"><span class="metric-icon">◎</span><span class="metric-label">CUSTOMERS</span><strong>{{ number_format($customerCount) }}</strong><small>Customer profiles</small></article>
        <article class="metric-card"><span class="metric-icon">↗</span><span class="metric-label">TODAY’S SALES</span><strong>${{ number_format((float) $todaySales, 2) }}</strong><small>Revenue recorded today</small></article>
    </div>
    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-heading"><div><span class="eyebrow">LATEST ACTIVITY</span><h3>Recent sales</h3></div><a class="text-link" href="{{ route('sales.history') }}">View all →</a></div>
            @if ($recentSales->isEmpty())
                <div class="empty-state"><span class="empty-icon">↗</span><strong>No sales recorded yet</strong><p>New transactions will appear here.</p><a class="text-link" href="{{ route('sales.create') }}">Record your first sale →</a></div>
            @else
                <div class="table-wrap"><table><thead><tr><th>PRODUCT</th><th>CUSTOMER</th><th>STAFF</th><th>TOTAL</th></tr></thead><tbody>
                    @foreach ($recentSales as $sale)<tr><td><strong>{{ $sale->product->name }}</strong><small class="cell-sub">{{ $sale->quantity }} item(s)</small></td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->staff->full_name }}</td><td class="amount">${{ number_format((float) $sale->total_price, 2) }}</td></tr>@endforeach
                </tbody></table></div>
            @endif
        </section>
        <section class="panel stock-panel">
            <div class="panel-heading"><div><span class="eyebrow">INVENTORY HEALTH</span><h3>Running low</h3></div><a class="text-link" href="{{ route('products.index') }}">Inventory →</a></div>
            @forelse ($lowStock as $product)
                <div class="stock-row"><span class="product-symbol">▤</span><span class="stock-name"><strong>{{ $product->name }}</strong><small>Stock remaining</small></span><span class="stock-count {{ $product->stock_quantity === 0 ? 'out' : '' }}">{{ $product->stock_quantity }}</span></div>
            @empty
                <div class="empty-state compact"><span class="empty-icon">✓</span><strong>Stock looks healthy</strong><p>No products at or below 5 units.</p></div>
            @endforelse
        </section>
    </div>
@endsection
