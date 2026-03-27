@extends('admin.layout')

@section('page-title', isset($category) ? 'Edit Category' : 'Create Category')

@section('content')
<div class="max-w-xl mx-auto mt-10">
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-black text-primary-dark">{{ isset($category) ? 'Edit Category' : 'Create Category' }}</h1>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-border-gray p-8">
        <form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" class="space-y-6">
            @csrf
            @if(isset($category))
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-semibold text-primary-dark mb-2">Name <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-primary-dark mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full px-4 py-2 border border-border-gray rounded-lg text-sm focus:outline-none focus:border-accent-gold focus:ring-1 focus:ring-accent-gold/10">{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            <div class="flex gap-4 items-center">
                <button type="submit" class="px-6 py-2 bg-primary-dark text-white rounded-lg font-semibold hover:bg-accent-gold transition-colors duration-300">{{ isset($category) ? 'Update Category' : 'Create Category' }}</button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 bg-gray-200 text-primary-dark rounded-lg font-semibold hover:bg-gray-300 transition-colors duration-300">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
