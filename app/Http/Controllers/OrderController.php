<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Historique des commandes.
     */
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with('items.product')
            ->latest()
            ->simplePaginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Page de checkout.
     */
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $items = $this->resolveCartItems($cart);
        $total = collect($items)->sum('subtotal');

        return view('orders.checkout', compact('items', 'total'));
    }

    /**
     * Passer la commande.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'phone'            => 'required|string|max:20',
            'notes'            => 'nullable|string|max:1000',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $items = $this->resolveCartItems($cart);

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Produits indisponibles.');
        }

        // Transaction DB pour garantir l'intégrité
        DB::transaction(function () use ($items, $validated) {
            $total = collect($items)->sum('subtotal');

            $order = Auth::user()->orders()->create([
                'total'            => $total,
                'status'           => Order::STATUS_PENDING,
                'shipping_address' => $validated['shipping_address'],
                'phone'            => $validated['phone'],
                'notes'            => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                // Décrémenter le stock
                $item['product']->decrement('stock', $item['quantity']);
            }
        });

        // Vider le panier après commande
        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Commande passée avec succès ! Vous recevrez une confirmation par email.');
    }

    /**
     * Détail d'une commande.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    /**
     * Annuler une commande.
     */
    public function cancel(Order $order)
    {
        $this->authorize('update', $order);

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Cette commande ne peut pas être annulée.');
        }

        DB::transaction(function () use ($order) {
            // Remettre le stock
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $order->update(['status' => Order::STATUS_CANCELLED]);
        });

        return back()->with('success', 'Commande annulée.');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    private function resolveCartItems(array $cart): array
    {
        $productIds = array_keys($cart);
        $products   = Product::whereIn('id', $productIds)->active()->get()->keyBy('id');
        $items      = [];

        foreach ($cart as $productId => $data) {
            if ($product = $products->get($productId)) {
                $qty = min($data['quantity'], $product->stock);
                if ($qty > 0) {
                    $items[] = [
                        'product'    => $product,
                        'quantity'   => $qty,
                        'unit_price' => $product->price,
                        'subtotal'   => $qty * $product->price,
                    ];
                }
            }
        }

        return $items;
    }
}
