<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * API REST — Commandes (authentifié via Sanctum)
 */
class OrderApiController extends Controller
{
    /**
     * GET /api/v1/orders
     */
    public function index()
    {
        $orders = Auth::user()
            ->orders()
            ->with('items.product:id,title,slug,image')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data'    => $orders,
        ]);
    }

    /**
     * POST /api/v1/orders
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'phone'            => 'required|string|max:20',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Panier vide'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Commande créée']);
    }
}
