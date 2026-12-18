@extends('admin.layouts.app')

@section('title', 'Edit Unit Aset - EAM JDN')

@section('content')

<div class="inventory-edit-page">

    {{-- HEADER --}}
    <div class="inventory-edit-heading">
        <div>
            <span class="page-eyebrow">Asset Management / Inventory / Unit</span>
            <h1>Edit Unit Aset</h1>
            <p>Perbarui informasi unit aset perusahaan.</p>
        </div>

        <a href="{{ route('admin.inventory.show', $unit->barang_id) }}"
           class="inventory-edit-back">
            <span>&larr;</span>
            Kembali
        </a>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="inventory-edit-errors">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI UNIT --}}
    <div class="inventory-edit-card">

        <div class="inventory-edit-card-header">
            <div>
                <span class="inventory-section-label">ASSET INFORMATION</span>
                <h2>Informasi Unit Aset</h2>
                <p>Data identitas unit dan lokasi aset.</p>
            </div>
        </div>

        {{-- IDENTITAS YANG TIDAK DAPAT DIEDIT --}}
        <div class="inventory-unit-identity">

            <div class="inventory-unit-identity-item">
                <span>Nomor Aset</span>
                <strong>{{ $unit->no_assets }}</strong>
                <small>Nomor aset tidak dapat diubah.</small>
            </div>

            <div class="inventory-unit-identity-item">
                <span>Nama Barang</span>
                <strong>{{ $unit->nama_barang ?? '-' }}</strong>
                <small>Master barang tidak dapat diubah dari halaman ini.</small>
            </div>

        </div>

        <form
            action="{{ route('admin.inventory.unit.update', $unit->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="inventory-edit-grid">

                {{-- SERIAL NUMBER --}}
                <div class="inventory-edit-field">
                    <label for="serial_number">Serial Number</label>

                    <input
                        type="text"
                        id="serial_number"
                        name="serial_number"
                        value="{{ old('serial_number', $unit->serial_number) }}"
                        maxlength="100"
                        placeholder="Masukkan serial number"
                    >

                    <small>Kosongkan jika unit tidak memiliki serial number.</small>

                    @error('serial_number')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- DEPARTMENT --}}
                <div class="inventory-edit-field">
                    <label for="department_id">
                        Department <span>*</span>
                    </label>

                    <select id="department_id" name="department_id" required>
                        <option value="">Pilih Department</option>

                        @foreach ($departments as $department)
                            <option
                                value="{{ $department->id }}"
                                @selected(
                                    old('department_id', $unit->department_id) == $department->id
                                )
                            >
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('department_id')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div class="inventory-edit-field">
                    <label for="status_id">
                        Status Aset <span>*</span>
                    </label>

                    <select id="status_id" name="status_id" required>
                        <option value="">Pilih Status</option>

                        @foreach ($statuses as $status)
                            <option
                                value="{{ $status->id }}"
                                @selected(
                                    old('status_id', $unit->status_id) == $status->id
                                )
                            >
                                {{ $status->nama_status }}
                            </option>
                        @endforeach
                    </select>

                    @error('status_id')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- JENIS LOKASI --}}
                <div class="inventory-edit-field">
                    <label for="lokasi_jenis">
                        Jenis Lokasi <span>*</span>
                    </label>

                    <select id="lokasi_jenis" name="lokasi_jenis" required>
                        <option
                            value="DEPARTMENT"
                            @selected(old('lokasi_jenis', $unit->lokasi_jenis) === 'DEPARTMENT')
                        >
                            Department
                        </option>

                        <option
                            value="CUSTOMER"
                            @selected(old('lokasi_jenis', $unit->lokasi_jenis) === 'CUSTOMER')
                        >
                            Customer
                        </option>
                    </select>

                    @error('lokasi_jenis')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- CUSTOMER --}}
                <div
                    class="inventory-edit-field"
                    id="customer-field"
                >
                    <label for="customer">Nama Customer</label>

                    <input
                        type="text"
                        id="customer"
                        name="customer"
                        value="{{ old('customer', $unit->customer) }}"
                        maxlength="150"
                        placeholder="Masukkan nama customer"
                    >

                    @error('customer')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- TANGGAL PEROLEHAN --}}
                <div class="inventory-edit-field">
                    <label for="tanggal_perolehan">Tanggal Perolehan</label>

                    <input
                        type="date"
                        id="tanggal_perolehan"
                        name="tanggal_perolehan"
                        value="{{ old('tanggal_perolehan', $unit->tanggal_perolehan) }}"
                    >

                    @error('tanggal_perolehan')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- ALAMAT CUSTOMER --}}
                <div
                    class="inventory-edit-field full-width"
                    id="alamat-field"
                >
                    <label for="alamat_lokasi">Alamat Lokasi Customer</label>

                    <textarea
                        id="alamat_lokasi"
                        name="alamat_lokasi"
                        rows="4"
                        placeholder="Masukkan alamat lokasi customer"
                    >{{ old('alamat_lokasi', $unit->alamat_lokasi) }}</textarea>

                    @error('alamat_lokasi')
                        <span class="inventory-edit-error-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            {{-- QR CODE TIDAK DIEDIT --}}
            <div class="inventory-qr-protected">
                <div class="inventory-qr-protected-icon">▦</div>

                <div>
                    <strong>QR Code Dilindungi</strong>
                    <span>
                        QR Code unit ini tidak dapat diubah melalui form edit.
                        QR Code yang sudah tersimpan akan tetap digunakan.
                    </span>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="inventory-edit-actions">

                <a
                    href="{{ route('admin.inventory.show', $unit->barang_id) }}"
                    class="inventory-edit-cancel"
                >
                    Batal
                </a>

                <button type="submit" class="inventory-edit-submit">
                    <span>✓</span>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lokasiSelect = document.getElementById('lokasi_jenis');
    const customerField = document.getElementById('customer-field');
    const alamatField = document.getElementById('alamat-field');

    function toggleCustomerFields() {
        const isCustomer = lokasiSelect.value === 'CUSTOMER';

        customerField.style.display = isCustomer ? 'flex' : 'none';
        alamatField.style.display = isCustomer ? 'flex' : 'none';
    }

    lokasiSelect.addEventListener('change', toggleCustomerFields);

    toggleCustomerFields();
});
</script>
@endpush