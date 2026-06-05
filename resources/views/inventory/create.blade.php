@extends('layouts.admin')

@section('content')

<h1>Tambah Inventory</h1>

<hr>

<form action="/inventory/store"
      method="POST">

    @csrf

    <div class="mb-3">

        <label>Produk</label>

        <select name="product_id"
                class="form-control">

            @foreach($products as $product)

            <option value="{{ $product->id }}">

                {{ $product->product_name }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Quantity</label>

        <input type="number"
               name="quantity"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="price"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Stock</label>

        <input type="number"
               name="stock"
               class="form-control">

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection