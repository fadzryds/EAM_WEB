@extends('admin.layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="employee-crud-page">

    <div class="employee-crud-breadcrumb">
        <a href="{{ route('admin.employee.index') }}">Management</a>
        <span>/</span>
        <span>Karyawan</span>
        <span>/</span>
        <strong>Tambah</strong>
    </div>

    <div class="employee-crud-heading">
        <div>
            <h1>Tambah Karyawan</h1>
            <p>Tambahkan informasi karyawan baru ke dalam sistem.</p>
        </div>
        <a href="{{ route('admin.employee.index') }}" class="employee-btn employee-btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.employee.store') }}" method="POST">
        @csrf

        <div class="employee-form-card">
            <div class="employee-form-card-heading">
                <h2>Informasi Karyawan</h2>
                <p>Lengkapi informasi karyawan di bawah ini.</p>
            </div>

            @include('admin.employee.form')

            <div class="employee-form-footer">
                <a href="{{ route('admin.employee.index') }}" class="employee-btn employee-btn-light">
                    Batal
                </a>
                <button type="submit" class="employee-btn employee-btn-primary">
                    Simpan Karyawan
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
