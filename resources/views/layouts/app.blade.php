<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #212529; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
        .card-img-top { height: 200px; object-fit: cover; }
        .badge-category { text-transform: capitalize; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-expand-lg px-4 mb-4">
        <a class="navbar-brand fw-bold" href="{{ route('news.index') }}">📰 Portal Berita</a>
        <form class="d-flex ms-auto" action="{{ route('news.search') }}" method="GET">
            <input class="form-control me-2" type="search" name="q" placeholder="Cari berita..." value="{{ request('q') }}">
            <button class="btn btn-outline-light" type="submit">Cari</button>
        </form>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer class="text-center text-muted py-4 mt-5">
        <small>Data dari <a href="https://newsapi.org" target="_blank">NewsAPI.org</a></small>
    </footer>
</body>
</html>
