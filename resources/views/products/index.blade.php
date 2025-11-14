@extends('layouts.storefront')

@section('title', 'Products')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row gap-6">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-64 bg-white p-4 rounded-lg shadow">
            <h3 class="font-bold text-lg mb-4">Filters</h3>
            
            <form method="GET" action="{{ route('products.index') }}">
                <!-- Categories -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Category</label>
                    <select name="category" class="w-full border-gray-300 rounded-md">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Range -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Min Price</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" class="w-full border-gray-300 rounded-md">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Max Price</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" class="w-full border-gray-300 rounded-md">
                </div>

                <!-- Sort -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Sort By</label>
                    <select name="sort" class="w-full border-gray-300 rounded-md">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">Apply Filters</button>
                <a href="{{ route('products.index') }}" class="block text-center mt-2 text-sm text-gray-600">Clear Filters</a>
            </form>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
            <div class="mb-4">
                <h1 class="text-3xl font-bold">Products</h1>
                @if(isset($category))
                    <p class="text-gray-600">Category: {{ $category->name }}</p>
                @endif
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <a href="{{ route('products.show', $product->slug) }}">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ $product->category->name }}</p>
                            <p class="text-2xl font-bold text-blue-600">${{ number_format($product->price, 2) }}</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-12">
                <p class="text-gray-600 text-lg">No products found.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

