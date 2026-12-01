@extends('layouts.app')
@section('title', 'Record sale')
@section('heading', 'Record sale')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CHECKOUT / NEW TRANSACTION</p><h2>Record a sale</h2><p class="muted">Complete a transaction and inventory updates automatically.</p></div><a href="{{ route('sales.history') }}" class="button secondary">View sales history →</a></div>
    <div class="sale-layout">
        <section class="panel form-panel sale-form-panel">
            <div class="panel-heading"><div><span class="eyebrow">SALE DETAILS</span><h3>Transaction information</h3></div><span class="step-badge">01</span></div>
            @if($products->isEmpty())<div class="empty-state compact"><span class="empty-icon">▤</span><strong>No products available</strong><p>Add products or replenish stock before recording a sale.</p><a href="{{ route('products.create') }}" class="text-link">Go to products →</a></div>
            @else
            <form method="POST" action="{{ route('sales.store') }}" class="stack-form">@csrf
                <label>Product<select name="product_id" required><option value="">Choose a product</option>@foreach($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock_quantity }}" @selected(old('product_id') == $product->id)>{{ $product->name }} · {{ $product->stock_quantity }} available · ${{ number_format((float) $product->price, 2) }}</option>@endforeach</select></label>
                <label>Customer <span class="field-hint">Optional — leave blank for a walk-in</span><select name="customer_id"><option value="">Walk-in customer</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->full_name }}</option>@endforeach</select></label>
                <label>Quantity<input id="sale-quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" step="1" required></label>
                <div class="form-actions"><button type="submit" class="button primary">Complete sale <span>→</span></button></div>
            </form>
            @endif
        </section>
        <aside class="panel receipt-panel">
            <span class="eyebrow">ORDER SUMMARY</span><h3>Sale summary</h3>
            <div class="receipt-line"><span>Product</span><strong id="summary-product">Not selected</strong></div>
            <div class="receipt-line"><span>Available stock</span><strong id="summary-stock">—</strong></div>
            <div class="receipt-line"><span>Quantity</span><strong id="summary-quantity">1</strong></div>
            <div class="receipt-total"><span>Total</span><strong id="summary-total">$0.00</strong></div>
            <p class="receipt-note">Inventory will be adjusted when this transaction is saved.</p>
        </aside>
    </div>
    @if(!$products->isEmpty())
    <script>
        const productSelect = document.querySelector('[name="product_id"]');
        const quantityInput = document.getElementById('sale-quantity');
        const updateSummary = () => {
            const option = productSelect.options[productSelect.selectedIndex];
            const qty = Math.max(1, Number(quantityInput.value) || 1);
            const price = Number(option.dataset.price || 0);
            document.getElementById('summary-product').textContent = option.value ? option.text.split(' · ')[0] : 'Not selected';
            document.getElementById('summary-stock').textContent = option.dataset.stock ? `${option.dataset.stock} units` : '—';
            document.getElementById('summary-quantity').textContent = qty;
            document.getElementById('summary-total').textContent = `$${(price * qty).toFixed(2)}`;
            quantityInput.max = option.dataset.stock || '';
        };
        productSelect.addEventListener('change', updateSummary);
        quantityInput.addEventListener('input', updateSummary);
        updateSummary();
    </script>
    @endif
@endsection
