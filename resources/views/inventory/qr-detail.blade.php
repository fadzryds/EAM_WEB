<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aset - EAM JDN</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #172033;
        }

        .qr-page {
            min-height: 100vh;
            padding: 35px 16px;
        }

        .qr-container {
            max-width: 650px;
            margin: auto;
        }

        .qr-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .qr-logo {
            font-size: 22px;
            font-weight: 800;
            color: #2563eb;
            margin-bottom: 18px;
        }

        .qr-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #64748b;
        }

        .qr-header h1 {
            font-size: 27px;
            margin: 9px 0;
        }

        .qr-header p {
            color: #64748b;
            font-size: 14px;
        }

        .qr-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
        }

        .qr-image {
            width: 100%;
            height: 260px;
            background: #f8fafc;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .qr-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .qr-no-image {
            color: #94a3b8;
            font-size: 14px;
        }

        .qr-category {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
        }

        .qr-main-info h2 {
            font-size: 23px;
            margin: 8px 0;
        }

        .qr-code {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 14px;
        }

        .qr-status {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .qr-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 24px 0;
        }

        .qr-details h3,
        .qr-specification h3 {
            font-size: 16px;
            margin-bottom: 16px;
        }

        .qr-detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .qr-detail-row span {
            color: #64748b;
        }

        .qr-detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .qr-specification p {
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .qr-footer {
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        .qr-footer strong {
            color: #64748b;
        }

        @media (max-width: 480px) {
            .qr-page {
                padding: 22px 12px;
            }

            .qr-card {
                padding: 18px;
            }

            .qr-image {
                height: 210px;
            }

            .qr-header h1 {
                font-size: 23px;
            }

            .qr-main-info h2 {
                font-size: 20px;
            }

            .qr-detail-row {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

@php
    $gambar = $unit->gambar
        ? asset('storage/barang/' . basename($unit->gambar))
        : null;
@endphp

<div class="qr-page">
    <div class="qr-container">

        <div class="qr-header">
            <div class="qr-logo">EAM JDN</div>
            <span class="qr-label">INFORMASI ASET</span>
            <h1>Detail Unit Aset</h1>
            <p>Informasi aset berdasarkan QR Code yang dipindai.</p>
        </div>

        <div class="qr-card">

            <div class="qr-image">
                @if($gambar)
                    <img src="{{ $gambar }}" alt="{{ $unit->nama_barang }}">
                @else
                    <div class="qr-no-image">Gambar tidak tersedia</div>
                @endif
            </div>

            <div class="qr-main-info">
                <span class="qr-category">
                    {{ $unit->nama_kategori ?? 'Tidak ada kategori' }}
                </span>

                <h2>{{ $unit->nama_barang }}</h2>

                <p class="qr-code">{{ $unit->kode_barang }}</p>

                <div class="qr-status">
                    {{ $unit->nama_status ?? 'Status tidak tersedia' }}
                </div>
            </div>

            <div class="qr-divider"></div>

            <div class="qr-details">
                <h3>Informasi Unit</h3>

                <div class="qr-detail-row">
                    <span>Nomor Aset</span>
                    <strong>{{ $unit->no_assets }}</strong>
                </div>

                <div class="qr-detail-row">
                    <span>Serial Number</span>
                    <strong>{{ $unit->serial_number ?: '-' }}</strong>
                </div>

                <div class="qr-detail-row">
                    <span>Merk</span>
                    <strong>{{ $unit->merk ?: '-' }}</strong>
                </div>

                <div class="qr-detail-row">
                    <span>Jenis Kategori</span>
                    <strong>{{ $unit->jenis_kategori ?? '-' }}</strong>
                </div>

                <div class="qr-detail-row">
                    <span>Lokasi Aset</span>
                    <strong>
                        @if($unit->lokasi_jenis === 'CUSTOMER')
                            Lokasi Pelanggan
                        @else
                            {{ $unit->nama_department ?? 'Department tidak tersedia' }}
                        @endif
                    </strong>
                </div>

                <div class="qr-detail-row">
                    <span>Tanggal Perolehan</span>
                    <strong>
                        {{ $unit->tanggal_perolehan
                            ? \Carbon\Carbon::parse($unit->tanggal_perolehan)->format('d-m-Y')
                            : '-' }}
                    </strong>
                </div>
            </div>

            @if($unit->spesifikasi)
                <div class="qr-divider"></div>

                <div class="qr-specification">
                    <h3>Spesifikasi Barang</h3>
                    <p>{{ $unit->spesifikasi }}</p>
                </div>
            @endif

        </div>

        <footer class="qr-footer">
            <p>Enterprise Asset Management</p>
            <strong>PT Java Digital Nusantara</strong>
        </footer>

    </div>
</div>

</body>
</html>