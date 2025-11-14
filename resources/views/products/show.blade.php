@extends('layouts.storefront')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Product Images -->
            <div>
                @if($product->images && count($product->images) > 0)
                    <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full rounded-lg">
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg">
                        <span class="text-gray-400">No Image</span>
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $product->name }}</h1>
                <p class="text-gray-600 mb-4">{{ $product->category->name }}</p>
                
                <div class="mb-4">
                    <span class="text-3xl font-bold text-blue-600">${{ number_format($product->price, 2) }}</span>
                    @if($product->compare_at_price)
                        <span class="text-xl text-gray-400 line-through ml-2">${{ number_format($product->compare_at_price, 2) }}</span>
                    @endif
                </div>

                <div class="mb-4">
                    <p class="text-gray-700">{{ $product->description }}</p>
                </div>

                <!-- Variations -->
                @if($product->variations->count() > 0)
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Select Variation</label>
                    <select id="variation-select" class="w-full border-gray-300 rounded-md">
                        <option value="">Base Product</option>
                        @foreach($product->variations as $variation)
                            <option value="{{ $variation->id }}" data-price="{{ $variation->final_price }}" data-stock="{{ $variation->stock_quantity }}">
                                {{ $variation->name }} - ${{ number_format($variation->final_price, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Add to Cart Form -->
                @auth
                <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="product_variation_id" id="variation_id" value="">
                    
                    <div class="flex items-center space-x-4 mb-4">
                        <label class="block text-sm font-medium">Quantity:</label>
                        <input type="number" name="quantity" value="1" min="1" class="w-20 border-gray-300 rounded-md">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                        Add to Cart
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="block w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 text-center">
                    Login to Add to Cart
                </a>
                @endauth

                <div class="mt-4">
                    <p class="text-sm text-gray-600">Stock: {{ $product->stock_quantity }} available</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-6">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('products.show', $related->slug) }}">
                    @if($related->images && count($related->images) > 0)
                        <img src="{{ asset('storage/' . $related->images[0]) }}" alt="{{ $related->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">No Image</span>
                        </div>
                    @endif
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">{{ $related->name }}</h3>
                        <p class="text-2xl font-bold text-blue-600">${{ number_format($related->price, 2) }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
    document.getElementById('variation-select')?.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById('variation_id').value = this.value || '';
    });
</script>
@endsection

