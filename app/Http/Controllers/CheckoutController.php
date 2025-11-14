<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())
            ->with(['product', 'variation'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->total;
        });
        $tax = $subtotal * 0.10; // 10% tax
        $shipping = 10.00; // Fixed shipping
        $total = $subtotal + $tax + $shipping;

        $addresses = Address::where('user_id', Auth::id())->get();
        $defaultShipping = $addresses->where('type', 'shipping')->where('is_default', true)->first();
        $defaultBilling = $addresses->where('type', 'billing')->where('is_default', true)->first();

        return view('checkout.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'total', 'addresses', 'defaultShipping', 'defaultBilling'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|array',
            'shipping_address.first_name' => 'required|string',
            'shipping_address.last_name' => 'required|string',
            'shipping_address.phone' => 'required|string',
            'shipping_address.address_line_1' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.state' => 'required|string',
            'shipping_address.postal_code' => 'required|string',
            'shipping_address.country' => 'required|string',
            'billing_address' => 'required|array',
            'billing_address.first_name' => 'required|string',
            'billing_address.last_name' => 'required|string',
            'billing_address.phone' => 'required|string',
            'billing_address.address_line_1' => 'required|string',
            'billing_address.city' => 'required|string',
            'billing_address.state' => 'required|string',
            'billing_address.postal_code' => 'required|string',
            'billing_address.country' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $cartItems = CartItem::where('user_id', Auth::id())
            ->with(['product', 'variation'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Validate stock availability
        foreach ($cartItems as $item) {
            if ($item->variation) {
                if ($item->variation->stock_quantity < $item->quantity) {
                    return back()->with('error', "Insufficient stock for {$item->product->name}.");
                }
            } else {
                if ($item->product->stock_quantity < $item->quantity) {
                    return back()->with('error', "Insufficient stock for {$item->product->name}.");
                }
            }
        }

        DB::beginTransaction();
        try {
            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->total;
            });
            $tax = $subtotal * 0.10;
            $shipping = 10.00;
            $total = $subtotal + $tax + $shipping;

            // Create or get addresses
            $shippingAddress = Address::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'type' => 'shipping',
                    'is_default' => true,
                ],
                array_merge($request->shipping_address, [
                    'user_id' => Auth::id(),
                    'type' => 'shipping',
                ])
            );

            $billingAddress = Address::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'type' => 'billing',
                    'is_default' => true,
                ],
                array_merge($request->billing_address, [
                    'user_id' => Auth::id(),
                    'type' => 'billing',
                ])
            );

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => $shippingAddress->full_address,
                'billing_address' => $billingAddress->full_address,
            ]);

            // Create order items and update stock
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variation_id' => $item->product_variation_id,
                    'product_name' => $item->product->name,
                    'variation_name' => $item->variation ? $item->variation->name : null,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                ]);

                // Update stock
                if ($item->variation) {
                    $item->variation->decrement('stock_quantity', $item->quantity);
                } else {
                    $item->product->decrement('stock_quantity', $item->quantity);
                }
            }

            // Clear cart
            CartItem::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }
}
