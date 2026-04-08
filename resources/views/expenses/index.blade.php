<!-- menu.blade.php snippet -->
<p>
    <a href="{{ route('expenses.index') }}">Expenses</a> |
    <a href="{{ route('categories.index') }}">Categories</a>
</p>
<hr>

<h1>All Expenses</h1>

<a href="{{ route('expenses.create') }}">Add Expense</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Date</th>
            <th>Amount (€)</th>
            <th>Category</th>
            <th>Notes</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->date }}</td>
                <td>{{ $expense->amount }}</td>
                <td>{{ $expense->category->name ?? 'N/A' }}</td>
                <td>{{ $expense->notes }}</td>
                <td>
                    <a href="{{ route('expenses.show', $expense) }}">Show</a> |
                    <a href="{{ route('expenses.edit', $expense) }}">Edit</a> |
                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>