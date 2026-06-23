<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

<meta charset="UTF-8" />

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Login | Sistem Klasifikasi Kelapa Sawit
</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<link
    href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"
    rel="stylesheet"
>

<style>

body{

    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f4f7fb;
    font-family:'Segoe UI',sans-serif;

}

.login-wrapper{

    width:950px;
    max-width:95%;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
    display:flex;

}

.login-form{

    flex:1;
    padding:60px;

}

.login-banner{

    flex:1;
    background:
    linear-gradient(135deg,#4e73df,#1cc88a);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:60px;

}

.login-banner h2{

    font-weight:700;
    margin-bottom:20px;

}

.form-control{

    height:50px;
    border-radius:10px;

}

.btn-login{

    height:50px;
    border-radius:10px;
    background:
    linear-gradient(135deg,#4e73df,#1cc88a);
    border:none;
    font-weight:600;

}

.btn-login:hover{

    opacity:0.9;

}

.auth-link{

    color:white;
    text-decoration:none;
    border:2px solid white;
    padding:10px 20px;
    border-radius:50px;
    display:inline-block;
    margin-top:20px;
    transition:0.3s;

}

.auth-link:hover{

    background:white;
    color:#4e73df;

}

</style>

</head>

<body>

<div class="login-wrapper">

    {{-- FORM --}}
    <div class="login-form">

        <div class="text-center mb-4">

            <i
                class="mdi mdi-palm-tree"
                style="
                    font-size:70px;
                    color:#1cc88a;
                "
            ></i>

            <h2 class="fw-bold mt-2">
                Login
            </h2>

            <p class="text-muted">
                Sistem Klasifikasi Varietas Kelapa Sawit
            </p>

        </div>



        {{-- ERROR --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif



        <form
            method="POST"
            action="{{ route('login') }}"
        >

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    required
                >

            </div>



            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >

            </div>



            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                >

                <label
                    class="form-check-label"
                    for="remember"
                >

                    Ingat Saya

                </label>

            </div>



            <button
                type="submit"
                class="btn btn-login text-white w-100"
            >

                Login

            </button>

        </form>

    </div>



    {{-- BANNER --}}
    <div class="login-banner">

        <h2>

            Selamat Datang!

        </h2>

        <p>

            Sistem ini digunakan untuk melakukan
            klasifikasi varietas kelapa sawit
            menggunakan algoritma K-Nearest Neighbor (KNN).

        </p>

        <a
            href="{{ route('register') }}"
            class="auth-link"
        >

            Belum punya akun? Daftar

        </a>

    </div>

</div>

</body>
</html>
