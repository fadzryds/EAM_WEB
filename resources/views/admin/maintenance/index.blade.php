@extends('admin.layouts.app')

@section('title', 'Maintenance - EAM JDN')

@section('content')

<div class="maintenance-page">

    <div class="maintenance-heading">
        <h1>Repairs</h1>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="maintenance-layout">

        {{-- SIDEBAR FILTER --}}
        <aside class="filter-sidebar">

            <form action="{{ route('admin.maintenance.index') }}" method="GET">

                {{-- kata pencarian tetap terbawa saat filter diganti --}}
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="filter-heading">
                    <h3>Category Filters</h3>
                    <a href="{{ route('admin.maintenance.index') }}">Reset All</a>
                </div>

                <details class="filter-card" open>
                    <summary><h4>Item Classification</h4></summary>

                    <div class="filter-options two-columns">
                        @foreach ($kategori as $item)
                            <label class="filter-option">
                                <input
                                    type="radio"
                                    name="kategori"
                                    value="{{ $item->id }}"
                                    {{ request('kategori') == $item->id ? 'checked' : '' }}
                                    onchange="this.form.requestSubmit()"
                                >
                                <span>{{ $item->nama_kategori }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="filter-card" open>
                    <summary><h4>Repair Status</h4></summary>

                    <div class="filter-options">
                        @foreach ($statusMaintenance as $status)
                            <label class="filter-option">
                                <input
                                    type="radio"
                                    name="status"
                                    value="{{ $status }}"
                                    {{ request('status') == $status ? 'checked' : '' }}
                                    onchange="this.form.requestSubmit()"
                                >
                                <span>{{ $status }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="filter-card" open>
                    <summary><h4>Date Range</h4></summary>

                    <label class="date-field">
                        <span>From</span>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            value="{{ request('tanggal_mulai') }}"
                            class="{{ request('tanggal_mulai') ? 'filled' : '' }}"
                        >
                    </label>

                    <label class="date-field">
                        <span>To</span>
                        <input
                            type="date"
                            name="tanggal_selesai"
                            value="{{ request('tanggal_selesai') }}"
                            class="{{ request('tanggal_selesai') ? 'filled' : '' }}"
                        >
                    </label>

                    {{-- muncul setelah tanggal diisi --}}
                    <button type="submit" class="btn-filter {{ request('tanggal_mulai') || request('tanggal_selesai') ? '' : 'is-hidden' }}">
                        Apply Filter
                    </button>
                </details>

            </form>
        </aside>

        {{-- MAIN CONTENT --}}
        <section class="maintenance-main">

            <div class="maintenance-toolbar">

                <form action="{{ route('admin.maintenance.index') }}"
                      method="GET"
                      class="search-box">

                    <button type="submit" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>
                    </button>

                    <input
                        type="text"
                        name="search"
                        placeholder="Search Kode Assets, Department, Jenis Assets"
                        value="{{ request('search') }}"
                    >

                    @foreach (['kategori', 'status', 'tanggal_mulai', 'tanggal_selesai'] as $filter)
                        @if (request($filter))
                            <input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
                        @endif
                    @endforeach

                </form>

                <div class="toolbar-actions">
                    <a href="#" class="btn-download" title="Download" aria-label="Download">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4v11M7 11l5 5 5-5M5 20h14"/>
                        </svg>
                    </a>

                    <a href="{{ route('admin.maintenance.create') }}" class="btn-create">Create Request</a>
                </div>

            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="maintenance-table">
                        <thead>
                            <tr>
                                <th class="col-check">
                                    <input type="checkbox" id="check-all" aria-label="Pilih semua">
                                </th>
                                <th>Kode Assets</th>
                                <th>Nama Assets</th>
                                <th>Nama Teknisi</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Department</th>
                                <th>Jenis Assets</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($maintenance as $item)
                                <tr>
                                    <td class="col-check">
                                        <input type="checkbox" class="check-row" aria-label="Pilih {{ $item->no_assets }}">
                                    </td>

                                    <td class="asset-code">
                                        {{ $item->no_assets }}
                                    </td>

                                    <td>{{ $item->nama_barang }}</td>

                                    <td>{{ $item->nama_teknisi ?? '-' }}</td>

                                    <td class="asset-date">
                                        {{ $item->tanggal_maintenance
                                            ? \Carbon\Carbon::parse($item->tanggal_maintenance)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>{{ $item->nama_department ?? '-' }}</td>

                                    <td>{{ $item->nama_kategori ?? '-' }}</td>

                                    <td>
                                        <span class="maintenance-status status-{{ \Illuminate\Support\Str::slug($item->status_is) }}">
                                            {{ $item->status_is }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('admin.maintenance.show', $item->maintenance_id) }}"
                                               class="btn-view">
                                                View Details
                                            </a>

                                            <a href="{{ route('admin.maintenance.edit', $item->maintenance_id) }}"
                                               class="btn-edit">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.maintenance.destroy', $item->maintenance_id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this maintenance request?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="empty-data">
                                        Belum ada data maintenance.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination-wrapper">
                {{ $maintenance->withQueryString()->onEachSide(1)->links('vendor.pagination.eam') }}
            </div>

        </section>
    </div>
</div>

<script>
{
    // centang semua baris
    const checkAll = document.getElementById('check-all');

    checkAll.addEventListener('change', () => {
        document.querySelectorAll('.check-row').forEach(box => box.checked = checkAll.checked);
    });

    // tombol Apply Filter muncul setelah tanggal diisi
    document.querySelectorAll('.date-field input').forEach(input => {
        input.addEventListener('change', () => {
            input.classList.toggle('filled', input.value !== '');
            input.closest('.filter-card').querySelector('.btn-filter').classList.remove('is-hidden');
        });
    });
}
</script>

@endsection