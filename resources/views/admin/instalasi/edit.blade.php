@extends('admin.layouts.app')

@section('content')
@php
    $selectedUnitIds = old(
        'unit_aset_ids',
        $instalasi->details->pluck('unit_aset_id')->toArray()
    );
@endphp

<div class="instalasi-page">
    <div class="instalasi-header">
        <div>
            <h1>Edit Tiket Instalasi</h1>
            <p>{{ $instalasi->nomor_tiket }}</p>
        </div>

        <a href="{{ route('admin.instalasi.show', $instalasi->id) }}"
           class="btn-instalasi btn-reset">Kembali</a>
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

    <form action="{{ route('admin.instalasi.update', $instalasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="instalasi-card form-card">
            <div class="form-section-title">Informasi Instalasi</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nomor Tiket</label>
                    <input type="text" value="{{ $instalasi->nomor_tiket }}" disabled>
                </div>

                <div class="form-group">
                    <label>Customer <span>*</span></label>
                    <input type="text" name="customer"
                           value="{{ old('customer', $instalasi->customer) }}" required>
                </div>

                <div class="form-group">
                    <label>Petugas Instalasi</label>
                    <select name="karyawan_id">
                        <option value="">Pilih petugas</option>
                        @foreach($karyawanList as $karyawan)
                            <option value="{{ $karyawan->id }}"
                                {{ old('karyawan_id', $instalasi->karyawan_id) == $karyawan->id ? 'selected' : '' }}>
                                {{ $karyawan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Instalasi <span>*</span></label>
                    <input type="datetime-local" name="tanggal_instalasi"
                           value="{{ old('tanggal_instalasi', $instalasi->tanggal_instalasi ? $instalasi->tanggal_instalasi->format('Y-m-d\TH:i') : '') }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Jenis Pekerjaan</label>
                    <input type="text" name="jenis_pekerjaan"
                           value="{{ old('jenis_pekerjaan', $instalasi->jenis_pekerjaan) }}">
                </div>

                <div class="form-group">
                    <label>Status Instalasi <span>*</span></label>
                    <select name="status_id" required>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}"
                                {{ old('status_id', $instalasi->status_id) == $status->id ? 'selected' : '' }}>
                                {{ $status->nama_status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group form-full">
                    <label>Alamat Instalasi <span>*</span></label>
                    <textarea name="alamat" rows="3" required>{{ old('alamat', $instalasi->alamat) }}</textarea>
                </div>

                <div class="form-group form-full">
                    <label>Keluhan / Permintaan</label>
                    <textarea name="keluhan" rows="3">{{ old('keluhan', $instalasi->keluhan) }}</textarea>
                </div>

                <div class="form-group form-full">
                    <label>Catatan</label>
                    <textarea name="catatan" rows="3">{{ old('catatan', $instalasi->catatan) }}</textarea>
                </div>
            </div>
        </div>

        <div class="instalasi-card form-card">
            <div class="form-section-title">
                Unit Aset
                <span class="form-subtitle">Centang unit yang termasuk dalam tiket ini.</span>
            </div>

            <div class="unit-selection">
                @forelse($units as $unit)
                    <label class="unit-option">
                        <input type="checkbox" name="unit_aset_ids[]"
                               value="{{ $unit->id }}"
                               {{ in_array($unit->id, $selectedUnitIds) ? 'checked' : '' }}>

                        <span class="unit-option-content">
                            <strong>{{ $unit->no_assets }}</strong>
                            <span>{{ $unit->barang->nama_barang ?? '-' }}</span>
                            <small>{{ $unit->department->name ?? '-' }}</small>
                        </span>
                    </label>
                @empty
                    <div class="empty-table">
                        Tidak ada unit aset tersedia.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.instalasi.show', $instalasi->id) }}"
               class="btn-instalasi btn-reset">Batal</a>
            <button type="submit" class="btn-instalasi btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection