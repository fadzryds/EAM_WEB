@extends('admin.layouts.app')

@section('title', 'Create Maintenance Request')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/maintenance/maintenance.css') }}">
@endpush

@section('content')

<div class="maintenance-form-page">

    <div class="maintenance-heading">
        <div>
            <span class="page-eyebrow">Repairs</span>
            <h1>Create Request</h1>
            <p>Buat tiket pemeriksaan atau perbaikan aset.</p>
        </div>

        <a href="{{ route('admin.maintenance.index') }}" class="btn-edit">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang kamu masukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.maintenance.store') }}"
          method="POST"
          id="maintenanceForm">
        @csrf

        <section class="form-card">
            <div class="form-section-heading">
                <h3>Request Information</h3>
                <p>Informasi utama tiket maintenance.</p>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="department_id">Department</label>
                    <select name="department_id" id="department_id" required>
                        <option value="">Pilih department</option>
                        @foreach ($department as $item)
                            <option value="{{ $item->id }}"
                                {{ old('department_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="karyawan_id">Pemohon</label>
                    <select name="karyawan_id" id="karyawan_id" required>
                        <option value="">Pilih pemohon</option>
                        @foreach ($karyawan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('karyawan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }} - {{ $item->jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="teknisi_id">Teknisi</label>
                    <select name="teknisi_id" id="teknisi_id" required>
                        <option value="">Pilih Teknisi</option>
                    
                        @foreach ($teknisi as $item)
                            <option value="{{ $item->id }}"
                                {{ old('teknisi_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }} - {{ $item->jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_pengajuan">Tanggal Pengajuan</label>
                    <input
                        type="date"
                        id="tanggal_pengajuan"
                        name="tanggal_pengajuan"
                        value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="jenis_maintenance">Jenis Maintenance</label>
                    <select name="jenis_maintenance" id="jenis_maintenance" required>
                        <option value="">Pilih jenis maintenance</option>
                        <option value="Repair" {{ old('jenis_maintenance') == 'Repair' ? 'selected' : '' }}>
                            Repair
                        </option>
                        <option value="Maintenance" {{ old('jenis_maintenance') == 'Maintenance' ? 'selected' : '' }}>
                            Maintenance
                        </option>
                        <option value="Inspection" {{ old('jenis_maintenance') == 'Inspection' ? 'selected' : '' }}>
                            Inspection
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status_id">Status Maintenance</label>
                    <select name="status_id" id="status_id" required>
                        <option value="">Pilih status</option>
                        @foreach ($statusMaintenance as $item)
                            <option value="{{ $item->id }}"
                                {{ old('status_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group form-group-full">
                    <label for="keluhan">Keluhan / Permasalahan</label>
                    <textarea
                        name="keluhan"
                        id="keluhan"
                        rows="3"
                        placeholder="Jelaskan permasalahan aset..."
                    >{{ old('keluhan') }}</textarea>
                </div>

                <div class="form-group form-group-full">
                    <label for="catatan">Catatan Tambahan</label>
                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="3"
                        placeholder="Catatan tambahan (opsional)..."
                    >{{ old('catatan') }}</textarea>
                </div>

            </div>
        </section>

        <section class="form-card">
            <div class="form-section-heading form-section-row">
                <div>
                    <h3>Asset Information</h3>
                    <p>Pilih satu atau beberapa aset yang akan diperiksa.</p>
                </div>

                <button type="button" class="btn-create" id="addAsset">
                    + Add Asset
                </button>
            </div>

            <div id="assetContainer">

                @php
                    $oldBarang = old('barang', [
                        [
                            'unit_aset_id' => '',
                            'tindakan' => '',
                            'keterangan' => ''
                        ]
                    ]);
                @endphp

                @foreach ($oldBarang as $index => $oldItem)
                    <div class="asset-form-row">

                        <div class="form-group">
                            <label>Nama Asset</label>
                            <select name="barang[{{ $index }}][unit_aset_id]" required>
                                <option value="">Pilih aset</option>
                                @foreach ($barang as $asset)
                                    <option value="{{ $asset->id }}"
                                        {{ ($oldItem['unit_aset_id'] ?? '') == $asset->id ? 'selected' : '' }}>
                                        {{ $asset->no_assets }} - {{ $asset->nama_barang }}
                                        ({{ $asset->nama_department ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tindakan</label>
                            <select name="barang[{{ $index }}][tindakan]" required>
                                <option value="">Pilih tindakan</option>
                                @foreach (['Pemeriksaan', 'Perbaikan', 'Penggantian', 'Pembersihan'] as $tindakan)
                                    <option value="{{ $tindakan }}"
                                        {{ ($oldItem['tindakan'] ?? '') == $tindakan ? 'selected' : '' }}>
                                        {{ $tindakan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <input
                                type="text"
                                name="barang[{{ $index }}][keterangan]"
                                value="{{ $oldItem['keterangan'] ?? '' }}"
                                placeholder="Keterangan aset"
                            >
                        </div>

                        <button type="button"
                                class="btn-remove-asset"
                                onclick="removeAsset(this)"
                                title="Hapus aset">
                            &times;
                        </button>

                    </div>
                @endforeach

            </div>

        </section>

        <div class="form-actions">
            <a href="{{ route('admin.maintenance.index') }}" class="btn-cancel">
                Cancel
            </a>

            <button type="submit" class="btn-submit">
                Save Request
            </button>
        </div>

    </form>

</div>

<script>
    let assetIndex = {{ count($oldBarang) }};

    document.getElementById('addAsset').addEventListener('click', function () {
        const container = document.getElementById('assetContainer');

        const row = document.createElement('div');
        row.className = 'asset-form-row';

        row.innerHTML = `
            <div class="form-group">
                <label>Nama Asset</label>
                <select name="barang[${assetIndex}][unit_aset_id]" required>
                    <option value="">Pilih aset</option>
                    @foreach ($barang as $asset)
                        <option value="{{ $asset->id }}">
                            {{ $asset->no_assets }} - {{ $asset->nama_barang }}
                            ({{ $asset->nama_department ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tindakan</label>
                <select name="barang[${assetIndex}][tindakan]" required>
                    <option value="">Pilih tindakan</option>
                    <option value="Pemeriksaan">Pemeriksaan</option>
                    <option value="Perbaikan">Perbaikan</option>
                    <option value="Penggantian">Penggantian</option>
                    <option value="Pembersihan">Pembersihan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <input type="text"
                       name="barang[${assetIndex}][keterangan]"
                       placeholder="Keterangan aset">
            </div>

            <button type="button"
                    class="btn-remove-asset"
                    onclick="removeAsset(this)">
                &times;
            </button>
        `;

        container.appendChild(row);
        assetIndex++;
    });

    function removeAsset(button) {
        const container = document.getElementById('assetContainer');

        if (container.querySelectorAll('.asset-form-row').length <= 1) {
            alert('Minimal harus ada satu aset.');
            return;
        }

        button.closest('.asset-form-row').remove();
    }
</script>

@endsection