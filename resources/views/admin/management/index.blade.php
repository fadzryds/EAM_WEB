@extends('admin.layouts.app')

@section('title', 'Management')

@section('content')

<div class="management-page">

    <div class="management-breadcrumb">
        <span>Master Data</span>
        <span>/</span>
        <strong>Management</strong>
    </div>

    <div class="management-heading">
        <div>
            <h1>Management</h1>
            <p>Kelola data karyawan dan akun pengguna perusahaan.</p>
        </div>
    </div>

    {{-- Tab Navigation --}}
    <div class="management-tabs">

        <a href="{{ route('admin.employee.index') }}"
           class="management-tab {{ $tab === 'employee' ? 'active' : '' }}">
            Kelola Data Karyawan
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="management-tab {{ $tab === 'user' ? 'active' : '' }}">
            Kelola Data User
        </a>

    </div>

    {{-- Employee Content --}}
    @if($tab === 'employee')
        @include('admin.management.partials.employee-table')
    @endif

    {{-- User Content --}}
    @if($tab === 'user')
        @include('admin.management.partials.user-table')
    @endif

</div>

@endsection
