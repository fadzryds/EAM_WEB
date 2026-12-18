<div class="user-form-grid">

    <div class="user-form-group user-form-full">
        <label for="karyawan_id">Hubungkan Data Karyawan</label>

        <select name="karyawan_id" id="karyawan_id">
            <option value="">-- Tidak dihubungkan --</option>

            @foreach($karyawanList as $karyawan)
                <option value="{{ $karyawan->id }}"
                    @selected(old('karyawan_id', isset($user) ? $user->karyawan?->id : '') == $karyawan->id)>
                    {{ $karyawan->nama }}
                    - {{ $karyawan->No_Karyawan ?: 'Tanpa nomor karyawan' }}
                </option>
            @endforeach
        </select>

        <small>Satu data karyawan hanya dapat terhubung dengan satu akun user.</small>
        @error('karyawan_id') <span class="user-error">{{ $message }}</span> @enderror
    </div>

    <div class="user-form-group">
        <label for="username">Username <span>*</span></label>
        <input type="text" name="username" id="username"
               value="{{ old('username', $user->username ?? '') }}"
               maxlength="50" required placeholder="Masukkan username">
        @error('username') <span class="user-error">{{ $message }}</span> @enderror
    </div>

    <div class="user-form-group">
        <label for="email">Email <span>*</span></label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $user->email ?? '') }}"
               maxlength="100" required placeholder="Masukkan email">
        @error('email') <span class="user-error">{{ $message }}</span> @enderror
    </div>

    <div class="user-form-group">
        <label for="role">Role <span>*</span></label>
        <select name="role" id="role" required>
            <option value="">-- Pilih Role --</option>
            @foreach($roles as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('role', isset($user) ? $user->getRawOriginal('role') : '') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('role') <span class="user-error">{{ $message }}</span> @enderror
    </div>

    <div class="user-form-group">
        <label for="password">
            Password
            @if(!isset($user)) <span>*</span> @endif
        </label>
        <input type="password" name="password" id="password"
               autocomplete="new-password"
               placeholder="{{ isset($user) ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
               {{ isset($user) ? '' : 'required' }}>
        @error('password') <span class="user-error">{{ $message }}</span> @enderror
    </div>

    <div class="user-form-group">
        <label for="password_confirmation">
            Konfirmasi Password
            @if(!isset($user)) <span>*</span> @endif
        </label>
        <input type="password" name="password_confirmation"
               id="password_confirmation"
               autocomplete="new-password"
               placeholder="Ulangi password"
               {{ isset($user) ? '' : 'required' }}>
    </div>

</div>