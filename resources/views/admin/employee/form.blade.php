<div class="employee-form-grid">

    <div class="employee-form-group employee-form-full">
        <label for="user_id">Hubungkan Akun User</label>
        <select name="user_id" id="user_id">
            <option value="">-- Belum memiliki akun --</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    @selected(old('user_id', $karyawan->user_id ?? '') == $user->id)>
                    {{ $user->username }} - {{ $user->email }}
                </option>
            @endforeach
        </select>
        <small>Pilih akun yang belum terhubung dengan karyawan lain.</small>
        @error('user_id') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="nama">Nama Lengkap <span>*</span></label>
        <input type="text" name="nama" id="nama"
               value="{{ old('nama', $karyawan->nama ?? '') }}"
               placeholder="Masukkan nama lengkap" required>
        @error('nama') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="No_Karyawan">Nomor Karyawan</label>
        <input type="text" name="No_Karyawan" id="No_Karyawan"
               value="{{ old('No_Karyawan', $karyawan->No_Karyawan ?? '') }}"
               placeholder="Masukkan nomor karyawan">
        @error('No_Karyawan') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="jenis_kelamin">Jenis Kelamin <span>*</span></label>
        <select name="jenis_kelamin" id="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="L" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin ?? '') === 'L')>
                Laki-laki
            </option>
            <option value="P" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin ?? '') === 'P')>
                Perempuan
            </option>
        </select>
        @error('jenis_kelamin') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="no_telepon">Nomor Telepon</label>
        <input type="text" name="no_telepon" id="no_telepon"
               value="{{ old('no_telepon', $karyawan->no_telepon ?? '') }}"
               placeholder="Masukkan nomor telepon">
        @error('no_telepon') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="tempat_lahir">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" id="tempat_lahir"
               value="{{ old('tempat_lahir', $karyawan->tempat_lahir ?? '') }}"
               placeholder="Masukkan tempat lahir">
        @error('tempat_lahir') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="tanggal_lahir">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
               value="{{ old('tanggal_lahir', isset($karyawan) && $karyawan->tanggal_lahir ? $karyawan->tanggal_lahir->format('Y-m-d') : '') }}">
        @error('tanggal_lahir') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="agama">Agama</label>
        <input type="text" name="agama" id="agama"
               value="{{ old('agama', $karyawan->agama ?? '') }}"
               placeholder="Masukkan agama">
        @error('agama') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="department_id">Department <span>*</span></label>
        <select name="department_id" id="department_id" required>
            <option value="">-- Pilih Department --</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $karyawan->department_id ?? '') == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="jabatan">Jabatan <span>*</span></label>
        <input type="text" name="jabatan" id="jabatan"
               value="{{ old('jabatan', $karyawan->jabatan ?? '') }}"
               placeholder="Masukkan jabatan" required>
        @error('jabatan') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group">
        <label for="status_id">Status Karyawan <span>*</span></label>
        <select name="status_id" id="status_id" required>
            <option value="">-- Pilih Status --</option>
            @foreach($statuses as $status)
                <option value="{{ $status->id }}"
                    @selected(old('status_id', $karyawan->status_id ?? '') == $status->id)>
                    {{ $status->nama_status }}
                </option>
            @endforeach
        </select>
        @error('status_id') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

    <div class="employee-form-group employee-form-full">
        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat" rows="4"
                  placeholder="Masukkan alamat lengkap">{{ old('alamat', $karyawan->alamat ?? '') }}</textarea>
        @error('alamat') <span class="employee-error">{{ $message }}</span> @enderror
    </div>

</div>