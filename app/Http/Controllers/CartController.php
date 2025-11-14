<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())
            ->with(['product', 'variation'])
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->total;
        });

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variation_id' => 'nullable|exists:product_variations,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check if product is active
        if (!$product->is_active) {
            return back()->with('error', 'Product is not available.');
        }

        // Determine price
        $price = $product->price;
        if ($request->product_variation_id) {
            $variation = ProductVariation::findOrFail($request->product_variation_id);
            $price = $variation->final_price;
            
            // Check stock
            if ($variation->stock_quantity < $request->quantity) {
                return back()->with('error', 'Insufficient stock for selected variation.');
            }
        } else {
            // Check stock
            if ($product->stock_quantity < $request->quantity) {
                return back()->with('error', 'Insufficient stock.');
            }
        }

        // Check if item already exists in cart
        $existingItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('product_variation_id', $request->product_variation_id)
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $request->quantity;
            $existingItem->save();
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'product_variation_id' => $request->product_variation_id,
                'quantity' => $request->quantity,
                'price' => $price,
            ]);
        }

        return back()->with('success', 'Product added to cart successfully.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check stock
        if ($cartItem->variation) {
            if ($cartItem->variation->stock_quantity < $request->quantity) {
                return back()->with('error', 'Insufficient stock for selected variation.');
            }
        } else {
            if ($cartItem->product->stock_quantity < $request->quantity) {
                return back()->with('error', 'Insufficient stock.');
            }
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Cart cleared successfully.');
    }
}
