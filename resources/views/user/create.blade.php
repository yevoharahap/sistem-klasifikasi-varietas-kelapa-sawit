@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h4 class="fw-bold mb-4">

                Tambah User

            </h4>



            <form
                action="{{ route('user.store') }}"
                method="POST"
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



                <button
                    class="btn btn-primary"
                >

                    Simpan

                </button>



                <a
                    href="{{ route('user.index') }}"
                    class="btn btn-secondary"
                >

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection
