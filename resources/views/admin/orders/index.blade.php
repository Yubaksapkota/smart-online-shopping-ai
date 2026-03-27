@extends('admin.layout')

@section('page-title', 'Orders')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div>
        <h1 class="text-3xl md:text-4xl font-black text-primary-dark">Orders Management</h1>
        <p class="text-sm text-secondary-gray mt-1">Track and manage customer orders</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray p-6">
        <form method="GET" action="{{ route('admin.orders') }}" class="space-y-0">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Search (Customer/Order ID)</label>
                    <input type="text" name="search" placeholder="Search..." value="{{ request('search', '') }}" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">From Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from', '') }}" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-primary-dark text-white rounded-lg font-semibold hover:bg-accent-gold transition-colors duration-300">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray overflow-hidden">
        <div class="p-6 border-b border-border-gray">
            <p class="text-sm text-secondary-gray">
                Showing <strong class="text-primary-dark">{{ count($orders) }}</strong> {{ count($orders) === 1 ? 'order' : 'orders' }}
            </p>
        </div>

        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-bg-light border-b border-border-gray">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Items</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Date</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-primary-dark uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-gray">
                        @foreach($orders as $order)
                            <tr class="hover:bg-bg-light transition-colors duration-200">
                                <td class="px-6 py-4 text-sm font-bold text-primary-dark">#{{ $order->id }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-semibold text-primary-dark">{{ $order->user->name }}</div>
                                    <div class="text-xs text-secondary-gray">{{ $order->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'items' }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-primary-dark">RS. {{ number_format($order->total_price, 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($order->status === 'completed' || $order->status === 'success') bg-green-100 text-green-800
                                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                        @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex px-4 py-2 bg-primary-dark text-white rounded text-xs font-semibold hover:bg-accent-gold transition-colors duration-300">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-5xl mb-4">📋</div>
                <p class="text-lg font-semibold text-primary-dark">No orders found</p>
                <p class="text-secondary-gray">Try adjusting your filters to find orders</p>
            </div>
        @endif
    </div>
</div>
@endsection
