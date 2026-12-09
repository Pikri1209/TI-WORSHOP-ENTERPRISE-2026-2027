<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - {{ $product->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body text-center">
                        <!-- Menampilkan Gambar Produk -->
                        <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded mb-3" style="max-width: 100%; height: auto; max-height: 400px;">
                        <hr>
                        <!-- Menampilkan Judul -->
                        <h3>{{ $product->title }}</h3>
                        
                        <!-- Menampilkan Deskripsi -->
                        <div class="mt-3 text-start">
                            {!! nl2br(e(strip_tags($product->description))) !!}
                        </div>
                        <hr>
                        
                        <!-- Menampilkan Harga dan Stok -->
                        <div class="d-flex justify-content-around mt-3">
                            <h5><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
                            <h5><strong>Stok:</strong> {{ $product->stock }} pcs</h5>
                        </div>
                        
                        <!-- Tombol Kembali -->
                        <div class="mt-4">
                            <a href="/products" class="btn btn-dark w-100">KEMBALI</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>