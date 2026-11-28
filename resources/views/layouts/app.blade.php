
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Library Log')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0fdf4;
            font-family: "Times New Roman", serif !important;
            color: #1f2937;
        }

        .navbar {
            background: #14532d;
        }

        .navbar a {
            color: white !important;
        }

        .card {
            border: 1px solid #dcfce7;
            border-radius: 12px;
        }

        .btn-green {
            background: #15803d;
            color: white;
            border: none;
        }

        .btn-green:hover {
            background: #166534;
            color: white;
        }

        .page-title {
            color: #14532d;
            font-weight: 700;
        }

        .table thead {
            background: #dcfce7;
        }

        .overdue {
            background: #fee2e2 !important;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('books.index') }}">
            Library Log
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('books.index') }}">Books</a>
            <a class="nav-link" href="{{ route('borrowings.create') }}">Borrow a Book</a>
            <a class="nav-link" href="{{ route('borrowings.index') }}">Borrowing Log</a>
        </div>

    </div>
</nav>

<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
