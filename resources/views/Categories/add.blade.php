<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <label>Category Title</label>
    <input type="text" name="title" class="form-control" required>
    <label>Description</label>
    <input type="text" name="descraption" class="form-control" required>
    <button type="submit">Add Category</button>
</form>