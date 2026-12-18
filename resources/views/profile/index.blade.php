@extends('admin.layouts.app')

@section('title', 'Pengaturan Profil - EAM JDN')

@section('content')

<div class="profile-page">

    {{-- HEADER --}}
    <div class="profile-page-header">
        <div>
            <span class="profile-eyebrow">ACCOUNT SETTINGS</span>
            <h1>Pengaturan Profil</h1>
            <p>Kelola informasi pribadi, email, dan keamanan akun Anda.</p>
        </div>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="profile-alert profile-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="profile-alert profile-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="profile-alert profile-alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-layout">

        {{-- LEFT SIDEBAR --}}
        <aside class="profile-sidebar">

            <div class="profile-card profile-identity-card">

                <span class="profile-label">PROFILE</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr($user->karyawan->nama ?? $user->username, 0, 1)) }}
                </div>

                <h2>{{ $user->karyawan->nama ?? $user->username }}</h2>

                <span class="profile-role">
                    {{ $user->role instanceof \BackedEnum ? $user->role->value : $user->role }}
                </span>

                <div class="profile-identity-email">
                    {{ $user->email }}
                </div>

            </div>

            <div class="profile-card profile-role-card">

                <div class="profile-shield">
                    <span>✓</span>
                </div>

                <h3>Informasi Akun</h3>

                <p>
                    Informasi akun dan data pekerjaan Anda dikelola
                    melalui sistem EAM Java Digital Nusantara.
                </p>

                <div class="profile-role-info">
                    <span>Department</span>
                    <strong>
                        {{ $user->karyawan->department->name ?? 'Belum ditentukan' }}
                    </strong>
                </div>

                <div class="profile-role-info">
                    <span>Jabatan</span>
                    <strong>
                        {{ $user->karyawan->jabatan ?? 'Belum ditentukan' }}
                    </strong>
                </div>

            </div>

        </aside>

        {{-- RIGHT CONTENT --}}
        <div class="profile-main">

            {{-- PERSONAL DETAILS --}}
            <section class="profile-card">

                <div class="profile-section-header">
                    <div>
                        <h2>Personal Details</h2>
                        <p>Perbarui informasi pribadi Anda.</p>
                    </div>

                    <span class="profile-section-tag">Edit Profile</span>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="profile-form-grid">

                        <div class="profile-field">
                            <label>Nama Lengkap</label>
                            <input type="text"
                                   name="nama"
                                   value="{{ old('nama', $user->karyawan->nama ?? '') }}"
                                   required>
                        </div>

                        <div class="profile-field">
                            <label>Username</label>
                            <input type="text"
                                   value="{{ $user->username }}"
                                   readonly>
                        </div>

                        <div class="profile-field">
                            <label>Nomor Karyawan</label>
                            <input type="text"
                                   value="{{ $user->karyawan->No_Karyawan ?? '-' }}"
                                   readonly>
                        </div>

                        <div class="profile-field">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L"
                                    @selected(old('jenis_kelamin', $user->karyawan->jenis_kelamin ?? '') == 'L')>
                                    Laki-laki
                                </option>
                                <option value="P"
                                    @selected(old('jenis_kelamin', $user->karyawan->jenis_kelamin ?? '') == 'P')>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div class="profile-field">
                            <label>Tempat Lahir</label>
                            <input type="text"
                                   name="tempat_lahir"
                                   value="{{ old('tempat_lahir', $user->karyawan->tempat_lahir ?? '') }}">
                        </div>

                        <div class="profile-field">
                            <label>Tanggal Lahir</label>
                            <input type="date"
                                   name="tanggal_lahir"
                                   value="{{ old('tanggal_lahir', $user->karyawan?->tanggal_lahir?->format('Y-m-d')) }}">
                        </div>

                        <div class="profile-field">
                            <label>Agama</label>
                            <input type="text"
                                   name="agama"
                                   value="{{ old('agama', $user->karyawan->agama ?? '') }}">
                        </div>

                        <div class="profile-field">
                            <label>Nomor Telepon</label>
                            <input type="text"
                                   name="no_telepon"
                                   value="{{ old('no_telepon', $user->karyawan->no_telepon ?? '') }}">
                        </div>

                        <div class="profile-field">
                            <label>Department</label>
                            <input type="text"
                                   value="{{ $user->karyawan->department->name ?? '-' }}"
                                   readonly>
                        </div>

                        <div class="profile-field">
                            <label>Jabatan</label>
                            <input type="text"
                                   value="{{ $user->karyawan->jabatan ?? '-' }}"
                                   readonly>
                        </div>

                        <div class="profile-field">
                            <label>Status Karyawan</label>
                            <input type="text"
                                   value="{{ $user->karyawan->status->nama_status ?? '-' }}"
                                   readonly>
                        </div>

                        <div class="profile-field profile-field-full">
                            <label>Alamat</label>
                            <textarea name="alamat" rows="3">{{ old('alamat', $user->karyawan->alamat ?? '') }}</textarea>
                        </div>

                    </div>

                    <div class="profile-form-footer">
                        <button type="submit" class="profile-save-button">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </section>

            {{-- SECURITY GRID --}}
            <div class="profile-security-grid">

                {{-- CHANGE PASSWORD --}}
                <section class="profile-card">

                    <div class="profile-section-header">
                        <div>
                            <h2>Reset Password</h2>
                            <p>Perbarui password untuk menjaga keamanan akun.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="profile-field">
                            <label>Password Saat Ini</label>
                            <input type="password"
                                   name="current_password"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <div class="profile-field">
                            <label>Password Baru</label>
                            <input type="password"
                                   name="password"
                                   autocomplete="new-password"
                                   required>
                        </div>

                        <div class="profile-field">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password"
                                   name="password_confirmation"
                                   autocomplete="new-password"
                                   required>
                        </div>

                        <button type="submit" class="profile-save-button">
                            Ubah Password
                        </button>

                    </form>

                </section>

                {{-- CHANGE EMAIL --}}
                <section class="profile-card">

                    <div class="profile-section-header">
                        <div>
                            <h2>Update Email</h2>
                            <p>Gunakan email aktif untuk akun Anda.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.email.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="profile-field">
                            <label>Email Saat Ini</label>
                            <input type="email"
                                   value="{{ $user->email }}"
                                   readonly>
                        </div>

                        <div class="profile-field">
                            <label>Email Baru</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="Masukkan email baru"
                                   required>
                        </div>

                        <div class="profile-field">
                            <label>Password Saat Ini</label>
                            <input type="password"
                                   name="current_password"
                                   autocomplete="current-password"
                                   placeholder="Konfirmasi password"
                                   required>
                        </div>

                        <button type="submit" class="profile-save-button">
                            Ubah Email
                        </button>

                    </form>

                </section>

            </div>

        </div>

    </div>

</div>

@endsection