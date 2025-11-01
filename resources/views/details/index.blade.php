@extends('layouts.form')
@section('title', 'Detail Barang')
@section('title_nav', 'Detail Barang')

@section('content')

<h3>Nama Barang : <strong>{{ $barang->nama_barang }}</strong></h3>
<h3>Kondisi Barang : <strong>{{ $barang->kondisi_barang }}</strong></h3>
<h3>Jumlah Barang : <strong>{{ $barang->jumlah_barang }}</strong></h3>
<h3>Harga Barang : <strong>Rp.{{ number_format( $barang->harga_barang,2,'.',',') }}</strong></h3>
<h3>Tanggal & Waktu Di-unggah : <strong>{{ $barang->created_at }}</strong></h3>


@endsection
