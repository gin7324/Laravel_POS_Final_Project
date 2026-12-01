<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function create(): View
    {
        return view('sales.create', [
            'products' => Product::where('stock_quantity', '>', 0)->orderBy('name')->get(),
            'customers' => Customer::orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        DB::transaction(function () use ($data): void {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
            $quantity = (int) $data['quantity'];

            if ($quantity > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock_quantity} unit(s) of {$product->name} are currently available.",
                ]);
            }

            $totalPrice = round((float) $product->price * $quantity, 2);
            if ($totalPrice > 99999999.99) {
                throw ValidationException::withMessages([
                    'quantity' => 'The total sale amount exceeds the supported maximum.',
                ]);
            }

            $product->decrement('stock_quantity', $quantity);
            Sale::create([
                'product_id' => $product->id,
                'customer_id' => $data['customer_id'] ?? null,
                'sold_by' => auth()->id(),
                'quantity' => $quantity,
                'total_price' => $totalPrice,
            ]);
        });

        return redirect()->route('sales.history')->with('success', 'Sale recorded and inventory updated.');
    }

    public function history(): View
    {
        return view('sales.history', [
            'sales' => Sale::with(['product', 'customer', 'staff'])->latest()->paginate(15),
        ]);
    }
}
