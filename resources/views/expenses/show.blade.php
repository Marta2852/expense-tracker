<!-- menu.blade.php snippet -->
<p>
    <a href="{{ route('expenses.index') }}">Expenses</a> |
    <a href="{{ route('categories.index') }}">Categories</a>
</p>
<hr>

<h1>Expense Details</h1>

<a href="{{ route('expenses.index') }}">Back to All Expenses</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Date</th>
        <td>{{ $expense->date }}</td>
    </tr>
    <tr>
        <th>Amount (€)</th>
        <td>{{ $expense->amount }}</td>
    </tr>
    <tr>
        <th>Category</th>
        <td>{{ $expense->category->name ?? 'N/A' }}</td>
    </tr>
    <tr>
        <th>Notes</th>
        <td>{{ $expense->notes }}</td>
    </tr>
</table>

<p>
    <a href="{{ route('expenses.edit', $expense) }}">Edit</a>
    |
    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
</p>