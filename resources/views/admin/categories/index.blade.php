@extends('admin.layouts.app')
@section('title', 'Categories')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📂 Categories</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Category
    </a>
</div>

<div class="card shadow">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th><th>Name</th><th>Slug</th><th>Description</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td><code>{{ $category->slug }}</code></td>
                <td>{{ $category->description ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}" 
                       class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form method="POST" 
                          action="{{ route('admin.categories.destroy', $category) }}" 
                          class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" 
                                onclick="return confirm('Are you sure?')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">No categories found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $categories->links() }}</div>

@endsection