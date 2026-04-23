<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // All products by this vendor
        $products = Product::where('user_id', $user->id)
            ->withCount(['orderItems as total_sold' => function($q) {
                $q->whereHas('order', fn($o) => $o->where('status', 'validated'));
            }])
            ->withSum(['orderItems as total_revenue' => function($q) {
                $q->whereHas('order', fn($o) => $o->where('status', 'validated'));
            }], DB::raw('quantity * unit_price'))
            ->withAvg(['reviews as avg_rating' => fn($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as reviews_count' => fn($q) => $q->where('is_approved', true)])
            ->orderByDesc('created_at')
            ->get();

        // Global stats
        $totalRevenue = $products->sum('total_revenue') ?? 0;
        $totalSold    = $products->sum('total_sold') ?? 0;
        $totalProducts = $products->count();
        $activeProducts = $products->where('is_active', true)->count();
        $pendingProducts = $products->where('is_active', false)->count();
        $lowStock = $products->where('stock', '<=', 5)->where('stock', '>', 0)->count();
        $outOfStock = $products->where('stock', 0)->count();

        // Recent sales (order items for this vendor's products)
        $recentSales = OrderItem::with(['order.user', 'product'])
            ->whereHas('product', fn($q) => $q->where('user_id', $user->id))
            ->whereHas('order', fn($q) => $q->where('status', 'validated'))
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Monthly revenue (last 6 months)
        $monthlyRevenue = OrderItem::select(
                DB::raw('YEAR(orders.created_at) as year'),
                DB::raw('MONTH(orders.created_at) as month'),
                DB::raw('SUM(order_items.quantity * order_items.unit_price) as revenue'),
                DB::raw('SUM(order_items.quantity) as units')
            )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.user_id', $user->id)
            ->where('orders.status', 'validated')
            ->where('orders.created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get();

        // Top selling products
        $topProducts = $products->sortByDesc('total_sold')->take(5);

        return view('vendor.dashboard', compact(
            'products', 'totalRevenue', 'totalSold', 'totalProducts',
            'activeProducts', 'pendingProducts', 'lowStock', 'outOfStock',
            'recentSales', 'monthlyRevenue', 'topProducts'
        ));
    }
}
