<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Coșul tău este gol!');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string|max:255',
            'city'           => 'required|string|max:100',
            'county'         => 'required|string|max:100',
            'postal_code'    => 'nullable|string|max:20',
            'payment_method' => 'required|in:cash,card',
        ]);

        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Coșul tău este gol!');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Combinăm toate datele de livrare într-un singur câmp shipping_address
        $shippingAddress = $request->first_name . ' ' . $request->last_name . "\n"
            . $request->address . "\n"
            . $request->city . ', ' . $request->county . ' ' . $request->postal_code . "\n"
            . 'Tel: ' . $request->phone . "\n"
            . 'Email: ' . $request->email . "\n"
            . 'Plată: ' . ($request->payment_method === 'cash' ? 'Ramburs' : 'Card') . "\n"
            . ($request->notes ? 'Observații: ' . $request->notes : '');

        DB::transaction(function () use ($request, $cartItems, $total, $shippingAddress) {
            // Creăm comanda
            $order = Order::create([
                'user_id'          => Auth::id(),
                'total_price'      => $total,
                'status'           => 'pending',
                'shipping_address' => $shippingAddress,
            ]);

            // Salvăm produsele din comandă
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);

                // Scădem stocul
                $item->product->decrement('stock', $item->quantity);
            }

            // Golim coșul
            Cart::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('checkout.success')->with('success', 'Comanda a fost plasată cu succes!');
    }

    public function success()
    {
        return view('checkout.success');
    }
}