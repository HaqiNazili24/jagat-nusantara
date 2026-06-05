<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Cart</h1>

    <hr>

    <a href="/shop"
       class="btn btn-secondary mb-3">

       Kembali Belanja

    </a>

    <table class="table table-bordered">

        <tr>

            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Aksi</th>

        </tr>

        @php
            $grand_total = 0;
        @endphp

        @foreach($cart as $item)

        @php
            $total = $item->price * $item->quantity;
            $grand_total += $total;
        @endphp

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->product_name }}</td>

            <td>
                Rp {{ number_format($item->price) }}
            </td>

            <td>{{ $item->quantity }}</td>

            <td>
                Rp {{ number_format($total) }}
            </td>

            <td>

                <a href="/remove-cart/{{ $item->id }}"
                   class="btn btn-danger btn-sm">

                   Hapus

                </a>

            </td>

        </tr>

        @endforeach

    </table>

    <h3>
        Grand Total :
        Rp {{ number_format($grand_total) }}
    </h3>

    <a href="/checkout"
   class="btn btn-success">

   Checkout

</a>

</div>

</body>
</html>