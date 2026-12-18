@extends('admin.layouts.app')

@section('title', 'Department')

@section('content')

<div class="department-page">

    <div class="department-heading">
        <div>
            <span class="department-eyebrow">Master Data</span>
            <h1>Department</h1>
            <p>Kelola data department perusahaan.</p>
        </div>

        <a href="{{ route('admin.departments.create') }}"
           class="department-button primary">
            + Tambah Department
        </a>
    </div>

    @if(session('success'))
        <div class="department-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="department-alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="department-toolbar">

        <form action="{{ route('admin.departments.index') }}"
              method="GET"
              class="department-search">

            <input
                type="text"
                name="search"
                placeholder="Cari kode atau nama department..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>

            <button type="submit">Filter</button>

            <a href="{{ route('admin.departments.index') }}">
                Reset
            </a>

        </form>

    </div>

    <div class="department-table-container">

        <table class="department-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Department</th>
                    <th>Nama Department</th>
                    <th>Jumlah Karyawan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($departments as $department)

                    <tr>
                        <td>
                            {{ $departments->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $department->kode_department }}</strong>
                        </td>

                        <td>{{ $department->name }}</td>

                        <td>{{ $department->karyawan_count }}</td>

                        <td>
                            @if($department->is_active)
                                <span class="department-status active">
                                    Aktif
                                </span>
                            @else
                                <span class="department-status inactive">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="department-actions">

                                <a href="{{ route('admin.departments.show', $department->id) }}"
                                   class="department-action detail">
                                    Detail
                                </a>

                                <a href="{{ route('admin.departments.edit', $department->id) }}"
                                   class="department-action edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.departments.destroy', $department->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus department ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="department-action delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="department-empty">
                            Data department belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="department-pagination">
        {{ $departments->links() }}
    </div>

</div>

@endsection