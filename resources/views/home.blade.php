@extends('layouts.storefront')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg p-8 mb-8">
        <h1 class="text-4xl font-bold mb-4">Welcome to Our Store</h1>
        <p class="text-xl mb-6">Discover amazing products at great prices</p>
        <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">Shop Now</a>
    </div>

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
    <section class="mb-12">
        <h2 class="text-3xl font-bold mb-6">Featured Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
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
    </section>
    @endif

    <!-- New Arrivals -->
    @if($newArrivals->count() > 0)
    <section class="mb-12">
        <h2 class="text-3xl font-bold mb-6">New Arrivals</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($newArrivals as $product)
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
    </section>
    @endif

    <!-- Categories -->
    @if($categories->count() > 0)
    <section>
        <h2 class="text-3xl font-bold mb-6">Shop by Category</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('products.category', $category->slug) }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                <h3 class="font-semibold">{{ $category->name }}</h3>
                <p class="text-sm text-gray-600 mt-2">{{ $category->products_count }} products</p>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection

