@extends('layouts.storefront')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Shipping Address -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Shipping Address</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">First Name</label>
                            <input type="text" name="shipping_address[first_name]" value="{{ $defaultShipping->first_name ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Last Name</label>
                            <input type="text" name="shipping_address[last_name]" value="{{ $defaultShipping->last_name ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Phone</label>
                            <input type="text" name="shipping_address[phone]" value="{{ $defaultShipping->phone ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Address Line 1</label>
                            <input type="text" name="shipping_address[address_line_1]" value="{{ $defaultShipping->address_line_1 ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Address Line 2</label>
                            <input type="text" name="shipping_address[address_line_2]" value="{{ $defaultShipping->address_line_2 ?? '' }}" class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">City</label>
                            <input type="text" name="shipping_address[city]" value="{{ $defaultShipping->city ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">State</label>
                            <input type="text" name="shipping_address[state]" value="{{ $defaultShipping->state ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Postal Code</label>
                            <input type="text" name="shipping_address[postal_code]" value="{{ $defaultShipping->postal_code ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Country</label>
                            <input type="text" name="shipping_address[country]" value="{{ $defaultShipping->country ?? 'US' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Billing Address</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">First Name</label>
                            <input type="text" name="billing_address[first_name]" value="{{ $defaultBilling->first_name ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Last Name</label>
                            <input type="text" name="billing_address[last_name]" value="{{ $defaultBilling->last_name ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Phone</label>
                            <input type="text" name="billing_address[phone]" value="{{ $defaultBilling->phone ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Address Line 1</label>
                            <input type="text" name="billing_address[address_line_1]" value="{{ $defaultBilling->address_line_1 ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Address Line 2</label>
                            <input type="text" name="billing_address[address_line_2]" value="{{ $defaultBilling->address_line_2 ?? '' }}" class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">City</label>
                            <input type="text" name="billing_address[city]" value="{{ $defaultBilling->city ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">State</label>
                            <input type="text" name="billing_address[state]" value="{{ $defaultBilling->state ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Postal Code</label>
                            <input type="text" name="billing_address[postal_code]" value="{{ $defaultBilling->postal_code ?? '' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Country</label>
                            <input type="text" name="billing_address[country]" value="{{ $defaultBilling->country ?? 'US' }}" required class="w-full border-gray-300 rounded-md">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Payment Method</h2>
                    <select name="payment_method" required class="w-full border-gray-300 rounded-md">
                        <option value="credit_card">Credit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                    <p class="text-sm text-gray-600 mt-2">Note: This is a demo. No actual payment will be processed.</p>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-4">Order Summary</h2>
                    <div class="space-y-2 mb-4">
                        @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                            <span>${{ number_format($item->total, 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tax:</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping:</span>
                            <span>${{ number_format($shipping, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t pt-2">
                            <span>Total:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 mt-4">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

