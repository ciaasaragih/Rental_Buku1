<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rental Buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f5f7fa; font-family: 'Poppins', sans-serif; }
    .sidebar {
        height: 100vh;
        background: linear-gradient(180deg, #0d6efd, #013b9c);
        color: #fff;
        padding: 20px;
    }
    .sidebar a {
        color: #fff;
        text-decoration: none;
        display: block;
        margin: 10px 0;
        font-weight: 500;
    }
    .sidebar a:hover {
        text-decoration: underline;
    }
    .content {
        padding: 30px;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar">
      <h3 class="mb-4">📚 Rental Buku</h3>
      <a href="{{ route('books.index') }}">Daftar Buku</a>
      <a href="{{ route('rentals.index') }}">Peminjaman</a>
      <a href="#">Laporan</a>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1 content">
      @yield('content')
    </div>
  </div>
</body>
</html>
