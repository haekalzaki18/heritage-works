<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $user = auth()->user();

        if (! $product->hasBeenPurchasedBy($user->id)) {
            return back()->with('error', 'Anda hanya bisa memberi review untuk produk yang sudah pernah Anda beli.');
        }

        if (Review::where('user_id', $user->id)->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Anda sudah pernah memberi review untuk produk ini.');
        }

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'rating'     => $validated['rating'],
            'comment'    => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih atas review Anda!');
    }
}