@extends('layouts.app')

@section('title', 'Add Book')

@section('content')

<h2 class="page-title mb-3">Add New Book</h2>

<div class="card p-4">
    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title"
                   value="{{ old('title') }}"
                   class="form-control @error('title') is-invalid @enderror">

            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author"
                   value="{{ old('author') }}"
                   class="form-control @error('author') is-invalid @enderror">

            @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">ISBN</label>
            <input type="text" name="isbn"
                   value="{{ old('isbn') }}"
                   class="form-control @error('isbn') is-invalid @enderror">

            @error('isbn')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category"
                   value="{{ old('category') }}"
                   class="form-control @error('category') is-invalid @enderror">

            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Available Copies</label>
            <input type="number" name="copies_available"
                   min="0" value="{{ old('copies_available', 1) }}"
                   class="form-control @error('copies_available') is-invalid @enderror">

            @error('copies_available')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-green">Save Book</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection