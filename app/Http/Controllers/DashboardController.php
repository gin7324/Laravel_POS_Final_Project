<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'productCount' => Product::count(),
            'customerCount' => Customer::count(),
            'todaySales' => Sale::whereDate('created_at', today())->sum('total_price'),
            'recentSales' => Sale::with(['product', 'customer', 'staff'])->latest()->take(6)->get(),
            'lowStock' => Product::where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->take(5)->get(),
        ]);
    }
}
