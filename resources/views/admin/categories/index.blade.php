
@extends('admin.layout')

@section('page-title', 'Categories')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-primary-dark">Categories Management</h1>
            <p class="text-sm text-secondary-gray mt-1">Manage your product categories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="px-6 py-3 bg-accent-gold text-white rounded-lg font-semibold hover:bg-yellow-700 transition-colors duration-300 shadow-sm">+ Add New Category</a>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg shadow-sm border border-border-gray overflow-hidden">
        <div class="p-6 border-b border-border-gray">
            <p class="text-sm text-secondary-gray">
                Showing <strong class="text-primary-dark">{{ $categories->count() }}</strong> {{ $categories->count() === 1 ? 'category' : 'categories' }}
            </p>
        </div>

        @if($categories->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-bg-light border-b border-border-gray">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-primary-dark uppercase">Products</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-primary-dark uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-gray">
                        @foreach($categories as $category)
                            <tr class="hover:bg-bg-light transition-colors duration-200">
                                <td class="px-6 py-4 text-sm font-semibold text-primary-dark">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $category->description ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-secondary-gray">{{ $category->products_count ?? $category->products()->count() }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="px-3 py-1 bg-primary-dark text-white rounded text-xs font-semibold hover:bg-accent-gold transition-colors duration-300">Edit</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Are you sure?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-xs font-semibold hover:bg-red-700 transition-colors duration-300">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-5xl mb-4">📂</div>
                <p class="text-lg font-semibold text-primary-dark mb-2">No categories found</p>
                <p class="text-secondary-gray mb-4">Try creating a new category</p>
                <a href="{{ route('admin.categories.create') }}" class="inline-block px-6 py-2 bg-accent-gold text-white rounded-lg font-semibold hover:bg-yellow-700 transition-colors duration-300">Create New Category</a>
            </div>
        @endif
    </div>
</div>
@endsection
