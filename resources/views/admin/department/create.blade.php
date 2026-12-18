@extends('admin.layouts.app')

@section('title', 'Tambah Department')

@section('content')

<div class="department-page department-crud-page">

    <div class="department-heading">
        <div>
            <span class="department-eyebrow">Master Data / Department</span>
            <h1>Tambah Department</h1>
            <p>Tambahkan department baru ke dalam sistem.</p>
        </div>
    </div>

    <div class="department-form-card">

        <form action="{{ route('admin.departments.store') }}" method="POST">

            @csrf

            @include('admin.department.partials.form')

            <div class="department-form-actions">
                <a href="{{ route('admin.departments.index') }}"
                   class="department-button secondary">
                    Batal
                </a>

                <button type="submit" class="department-button primary">
                    Simpan Department
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
