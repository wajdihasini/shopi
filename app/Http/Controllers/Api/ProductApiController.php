<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * API REST — Bonus Niveau 2
 * Endpoints publics pour les produits et catégories.
 */
class ProductApiController extends Controller
{
    /**
     * GET /api/v1/products
     * Liste paginée des produits avec filtres optionnels.
     */
    public function index(Request $request)
    {
        $products = Product::with(['category', 'user:id,name'])
            ->active()
            ->when($request->q, fn($q) => $q->search($request->q))
            ->when($request->category_id, fn($q) => $q->byCategory($request->category_id))
            ->sorted($request->get('sort', 'newest'))
            ->paginate($request->get('per_page', 12));

        return response()->json([
            'success' => true,
            'data'    => $products->items(),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'total'        => $products->total(),
                'per_page'     => $products->perPage(),
            ],
        ]);
    }

    /**
     * GET /api/v1/products/{id}
     * Détail d'un produit.
     */
    public function show(int $id)
    {
        $product = Product::with(['category', 'user:id,name', 'reviews.user:id,name'])
            ->active()
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => array_merge($product->toArray(), [
                'average_rating' => $product->average_rating,
                'reviews_count'  => $product->reviews_count,
                'image_url'      => $product->image_url,
                'formatted_price'=> $product->formatted_price,
                'in_stock'       => $product->in_stock,
            ]),
        ]);
    }

    /**
     * GET /api/v1/categories
     * Liste des catégories.
     */
    public function categories()
    {
        $categories = Category::active()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $categories,
        ]);
    }
}
