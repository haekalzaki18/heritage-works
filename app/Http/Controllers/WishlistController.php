<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    // Toggle: kalau belum ada di wishlist, tambahkan; kalau sudah ada, hapus
    public function toggle(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $userId = auth()->id();

        $existing = Wishlist::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Dihapus dari wishlist.';
        } else {
            Wishlist::create([
                'user_id'    => $userId,
                'product_id' => $product->id,
            ]);
            $message = 'Ditambahkan ke wishlist.';
        }

        return back()->with('success', $message);
    }

    public function index()
    {
        $products = Product::with('category')
            ->whereHas('wishlists', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('wishlist', compact('products'));
    }
}