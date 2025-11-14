@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-600">Total Orders</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_orders'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-600">Pending Orders</h3>
        <p class="text-3xl font-bold text-orange-600">{{ $stats['pending_orders'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-600">Total Products</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['total_products'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-600">Total Categories</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $stats['total_categories'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-600">Total Customers</h3>
        <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_customers'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-600">Total Revenue</h3>
        <p class="text-3xl font-bold text-green-600">${{ number_format($stats['total_revenue'], 2) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow">
        <div class="p-6">
            <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Order #</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Customer</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Total</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-2 text-sm">{{ $order->order_number }}</td>
                            <td class="px-4 py-2 text-sm">{{ $order->user->name }}</td>
                            <td class="px-4 py-2 text-sm">${{ number_format($order->total, 2) }}</td>
                            <td class="px-4 py-2 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full bg-{{ $order->status === 'delivered' ? 'green' : 'yellow' }}-100">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-6">
            <h2 class="text-xl font-bold mb-4">Top Products</h2>
            <div class="space-y-4">
                @foreach($topProducts as $product)
                <div class="flex justify-between items-center">
                    <span class="text-sm">{{ $product->name }}</span>
                    <span class="text-sm font-semibold">{{ $product->order_items_count }} orders</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

