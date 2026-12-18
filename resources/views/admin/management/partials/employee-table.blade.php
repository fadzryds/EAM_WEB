<div class="management-content">

    {{-- Toolbar --}}
    <div class="management-toolbar">

        <form action="{{ route('admin.employee.index') }}"
              method="GET"
              class="management-search">

            <span class="management-search-icon">⌕</span>

            <input
                type="text"
                name="search"
                placeholder="Cari nama karyawan, nomor karyawan, jabatan..."
                value="{{ request('search') }}"
            >

        </form>

        <div class="management-toolbar-actions">

            <a href="{{ route('admin.employee.create') }}"
               class="management-button management-button-primary">
                + Tambah Karyawan
            </a>

        </div>

    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="management-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="management-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="management-table-container">

        <table class="management-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Karyawan</th>
                    <th>No. Karyawan</th>
                    <th>Username</th>
                    <th>Department</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($karyawan as $index => $item)

                    <tr>
                        <td>
                            {{ $karyawan->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $item->nama }}</strong>
                        </td>

                        <td>
                            {{ $item->No_Karyawan ?? '-' }}
                        </td>

                        <td>
                            {{ $item->user?->username ?? 'Belum terhubung' }}
                        </td>

                        <td>
                            {{ $item->department?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $item->jabatan }}
                        </td>

                        <td>
                            @if($item->status)
                                <span class="management-status">
                                    {{ $item->status->nama_status }}
                                </span>
                            @else
                                <span class="management-status neutral">
                                    -
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="management-actions">

                                <a href="{{ route('admin.employee.show', $item->id) }}"
                                   class="management-action">
                                    Detail
                                </a>

                                <a href="{{ route('admin.employee.edit', $item->id) }}"
                                   class="management-action edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.employee.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data karyawan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="management-action delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="management-empty">
                            Belum ada data karyawan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="management-pagination">
        {{ $karyawan->links() }}
    </div>

</div>