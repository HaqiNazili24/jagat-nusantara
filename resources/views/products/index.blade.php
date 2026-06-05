@extends('layouts.admin')

@section('content')

<h1>Product List</h1>

<hr>

<a href="/products/create"
   class="btn btn-dark mb-3"

   Tambah Produk

</a>

<table class="table table-hover table-striped">
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    @foreach($products as $product)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $product->product_name }}</td>

        <td>
            Rp {{ number_format($product->price) }}
        </td>

        <td>{{ $product->date_created }}</td>

        <td>

    <a href="/products/edit/{{ $product->id }}"
       class="btn btn-warning btn-sm">

       Edit

    </a>

    <a href="/products/delete/{{ $product->id }}"
       class="btn btn-danger btn-sm">

       Hapus

    </a>

</td>

    </tr>

    @endforeach

</table>

@endsection