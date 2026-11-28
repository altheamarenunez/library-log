
@extends('layouts.app')

@section('title', 'Books')

@section('content')

<h2 class="page-title mb-3">Book Collection</h2>

<a href="{{ route('books.create') }}" class="btn btn-green mb-3">
    + Add Book
</a>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Available Copies</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>
                        <td>{{ $book->copies_available }}</td>

                        <td>
                            <!-- View Button -->
                            <a href="{{ route('books.show', $book) }}"
                               class="btn btn-sm btn-outline-success">
                                View
                            </a>

                            <!-- Edit Button -->
                            <a href="{{ route('books.edit', $book) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('books.destroy', $book) }}"
                                  method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this book?')">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No books found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection