<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Barang - LondoBell</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Katalog Barang</h1>
        <div>
            <a href="{{ route('cart.view') }}" class="btn btn-info me-2">Keranjang</a>
            <a href="{{ route('userPage') }}" class="btn btn-secondary me-2">Kembali</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        @foreach($items as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($item->image)
                    <img src="{{ asset('storage/images/' . $item->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span class="text-white">No Image</span>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $item->name }}</h5>
                    <p class="card-text">
                        <strong>Kategori:</strong> {{ $item->category->name }}<br>
                        <strong>Harga:</strong> Rp {{ number_format($item->price, 0, ',', '.') }}<br>
                        <strong>Stok:</strong> {{ $item->stock }}
                    </p>
                </div>
                <div class="card-footer">
                    @if($item->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <button type="submit" class="btn btn-primary w-100">Tambah ke Keranjang</button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>Barang Habis</button>
                        <small class="text-danger d-block mt-2 text-center">Barang sudah habis, silakan tunggu hingga barang di-restock ulang</small>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>