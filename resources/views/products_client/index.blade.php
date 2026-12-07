<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk (Konsumsi API)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Produk (Dari REST API)</h3>
        <a href="{{ route('client.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <form action="{{ route('client.products.index') }}" method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nama atau deskripsi produk...">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if(!empty($search))
            <a href="{{ route('client.products.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['description'] ?? '-' }}</td>
                    <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td>{{ $item['stock'] }}</td>
                    <td>
                        <a href="{{ route('client.products.edit', $item['id']) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('client.products.destroy', $item['id']) }}" method="POST"
                              class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Data produk kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>