<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>
            Toko Beras Jagat Nusantara
        </h2>

        <div>

            <a href="/cart"
               class="btn btn-primary">

               Cart

            </a>

            <a href="/customer-logout"
               class="btn btn-danger">

               Logout

            </a>

        </div>

    </div>

    <div class="row">

        @foreach($products as $product)

        <div class="col-md-4">

            <div class="card p-4 mb-4">

                <h4>{{ $product->product_name }}</h4>

                <p>{{ $product->description }}</p>

                <h5 class="mb-3">

                    Rp {{ number_format($product->price) }}

                </h5>

                <a href="/add-to-cart/{{ $product->id }}"
                   class="btn btn-success">

                   Add To Cart

                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>