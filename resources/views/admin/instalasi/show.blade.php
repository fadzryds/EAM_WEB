@extends('admin.layouts.app')

@section('content')
@php
    $statusName = $instalasi->status->nama_status ?? '-';

    $statusClass = match(strtolower($statusName)) {
        'pending' => 'status-pending',
        'in progress' => 'status-progress',
        'complete' => 'status-complete',
        'cancelled' => 'status-cancelled',
        default => 'status-default',
    };
@endphp

<div class="instalasi-page">
    <div class="instalasi-header">
        <div>
            <h1>Detail Instalasi</h1>
            <p>Informasi lengkap tiket {{ $instalasi->nomor_tiket }}</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.instalasi.index') }}" class="btn-instalasi btn-reset">
                Kembali
            </a>

            @if(in_array($statusName, ['Pending', 'In Progress']))
                <a href="{{ route('admin.instalasi.edit', $instalasi->id) }}"
                   class="btn-instalasi btn-primary">Edit Tiket</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert-instalasi alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-instalasi alert-error">{{ session('error') }}</div>
    @endif

    <div class="instalasi-card detail-card">
        <div class="detail-heading">
            <div>
                <span class="detail-label">Nomor Tiket</span>
                <h2>{{ $instalasi->nomor_tiket }}</h2>
            </div>

            <span class="status-badge {{ $statusClass }}">{{ $statusName }}</span>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Customer</span>
                <strong>{{ $instalasi->customer ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Petugas Instalasi</span>
                <strong>{{ $instalasi->karyawan->nama ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Instalasi</span>
                <strong>{{ \Carbon\Carbon::parse($instalasi->tanggal_instalasi)->format('d F Y, H:i') }}</strong>
            </div>

            <div class="detail-item">
                <span>Jenis Pekerjaan</span>
                <strong>{{ $instalasi->jenis_pekerjaan ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-full">
                <span>Alamat Instalasi</span>
                <strong>{{ $instalasi->alamat ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-full">
                <span>Keluhan / Permintaan</span>
                <strong>{{ $instalasi->keluhan ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-full">
                <span>Catatan</span>
                <strong>{{ $instalasi->catatan ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="instalasi-card detail-card">
        <div class="form-section-title">
            Unit Aset dalam Tiket
            <span class="form-subtitle">{{ $instalasi->details->count() }} unit</span>
        </div>

        <div class="table-responsive">
            <table class="instalasi-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Assets</th>
                        <th>Nama Barang</th>
                        <th>Serial Number</th>
                        <th>Department Asal</th>
                        <th>Tindakan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($instalasi->details as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="ticket-number">{{ $detail->unitAset->no_assets ?? '-' }}</td>
                            <td>{{ $detail->unitAset->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $detail->unitAset->serial_number ?? '-' }}</td>
                            <td>{{ $detail->unitAset->department->name ?? '-' }}</td>
                            <td>{{ $detail->tindakan }}</td>
                            <td>{{ $detail->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-table">Belum ada unit aset pada tiket ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection