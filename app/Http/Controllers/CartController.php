<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Afficher le panier.
     */
    public function index()
    {
        $cart  = session('cart', []);
        $items = $this->getCartItems($cart);
        $total = $this->calculateTotal($items);

        return view('cart.index', compact('items', 'total'));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function add(Request $request, Product $product)
    {
        abort_if(!$product->is_active || $product->stock === 0, 422, 'Produit indisponible.');

        $request->validate([
            'quantity' => 'integer|min:1|max:99',
        ]);

        $quantity = $request->input('quantity', 1);
        $cart     = session('cart', []);

        // Vérifier la limite de stock
        $currentQty = $cart[$product->id]['quantity'] ?? 0;
        $newQty     = min($currentQty + $quantity, $product->stock);

        $cart[$product->id] = [
            'quantity'   => $newQty,
            'unit_price' => $product->price,
        ];

        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json([
                'message'    => 'Produit ajouté au panier',
                'cart_count' => count($cart),
            ]);
        }

        return back()->with('success', "« {$product->title} » ajouté au panier !");
    }

    /**
     * Mettre à jour la quantité d'un produit.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = min($request->quantity, $product->stock);
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Panier mis à jour.');
    }

    /**
     * Supprimer un produit du panier.
     */
    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produit retiré du panier.');
    }

    /**
     * Vider le panier.
     */
    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Panier vidé.');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers privés
    |--------------------------------------------------------------------------
    */

    private function getCartItems(array $cart): array
    {
        if (empty($cart)) {
            return [];
        }

        $productIds = array_keys($cart);
        $products   = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $items      = [];

        foreach ($cart as $productId => $data) {
            if ($product = $products->get($productId)) {
                $items[] = [
                    'product'    => $product,
                    'quantity'   => $data['quantity'],
                    'unit_price' => $data['unit_price'],
                    'subtotal'   => $data['quantity'] * $data['unit_price'],
                ];
            }
        }

        return $items;
    }

    private function calculateTotal(array $items): float
    {
        return array_sum(array_column($items, 'subtotal'));
    }
}
