@extends('layouts.masterlayout')
@section('title', 'produknya')
@section('content')
<h1>
    {{ $product['id'] }}
    {{ $product['barang']}}
Rp.    {{ $product['harga'] }}
</h1>
@endsection