<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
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

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row mb-3">
            <div class="col-lg-4 mb-2">
                <form action="" method="GET" role="search">
                    <div class="input-group">
                        <input type="text" class="form-control" name="q"
                            placeholder="Cari" value="{{ @$q }}">
                    </div>
                </form>
            </div>
            <div class="col-lg-8 text-end mb-2">
                <a href="{{ url('produk/create') }}" class="btn btn-primary">Tambah</a>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto Produk</th>
                    <th>Kategori Produk</th>
                    <th>Nama Produk</th>
                    <th>Stok</th>
                    <th>Harga Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($result as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ $item->foto_produk }}" alt="Foto" width="80px"/></td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>Rp{{ number_format($item->harga_produk, 0, ',', '.') }}</td>
                    <td>
                        <a class="btn btn-warning btn-sm"
                            href="{{ route('produk.edit', $item->id) }}">Edit</a>
                        <form action="{{ route('produk.destroy', $item->id) }}"
                            method="POST" class="d-inline formDelete">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {!! $result->withQueryString()->links('pagination::bootstrap-5') !!}

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(() => {
        $("body").on("click", ".formDelete", (el) => {
            el.preventDefault();
            Swal.fire({
                title: 'Perhatian',
                text: "Apakah anda yakin ingin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if(result.isConfirmed) $(el.currentTarget).submit();
            })
        })
    })
</script>
</body>
</html>