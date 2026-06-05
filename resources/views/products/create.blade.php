@extends('layouts.admin')

@section('content')

<h1>Tambah Produk</h1>

<hr>

<form action="/products/store"
      method="POST">

    @csrf

    <div class="mb-3">

        <label>Nama Produk</label>

        <input type="text"
               name="product_name"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="description"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="price"
               class="form-control">

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection