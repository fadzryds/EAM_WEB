@extends('admin.layouts.app')

@section('title', 'Detail Department')

@section('content')

<div class="department-page department-crud-page">

    <div class="department-heading">
        <div>
            <span class="department-eyebrow">Master Data / Department</span>
            <h1>Detail Department</h1>
            <p>Informasi lengkap department perusahaan.</p>
        </div>

        <a href="{{ route('admin.departments.edit', $department->id) }}"
           class="department-button primary">
            Edit Department
        </a>
    </div>

    <div class="department-detail-card">

        <div class="department-detail-row">
            <span>Kode Department</span>
            <strong>{{ $department->kode_department }}</strong>
        </div>

        <div class="department-detail-row">
            <span>Nama Department</span>
            <strong>{{ $department->name }}</strong>
        </div>

        <div class="department-detail-row">
            <span>Deskripsi</span>
            <strong>{{ $department->deskripsi ?: '-' }}</strong>
        </div>

        <div class="department-detail-row">
            <span>Jumlah Karyawan</span>
            <strong>{{ $department->karyawan_count }}</strong>
        </div>

        <div class="department-detail-row">
            <span>Status</span>

            @if($department->is_active)
                <strong class="department-status active">Aktif</strong>
            @else
                <strong class="department-status inactive">Nonaktif</strong>
            @endif
        </div>

        <div class="department-detail-actions">
            <a href="{{ route('admin.departments.index') }}"
               class="department-button secondary">
                Kembali
            </a>
        </div>

    </div>

</div>

@endsection