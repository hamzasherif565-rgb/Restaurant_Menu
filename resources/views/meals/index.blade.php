
@extends('layouts.admin')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">Manage Meals</h2>

    {{-- Add Meal Form --}}
    <form action="{{ route('admin.meals.store') }}" method="POST" class="mb-4">

        @csrf

        <div class="mb-3">
            <label>Meal Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Meal Name" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0" placeholder="Enter Price" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->title }}
                    </option>

                @endforeach

            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Add Meal
        </button>

    </form>

    {{-- Meals Table --}}
    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Meal Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse($meals as $meal)

                <tr>
                    <td>{{ $meal->id }}</td>
                    <td>{{ $meal->name }}</td>
                    <td>{{ $meal->category->title }}</td>
                    <td>{{ $meal->price }}</td>

                    <td>

                        <form action="{{ route('admin.meals.destroy', $meal->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this meal?')">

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
                    <td colspan="5" class="text-center">
                        No Meals Found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection