<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur - LondoBell</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5" onload="window.print()">
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h2>LONDOBELL STORE</h2>
                <p>Jl. Contoh No. 123, Jakarta</p>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-6">
                        <strong>INVOICE:</strong> {{ $invoice->invoice_number }}<br>
                        <strong>Tanggal:</strong> {{ $invoice->created_at->format('d/m/Y H:i') }}<br>
                        <strong>Customer:</strong> {{ $invoice->user->name }}
                    </div>
                    <div class="col-6 text-end">
                        <strong>Alamat Pengiriman:</strong><br>
                        {{ $invoice->address }}<br>
                        <strong>Kode Pos:</strong> {{ $invoice->postal_code }}
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Kuantitas</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                        <tr>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td>{{ $item->name }}</td>
                            <td>Rp {{ number_format($item->pivot->subtotal / $item->pivot->quantity, 0, ',', '.') }}</td>
                            <td>{{ $item->pivot->quantity }} x</td>
                            <td>Rp {{ number_format($item->pivot->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="text-end"><strong>TOTAL:</strong></td>
                            <td><strong>Rp {{ number_format($invoice->total_price, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>

                <div class="text-center mt-4">
                    <p>Terima kasih telah berbelanja di LondoBell Store!</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.location.href = "{{ route('katalog') }}";
            }, 1000);
        }
    </script>
</body>
</html>