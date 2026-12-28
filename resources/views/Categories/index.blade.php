
@extends('layouts.admin')
@section('content')

<div class="container mt-5">

    <h2 class="mb-4">Manage Categories</h2>
    {{-- Add Category Form --}}
    <form action="{{ route('admin.categories.store') }}" method="POST" class="mb-4">
        @csrf

        <div class="mb-3">
            <label>Category Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter Category Title" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="descraption" class="form-control" placeholder="Enter Description" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Add Category
        </button>
    </form>

    {{-- Categories Table --}}
    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->title }}</td>
                    <td>{{ $category->descraption }}</td>
                    <td>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center">
                        No Categories Found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection