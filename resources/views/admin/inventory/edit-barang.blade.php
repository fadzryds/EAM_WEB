@extends('admin.layouts.app')

@section('title', 'Edit Barang - EAM JDN')

@section('content')

<div class="inventory-edit-page">

    <div class="inventory-edit-heading">
        <div>
            <span class="page-eyebrow">Asset Management / Inventory</span>
            <h1>Edit Barang</h1>
            <p>Perbarui informasi master barang perusahaan.</p>
        </div>

        <a href="{{ route('admin.inventory.show', $barang->id) }}"
           class="inventory-edit-back">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="inventory-edit-alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.inventory.update', $barang->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="inventory-edit-form"
    >
        @csrf
        @method('PUT')

        <div class="inventory-edit-card">

            <div class="inventory-edit-card-header">
                <div>
                    <span class="inventory-edit-label">MASTER DATA</span>
                    <h2>Informasi Barang</h2>
                    <p>Data utama barang yang digunakan dalam pencatatan aset.</p>
                </div>
            </div>

            <div class="inventory-edit-grid">

                <div class="inventory-edit-field">
                    <label for="kode_barang">Kode Barang <span>*</span></label>
                    <input
                        type="text"
                        id="kode_barang"
                        name="kode_barang"
                        value="{{ old('kode_barang', $barang->kode_barang) }}"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="inventory-edit-field">
                    <label for="nama_barang">Nama Barang <span>*</span></label>
                    <input
                        type="text"
                        id="nama_barang"
                        name="nama_barang"
                        value="{{ old('nama_barang', $barang->nama_barang) }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="inventory-edit-field">
                    <label for="kategori_id">Kategori <span>*</span></label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>

                        @foreach ($kategori as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('kategori_id', $barang->kategori_id) == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->nama_kategori ?? $item->jenis_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="inventory-edit-field">
                    <label for="merk">Merk <span>*</span></label>
                    <input
                        type="text"
                        id="merk"
                        name="merk"
                        value="{{ old('merk', $barang->merk) }}"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="inventory-edit-field">
                    <label for="umur_ekonomis_tahun">
                        Umur Ekonomis (Tahun) <span>*</span>
                    </label>
                    <input
                        type="number"
                        id="umur_ekonomis_tahun"
                        name="umur_ekonomis_tahun"
                        value="{{ old('umur_ekonomis_tahun', $barang->umur_ekonomis_tahun) }}"
                        min="1"
                        required
                    >
                </div>

                <div class="inventory-edit-field inventory-edit-full">
                    <label for="spesifikasi">Spesifikasi <span>*</span></label>
                    <textarea
                        id="spesifikasi"
                        name="spesifikasi"
                        rows="5"
                        required
                    >{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                </div>

                <div class="inventory-edit-field inventory-edit-full">
                    <label for="gambar">Gambar Barang</label>

                    @if ($barang->gambar)
                        <div class="inventory-current-image">
                            <img
                                src="{{ asset('storage/barang/' . basename($barang->gambar)) }}"
                                alt="{{ $barang->nama_barang }}"
                            >
                            <span>Gambar saat ini</span>
                        </div>
                    @endif

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>
                </div>

            </div>
        </div>

        <div class="inventory-edit-actions">
            <a href="{{ route('admin.inventory.show', $barang->id) }}"
               class="inventory-edit-cancel">
                Batal
            </a>

            <button type="submit" class="inventory-edit-submit">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection