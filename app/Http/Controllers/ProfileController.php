<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Profil
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = auth()->user();

        $user->load([
            'karyawan.department',
            'karyawan.status',
        ]);

        return view('profile.index', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Biodata Karyawan
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = auth()->user();

        $karyawan = $user->karyawan;

        if (!$karyawan) {
            return back()->with(
                'error',
                'Data karyawan belum terhubung dengan akun ini.'
            );
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'agama' => ['nullable', 'string', 'max:50'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ]);

        $karyawan->update($validated);

        return back()->with(
            'success',
            'Biodata berhasil diperbarui.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Email
    |--------------------------------------------------------------------------
    */

    public function updateEmail(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('user', 'email')->ignore($user->id),
            ],
            'current_password' => ['required', 'current_password'],
        ]);

        $user->email = $validated['email'];
        $user->save();

        return back()->with(
            'success',
            'Email berhasil diperbarui.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = auth()->user();

        $user->password = $validated['password'];
        $user->save();

        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }
}
