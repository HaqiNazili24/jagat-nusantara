@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="dashboard-banner">

        <h1>
            Welcome to Toko Beras Jagat Nusantara
        </h1>

    </div>

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="stat-card card-dark">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6>Total Beras</h6>

                        <h3>{{ $totalProduk }}</h3>

                    </div>

                    <div>

                        <i class="fa fa-box fa-3x"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card card-blue">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6>Pending Orders</h6>

                        <h3>{{ $totalOrder }}</h3>

                    </div>

                    <div>

                        <i class="fa fa-shopping-cart fa-3x"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card card-green">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6>Total Customer</h6>

                        <h3>{{ $totalCustomer }}</h3>

                    </div>

                    <div>

                        <i class="fa fa-users fa-3x"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow border-0">

        <div class="card-body text-center">

            <img src="/images/beras.jpg"
                 class="img-fluid"
                 style="height:320px; object-fit:contain;">

            <h3 class="mt-4">

                Sistem Penjualan Beras Online

            </h3>

            <p class="text-muted">

                Dashboard Administrator Toko Beras Jagat Nusantara

            </p>

        </div>

    </div>

</div>

@endsection