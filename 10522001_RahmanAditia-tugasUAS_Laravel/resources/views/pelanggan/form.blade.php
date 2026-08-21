<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($pelanggan) ? 'Edit' : 'Tambah' }} Pelanggan</title>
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

        <form action="{{ url('pelanggan/create', @$pelanggan->id) }}"
            method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Lengkap</label>
                <div class="col-sm-5">
                    <input value="{{ old('nama_lengkap', @$pelanggan->nama_lengkap) }}"
                        type="text" class="form-control"
                        name="nama_lengkap" placeholder="Nama Lengkap">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Jenis Kelamin</label>
                <div class="col-sm-5">
                    <select name="jenis_kelamin" class="form-control">
                        <option value="">- Pilih Jenis Kelamin -</option>
                        <option @selected(old('jenis_kelamin', @$pelanggan->jenis_kelamin) == 'Laki-Laki')
                            value="Laki-Laki">Laki-Laki</option>
                        <option @selected(old('jenis_kelamin', @$pelanggan->jenis_kelamin) == 'Perempuan')
                            value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nomor HP</label>
                <div class="col-sm-5">
                    <input value="{{ old('nomor_hp', @$pelanggan->nomor_hp) }}"
                        type="text" class="form-control"
                        name="nomor_hp" placeholder="Nomor HP">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Alamat Email</label>
                <div class="col-sm-5">
                    <input value="{{ old('alamat_email', @$pelanggan->alamat_email) }}"
                        type="email" class="form-control"
                        name="alamat_email" placeholder="Alamat Email">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Foto</label>
                <div class="col-sm-5">
                    @if(isset($pelanggan) && !empty($pelanggan->getOriginal('foto_pelanggan')))
                        <img src="{{ $pelanggan->foto_pelanggan }}" class="mb-3" alt="Foto" width="100px"/>
                    @endif
                    <input type="file" class="form-control" name="foto_pelanggan">
                </div>
            </div>

            <div class="mb-3 row">
                <div class="col-sm-5 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('pelanggan') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>

        </form>
    </div>
</div>
</body>
</html>