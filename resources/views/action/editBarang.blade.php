@extends('layouts.form')
@section('title', 'Edit Items')
@section('title_nav', 'Edit Items')
@section('content')
    <div class="container mt-4 border shadow bg-light rounded py-4">

        @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <li class="mx-2">{{ $error }}</li>
            @endforeach
        </div>
        @endif

        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="form-label fw-bold" for="namaBarang">Masukkan Nama barang</label>
            <input type="text" class="form-control mb-3" placeholder="masukkan barang" name="nama_barang" value="{{  old('nama_barang', $barang->nama_barang) }}">

            <label class="form-label fw-bold" for="kondisiBarang">Bagaimana Kondisi Barang</label>
            <select name="kondisi_barang" class="form-select mb-3" >
                <option selected value="{{  old('kondisi_barang', $barang->kondisi_barang)}}">pilih opsi</option>
                <option value="Baik">Baik</option>
                <option value="Oke">Oke</option>
                <option value="Jelek">Jelek</option>
            </select>

            <label for="jumlahBarang" class="fw-bold form-label">Masukkan Jumlah Barang</label>
            <input type="number" name="jumlah_barang" class="form-control mb-3" value="{{  old('jumlah_barang', $barang->jumlah_barang)}}">

            <label for="hargaBarang" class="form-label fw-bold">Masukkan Harga Barang</label>
            <input type="number" name="harga_barang" class="mb-3 form-control" value="{{  old('harga_barang', $barang->harga_barang)}}">

            <button type="submit" class="btn btn-primary mt-4">Submit Item</button>
        </form>
    </div>
@endsection
