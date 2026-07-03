<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::where('id', $request->variant_id)
            ->where('product_id', $product->id)
            ->firstOrFail();

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity > $variant->stock) {
            return back()->with('error', "Stok {$product->name} ukuran {$variant->size} hanya tersisa {$variant->stock}.");
        }

        $cart = Session::get('cart', []);
        $key = $variant->id;

        if (isset($cart[$key])) {
            $newQty = $cart[$key]['quantity'] + $quantity;

            if ($newQty > $variant->stock) {
                return back()->with('error', "Stok {$product->name} ukuran {$variant->size} tidak mencukupi.");
            }

            $cart[$key]['quantity'] = $newQty;
        } else {
            $cart[$key] = [
                'variant_id' => $variant->id,
                'product_id' => $product->id,
                'name'       => $product->name,
                'slug'       => $product->slug,
                'price'      => $product->price,
                'image'      => $product->image,
                'size'       => $variant->size,
                'quantity'   => $quantity,
            ];
        }

        Session::put('cart', $cart);

        return back()->with('success', "{$product->name} ({$variant->size}) ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $variantId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);

        if (isset($cart[$variantId])) {
            $variant = ProductVariant::find($variantId);
            $quantity = (int) $request->input('quantity');

            if ($variant && $quantity > $variant->stock) {
                return back()->with('error', "Stok hanya tersisa {$variant->stock}.");
            }

            $cart[$variantId]['quantity'] = $quantity;
            Session::put('cart', $cart);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $variantId)
    {
        $cart = Session::get('cart', []);
        unset($cart[$variantId]);
        Session::put('cart', $cart);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}