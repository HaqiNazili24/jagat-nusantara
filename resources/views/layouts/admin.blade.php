<!DOCTYPE html>
<html>
<head>

    <title>Admin Panel | Jagat Nusantara</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    margin:0;
    background:#f1f5f9;
    font-family:Arial, sans-serif;
}

/* SIDEBAR */

.sidebar{

    width:250px;
    height:100vh;

    position:fixed;
    left:0;
    top:0;

    background:#1f2937;
    color:white;

}

.logo{

    padding:20px;
    text-align:center;

    font-size:22px;
    font-weight:bold;

    background:#111827;
}

.menu-title{

    color:#9ca3af;

    padding:15px 20px 5px;
    font-size:13px;
    text-transform:uppercase;
}

.sidebar a{

    display:block;

    color:white;
    text-decoration:none;

    padding:12px 20px;

    transition:0.3s;
}

.sidebar a:hover{

    background:#374151;
    padding-left:30px;
}

.sidebar i{

    width:25px;
}

/* CONTENT */

.main{

    margin-left:250px;
}

.topbar{

    background:#374151;

    color:white;

    padding:15px 25px;

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.admin-name{

    background:white;
    color:#111827;

    padding:8px 15px;

    border-radius:20px;

    font-size:14px;
    font-weight:bold;
}

.content{

    padding:30px;
}

.dashboard-banner{

    background:#facc15;

    padding:20px;

    border-radius:10px;

    margin-bottom:20px;
}

.dashboard-banner h1{

    margin:0;
    font-size:40px;
}

.stat-card{

    color:white;

    border-radius:8px;

    padding:20px;

    margin-bottom:15px;
}

.card-blue{
    background:#0ea5e9;
}

.card-green{
    background:#22c55e;
}

.card-dark{
    background:#374151;
}

</style>

</head>

<body>

<div class="sidebar">

    <div class="logo">

        Jagat Nusantara

    </div>

    <div class="menu-title">

        Main Menu

    </div>

    <a href="/dashboard">

        <i class="fa fa-home"></i>
        Dashboard

    </a>

    <a href="/products">

        <i class="fa fa-box"></i>
        Daftar Beras

    </a>

    <a href="/inventory">

        <i class="fa fa-warehouse"></i>
        Inventory List

    </a>

    <a href="/orders">

        <i class="fa fa-shopping-cart"></i>
        Order List

    </a>

    <a href="/reports">

        <i class="fa fa-chart-line"></i>
        Sales Report

    </a>

    <div class="menu-title">

        Account

    </div>

    <a href="/logout">

        <i class="fa fa-sign-out-alt"></i>
        Logout

    </a>

</div>

<div class="main">

    <div class="topbar">

        <div>

            Toko Beras Jagat Nusantara - Admin

        </div>

        <div class="admin-name">

            {{ session('nama') }}

        </div>

    </div>

    <div class="content">

        @yield('content')

    </div>

</div>

</body>
</html>