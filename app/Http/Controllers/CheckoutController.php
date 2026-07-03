<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $validated = $request->validate([
            'customer_name'     => 'required|string|max:255',
            'customer_email'    => 'required|email|max:255',
            'customer_phone'    => 'required|string|max:20',
            'shipping_address'  => 'required|string',
        ]);

        foreach ($cart as $item) {
            $variant = ProductVariant::find($item['variant_id']);

            if (! $variant || $item['quantity'] > $variant->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok {$item['name']} ukuran {$item['size']} tidak mencukupi.");
            }
        }

        $order = DB::transaction(function () use ($validated, $cart) {
            $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

            $order = Order::create([
                ...$validated,
                'user_id'      => auth()->id(),
                'total_amount' => $total,
                'status'       => 'pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_variant_id' => $item['variant_id'],
                    'quantity'           => $item['quantity'],
                    'price'              => $item['price'],
                ]);

                ProductVariant::where('id', $item['variant_id'])
                    ->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        Session::forget('cart');

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Order berhasil dibuat!');
    }

    public function success($orderId)
    {
        $order = Order::with('items.productVariant.product')->findOrFail($orderId);

        return view('checkout-success', compact('order'));
    }
}