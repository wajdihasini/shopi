<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users'            => User::count(),
            'products'         => Product::count(),
            'orders'           => Order::count(),
            'revenue'          => Order::where('status', Order::STATUS_VALIDATED)->sum('total'),
            'pending_products' => Product::where('is_active', false)->count(),
            'pending_reviews'  => Review::where('is_approved', false)->count(),
        ];
        $recentOrders  = Order::with('user')->latest()->take(8)->get();
        $topProducts   = Product::withCount('orderItems')->orderByDesc('order_items_count')->take(5)->get();
        $recentReviews = Review::with(['user','product'])->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats','recentOrders','topProducts','recentReviews'));
    }

    // ── Products ──
    public function products(Request $request)
    {
        $products = Product::with(['user','category'])
            ->when($request->q,      fn($q) => $q->search($request->q))
            ->when($request->status === 'pending', fn($q) => $q->where('is_active', false))
            ->when($request->status === 'active',  fn($q) => $q->where('is_active', true))
            ->latest()->simplePaginate(20);
        $pendingCount = Product::where('is_active', false)->count();
        return view('admin.products', compact('products','pendingCount'));
    }

    public function approveProduct(Product $product)
    {
        $product->update(['is_active' => true]);
        return back()->with('success', '✅ Produit approuvé et publié !');
    }

    public function toggleProduct(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Statut mis à jour.');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produit supprimé.');
    }

    // ── Reviews ──
    public function reviews(Request $request)
    {
        // Admin sees ALL reviews regardless of approval status
        $reviews = Review::with(['user','product'])
            ->when($request->q, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','LIKE',"%{$request->q}%")))
            ->latest()->simplePaginate(20);
        $stats = [
            'total'   => Review::count(),
            'approved' => Review::whereNotNull('admin_reply')->count(),
            'pending'  => Review::whereNull('admin_reply')->count(),
        ];
        return view('admin.reviews', compact('reviews','stats'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['is_approved' => true]);
        return back()->with('success', 'Avis approuvé.');
    }

    public function rejectReview(Review $review)
    {
        $review->update(['is_approved' => false]);
        return back()->with('success', 'Avis masqué.');
    }

    public function replyReview(Request $request, Review $review)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $review->update(['admin_reply' => $request->reply]);
        return back()->with('success', 'Réponse envoyée !');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Avis supprimé.');
    }

    // ── Orders ──
    public function orders(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->simplePaginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,validated,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Statut de la commande mis à jour.');
    }

    // ── Users ──
    public function users(Request $request)
    {
        $users = User::withCount(['products','orders'])
            ->when($request->q, fn($q) => $q->where('name','LIKE',"%{$request->q}%")->orWhere('email','LIKE',"%{$request->q}%"))
            ->latest()->simplePaginate(20);
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:user,admin']);
        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Rôle mis à jour.');
    }
}
