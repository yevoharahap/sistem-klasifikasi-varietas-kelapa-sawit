<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Register | Sistem Klasifikasi Kelapa Sawit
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

.register-wrapper{

    width:950px;
    max-width:95%;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
    display:flex;

}

.register-form{

    flex:1;
    padding:60px;

}

.register-banner{

    flex:1;
    background:
    linear-gradient(135deg,#4e73df,#1cc88a);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:60px;

}

.form-control{

    height:50px;
    border-radius:10px;

}

.btn-register{

    height:50px;
    border-radius:10px;
    background:
    linear-gradient(135deg,#4e73df,#1cc88a);
    border:none;
    font-weight:600;

}

.auth-link{

    color:white;
    text-decoration:none;
    border:2px solid white;
    padding:10px 20px;
    border-radius:50px;
    display:inline-block;
    margin-top:20px;

}

.auth-link:hover{

    background:white;
    color:#4e73df;

}

</style>

</head>

<body>

<div class="register-wrapper">

    {{-- FORM --}}
    <div class="register-form">

        <div class="text-center mb-4">

            <i
                class="mdi mdi-account-plus"
                style="
                    font-size:70px;
                    color:#1cc88a;
                "
            ></i>

            <h2 class="fw-bold mt-2">

                Register

            </h2>

            <p class="text-muted">

                Buat akun baru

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
            action="{{ route('register') }}"
        >

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required
                >

            </div>



            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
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



            <div class="mb-4">

                <label class="form-label">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required
                >

            </div>



            <button
                type="submit"
                class="btn btn-register text-white w-100"
            >

                Register

            </button>

        </form>

    </div>



    {{-- BANNER --}}
    <div class="register-banner">

        <h2>

            Sistem Klasifikasi KNN

        </h2>

        <p>

            Daftarkan akun Anda untuk mengakses
            sistem klasifikasi varietas kelapa sawit.

        </p>

        <a
            href="{{ route('login') }}"
            class="auth-link"
        >

            Sudah punya akun? Login

        </a>

    </div>

</div>

</body>
</html>
