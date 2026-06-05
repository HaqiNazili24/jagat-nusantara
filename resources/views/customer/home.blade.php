<!DOCTYPE html>
<html>
<head>
    <title>Toko Beras Jagat Nusantara</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            font-family:Arial;
        }

        .hero{
            background:#14532d;
            color:white;
            padding:100px 20px;
            text-align:center;
        }

        .hero h1{
            font-size:50px;
            font-weight:bold;
        }

        .section{
            padding:70px 0;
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

        footer{
            background:#14532d;
            color:white;
            text-align:center;
            padding:20px;
        }

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">

    <div class="container">

        <a class="navbar-brand"
           href="/">

           Jagat Nusantara

        </a>

        <div>

            <a href="/customer-login"
               class="btn btn-light">

               Login

            </a>

            <a href="/register"
               class="btn btn-warning">

               Register

            </a>

        </div>

    </div>

</nav>

<div class="hero">

    <h1>
        Toko Beras Jagat Nusantara
    </h1>

    <p class="mt-3">

        Menyediakan Beras Berkualitas
        Dengan Harga Terjangkau

    </p>

    <a href="/shop"
       class="btn btn-light btn-lg mt-3">

       Belanja Sekarang

    </a>

</div>

<div class="container section">

    <h2 class="text-center mb-5">

        Produk Unggulan

    </h2>

    <div class="row">

        @foreach($products as $product)

        <div class="col-md-4">

            <div class="card p-4 mb-4">

                <h4>{{ $product->product_name }}</h4>

                <p>{{ $product->description }}</p>

                <h5>

                    Rp {{ number_format($product->price) }}

                </h5>

            </div>

        </div>

        @endforeach

    </div>

</div>

<div class="container section">

    <div class="row">

        <div class="col-md-6">

            <h2>
                Tentang Kami
            </h2>

            <p>

                Toko Beras Jagat Nusantara adalah
                toko yang menyediakan berbagai jenis
                beras berkualitas untuk kebutuhan
                masyarakat dengan harga terbaik.

            </p>

        </div>

        <div class="col-md-6">

            <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?q=80&w=1200&auto=format&fit=crop"
                 class="img-fluid rounded">

        </div>

    </div>

</div>

<footer>

    © 2026 Toko Beras Jagat Nusantara

</footer>

</body>
</html>