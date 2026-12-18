
@extends('admin.layouts.app')

@section('title', 'Inventory - EAM JDN')

@section('content')

<div class="inventory-page">

    {{-- PAGE HEADER --}}
    <div class="inventory-heading">
        <div>
            <span class="page-eyebrow">Asset Management</span>
            <h1>Inventory</h1>
            <p>Kelola dan pantau seluruh data barang serta unit aset perusahaan.</p>
        </div>
    </div>

    {{-- SUMMARY --}}
    <div class="inventory-summary">

        <div class="inventory-summary-card">
            <div class="summary-icon">▦</div>
            <div>
                <span>Total Jenis Barang</span>
                <h3>{{ number_format($inventory->total()) }}</h3>
            </div>
        </div>

        <div class="inventory-summary-card">
            <div class="summary-icon">▣</div>
            <div>
                <span>Total Stok Perusahaan</span>
                <h3>{{ number_format($totalStok) }}</h3>
            </div>
        </div>

        <div class="inventory-summary-card">
            <div class="summary-icon">◫</div>
            <div>
                <span>Total Kategori</span>
                <h3>{{ number_format($totalKategori) }}</h3>
            </div>
        </div>

    </div>

    {{-- INVENTORY CONTENT --}}
    <div class="inventory-panel">

        <div class="inventory-panel-header">
            <div>
                <h2>Daftar Barang</h2>
                <p>Data master barang dan jumlah stok aset perusahaan.</p>
            </div>

            <div class="inventory-header-actions">
                <button type="button" class="inventory-action-button">
                    Export
                </button>

                <a
                    href="{{ route('inventory.qr.scanner', [
                        'return_to' => route('admin.inventory.index')
                    ]) }}"
                    class="inventory-button inventory-button-secondary"
                >
                    <span>▦</span>
                    Scan QR Code
                </a>
                
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.inventory.index') }}"
              method="GET"
              class="inventory-filter">

            <div class="inventory-search">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, nama barang, atau merk..."
                >
            </div>

            <select name="kategori_id">
                <option value="">Semua Kategori</option>

                @foreach ($kategori as $itemKategori)
                    <option
                        value="{{ $itemKategori->id }}"
                        {{ request('kategori_id') == $itemKategori->id ? 'selected' : '' }}
                    >
                        {{ $itemKategori->nama_kategori ?? $itemKategori->jenis_kategori }}
                    </option>
                @endforeach
            </select>

            <select name="merk">
                <option value="">Semua Merk</option>

                @foreach ($merkList as $merk)
                    <option
                        value="{{ $merk }}"
                        {{ request('merk') == $merk ? 'selected' : '' }}
                    >
                        {{ $merk }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="inventory-filter-button">
                Filter
            </button>

            <a href="{{ route('admin.inventory.index') }}"
               class="inventory-reset-button">
                Reset
            </a>

        </form>

        {{-- TABLE --}}
        <div class="inventory-table-wrapper">

            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th>Kode Barang</th>
                        <th>Kategori</th>
                        <th>Merk</th>
                        <th>Total Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($inventory as $index => $item)

                        <tr>

                            <td>{{ $inventory->firstItem() + $index }}</td>

                            <td>
                                <div class="inventory-product">

                                    @if ($item->gambar && file_exists(public_path('storage/barang/' . basename($item->gambar))))
                                        <img
                                            src="{{ asset('storage/barang/' . basename($item->gambar)) }}"
                                            alt="{{ $item->nama_barang }}"
                                            class="inventory-product-image"
                                        >
                                    @else
                                        <div class="inventory-image-placeholder">
                                            IMG
                                        </div>
                                    @endif

                                    <strong>{{ $item->nama_barang }}</strong>

                                </div>
                            </td>

                            <td>
                                <span class="inventory-code">
                                    {{ $item->kode_barang }}
                                </span>
                            </td>

                            <td>
                                {{ $item->nama_kategori ?? $item->jenis_kategori ?? '-' }}
                            </td>

                            <td>{{ $item->merk ?? '-' }}</td>

                            <td>
                                <span class="stock-badge">
                                    {{ number_format($item->total_stok) }} Unit
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.inventory.show', $item->id) }}"
                                   class="inventory-detail-button">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="inventory-empty">
                                Tidak ada data barang yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($inventory->hasPages())
            <div class="inventory-pagination">
                {{ $inventory->links() }}
            </div>
        @endif

    </div>

</div>

@endsection