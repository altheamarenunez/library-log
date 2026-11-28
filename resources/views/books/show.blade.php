@extends('layouts.app')

@section('title', 'Book Details')

@section('content')

<h2 class="page-title mb-3">Book Details</h2>

<div class="card p-4 mb-4">
    <h4>{{ $book->title }}</h4>

    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Category:</strong> {{ $book->category }}</p>
    <p><strong>Available Copies:</strong> {{ $book->copies_available }}</p>

    <div class="d-flex gap-2">
        <a href="{{ route('books.edit', $book) }}"
           class="btn btn-green">Edit</a>

        <form action="{{ route('books.destroy', $book) }}" method="POST">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger"
                onclick="return confirm('Delete this book?')">
                Delete
            </button>
        </form>
    </div>
</div>

<h4 class="page-title">Borrowing History</h4>

<div class="card p-3">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Borrower</th>
                <th>ID</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Returned</th>
            </tr>
        </thead>

        <tbody>
            @forelse($book->borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->borrower_id_number }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>
                        {{ $borrowing->returned_at
                            ? $borrowing->returned_at->format('M d, Y')
                            : 'Not returned' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        No borrowing history.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection