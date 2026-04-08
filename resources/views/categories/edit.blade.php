<!-- menu.blade.php snippet -->
<p>
    <a href="{{ route('expenses.index') }}">Expenses</a> |
    <a href="{{ route('categories.index') }}">Categories</a>
</p>
<hr>

<h1>Edit Category</h1>

<a href="{{ route('categories.index') }}">Back to All Categories</a>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" maxlength="255" required>
    </p>

    <p>
        <label>Hex Color:</label><br>
        <input type="text" name="hex_color" value="{{ old('hex_color', $category->hex_color) }}" maxlength="7" required>
    </p>

    <button type="submit">Update Category</button>
</form>