@extends('layouts.app')

@section('content')
    <table class="table table-dark table-striped border-top table-bordered">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama barang</th>
                <th scope="col">Kondisi Barang</th>
                <th scope="col">Jumlah Barang</th>
                <th scope="col">Harga Barang</th>
                <th scope="col">Opsi</th>
            </tr>
        </thead>
    @foreach ($barang as $item)
        <tbody>
            <tr>
                <th scope="row">{{ $item->id }}</th>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kondisi_barang }}</td>
                <td>{{ $item->jumlah_barang }}</td>
                <td>Rp. {{ number_format($item->harga_barang, 2, '.', '.') }}</td>
                <td>
                    <a href="{{ route('barang.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                    <form action="{{ route('barang.destroy', $item->id) }} " method="POST" onsubmit="return confirm('Yakin hapus data?');" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">DELETE</button>
                    </form>

                </td>
            </tr>
        </tbody>
    @endforeach
    </table>
@endsection
