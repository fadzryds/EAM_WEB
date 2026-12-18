@extends('admin.layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="user-crud-page">

    <div class="user-crud-breadcrumb">
        <a href="{{ route('admin.users.index') }}">Management</a>
        <span>/</span>
        <strong>Detail User</strong>
    </div>

    <div class="user-crud-heading">
        <div>
            <h1>Detail User</h1>
            <p>Informasi akun dan hubungan karyawan.</p>
        </div>

        <div class="user-heading-actions">
            <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-light">
                Kembali
            </a>
            <a href="{{ route('admin.users.edit', $user->id) }}" class="user-btn user-btn-primary">
                Edit User
            </a>
        </div>
    </div>

    <div class="user-detail-card">

        <div class="user-detail-header">
            <div class="user-avatar">
                {{ strtoupper(substr($user->username, 0, 1)) }}
            </div>

            <div>
                <h2>{{ $user->username }}</h2>
                <p>{{ $user->email }}</p>
                <span class="user-role-badge">
                    {{ str($user->getRawOriginal('role'))->replace('_', ' ')->title() }}
                </span>
            </div>
        </div>

        <div class="user-detail-section">
            <h3>Informasi Akun</h3>

            <div class="user-detail-grid">
                <div>
                    <label>Username</label>
                    <p>{{ $user->username }}</p>
                </div>

                <div>
                    <label>Email</label>
                    <p>{{ $user->email }}</p>
                </div>

                <div>
                    <label>Role</label>
                    <p>{{ str($user->getRawOriginal('role'))->replace('_', ' ')->title() }}</p>
                </div>

                <div>
                    <label>Status Relasi</label>
                    <p>{{ $user->karyawan ? 'Terhubung dengan karyawan' : 'Belum terhubung' }}</p>
                </div>
            </div>
        </div>

        <div class="user-detail-section">
            <h3>Data Karyawan Terhubung</h3>

            @if($user->karyawan)
                <div class="user-detail-grid">
                    <div>
                        <label>Nama Karyawan</label>
                        <p>{{ $user->karyawan->nama }}</p>
                    </div>

                    <div>
                        <label>Nomor Karyawan</label>
                        <p>{{ $user->karyawan->No_Karyawan ?: '-' }}</p>
                    </div>

                    <div>
                        <label>Department</label>
                        <p>{{ $user->karyawan->department?->name ?? '-' }}</p>
                    </div>

                    <div>
                        <label>Jabatan</label>
                        <p>{{ $user->karyawan->jabatan }}</p>
                    </div>

                    <div>
                        <label>Status Karyawan</label>
                        <p>{{ $user->karyawan->status?->nama_status ?? '-' }}</p>
                    </div>
                </div>
            @else
                <p class="user-no-relation">
                    Akun ini belum terhubung dengan data karyawan.
                </p>
            @endif
        </div>

    </div>
</div>
@endsection