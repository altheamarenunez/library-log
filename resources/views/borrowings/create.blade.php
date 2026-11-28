@extends('layouts.app')

@section('title', 'Borrow a Book')

@section('content')

<h2 class="page-title mb-3">Borrow a Book</h2>

<div class="card p-4">
    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Select Book</label>

            <select name="book_id"
                    class="form-select @error('book_id') is-invalid @enderror">
                <option value="">-- Select a Book --</option>

                @foreach($books as $book)
                    <option value="{{ $book->id }}"
                        {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->title }} ({{ $book->copies_available }} available)
                    </option>
                @endforeach
            </select>

            @error('book_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Borrower Name</label>

            <input type="text" name="borrower_name"
                   value="{{ old('borrower_name') }}"
                   class="form-control @error('borrower_name') is-invalid @enderror">

            @error('borrower_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Student/Employee ID</label>

            <input type="text" name="borrower_id_number"
                   value="{{ old('borrower_id_number') }}"
                   class="form-control @error('borrower_id_number') is-invalid @enderror">

            @error('borrower_id_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Due Date</label>

            <input type="date" name="due_date"
                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                   value="{{ old('due_date') }}"
                   class="form-control @error('due_date') is-invalid @enderror">

            @error('due_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-green">Confirm Borrowing</button>
    </form>
</div>

@endsection