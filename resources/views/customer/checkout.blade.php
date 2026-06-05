<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Checkout</h1>

    <hr>

    <form action="/checkout-proses"
          method="POST">

        @csrf

        <div class="mb-3">

            <label>Alamat Pengiriman</label>

            <textarea name="delivery_address"
                      class="form-control"></textarea>

        </div>

        <div class="mb-3">

            <label>Metode Pembayaran</label>

            <select name="payment_method"
                    class="form-control">

                <option value="COD">
                    COD
                </option>

                <option value="Transfer Bank">
                    Transfer Bank
                </option>

            </select>

        </div>

        <button class="btn btn-success">

            Proses Checkout

        </button>

    </form>

</div>

</body>
</html>