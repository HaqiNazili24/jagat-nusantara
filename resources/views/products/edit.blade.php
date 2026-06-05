@extends('layouts.admin')

@section('content')

<h1>Edit Produk</h1>

<hr>

<form action="/products/update/{{ $product->id }}"
      method="POST">

    @csrf

    <div class="mb-3">

        <label>Nama Produk</label>

        <input type="text"
               name="product_name"
               class="form-control"
               value="{{ $product->product_name }}">

    </div>

    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="description"
                  class="form-control">{{ $product->description }}</textarea>

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="price"
               class="form-control"
               value="{{ $product->price }}">

    </div>

    <button class="btn btn-primary">
        Update
    </button>

</form>

@endsection