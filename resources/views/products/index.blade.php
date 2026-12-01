@extends('layouts.app')
@section('title', 'Products')
@section('heading', 'Products')
@section('content')
    <div class="page-intro"><div><p class="eyebrow">CATALOGUE / INVENTORY</p><h2>Your products</h2><p class="muted">Manage items, prices and available stock.</p></div><a class="button primary" href="{{ route('products.create') }}">＋ Add product</a></div>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">PRODUCT CATALOGUE</span><h3>{{ $products->total() }} products</h3></div></div>
        @if ($products->isEmpty())<div class="empty-state"><span class="empty-icon">▤</span><strong>No products yet</strong><p>Add your first product to start managing inventory.</p><a href="{{ route('products.create') }}" class="button primary">Add product</a></div>
        @else
        <div class="table-wrap"><table><thead><tr><th>PRODUCT</th><th>PRICE</th><th>STOCK</th><th>ADDED</th><th></th></tr></thead><tbody>
            @foreach ($products as $product)
                <tr>
                    <td><div class="entity-cell">@if($product->image)<img class="product-thumb" src="{{ Storage::url($product->image) }}" alt="">@else<span class="product-thumb thumb-empty">▤</span>@endif<span><strong>{{ $product->name }}</strong><small class="cell-sub">SKU · AW-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}</small></span></div></td>
                    <td class="amount">${{ number_format((float) $product->price, 2) }}</td><td><span class="stock-pill {{ $product->stock_quantity <= 5 ? 'low' : '' }}">{{ $product->stock_quantity }} in stock</span></td><td>{{ $product->created_at->format('M j, Y') }}</td>
                    <td><div class="row-actions"><a class="action-link" href="{{ route('products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="action-link danger-link" type="submit">Delete</button></form></div></td>
                </tr>
            @endforeach
        </tbody></table></div><div class="pagination">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
