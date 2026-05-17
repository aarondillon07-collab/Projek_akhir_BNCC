<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Item - LondoBell</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2>Update Item</h2>
    <form action="{{ route('update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" value="POST">

        <div class="mb-3">
            <label>Kategori Barang</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
        </div>

        <div class="mb-3">
            <label>Harga Barang</label>
            <input type="number" name="price" class="form-control" value="{{ $item->price }}" required>
        </div>

        <div class="mb-3">
            <label>Jumlah Barang (Stock)</label>
            <input type="number" name="stock" class="form-control" value="{{ $item->stock }}" required>
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            @if ($item->image)
                <img src="{{ asset('storage/images/' . $item->image) }}" width="100" class="mb-2" alt="">
            @else
                <span class="text-muted">No Image Available</span>
            @endif
        </div>

        <div class="mb-3">
            <label>Upload New Image (Kosongkan jika tidak ingin mengubah)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.page') }}" class="btn btn-secondary">Cancel</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>