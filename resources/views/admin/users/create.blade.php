@extends('admin.layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="user-crud-page">

    <div class="user-crud-breadcrumb">
        <a href="{{ route('admin.users.index') }}">Management</a>
        <span>/</span>
        <strong>Tambah User</strong>
    </div>

    <div class="user-crud-heading">
        <div>
            <h1>Tambah User</h1>
            <p>Buat akun pengguna baru untuk mengakses sistem.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="user-form-card">
            <div class="user-form-card-heading">
                <h2>Informasi Akun</h2>
                <p>Lengkapi informasi akun dan atur hak akses pengguna.</p>
            </div>

            @include('admin.users.partials.form')

            <div class="user-form-footer">
                <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-light">
                    Batal
                </a>
                <button type="submit" class="user-btn user-btn-primary">
                    Simpan User
                </button>
            </div>
        </div>
    </form>

</div>
@endsection