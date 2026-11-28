@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')

<h2 class="page-title mb-3">Borrowing Log</h2>
<div class="d-flex flex-wrap gap-2 mb-3">

    <a href="{{ route('borrowings.index', ['status' => 'all']) }}"
       class="btn {{ $status === 'all' ? 'btn-green' : 'btn-outline-success' }}">
        All
    </a>

    <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}"
       class="btn {{ $status === 'borrowed' ? 'btn-green' : 'btn-outline-success' }}">
        Borrowed
    </a>

    <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}"
       class="btn {{ $status === 'overdue' ? 'btn-green' : 'btn-outline-success' }}">
        Overdue
    </a>

    <a href="{{ route('borrowings.index', ['status' => 'returned']) }}"
       class="btn {{ $status === 'returned' ? 'btn-green' : 'btn-outline-success' }}">
        Returned
    </a>

</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Borrower</th>
                    <th>ID</th>
                    <th>Borrowed</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrowings as $borrowing)
                    @php
                        if ($borrowing->returned_at) {
                            $label = 'Returned';
                        } elseif ($borrowing->due_date->lt(today())) {
                            $label = 'Overdue';
                        } else {
                            $label = 'Borrowed';
                        }
                    @endphp

                    <tr class="{{ $label === 'Overdue' ? 'overdue' : '' }}">
                        <td>{{ $borrowing->book->title }}</td>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number ?? 'N/A' }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>
                            @if($label === 'Overdue')
                                <span class="badge bg-danger">Overdue</span>
                            @elseif($label === 'Returned')
                                <span class="badge bg-primary">Returned</span>
                            @else
                                <span class="badge bg-success">Borrowed</span>
                            @endif
                        </td>
                        <td>
                            @if(!$borrowing->returned_at)
                                <form action="{{ route('borrowings.return', $borrowing) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-green"
                                        onclick="return confirm('Mark this book as returned?')">
                                        Return
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            No borrowing records.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection