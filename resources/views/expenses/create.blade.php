<!-- menu.blade.php snippet -->
<p>
    <a href="{{ route('expenses.index') }}">Expenses</a> |
    <a href="{{ route('categories.index') }}">Categories</a>
</p>
<hr>

<h1>Add New Expense</h1>

<a href="{{ route('expenses.index') }}">Back to All Expenses</a>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('expenses.store') }}" method="POST">
    @csrf
    <p>
        <label>Date:</label><br>
        <input type="date" name="date" value="{{ old('date') }}" required>
    </p>

    <p>
        <label>Amount (€):</label><br>
        <input type="number" name="amount" step="0.01" value="{{ old('amount') }}" required>
    </p>

    <p>
        <label>Category:</label><br>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label>Notes:</label><br>
        <textarea name="notes">{{ old('notes') }}</textarea>
    </p>

    <button type="submit">Save Expense</button>
</form>