
@extends('admin.layouts.app')

@section('title', 'Edit Maintenance Request')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/maintenance/maintenance.css') }}">
@endpush

@section('content')

<div class="maintenance-form-page">

    <div class="maintenance-heading">
        <div>
            <span class="page-eyebrow">Repairs / Edit</span>
            <h1>Edit Request</h1>
            <p>Perbarui informasi tiket dan status maintenance.</p>
        </div>

        <a href="{{ route('admin.maintenance.show', $maintenance->maintenance_id) }}"
           class="btn-edit">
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

    <form action="{{ route('admin.maintenance.update', $maintenance->maintenance_id) }}"
          method="POST"
          id="maintenanceForm">
        @csrf
        @method('PUT')

        {{-- REQUEST INFORMATION --}}
        <section class="form-card">
            <div class="form-section-heading">
                <h3>Request Information</h3>
                <p>Nomor tiket tidak dapat diubah.</p>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nomor Tiket</label>
                    <input type="text"
                           value="{{ $maintenance->nomor_tiket }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="department_id">Department</label>
                    <select name="department_id" id="department_id" required>
                        <option value="">Pilih Department</option>
                        @foreach ($department as $item)
                            <option value="{{ $item->id }}"
                                {{ old('department_id', $maintenance->department_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="karyawan_id">Pemohon</label>
                    <select name="karyawan_id" id="karyawan_id" required>
                        <option value="">Pilih Pemohon</option>
                        @foreach ($karyawan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('karyawan_id', $maintenance->karyawan_id) == $item->id ? 'selected' : '' }}>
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
                                {{ old('teknisi_id', $maintenance->teknisi_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }} - {{ $item->jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_pengajuan">Tanggal Pengajuan</label>
                    <input type="date"
                           name="tanggal_pengajuan"
                           id="tanggal_pengajuan"
                           value="{{ old('tanggal_pengajuan',
                               $maintenance->tanggal_pengajuan
                                   ? \Carbon\Carbon::parse($maintenance->tanggal_pengajuan)->format('Y-m-d')
                                   : '') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="jenis_maintenance">Jenis Maintenance</label>
                    <select name="jenis_maintenance" id="jenis_maintenance" required>
                        <option value="">Pilih Jenis Maintenance</option>
                        @foreach (['Repair', 'Maintenance', 'Inspection'] as $jenis)
                            <option value="{{ $jenis }}"
                                {{ old('jenis_maintenance', $maintenance->jenis_maintenance) == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status_id">Status Maintenance</label>
                    <select name="status_id" id="status_id" required>
                        <option value="">Pilih Status</option>
                        @foreach ($statusMaintenance as $item)
                            <option value="{{ $item->id }}"
                                {{ old('status_id', $maintenance->status_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group form-group-full">
                    <label for="keluhan">Keluhan / Permasalahan</label>
                    <textarea name="keluhan"
                              id="keluhan"
                              rows="3">{{ old('keluhan', $maintenance->keluhan) }}</textarea>
                </div>

                <div class="form-group form-group-full">
                    <label for="catatan">Catatan Tambahan</label>
                    <textarea name="catatan"
                              id="catatan"
                              rows="3">{{ old('catatan', $maintenance->catatan) }}</textarea>
                </div>

            </div>
        </section>

        {{-- ASSET INFORMATION --}}
        <section class="form-card">
            <div class="form-section-heading form-section-row">
                <div>
                    <h3>Asset Information</h3>
                    <p>Pilih unit aset sesuai department yang dipilih.</p>
                </div>

                <button type="button" class="btn-create" id="addAsset">
                    + Add Asset
                </button>
            </div>

            <div id="assetContainer">

                @foreach ($details as $index => $detail)
                    <div class="asset-form-row">

                        <div class="form-group">
                            <label>Nomor Aset - Nama Aset</label>
                            <select name="barang[{{ $index }}][unit_aset_id]"
                                    class="asset-select"
                                    required>
                                <option value="">Pilih Aset</option>

                                @foreach ($barang as $asset)
                                    @if ($asset->department_id == old('department_id', $maintenance->department_id))
                                        <option value="{{ $asset->id }}"
                                            {{ $detail->unit_aset_id == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->no_assets }} - {{ $asset->nama_barang }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tindakan</label>
                            <select name="barang[{{ $index }}][tindakan]" required>
                                <option value="">Pilih Tindakan</option>
                                @foreach (['Pemeriksaan', 'Perbaikan', 'Penggantian', 'Pembersihan'] as $tindakan)
                                    <option value="{{ $tindakan }}"
                                        {{ $detail->tindakan == $tindakan ? 'selected' : '' }}>
                                        {{ $tindakan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text"
                                   name="barang[{{ $index }}][keterangan]"
                                   value="{{ $detail->keterangan }}">
                        </div>

                        <button type="button"
                                class="btn-remove-asset"
                                onclick="removeAsset(this)">
                            &times;
                        </button>

                    </div>
                @endforeach

            </div>
        </section>

        <div class="form-actions">
            <a href="{{ route('admin.maintenance.show', $maintenance->maintenance_id) }}"
               class="btn-cancel">
                Cancel
            </a>

            <button type="submit" class="btn-submit">
                Update Request
            </button>
        </div>

    </form>

</div>

<script>
    let assetIndex = {{ count($details) }};

    // Data unit aset dari controller.
    const assets = @json($barang);

    const departmentSelect = document.getElementById('department_id');
    const assetContainer = document.getElementById('assetContainer');

    function populateAssetSelect(select, selectedId = '') {
        const departmentId = departmentSelect.value;

        select.innerHTML = '<option value="">Pilih Aset</option>';

        if (!departmentId) {
            return;
        }

        assets.forEach(asset => {
            if (String(asset.department_id) !== String(departmentId)) {
                return;
            }

            const option = document.createElement('option');
            option.value = asset.id;
            option.textContent = asset.no_assets + ' - ' + asset.nama_barang;

            if (String(asset.id) === String(selectedId)) {
                option.selected = true;
            }

            select.appendChild(option);
        });
    }

    // Filter aset ketika department diganti.
    departmentSelect.addEventListener('change', function () {
        assetContainer.querySelectorAll('.asset-select').forEach(select => {
            populateAssetSelect(select);
        });
    });

    // Tambahkan baris aset baru.
    document.getElementById('addAsset').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'asset-form-row';

        const assetGroup = document.createElement('div');
        assetGroup.className = 'form-group';

        const assetLabel = document.createElement('label');
        assetLabel.textContent = 'Nomor Aset - Nama Aset';

        const assetSelect = document.createElement('select');
        assetSelect.name = `barang[${assetIndex}][unit_aset_id]`;
        assetSelect.className = 'asset-select';
        assetSelect.required = true;

        assetGroup.appendChild(assetLabel);
        assetGroup.appendChild(assetSelect);

        const actionGroup = document.createElement('div');
        actionGroup.className = 'form-group';

        const actionLabel = document.createElement('label');
        actionLabel.textContent = 'Tindakan';

        const actionSelect = document.createElement('select');
        actionSelect.name = `barang[${assetIndex}][tindakan]`;
        actionSelect.required = true;

        actionSelect.innerHTML = `
            <option value="">Pilih Tindakan</option>
            <option value="Pemeriksaan">Pemeriksaan</option>
            <option value="Perbaikan">Perbaikan</option>
            <option value="Penggantian">Penggantian</option>
            <option value="Pembersihan">Pembersihan</option>
        `;

        actionGroup.appendChild(actionLabel);
        actionGroup.appendChild(actionSelect);

        const descriptionGroup = document.createElement('div');
        descriptionGroup.className = 'form-group';

        const descriptionLabel = document.createElement('label');
        descriptionLabel.textContent = 'Keterangan';

        const descriptionInput = document.createElement('input');
        descriptionInput.type = 'text';
        descriptionInput.name = `barang[${assetIndex}][keterangan]`;

        descriptionGroup.appendChild(descriptionLabel);
        descriptionGroup.appendChild(descriptionInput);

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'btn-remove-asset';
        removeButton.innerHTML = '&times;';
        removeButton.addEventListener('click', function () {
            removeAsset(removeButton);
        });

        row.appendChild(assetGroup);
        row.appendChild(actionGroup);
        row.appendChild(descriptionGroup);
        row.appendChild(removeButton);

        assetContainer.appendChild(row);

        populateAssetSelect(assetSelect);

        assetIndex++;
    });

    function removeAsset(button) {
        if (assetContainer.querySelectorAll('.asset-form-row').length <= 1) {
            alert('Minimal harus ada satu aset.');
            return;
        }

        button.closest('.asset-form-row').remove();
    }
</script>

@endsection