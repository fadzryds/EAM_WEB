@extends('admin.layouts.app')

@section('title', 'Dashboard Admin Global')

@section('content')

    <div class="dashboard-page">

    {{-- FILTER PERIODE (tampilan saja, belum memfilter data) --}}
    <div class="dashboard-toolbar">
        <select class="period-select" aria-label="Periode">
            <option>Monthly</option>
            <option>Weekly</option>
            <option>Yearly</option>
        </select>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="dashboard-cards">

        <div class="stat-card">
            <div>
                <h2>{{ $totalKaryawan }}</h2>
                <p>Total Karyawan</p>
            </div>
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="8" r="4"/><path d="M2 21v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1"/><path d="M16 4.2a4 4 0 0 1 0 7.6"/><path d="M18 15.3a5 5 0 0 1 4 4.9v.8"/>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h2>{{ $totalDepartment }}</h2>
                <p>Total Department</p>
            </div>
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21V4a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v17"/><path d="M13 9h7a1 1 0 0 1 1 1v11"/><path d="M2 21h20M7 7h2M7 11h2M7 15h2M17 13h.01M17 17h.01"/>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h2>{{ $totalPurchasingOrder }}</h2>
                <p>Purchasing Order</p>
            </div>
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l2 2.5 3.2-.4.6 3.2 2.9 1.5L19.400 12l1.300 3.200-2.900 1.500-.6 3.200-3.200-.4L12 22l-2-2.500-3.200.4-.6-3.200-2.900-1.500L4.600 12 3.300 8.800l2.900-1.500.6-3.200 3.200.4z"/><path d="m8.500 12 2.500 2.500 4.500-5"/>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h2>{{ $totalMaintenanceRequest }}</h2>
                <p>Maintenance Request</p>
            </div>
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a4 4 0 0 0 5 5L11 20a2.100 2.100 0 0 1-3-3z"/><path d="M14.7 6.3a4 4 0 0 1 4.800-3.800L17 5l2 2 2.500-2.500a4 4 0 0 1-1.800 6.800"/><path d="m4 4 6 6M3 5l2-2"/>
                </svg>
            </div>
        </div>

    </div>


    {{-- DASHBOARD CONTENT --}}
    <div class="dashboard-grid">

        {{-- KARYAWAN --}}
        <section class="panel">

            <div class="panel-header">
                <h3>Karyawan</h3>
                <a href="#">Show all</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th>Posisi</th>
                            <th>Department</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($karyawan as $item)
                            @break($loop->index === 4)

                            <tr>
                                <td>{{ $item->No_Karyawan ?? '-' }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jabatan }}</td>
                                <td>{{ $item->nama_department ?? '-' }}</td>
                                <td>
                                    @if (strtolower($item->status_karyawan ?? '') === 'aktif')
                                        <span class="status-active">
                                            {{ $item->status_karyawan }}
                                        </span>
                                    @else
                                        <span class="status-pending">
                                            {{ $item->status_karyawan ?? 'Belum ada status' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center">
                                    Belum ada data karyawan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        {{-- LATEST DISPATCH --}}
        <section class="panel dispatch-panel">

            <div class="dispatch-main">

                <div class="dispatch-heading">
                    <div>
                        <h3>Latest Dispatch</h3>

                        @if ($latestDispatch)
                            <div class="dispatch-date">
                                {{ \Carbon\Carbon::parse($latestDispatch->tanggal_keluar)->translatedFormat('d F Y') }}
                            </div>
                        @endif
                    </div>

                    <a href="#">Show Details</a>
                </div>

                @if ($latestDispatch)

                    <div class="dispatch-info-item">
                        <span>Nama Assets</span>
                        <h4>{{ $latestDispatch->nama_barang }}</h4>
                    </div>

                    <div class="dispatch-info-item">
                        <span>Assigned Designation</span>
                        <h4>{{ $latestDispatch->assigned_designation ?? '-' }}</h4>
                    </div>

                    <div class="dispatch-info-item">
                        <span>Assigned Work</span>
                        <h4>{{ $latestDispatch->assigned_work ?? 'Belum ditentukan' }}</h4>
                    </div>

                    {{-- Tidak ada di desain Figma. Hapus tanda komentar jika ingin ditampilkan.
                    <div class="dispatch-info-item">
                        <span>Kode Keluar / Jumlah</span>
                        <h4>{{ $latestDispatch->kode_keluar }} / {{ $latestDispatch->jumlah }} unit</h4>
                    </div>
                    --}}

                @else

                    <div class="panel-placeholder">
                        Belum ada transaksi barang keluar.
                    </div>

                @endif

            </div>

            @if ($latestDispatch)
                <div class="dispatch-image">
                    @if ($latestDispatch->gambar)
                        <img
                            src="{{ asset('storage/' . $latestDispatch->gambar) }}"
                            alt="{{ $latestDispatch->nama_barang }}"
                            decoding="async"
                        >
                    @else
                        <span class="image-placeholder">Foto barang belum tersedia</span>
                    @endif
                </div>
            @endif

        </section>


        {{-- MAINTENANCE HISTORY --}}
        <section class="panel">

            <div class="panel-header">
                <h3>Maintenance History</h3>
                <a href="{{ route('admin.maintenance.index') }}">Show all</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Tiket</th>
                            <th>Nama Assets</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($maintenanceHistory as $item)
                            @break($loop->index === 4)

                            <tr>
                                <td>{{ $item->nomor_tiket }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>
                                    @php
                                        // "In Progress", "in_progress", "inprogress" dianggap sama
                                        $status = str_replace([' ', '_', '-'], '', strtolower($item->status_maintenance ?? ''));

                                        $warna = match (true) {
                                            in_array($status, ['complete', 'completed', 'selesai', 'done']) => 'maintenance-complete',
                                            in_array($status, ['inprogress', 'onprogress', 'proses', 'diproses']) => 'maintenance-progress',
                                            default => 'maintenance-pending',
                                        };
                                    @endphp

                                    <span class="{{ $warna }}">{{ $item->status_maintenance ?? '-' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center">
                                    Belum ada riwayat maintenance.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>


        {{-- DEPARTMENT --}}
        <section class="panel">

            <div class="panel-header">
                <h3>Department</h3>
                <a href="#">Show all</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Department</th>
                            <th>Nama Department</th>
                            <th>Total Karyawan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($departments as $item)
                            @break($loop->index === 4)

                            <tr>
                                <td>{{ $item->kode_department }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->total_karyawan }}</td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="status-active">Active</span>
                                    @else
                                        <span class="status-pending">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center">
                                    Belum ada data department.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    </div>
    
    </div>

@endsection