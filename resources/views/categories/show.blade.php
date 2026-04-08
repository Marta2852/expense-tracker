<!-- menu.blade.php snippet -->
<p>
    <a href="{{ route('expenses.index') }}">Expenses</a> |
    <a href="{{ route('categories.index') }}">Categories</a>
</p>
<hr>

<h1>Category Details</h1>

<a href="{{ route('categories.index') }}">Back to All Categories</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <td>{{ $category->name }}</td>
    </tr>
    <tr>
        <th>Color</th>
        <td>
            <span style="display:inline-block;width:20px;height:20px;background-color:{{ $category->hex_color }}"></span>
            {{ $category->hex_color }}
        </td>
    </tr>
</table>

<h2>Expenses in this Category</h2>

@if($category->expenses->isEmpty())
    <p>No expenses in this category.</p>
@else
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Date</th>
                <th>Amount (€)</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($category->expenses as $expense)
                <tr>
                    <td>{{ $expense->date }}</td>
                    <td>{{ $expense->amount }}</td>
                    <td>{{ $expense->notes }}</td>
                    <td>
                        <a href="{{ route('expenses.show', $expense) }}">Show</a> |
                        <a href="{{ route('expenses.edit', $expense) }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif