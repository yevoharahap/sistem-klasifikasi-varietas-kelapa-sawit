@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h4 class="fw-bold mb-4">

                Edit User

            </h4>



            <form
                action="{{ route('user.update', $user->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')



                <div class="mb-3">

                    <label class="form-label">

                        Nama

                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ $user->name }}"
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
                        value="{{ $user->email }}"
                        required
                    >

                </div>



                <div class="mb-3">

                    <label class="form-label">

                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                    >

                    <small class="text-muted">

                        Kosongkan jika tidak ingin mengganti password

                    </small>

                </div>



                <button
                    class="btn btn-primary"
                >

                    Update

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
