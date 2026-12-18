@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="user-crud-page">

    <div class="user-crud-breadcrumb">
        <a href="{{ route('admin.users.index') }}">Management</a>
        <span>/</span>
        <strong>Edit User</strong>
    </div>

    <div class="user-crud-heading">
        <div>
            <h1>Edit User</h1>
            <p>Perbarui akun {{ $user->username }}.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="user-form-card">
            <div class="user-form-card-heading">
                <h2>Informasi Akun</h2>
                <p>Ubah data akun pengguna sesuai kebutuhan.</p>
            </div>

            @include('admin.users.partials.form')

            <div class="user-form-footer">
                <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-light">
                    Batal
                </a>
                <button type="submit" class="user-btn user-btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

</div>
@endsection