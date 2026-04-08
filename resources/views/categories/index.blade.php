<!-- menu.blade.php snippet -->
<p>
    <a href="{{ route('expenses.index') }}">Expenses</a> |
    <a href="{{ route('categories.index') }}">Categories</a>
</p>
<hr>

<h1>All Categories</h1>

<a href="{{ route('categories.create') }}">Add Category</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Name</th>
            <th>Color</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    <span style="display:inline-block;width:20px;height:20px;background-color:{{ $category->hex_color }}"></span>
                    {{ $category->hex_color }}
                </td>
                <td>
                    <a href="{{ route('categories.show', $category) }}">Show</a> |
                    <a href="{{ route('categories.edit', $category) }}">Edit</a> |
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>