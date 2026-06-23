@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Data User
            </h3>

            <p class="text-muted mb-0">
                Management data pengguna sistem
            </p>

        </div>



        <a
            href="{{ route('user.create') }}"
            class="btn btn-primary"
        >

            <i class="mdi mdi-plus"></i>

            Tambah User

        </a>

    </div>



    {{-- ALERT --}}
    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif



    {{-- CARD --}}
    <div class="card shadow-sm border-0">

        <div class="card-body">

            {{-- SEARCH --}}
            <form
                action="{{ route('user.index') }}"
                method="GET"
                class="mb-3"
            >

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau email..."
                        value="{{ request('search') }}"
                    >

                    <button class="btn btn-primary">

                        <i class="mdi mdi-magnify"></i>

                    </button>

                </div>

            </form>



            {{-- TABLE --}}
            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-light">

                        <tr>

                            <th width="60">
                                No
                            </th>

                            <th>
                                Nama
                            </th>

                            <th>
                                Email
                            </th>

                            <th width="180">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $i => $user)

                        <tr>

                            <td>

                                {{ $users->firstItem() + $i }}

                            </td>

                            <td>

                                {{ $user->name }}

                            </td>

                            <td>

                                {{ $user->email }}

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="{{ route('user.edit', $user->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >

                                        <i class="mdi mdi-pencil"></i>

                                    </a>



                                    <form
                                        action="{{ route('user.destroy', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus user ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-danger btn-sm"
                                        >

                                            <i class="mdi mdi-delete"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="4"
                                class="text-center text-muted"
                            >

                                Data user kosong

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>



            {{-- PAGINATION --}}
            <div class="mt-3">

                {{ $users->links() }}

            </div>

        </div>

    </div>

</div>

@endsection
