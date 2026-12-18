@extends('admin.layouts.app')

@section('title', 'Edit Department')

@section('content')

<div class="department-page department-crud-page">

    <div class="department-heading">
        <div>
            <span class="department-eyebrow">Master Data / Department</span>
            <h1>Edit Department</h1>
            <p>Perbarui informasi department.</p>
        </div>
    </div>

    <div class="department-form-card">

        <form action="{{ route('admin.departments.update', $department->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            @include('admin.department.partials.form')

            <div class="department-form-actions">
                <a href="{{ route('admin.departments.index') }}"
                   class="department-button secondary">
                    Batal
                </a>

                <button type="submit" class="department-button primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection