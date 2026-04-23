<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $existing = Review::where('product_id', $product->id)
                          ->where('user_id', Auth::id())
                          ->first();

        if ($existing) {
            $existing->update([
                'rating'      => $validated['rating'],
                'comment'     => $validated['comment'] ?? '',
                'is_approved' => true, // auto-approved
            ]);
            $message = '⭐ Votre avis a été mis à jour !';
        } else {
            Review::create([
                'product_id'  => $product->id,
                'user_id'     => Auth::id(),
                'rating'      => $validated['rating'],
                'comment'     => $validated['comment'] ?? '',
                'is_approved' => true, // auto-approved — no moderation
            ]);
            $message = '⭐ Merci pour votre avis !';
        }

        return back()->with('success', $message);
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();
        return back()->with('success', 'Avis supprimé.');
    }
}
