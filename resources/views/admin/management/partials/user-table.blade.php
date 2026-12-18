<div class="management-content">

    {{-- Toolbar --}}
    <div class="management-toolbar">

        <form action="{{ route('admin.users.index') }}"
              method="GET"
              class="management-search">

            <span class="management-search-icon">⌕</span>

            <input
                type="text"
                name="search"
                placeholder="Cari username, email, atau role..."
                value="{{ request('search') }}"
            >

        </form>

        <div class="management-toolbar-actions">

            <a href="{{ route('admin.users.create') }}"
               class="management-button management-button-primary">
                + Tambah User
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
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Nama Karyawan</th>
                    <th>Relasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $index => $item)

                    <tr>
                        <td>
                            {{ $users->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $item->username }}</strong>
                        </td>

                        <td>
                            {{ $item->email }}
                        </td>

                        <td>
                            <span class="management-status neutral">
                                {{ str($item->getRawOriginal('role'))->replace('_', ' ')->title() }}
                            </span>
                        </td>

                        <td>
                            {{ $item->karyawan?->nama ?? '-' }}
                        </td>

                        <td>
                            @if($item->karyawan)
                                <span class="management-status">
                                    Terhubung
                                </span>
                            @else
                                <span class="management-status inactive">
                                    Belum terhubung
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="management-actions">

                                <a href="{{ route('admin.users.show', $item->id) }}"
                                   class="management-action">
                                    Detail
                                </a>

                                <a href="{{ route('admin.users.edit', $item->id) }}"
                                   class="management-action edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.users.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?')">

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
                        <td colspan="7" class="management-empty">
                            Belum ada data user.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="management-pagination">
        {{ $users->links() }}
    </div>

</div>