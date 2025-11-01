<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ADD ITEM</title>
    @vite('resources/css/app.css','resources/js/app.js')
</head>
<body class="bg-secondary">
    <div class="container mt-4 border shadow bg-light rounded py-4">

        @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <li class="mx-2">{{ $error }}</li>
            @endforeach
        </div>
        @endif

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf
            @method('POST')

            <label class="form-label fw-bold" for="namaBarang">Masukkan Nama barang</label>
            <input type="text" class="form-control  mb-3" placeholder="masukkan barang" name="nama_barang" value="{{ old('nama_barang') }}">

            <label class="form-label fw-bold" for="kondisiBarang">Bagaimana Kondisi Barang</label>
            <select name="kondisi_barang" class="form-select mb-3">
                <option selected>pilih opsi</option>
                <option value="Baik">Baik</option>
                <option value="Oke">Oke</option>
                <option value="Jelek">Jelek</option>
            </select>

            <label for="jumlahBarang" class="fw-bold form-label">Masukkan Jumlah Barang</label>
            <input type="number" name="jumlah_barang" class="form-control mb-3">

            <label for="hargaBarang" class="form-label fw-bold">Masukkan Harga Barang</label>
            <input type="number" name="harga_barang" class="mb-3 form-control">

            <button type="submit" class="btn btn-primary mt-4">Submit Item</button>
        </form>
    </div>
</body>
</html>
