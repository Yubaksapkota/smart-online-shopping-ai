@extends('admin.layout')

@section('page-title', 'Users')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div>
        <h1 class="text-3xl md:text-4xl font-black text-primary-dark">Users Management</h1>
        <p class="text-sm text-secondary-gray mt-1">Manage customers and administrators</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray p-6">
        <form method="GET" action="{{ route('admin.users') }}" class="space-y-0">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Search (Name/Email)</label>
                    <input type="text" name="search" placeholder="Search users..." value="{{ request('search', '') }}" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-primary-dark mb-2">Role</label>
                    <select name="role" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
                        <option value="">All Users</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admins</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customers</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-primary-dark text-white rounded-lg font-semibold hover:bg-accent-gold transition-colors duration-300">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray overflow-hidden">
        <div class="p-6 border-b border-border-gray">
            <p class="text-sm text-secondary-gray">
                Showing <strong class="text-primary-dark">{{ count($users) }}</strong> {{ count($users) === 1 ? 'user' : 'users' }}
            </p>
        </div>

        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-bg-light border-b border-border-gray">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Orders</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Joined</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-primary-dark uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-gray">
                        @foreach($users as $user)
                            <tr class="hover:bg-bg-light transition-colors duration-200">
                                <td class="px-6 py-4 text-sm font-semibold text-primary-dark">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($user->is_admin) bg-yellow-100 text-yellow-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ $user->is_admin ? '👤 Admin' : '👥 Customer' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $user->orders->count() }} orders</td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2 flex-wrap">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="px-3 py-1 bg-primary-dark text-white rounded text-xs font-semibold hover:bg-accent-gold transition-colors duration-300">View</a>
                                        @if(Auth::id() !== $user->id)
                                            <form method="POST" action="{{ route('admin.users.toggle-admin', $user->id) }}" style="display: inline;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-3 py-1 rounded text-xs font-semibold transition-colors duration-300
                                                    @if($user->is_admin) bg-red-500 text-white hover:bg-red-700
                                                    @else bg-green-500 text-white hover:bg-green-700
                                                    @endif" onclick="return confirm('Toggle admin status?');">
                                                    {{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-5xl mb-4">👤</div>
                <p class="text-lg font-semibold text-primary-dark">No users found</p>
                <p class="text-secondary-gray">Try adjusting your filters to find users</p>
            </div>
        @endif
    </div>
</div>
@endsection
