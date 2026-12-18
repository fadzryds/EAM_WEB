@extends('admin.layouts.app')

@section('content')
<div class="instalasi-page">
    <div class="instalasi-header">
        <div>
            <h1>Manajemen Instalasi</h1>
            <p>Kelola tiket instalasi dan unit aset yang diproses.</p>
        </div>

        <a href="{{ route('admin.instalasi.create') }}" class="btn-instalasi btn-primary">
            + Tambah Tiket Instalasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert-instalasi alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-instalasi alert-error">{{ session('error') }}</div>
    @endif

    <div class="instalasi-card">
        <form action="{{ route('admin.instalasi.index') }}" method="GET" class="instalasi-filter">
            <div class="filter-search">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor tiket, customer, atau karyawan..."
                >
            </div>

            <div class="filter-status">
                <select name="status_id">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}"
                            {{ request('status_id') == $status->id ? 'selected' : '' }}>
                            {{ $status->nama_status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-instalasi btn-filter">Filter</button>
            <a href="{{ route('admin.instalasi.index') }}" class="btn-instalasi btn-reset">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="instalasi-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Tiket</th>
                        <th>Customer</th>
                        <th>Petugas</th>
                        <th>Tanggal Instalasi</th>
                        <th>Jumlah Unit</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($instalasis as $index => $instalasi)
                        @php
                            $statusClass = match(strtolower($instalasi->status->nama_status ?? '')) {
                                'pending' => 'status-pending',
                                'in progress' => 'status-progress',
                                'complete' => 'status-complete',
                                'cancelled' => 'status-cancelled',
                                default => 'status-default',
                            };
                        @endphp

                        <tr>
                            <td>{{ $instalasis->firstItem() + $index }}</td>
                            <td class="ticket-number">{{ $instalasi->nomor_tiket }}</td>
                            <td>{{ $instalasi->customer ?? '-' }}</td>
                            <td>{{ $instalasi->karyawan->nama ?? '-' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($instalasi->tanggal_instalasi)->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $instalasi->details_count ?? 0 }} unit</td>
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $instalasi->status->nama_status ?? 'Tidak diketahui' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.instalasi.show', $instalasi->id) }}"
                                       class="action-btn action-detail">Detail</a>

                                    @if(in_array($instalasi->status->nama_status ?? '', ['Pending', 'In Progress']))
                                        <a href="{{ route('admin.instalasi.edit', $instalasi->id) }}"
                                           class="action-btn action-edit">Edit</a>
                                    @endif

                                    @if(($instalasi->status->nama_status ?? '') === 'Pending')
                                        <form action="{{ route('admin.instalasi.destroy', $instalasi->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tiket instalasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-delete">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-table">
                                Belum ada data tiket instalasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="instalasi-pagination">
            {{ $instalasis->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection