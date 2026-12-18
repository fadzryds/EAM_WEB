 
@extends('admin.layouts.app')

@section('title', 'Detail Inventory - EAM JDN')

@section('content')

<div class="inventory-detail-page">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="inventory-detail-heading">
        <div>
            <span class="page-eyebrow">Asset Management / Inventory</span>
            <h1>Detail Inventory</h1>
            <p>Informasi master barang dan seluruh unit aset perusahaan.</p>
        </div>

        <a href="{{ route('admin.inventory.index') }}" class="inventory-back-button">
            <span>&larr;</span>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="inventory-alert inventory-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="inventory-alert inventory-alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- INFORMASI BARANG --}}
    <div class="inventory-info-card">

        <div class="inventory-info-header">
            <div>
                <span class="inventory-section-label">MASTER DATA</span>
                <h2>Informasi Barang</h2>
                <p>Informasi master barang yang dipilih.</p>
            </div>

            <div class="inventory-info-actions">

                <span class="inventory-item-code">
                    {{ $barang->kode_barang }}
                </span>

                <a href="{{ route('admin.inventory.edit', $barang->id) }}"
                   class="inventory-edit-button">
                    <span>✎</span>
                    Edit Barang
                </a>

            </div>
        </div>

        <div class="inventory-info-grid">

            <div class="inventory-info-item">
                <span>Nama Barang</span>
                <strong>{{ $barang->nama_barang }}</strong>
            </div>

            <div class="inventory-info-item">
                <span>Kategori</span>
                <strong>
                    {{ $barang->nama_kategori ?? $barang->jenis_kategori ?? '-' }}
                </strong>
            </div>

            <div class="inventory-info-item">
                <span>Merk</span>
                <strong>{{ $barang->merk ?? '-' }}</strong>
            </div>

            <div class="inventory-info-item">
                <span>Umur Ekonomis</span>
                <strong>
                    {{ $barang->umur_ekonomis_tahun !== null
                        ? $barang->umur_ekonomis_tahun . ' Tahun'
                        : '-' }}
                </strong>
            </div>

            <div class="inventory-info-item">
                <span>Total Stok Perusahaan</span>
                <strong class="inventory-stock-value">
                    {{ number_format($barang->total_stok) }} Unit
                </strong>
            </div>

            <div class="inventory-info-item">
                <span>Total Unit Terdaftar</span>
                <strong>{{ number_format($unitAset->total()) }} Unit</strong>
            </div>

        </div>

        @if (!empty($barang->spesifikasi))
            <div class="inventory-specification">
                <span>Spesifikasi Barang</span>
                <p>{{ $barang->spesifikasi }}</p>
            </div>
        @endif

    </div>

    {{-- DAFTAR UNIT ASET --}}
    <div class="inventory-unit-card">

        <div class="inventory-unit-header">
            <div>
                <span class="inventory-section-label">ASSET TRACKING</span>
                <h2>Daftar Unit Aset</h2>
                <p>
                    Seluruh unit fisik dari barang {{ $barang->nama_barang }}.
                </p>
            </div>

            <div class="inventory-unit-total">
                <span>Total Unit</span>
                <strong>{{ number_format($unitAset->total()) }}</strong>
            </div>
        </div>

        {{-- AKSI QR CODE --}}
        <div class="inventory-qr-toolbar">

            <div class="inventory-qr-description">
                <strong>Pengelolaan QR Code</strong>
                <span>
                    Buat QR Code untuk unit yang belum memiliki QR,
                    atau pindai gambar QR yang sudah tersimpan.
                </span>
            </div>

            <div class="inventory-qr-actions">

                <form
                    action="{{ route('admin.inventory.generate-qrcodes', $barang->id) }}"
                    method="POST"
                    onsubmit="return confirm('Generate QR Code untuk unit yang belum memiliki QR?')"
                >
                    @csrf

                    <button type="submit" class="inventory-button inventory-button-primary">
                        <span>＋</span>
                        Generate QR Code
                    </button>
                </form>

                <a
                    href="{{ route('inventory.qr.scanner', [
                        'return_to' => route('admin.inventory.show', $barang->id)
                    ]) }}"
                    class="inventory-button inventory-button-secondary"
                >
                    <span>▦</span>
                    Scan QR Code
                </a>

            </div>
        </div>

        {{-- TABEL UNIT --}}
        <div class="inventory-unit-table-wrapper">

            <table class="inventory-unit-table">

                <thead>
                    <tr>
                        <th class="column-number">No</th>
                        <th>No. Aset</th>
                        <th>Serial Number</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                        <th>Tanggal Perolehan</th>
                        <th class="column-qr">QR Code</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($unitAset as $index => $unit)

                        <tr>

                            <td class="column-number">
                                {{ $unitAset->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="unit-asset-code">
                                    {{ $unit->no_assets }}
                                </span>
                            </td>

                            <td>
                                <span class="unit-serial">
                                    {{ $unit->serial_number ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $unit->nama_department ?? '-' }}
                            </td>

                            <td>
                                <span class="unit-status">
                                    {{ $unit->nama_status ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @if ($unit->lokasi_jenis === 'CUSTOMER')
                                    <div class="unit-location">
                                        <strong class="location-customer">Customer</strong>
                                        <span>{{ $unit->customer ?? '-' }}</span>
                                    </div>
                                @else
                                    <div class="unit-location">
                                        <strong class="location-department">Department</strong>
                                        <span>{{ $unit->nama_department ?? '-' }}</span>
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $unit->tanggal_perolehan
                                    ? \Carbon\Carbon::parse($unit->tanggal_perolehan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            {{-- QR CODE --}}
                            <td class="column-qr">

                                @if (
                                    $unit->qr_code &&
                                    file_exists(public_path('storage/' . $unit->qr_code))
                                )

                                    <div class="unit-qr-wrapper">

                                        <a
                                            href="{{ asset('storage/' . $unit->qr_code) }}"
                                            target="_blank"
                                            class="unit-qr-preview"
                                            title="Lihat QR Code"
                                        >
                                            <img
                                                src="{{ asset('storage/' . $unit->qr_code) }}"
                                                alt="QR {{ $unit->no_assets }}"
                                            >
                                        </a>

                                        <a
                                            href="{{ asset('storage/' . $unit->qr_code) }}"
                                            download="{{ $unit->no_assets }}.png"
                                            class="unit-qr-download"
                                        >
                                            Download
                                        </a>

                                    </div>

                                @else

                                    <span class="unit-qr-empty">
                                        Belum tersedia
                                    </span>

                                @endif

                            </td>

                            {{-- ACTION --}}
                            <td>
                                <div class="inventory-unit-actions">

                                    <a href="{{ route('admin.inventory.unit.show', $unit->id) }}"
                                       class="inventory-unit-show-button">
                                        Lihat
                                    </a>

                                    <a href="{{ route('admin.inventory.unit.edit', $unit->id) }}"
                                       class="inventory-edit-button">
                                        ✎ Edit
                                    </a>

                                    <form action="{{ route('admin.inventory.unit.destroy', $unit->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit aset {{ $unit->no_assets }}? Data yang dihapus tidak dapat dikembalikan.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="inventory-delete-button">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="inventory-unit-empty">
                                <div class="inventory-empty-content">
                                    <strong>Belum Ada Unit Aset</strong>
                                    <span>
                                        Belum ada unit fisik untuk barang ini.
                                    </span>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($unitAset->hasPages())
            <div class="inventory-pagination">
                {{ $unitAset->links() }}
            </div>
        @endif

    </div>

</div>

@endsection