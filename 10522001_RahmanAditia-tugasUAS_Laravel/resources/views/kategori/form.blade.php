<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($kategori) ? 'Edit' : 'Tambah' }} Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 960px; margin-top: 40px; margin-bottom: 40px; }
        .card-wrapper { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <div class="card-wrapper">

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <b>Perhatian</b>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('kategori/create', @$kategori->id) }}" method="POST">
            @csrf

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Kategori</label>
                <div class="col-sm-5">
                    <input value="{{ old('nama_kategori', @$kategori->nama_kategori) }}"
                        type="text" class="form-control"
                        name="nama_kategori" placeholder="Nama Kategori">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Produk</label>
                <div class="col-sm-5">
                    <input value="{{ old('nama_produk', @$kategori->nama_produk) }}"
                        type="text" class="form-control"
                        name="nama_produk" placeholder="Nama Produk">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Stok</label>
                <div class="col-sm-5">
                    <input value="{{ old('stok', @$kategori->stok) }}"
                        type="number" class="form-control"
                        name="stok" placeholder="Stok">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Harga Produk</label>
                <div class="col-sm-5">
                    <input value="{{ old('harga_produk', @$kategori->harga_produk) }}"
                        type="number" class="form-control"
                        name="harga_produk" placeholder="Harga Produk">
                </div>
            </div>

            <div class="mb-3 row">
                <div class="col-sm-5 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('kategori') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>

        </form>
    </div>
</div>
</body>
</html>