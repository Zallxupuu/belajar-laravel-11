@extends('layouts.app')
@section('title', 'index')
@section('title_nav', 'Organize Barang')
@section('link', '')
@section('content')
<div class="text-center">
    <h1>WELCOME TO OUR WEBISTE</h1>
    <p>Y'all can organize your barang here</p>

    <a href="{{ route('barang.index') }}" class="btn btn-success">Organize Now</a>
</div>
@endsection
