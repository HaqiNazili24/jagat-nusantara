<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Jagat Nusantara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

    background:#2f3640;
    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

}

.login-box{

    width:420px;

    background:#353b48;

    padding:35px;

    border-radius:10px;

    border-top:4px solid #0d6efd;

    box-shadow:0 10px 25px rgba(0,0,0,0.4);

}

.login-title{

    text-align:center;
    color:white;

    font-size:42px;
    font-weight:bold;

}

.login-sub{

    text-align:center;
    color:#dcdde1;

    margin-bottom:25px;
}

.form-control{

    background:#2f3640;
    border:1px solid #57606f;
    color:white;

}

.form-control:focus{

    background:#2f3640;
    color:white;

}

.input-group-text{

    background:#2f3640;
    color:white;

    border:1px solid #57606f;

}

.btn-login{

    background:#0d6efd;
    border:none;

}

.btn-login:hover{

    background:#0b5ed7;

}

.website-link{

    color:#0d6efd;
    text-decoration:none;

}

.website-link:hover{

    color:white;

}

</style>

</head>
<body>

<div class="login-box">

    <div class="login-title">

        Login

    </div>

    <div class="login-sub">

        Sign in to start your session

    </div>

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    <form action="/login-proses" method="POST">

        @csrf

        <div class="input-group mb-3">

            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Email">

            <span class="input-group-text">

                <i class="fa fa-user"></i>

            </span>

        </div>

        <div class="input-group mb-3">

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Password">

            <span class="input-group-text">

                <i class="fa fa-lock"></i>

            </span>

        </div>

        <div class="row">

            <div class="col-6">

                <a href="/"
                   class="website-link">

                    Go To Website

                </a>

            </div>

            <div class="col-6 text-end">

                <button class="btn btn-primary btn-login">

                    Sign In

                </button>

            </div>

        </div>

    </form>

</div>

</body>
</html>