<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Cache::remember('categories_with_count', 600, function () {
            return Category::active()->withCount('products')->get();
        });

        $featuredProducts = Cache::remember('featured_products', 120, function () {
            return Product::with(['category:id,name,slug', 'user:id,name,avatar'])
                ->withAvg(['reviews' => fn($q) => $q->where('is_approved', true)], 'rating')
                ->withCount(['reviews' => fn($q) => $q->where('is_approved', true)])
                ->active()->latest()->take(8)->get();
        });

        return view('home', compact('featuredProducts', 'categories'));
    }

    public function catalogue(Request $request)
    {
        $query = Product::with(['category:id,name,slug'])
            ->withAvg(['reviews' => fn($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews' => fn($q) => $q->where('is_approved', true)])
            ->active();

        if ($request->filled('q'))         $query->search($request->q);
        if ($request->filled('category'))  $query->byCategory($request->category);
        $query->sorted($request->get('sort', 'newest'));
        if ($request->filled('price_min')) $query->where('price', '>=', $request->price_min);
        if ($request->filled('price_max')) $query->where('price', '<=', $request->price_max);

        $products = $query->simplePaginate(12)->withQueryString();

        $categories = Cache::remember('categories_with_count', 600, function () {
            return Category::active()->withCount('products')->get();
        });

        return view('products.catalogue', compact('products', 'categories'));
    }

    public function search(Request $request)
    {
        $results = Product::active()
            ->search($request->get('q', ''))
            ->with('category:id,name')
            ->take(6)
            ->get(['id','title','slug','price','image','category_id']);

        return response()->json($results->map(fn($p) => [
            'id'       => $p->id,
            'title'    => $p->title,
            'price'    => $p->formatted_price,
            'image'    => $p->image_url,
            'url'      => route('products.show', $p->slug),
            'category' => $p->category?->name,
        ]));
    }

    public function show(Product $product)
    {
        if (!$product->is_active && !optional(Auth::user())->isAdmin() && Auth::id() !== $product->user_id) {
            abort(404);
        }

        $product->load([
            'category:id,name,slug',
            'user:id,name,avatar',
            'reviews' => fn($q) => $q->where('is_approved', true)->with('user:id,name,avatar')->latest()->take(10),
        ]);

        $related = Cache::remember('related_'.$product->category_id.'_'.$product->id, 300, function () use ($product) {
            return Product::active()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->with('category:id,name')
                ->withAvg(['reviews' => fn($q) => $q->where('is_approved', true)], 'rating')
                ->withCount(['reviews' => fn($q) => $q->where('is_approved', true)])
                ->take(4)->get();
        });

        $userReview   = Auth::check() ? $product->reviews()->where('user_id', Auth::id())->first() : null;
        $isWishlisted = Auth::check() ? Auth::user()->wishlist()->where('product_id', $product->id)->exists() : false;

        return view('products.show', compact('product', 'related', 'userReview', 'isWishlisted'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get(['id','name']);
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'price'       => 'required|numeric|min:0.01|max:999999',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Auth::user()->products()->create([...$validated, 'image' => $imagePath, 'is_active' => false]);
        Cache::forget('featured_products');

        return redirect()->route('catalogue')
            ->with('success', '🎉 Produit soumis ! Il sera visible après validation.');
    }

    public function edit(Product $product)
    {
        // Only owner or admin can edit
        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403);
        }
        $categories = Category::active()->orderBy('name')->get(['id','name']);
        return view('products.create', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // Only owner or admin can update
        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'price'       => 'required|numeric|min:0.01|max:999999',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if (!Auth::user()->isAdmin()) $validated['is_active'] = false;
        $product->update($validated);
        Cache::forget('featured_products');
        Cache::forget('related_'.$product->category_id.'_'.$product->id);

        return redirect()->route('products.show', $product->slug)
            ->with('success', 'Produit mis à jour !');
    }

    public function destroy(Product $product)
    {
        // Only owner or admin can delete
        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403);
        }

        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        Cache::forget('featured_products');

        return redirect()->route('catalogue')->with('success', 'Produit supprimé.');
    }

    public function toggleWishlist(Product $product)
    {
        Auth::user()->wishlist()->toggle($product->id);
        $isWishlisted = Auth::user()->wishlist()->where('product_id', $product->id)->exists();
        if (request()->expectsJson()) return response()->json(['wishlisted' => $isWishlisted]);
        return back()->with('success', $isWishlisted ? 'Ajouté à la wishlist' : 'Retiré de la wishlist');
    }

    public function wishlist()
    {
        $products = Auth::user()->wishlist()
            ->with(['category:id,name'])
            ->withAvg(['reviews' => fn($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews' => fn($q) => $q->where('is_approved', true)])
            ->simplePaginate(12);
        return view('products.wishlist', compact('products'));
    }
}