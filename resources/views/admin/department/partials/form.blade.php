<div class="department-form-grid">

    <div class="department-form-group">
        <label for="kode_department">Kode Department</label>

        <input
            type="text"
            id="kode_department"
            name="kode_department"
            value="{{ old('kode_department', $department->kode_department ?? '') }}"
            placeholder="Contoh: IT-001"
            required
        >

        @error('kode_department')
            <small class="department-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="department-form-group">
        <label for="name">Nama Department</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $department->name ?? '') }}"
            placeholder="Masukkan nama department"
            required
        >

        @error('name')
            <small class="department-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="department-form-group full">
        <label for="deskripsi">Deskripsi</label>

        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            placeholder="Masukkan deskripsi department..."
        >{{ old('deskripsi', $department->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <small class="department-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="department-form-group">
        <label for="is_active">Status Department</label>

        <select id="is_active" name="is_active" required>
            <option value="1"
                {{ (string) old('is_active', isset($department) ? (int) $department->is_active : 1) === '1' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0"
                {{ (string) old('is_active', isset($department) ? (int) $department->is_active : 1) === '0' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>

        @error('is_active')
            <small class="department-error">{{ $message }}</small>
        @enderror
    </div>

</div>