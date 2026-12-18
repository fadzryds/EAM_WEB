@extends('admin.layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
<div class="employee-crud-page">

    <div class="employee-crud-breadcrumb">
        <a href="{{ route('admin.employee.index') }}">Management</a>
        <span>/</span>
        <span>Karyawan</span>
        <span>/</span>
        <strong>Detail</strong>
    </div>

    <div class="employee-crud-heading">
        <div>
            <h1>Detail Karyawan</h1>
            <p>Informasi lengkap karyawan.</p>
        </div>

        <div class="employee-heading-actions">
            <a href="{{ route('admin.employee.index') }}" class="employee-btn employee-btn-light">
                Kembali
            </a>
            <a href="{{ route('admin.employee.edit', $karyawan->id) }}" class="employee-btn employee-btn-primary">
                Edit Karyawan
            </a>
        </div>
    </div>

    <div class="employee-detail-card">

        <div class="employee-detail-header">
            <div class="employee-avatar">
                {{ strtoupper(substr($karyawan->nama, 0, 1)) }}
            </div>

            <div>
                <h2>{{ $karyawan->nama }}</h2>
                <p>{{ $karyawan->jabatan }}</p>
                <span class="employee-detail-number">
                    {{ $karyawan->No_Karyawan ?: 'Nomor karyawan belum diisi' }}
                </span>
            </div>
        </div>

        <div class="employee-detail-section">
            <h3>Informasi Pribadi</h3>

            <div class="employee-detail-grid">
                <div>
                    <label>Nama Lengkap</label>
                    <p>{{ $karyawan->nama }}</p>
                </div>

                <div>
                    <label>Nomor Karyawan</label>
                    <p>{{ $karyawan->No_Karyawan ?: '-' }}</p>
                </div>

                <div>
                    <label>Jenis Kelamin</label>
                    <p>{{ $karyawan->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>

                <div>
                    <label>Tempat, Tanggal Lahir</label>
                    <p>
                        {{ $karyawan->tempat_lahir ?: '-' }},
                        {{ $karyawan->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <label>Agama</label>
                    <p>{{ $karyawan->agama ?: '-' }}</p>
                </div>

                <div>
                    <label>Nomor Telepon</label>
                    <p>{{ $karyawan->no_telepon ?: '-' }}</p>
                </div>

                <div class="employee-detail-full">
                    <label>Alamat</label>
                    <p>{{ $karyawan->alamat ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="employee-detail-section">
            <h3>Informasi Pekerjaan</h3>

            <div class="employee-detail-grid">
                <div>
                    <label>Department</label>
                    <p>{{ $karyawan->department?->name ?? '-' }}</p>
                </div>

                <div>
                    <label>Jabatan</label>
                    <p>{{ $karyawan->jabatan }}</p>
                </div>

                <div>
                    <label>Status Karyawan</label>
                    <p>{{ $karyawan->status?->nama_status ?? '-' }}</p>
                </div>

                <div>
                    <label>Akun User</label>
                    <p>{{ $karyawan->user?->username ?? 'Belum terhubung' }}</p>
                </div>

                <div>
                    <label>Email Akun</label>
                    <p>{{ $karyawan->user?->email ?? '-' }}</p>
                </div>

                <div>
                    <label>Role Akun</label>
                    <p>
                        @if($karyawan->user)
                            {{ $karyawan->user->getRawOriginal('role') }}
                        @else
                            -
                        @endif
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection