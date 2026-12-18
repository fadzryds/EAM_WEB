
@extends('admin.layouts.app')

@section('title', 'Maintenance Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/maintenance/maintenance.css') }}">
@endpush

@section('content')

<div class="maintenance-form-page">

    <div class="maintenance-heading">
        <div>
            <span class="page-eyebrow">Repairs / Details</span>
            <h1>{{ $maintenance->nomor_tiket }}</h1>
            <p>Detail informasi tiket maintenance.</p>
        </div>

        <div class="heading-actions">
            <a href="{{ route('admin.maintenance.index') }}" class="btn-edit">
                Kembali
            </a>

            <a href="{{ route('admin.maintenance.edit', $maintenance->maintenance_id) }}"
               class="btn-create">
                Edit Request
            </a>
        </div>
    </div>

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <section class="form-card">
        <div class="form-section-heading">
            <h3>Request Information</h3>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <span>Nomor Tiket</span>
                <strong>{{ $maintenance->nomor_tiket }}</strong>
            </div>

            <div class="detail-item">
                <span>Department</span>
                <strong>{{ $maintenance->nama_department ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Pemohon</span>
                <strong>{{ $maintenance->nama_pemohon ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Teknisi</span>
                <strong>{{ $maintenance->nama_teknisi ?? 'Belum ditentukan' }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Pengajuan</span>
                <strong>
                    {{ $maintenance->tanggal_pengajuan
                        ? \Carbon\Carbon::parse($maintenance->tanggal_pengajuan)->format('d F Y')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Jenis Maintenance</span>
                <strong>{{ $maintenance->jenis_maintenance ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Status Tiket</span>
                <strong>{{ $maintenance->nama_status ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-full">
                <span>Keluhan</span>
                <p>{{ $maintenance->keluhan ?? '-' }}</p>
            </div>

            <div class="detail-item detail-full">
                <span>Catatan</span>
                <p>{{ $maintenance->catatan ?? '-' }}</p>
            </div>

        </div>
    </section>

    <section class="form-card">
        <div class="form-section-heading">
            <h3>Asset Information</h3>
            <p>Daftar unit aset yang termasuk dalam tiket ini.</p>
        </div>

        <div class="table-responsive">
            <table class="maintenance-table">
                <thead>
                    <tr>
                        <th>Kode Assets</th>
                        <th>Nama Assets</th>
                        <th>Tindakan</th>
                        <th>Keterangan</th>
                        <th>Status Maintenance</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($details as $item)
                        <tr>
                            <td class="asset-code">{{ $item->no_assets }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->tindakan }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td>
                                <span class="maintenance-status status-{{ \Illuminate\Support\Str::slug($item->status_is) }}">
                                    {{ $item->status_is }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada detail aset.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="form-actions">
        <form action="{{ route('admin.maintenance.destroy', $maintenance->maintenance_id) }}"
              method="POST"
              onsubmit="return confirm('Apakah kamu yakin ingin menghapus tiket maintenance ini?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn-delete">
                Delete Request
            </button>
        </form>
    </div>

</div>

@endsection