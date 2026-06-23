<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Sistem Klasifikasi Varietas Kelapa Sawit
    </title>

    {{-- BOOTSTRAP --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- MATERIAL DESIGN ICON --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"
    >

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- CHART JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- GOOGLE FONT --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{

            background:#f4f6f9;
            overflow-x:hidden;

        }

        /*
        |--------------------------------------------------------------------------
        | SIDEBAR
        |--------------------------------------------------------------------------
        */

        .sidebar{

            width:260px;
            min-height:100vh;

            position:fixed;
            top:0;
            left:0;
            z-index:1000;

            background:
                linear-gradient(
                    180deg,
                    #4e73df 0%,
                    #224abe 100%
                );

            color:white;

            box-shadow:
                0 0 30px rgba(0,0,0,0.1);

        }

        .sidebar-brand{

            padding:25px 20px;

            border-bottom:
                1px solid rgba(255,255,255,0.15);

        }

        .sidebar-brand h3{

            font-weight:700;
            margin-bottom:5px;

        }

        .sidebar-brand small{

            opacity:0.8;

        }

        .sidebar-menu{

            padding:20px 0;

        }

        .sidebar-title{

            padding:
                10px 25px;

            font-size:12px;
            font-weight:600;

            text-transform:uppercase;

            color:
                rgba(255,255,255,0.7);

        }

        .sidebar a{

            display:flex;
            align-items:center;
            gap:12px;

            padding:
                13px 25px;

            color:white;

            text-decoration:none;

            transition:0.3s;

            font-size:15px;
            font-weight:500;

            margin:
                4px 12px;

            border-radius:12px;

        }

        .sidebar a:hover{

            background:
                rgba(255,255,255,0.12);

            transform:
                translateX(4px);

        }

        .sidebar a.active{

            background:white;

            color:#4e73df;

            font-weight:600;

            box-shadow:
                0 5px 15px rgba(0,0,0,0.1);

        }

        .sidebar a i{

            font-size:20px;

        }

        /*
        |--------------------------------------------------------------------------
        | MAIN CONTENT
        |--------------------------------------------------------------------------
        */

        .main-wrapper{

            margin-left:260px;
            min-height:100vh;

        }

        /*
        |--------------------------------------------------------------------------
        | TOPBAR
        |--------------------------------------------------------------------------
        */

        .topbar{

            background:white;

            padding:
                18px 30px;

            display:flex;
            justify-content:space-between;
            align-items:center;

            box-shadow:
                0 2px 15px rgba(0,0,0,0.05);

            position:sticky;
            top:0;
            z-index:999;

        }

        .topbar-title h4{

            margin:0;
            font-weight:700;
            color:#333;

        }

        .topbar-title small{

            color:#888;

        }

        /*
        |--------------------------------------------------------------------------
        | USER PROFILE
        |--------------------------------------------------------------------------
        */

        .user-box{

            display:flex;
            align-items:center;
            gap:15px;

        }

        .user-profile{

            display:flex;
            align-items:center;
            gap:10px;

        }

        .user-avatar{

            width:42px;
            height:42px;

            border-radius:50%;

            background:
                linear-gradient(
                    135deg,
                    #4e73df,
                    #1cc88a
                );

            display:flex;
            align-items:center;
            justify-content:center;

            color:white;
            font-size:20px;

        }

        .logout-btn{

            border:none;

            background:#e74a3b;

            color:white;

            padding:
                8px 16px;

            border-radius:10px;

            transition:0.3s;

            font-size:14px;
            font-weight:500;

        }

        .logout-btn:hover{

            background:#c0392b;

        }

        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .content-area{

            padding:30px;

        }

        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .footer{

            background:white;

            padding:18px 30px;

            border-top:
                1px solid #eee;

            color:#777;

            font-size:14px;

        }

        /*
        |--------------------------------------------------------------------------
        | CARD
        |--------------------------------------------------------------------------
        */

        .card{

            border:none;
            border-radius:18px;

            overflow:hidden;

        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media(max-width:991px){

            .sidebar{

                width:100%;
                min-height:auto;

                position:relative;

            }

            .main-wrapper{

                margin-left:0;

            }

            .topbar{

                flex-direction:column;
                gap:15px;
                align-items:flex-start;

            }

        }

    </style>

</head>

<body>

<div class="d-flex">

    {{-- SIDEBAR --}}
    <div class="sidebar">

        {{-- BRAND --}}
        <div class="sidebar-brand">

            <h3>
                KNN Sawit
            </h3>

            <small>
                Sistem Klasifikasi Varietas
            </small>

        </div>



        {{-- MENU --}}
        <div class="sidebar-menu">

            {{-- MAIN --}}
            <div class="sidebar-title">
                Main Menu
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >

                <i class="mdi mdi-view-dashboard"></i>

                Dashboard

            </a>



            {{-- DATASET --}}
            <div class="sidebar-title">
                Dataset
            </div>

            <a
                href="{{ route('dataset.index') }}"
                class="{{ request()->routeIs('dataset.*') ? 'active' : '' }}"
            >

                <i class="mdi mdi-database"></i>

                Data Dataset

            </a>



            {{-- MACHINE LEARNING --}}
            <div class="sidebar-title">
                Machine Learning
            </div>

            <a
                href="{{ route('klasifikasi.index') }}"
                class="{{ request()->routeIs('klasifikasi.*') ? 'active' : '' }}"
            >

                <i class="mdi mdi-brain"></i>

                Training KNN

            </a>



            <a
                href="{{ route('klasifikasidatabaru.index') }}"
                class="{{ request()->routeIs('klasifikasidatabaru.*') ? 'active' : '' }}"
            >

                <i class="mdi mdi-chart-line"></i>

                Klasifikasi Baru

            </a>



            <a
                href="{{ route('models.index') }}"
                class="{{ request()->routeIs('models.*') ? 'active' : '' }}"
            >

                <i class="mdi mdi-cube-outline"></i>

                Model Machine Learning

            </a>



            {{-- REPORT --}}
            <div class="sidebar-title">
                Report
            </div>

            <a
                href="{{ route('hasil.index') }}"
                class="{{ request()->routeIs('hasil.*') ? 'active' : '' }}"
            >

                <i class="mdi mdi-file-document"></i>

                Hasil Klasifikasi

            </a>



            {{-- USER --}}
            <div class="sidebar-title">
                User Management
            </div>

            <a
                href="{{ route('user.index') }}"
            >

                <i class="mdi mdi-account-group"></i>

                Data User

            </a>

        </div>

    </div>



    {{-- MAIN WRAPPER --}}
    <div class="main-wrapper w-100">

        {{-- TOPBAR --}}
        <div class="topbar">

            <div class="topbar-title">

                <h4>
                    Sistem Klasifikasi Varietas Kelapa Sawit
                </h4>

                <small>
                    Metode K-Nearest Neighbor (KNN)
                </small>

            </div>



            <div class="user-box">

                {{-- USER --}}
                <div class="user-profile">

                    <div class="user-avatar">

                        <i class="mdi mdi-account"></i>

                    </div>

                    <div>

                        <div class="fw-semibold">

                            {{ auth()->user()->name }}

                        </div>

                        <small class="text-muted">

                            {{ auth()->user()->email }}

                        </small>

                    </div>

                </div>



                {{-- LOGOUT --}}
                <form
                    action="{{ route('logout') }}"
                    method="POST"
                >

                    @csrf

                    <button
                        type="submit"
                        class="logout-btn"
                    >

                        <i class="mdi mdi-logout"></i>

                        Logout

                    </button>

                </form>

            </div>

        </div>



        {{-- CONTENT --}}
        <div class="content-area">

            @yield('content')

        </div>



        {{-- FOOTER --}}
        <div class="footer d-flex justify-content-between">

            <div>

                © {{ date('Y') }}
                Sistem Klasifikasi Varietas Kelapa Sawit

            </div>

            <div>

                Teknik Informatika

            </div>

        </div>

    </div>

</div>



{{-- BOOTSTRAP JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
