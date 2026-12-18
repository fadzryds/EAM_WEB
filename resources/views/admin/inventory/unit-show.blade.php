
@extends('admin.layouts.app')

@section('title', 'Detail Unit Aset - EAM JDN')

@section('content')

<div class="unit-show-page">

    {{-- HEADER --}}
    <div class="unit-show-heading">
        <div>
            <span class="page-eyebrow">Asset Management / Inventory / Unit Detail</span>
            <h1>Detail Unit Aset</h1>
            <p>Informasi lengkap satu unit aset perusahaan.</p>
        </div>

        <div class="unit-show-header-actions">
            <a
                href="{{ route('admin.inventory.unit.edit', $unit->id) }}"
                class="unit-show-edit-button"
            >
                <span>✎</span>
                Edit Unit
            </a>

            <a
                href="{{ route('admin.inventory.show', $unit->barang_id) }}"
                class="unit-show-back-button"
            >
                <span>&larr;</span>
                Kembali
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="unit-show-alert unit-show-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- IDENTITAS UTAMA --}}
    <div class="unit-show-identity-card">

        <div class="unit-show-identity-main">
            <span class="unit-show-label">NOMOR ASET</span>

            <h2>{{ $unit->no_assets }}</h2>

            <p>{{ $unit->nama_barang ?? '-' }}</p>

            <div class="unit-show-identity-tags">
                <span>{{ $unit->kode_barang ?? '-' }}</span>
                <span>{{ $unit->nama_kategori ?? 'Tanpa Kategori' }}</span>
            </div>
        </div>

        <div class="unit-show-status">
            <span class="unit-show-label">STATUS UNIT</span>
            <strong>{{ $unit->nama_status ?? '-' }}</strong>

            @if (!empty($unit->jenis_status))
                <small>{{ $unit->jenis_status }}</small>
            @endif
        </div>

    </div>

    {{-- DETAIL INFORMASI --}}
    <div class="unit-show-content-grid">

        {{-- INFORMASI UNIT --}}
        <div class="unit-show-card">

            <div class="unit-show-card-header">
                <div>
                    <span class="unit-show-section-label">ASSET INFORMATION</span>
                    <h3>Informasi Unit</h3>
                    <p>Identitas dan informasi teknis unit aset.</p>
                </div>
            </div>

            <div class="unit-show-info-grid">

                <div class="unit-show-info-item">
                    <span>Nomor Aset</span>
                    <strong>{{ $unit->no_assets }}</strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Serial Number</span>
                    <strong>{{ $unit->serial_number ?: '-' }}</strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Nama Barang</span>
                    <strong>{{ $unit->nama_barang ?? '-' }}</strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Kode Barang</span>
                    <strong>{{ $unit->kode_barang ?? '-' }}</strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Kategori</span>
                    <strong>{{ $unit->nama_kategori ?? '-' }}</strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Merk</span>
                    <strong>{{ $unit->merk ?? '-' }}</strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Tanggal Perolehan</span>
                    <strong>
                        {{ $unit->tanggal_perolehan
                            ? \Carbon\Carbon::parse($unit->tanggal_perolehan)->format('d/m/Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="unit-show-info-item">
                    <span>Jenis Lokasi</span>
                    <strong>
                        {{ $unit->lokasi_jenis === 'CUSTOMER'
                            ? 'Customer'
                            : 'Department' }}
                    </strong>
                </div>

            </div>

            @if (!empty($unit->spesifikasi))
                <div class="unit-show-specification">
                    <span>Spesifikasi Barang</span>
                    <p>{{ $unit->spesifikasi }}</p>
                </div>
            @endif

        </div>

        {{-- INFORMASI LOKASI --}}
        <div class="unit-show-card">

            <div class="unit-show-card-header">
                <div>
                    <span class="unit-show-section-label">LOCATION TRACKING</span>
                    <h3>Informasi Lokasi</h3>
                    <p>Lokasi penempatan unit aset saat ini.</p>
                </div>
            </div>

            <div class="unit-show-location-content">

                <div class="unit-show-location-item">
                    <span>Department Tercatat</span>
                    <strong>{{ $unit->nama_department ?? '-' }}</strong>
                </div>

                @if ($unit->lokasi_jenis === 'CUSTOMER')

                    <div class="unit-show-location-item">
                        <span>Nama Customer</span>
                        <strong>{{ $unit->customer ?? '-' }}</strong>
                    </div>

                    <div class="unit-show-location-item">
                        <span>Alamat Lokasi</span>
                        <strong>{{ $unit->alamat_lokasi ?? '-' }}</strong>
                    </div>

                @else

                    <div class="unit-show-location-item">
                        <span>Lokasi Penempatan</span>
                        <strong>Department</strong>
                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- QR CODE --}}
    <div class="unit-show-card unit-show-qr-card">

        <div class="unit-show-card-header">
            <div>
                <span class="unit-show-section-label">ASSET IDENTIFICATION</span>
                <h3>QR Code Unit Aset</h3>
                <p>QR Code identitas unik untuk unit ini.</p>
            </div>

            <span class="unit-show-qr-protected">
                <span>✓</span>
                Tidak dapat diedit
            </span>
        </div>

        <div class="unit-show-qr-content">

            @if (
                $unit->qr_code &&
                file_exists(public_path('storage/' . $unit->qr_code))
            )

                <div class="unit-show-qr-image">
                    <a
                        href="{{ asset('storage/' . $unit->qr_code) }}"
                        target="_blank"
                        title="Lihat QR Code ukuran penuh"
                    >
                        <img
                            src="{{ asset('storage/' . $unit->qr_code) }}"
                            alt="QR Code {{ $unit->no_assets }}"
                        >
                    </a>
                </div>

                <div class="unit-show-qr-information">

                    <strong>QR Code tersedia</strong>

                    <p>
                        QR Code sudah dibuat dan terhubung dengan identitas
                        unit aset {{ $unit->no_assets }}.
                    </p>

                    <a
                        href="{{ asset('storage/' . $unit->qr_code) }}"
                        download="{{ $unit->no_assets }}.png"
                        class="unit-show-qr-download"
                    >
                        <span>↓</span>
                        Download QR Code
                    </a>

                </div>

            @else

                <div class="unit-show-qr-empty">
                    <span>▦</span>
                    <strong>QR Code Belum Tersedia</strong>
                    <p>Unit ini belum memiliki QR Code.</p>
                </div>

            @endif

        </div>

    </div>

    {{-- TIMESTAMP --}}
    <div class="unit-show-footer">
        <span>
            Dibuat:
            {{ $unit->created_at
                ? \Carbon\Carbon::parse($unit->created_at)->format('d/m/Y H:i')
                : '-' }}
        </span>

        <span>
            Terakhir diperbarui:
            {{ $unit->updated_at
                ? \Carbon\Carbon::parse($unit->updated_at)->format('d/m/Y H:i')
                : '-' }}
        </span>
    </div>

</div>

@endsection