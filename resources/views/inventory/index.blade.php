@extends('layouts.admin')

@section('content')

<h1>Inventory List</h1>

<hr>

<a href="/inventory/create"
   class="btn btn-success mb-3">

   Tambah Inventory

</a>

<table class="table table-bordered">

    <tr>

        <th>No</th>
        <th>Produk</th>
        <th>Quantity</th>
        <th>Harga</th>
        <th>Stock</th>

    </tr>

    @foreach($inventory as $item)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $item->product_name }}</td>

        <td>{{ $item->quantity }}</td>

        <td>
            Rp {{ number_format($item->price) }}
        </td>

        <td>{{ $item->stock }}</td>

    </tr>

    @endforeach

</table>

@endsection