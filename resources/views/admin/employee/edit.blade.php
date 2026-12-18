@extends('admin.layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="employee-crud-page">

    <div class="employee-crud-breadcrumb">
        <a href="{{ route('admin.employee.index') }}">Management</a>
        <span>/</span>
        <span>Karyawan</span>
        <span>/</span>
        <strong>Edit</strong>
    </div>

    <div class="employee-crud-heading">
        <div>
            <h1>Edit Karyawan</h1>
            <p>Perbarui informasi karyawan {{ $karyawan->nama }}.</p>
        </div>
        <a href="{{ route('admin.employee.index') }}" class="employee-btn employee-btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.employee.update', $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="employee-form-card">
            <div class="employee-form-card-heading">
                <h2>Informasi Karyawan</h2>
                <p>Ubah informasi sesuai data terbaru.</p>
            </div>

            @include('admin.employee.form')

            <div class="employee-form-footer">
                <a href="{{ route('admin.employee.index') }}" class="employee-btn employee-btn-light">
                    Batal
                </a>
                <button type="submit" class="employee-btn employee-btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

</div>
@endsection