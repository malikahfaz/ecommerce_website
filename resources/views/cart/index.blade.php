@extends('layouts.storefront')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">Shopping Cart</h1>

    @if($cartItems->count() > 0)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($cartItems as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($item->product->images && count($item->product->images) > 0)
                                <img src="{{ asset('storage/' . $item->product->images[0]) }}" alt="{{ $item->product->name }}" class="h-16 w-16 object-cover rounded">
                            @endif
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                @if($item->variation)
                                    <div class="text-sm text-gray-500">{{ $item->variation->name }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($item->price, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-20 border-gray-300 rounded-md">
                            <button type="submit" class="ml-2 text-blue-600 hover:text-blue-800">Update</button>
                        </form>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${{ number_format($item->total, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Remove</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="bg-gray-50 px-6 py-4">
            <div class="flex justify-between items-center mb-4">
                <span class="text-lg font-semibold">Subtotal:</span>
                <span class="text-lg font-semibold">${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('checkout.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <p class="text-gray-600 text-lg mb-4">Your cart is empty.</p>
        <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
            Continue Shopping
        </a>
    </div>
    @endif
</div>
@endsection

