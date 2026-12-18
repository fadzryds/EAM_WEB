@extends('admin.layouts.app')

@section('content')
<div class="instalasi-page">
    <div class="instalasi-header">
        <div>
            <h1>Tambah Tiket Instalasi</h1>
            <p>Buat tiket pekerjaan instalasi untuk customer.</p>
        </div>

        <a href="{{ route('admin.instalasi.index') }}" class="btn-instalasi btn-reset">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert-instalasi alert-error">
            <strong>Periksa kembali data yang diisi:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.instalasi.store') }}" method="POST">
        @csrf

        <div class="instalasi-card form-card">
            <div class="form-section-title">Informasi Instalasi</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Customer <span>*</span></label>
                    <input type="text" name="customer" value="{{ old('customer') }}"
                           placeholder="Nama customer" required>
                </div>

                <div class="form-group">
                    <label>Petugas Instalasi</label>
                
                    <select name="karyawan_id">
                        <option value="">Pilih petugas teknisi</option>
                
                        @forelse($karyawanList as $karyawan)
                            <option value="{{ $karyawan->id }}"
                                {{ old('karyawan_id') == $karyawan->id ? 'selected' : '' }}>
                                {{ $karyawan->nama }} - {{ $karyawan->jabatan }}
                            </option>
                        @empty
                            <option value="" disabled>
                                Belum ada karyawan dengan jabatan Teknisi
                            </option>
                        @endforelse
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Instalasi <span>*</span></label>
                    <input type="datetime-local" name="tanggal_instalasi"
                           value="{{ old('tanggal_instalasi') }}" required>
                </div>

                <div class="form-group">
                    <label>Jenis Pekerjaan</label>
                    <input type="text" name="jenis_pekerjaan"
                           value="{{ old('jenis_pekerjaan') }}"
                           placeholder="Contoh: Instalasi perangkat jaringan">
                </div>

                <div class="form-group form-full">
                    <label>Alamat Instalasi <span>*</span></label>
                    <textarea name="alamat" rows="3" required
                              placeholder="Alamat lengkap lokasi instalasi">{{ old('alamat') }}</textarea>
                </div>

                <div class="form-group form-full">
                    <label>Keluhan / Permintaan</label>
                    <textarea name="keluhan" rows="3"
                              placeholder="Tuliskan keluhan atau permintaan customer">{{ old('keluhan') }}</textarea>
                </div>

                <div class="form-group form-full">
                    <label>Catatan</label>
                    <textarea name="catatan" rows="3"
                              placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="instalasi-card form-card">
            <div class="form-section-title">
                Pilih Unit Aset
                <span class="form-subtitle">Pilih satu atau beberapa unit yang akan diinstalasi.</span>
            </div>

            <div class="unit-selection">
                @forelse($units as $unit)
                    <label class="unit-option {{ !$unit->can_select ? 'unit-disabled' : '' }}">

                        <input
                            type="checkbox"
                            name="unit_aset_ids[]"
                            value="{{ $unit->id }}"
                            {{ in_array(
                                (int) $unit->id,
                                array_map('intval', (array) old('unit_aset_ids', [])),
                                true
                            ) ? 'checked' : '' }}
                            {{ !$unit->can_select ? 'disabled' : '' }}
                        >

                        <span class="unit-option-content">
                            <strong>{{ $unit->no_assets }}</strong>

                            <span>
                                {{ $unit->barang->nama_barang ?? '-' }}
                            </span>

                            <small>
                                {{ $unit->department->name ?? '-' }}
                                · {{ $unit->status->nama_status ?? '-' }}
                            </small>

                            <small class="unit-availability">
                                {{ $unit->availability_label }}
                            </small>
                        </span>
                    </label>
                @empty
                    <div class="empty-table">
                        Belum ada unit aset yang terdaftar.
                    </div>
                @endforelse
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.instalasi.index') }}" class="btn-instalasi btn-reset">Batal</a>
            <button
                type="submit"
                class="btn-instalasi btn-primary"
                {{ !$units->contains('can_select', true) ? 'disabled' : '' }}
            >
                Simpan Tiket Instalasi
            </button>
        </div>
    </form>
</div>
@endsection