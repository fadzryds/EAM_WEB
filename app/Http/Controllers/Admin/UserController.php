<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Daftar akun user.
     */
    public function index(Request $request)
    {
        $query = User::with('karyawan');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhereHas('karyawan', function ($karyawanQuery) use ($search) {
                        $karyawanQuery->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        $users = $query
            ->orderBy('username')
            ->paginate(10)
            ->withQueryString();

        return view('admin.management.index', [
            'tab' => 'user',
            'users' => $users,
        ]);
    }

    /**
     * Form tambah user.
     */
    public function create()
    {
        $karyawanList = Karyawan::whereDoesntHave('user')
            ->orderBy('nama')
            ->get();

        $roles = [
            'admin_global' => 'Admin Global',
            'admin_gudang' => 'Admin Gudang',
            'purchasing' => 'Purchasing',
            'finance' => 'Finance',
            'it_support' => 'IT Support',
            'karyawan' => 'Karyawan',
        ];

        return view('admin.users.create', compact(
            'karyawanList',
            'roles'
        ));
    }

    /**
     * Simpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                'unique:user,username',
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:user,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'role' => [
                'required',
                Rule::in([
                    'admin_global',
                    'admin_gudang',
                    'purchasing',
                    'finance',
                    'it_support',
                    'karyawan',
                ]),
            ],
            'karyawan_id' => [
                'nullable',
                'integer',
                'exists:karyawan,id',
                'unique:karyawan,user_id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
            ]);

            if (!empty($validated['karyawan_id'])) {
                Karyawan::where('id', $validated['karyawan_id'])
                    ->update(['user_id' => $user->id]);
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun user berhasil ditambahkan.');
    }

    /**
     * Detail user.
     */
    public function show($id)
    {
        $user = User::with([
            'karyawan.department',
            'karyawan.status',
        ])->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Form edit user.
     */
    public function edit($id)
    {
        $user = User::with('karyawan')->findOrFail($id);

        $karyawanList = Karyawan::whereDoesntHave('user')
            ->orWhere('user_id', $user->id)
            ->orderBy('nama')
            ->get();

        $roles = [
            'admin_global' => 'Admin Global',
            'admin_gudang' => 'Admin Gudang',
            'purchasing' => 'Purchasing',
            'finance' => 'Finance',
            'it_support' => 'IT Support',
            'karyawan' => 'Karyawan',
        ];

        return view('admin.users.edit', compact(
            'user',
            'karyawanList',
            'roles'
        ));
    }

    /**
     * Update user.
     */
    public function update(Request $request, $id)
    {
        $user = User::with('karyawan')->findOrFail($id);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('user', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('user', 'email')->ignore($user->id),
            ],
            'password' => [
                'nullable',
                'confirmed',
                Password::min(8),
            ],
            'role' => [
                'required',
                Rule::in([
                    'admin_global',
                    'admin_gudang',
                    'purchasing',
                    'finance',
                    'it_support',
                    'karyawan',
                ]),
            ],
            'karyawan_id' => [
                'nullable',
                'integer',
                'exists:karyawan,id',
                Rule::unique('karyawan', 'user_id')->ignore(
                    $user->id,
                    'user_id'
                ),
            ],
        ]);

        DB::transaction(function () use ($validated, $user) {
            $user->username = $validated['username'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];

            if (!empty($validated['password'])) {
                $user->password = $validated['password'];
            }

            $user->save();

            // Lepaskan relasi lama jika ada.
            Karyawan::where('user_id', $user->id)
                ->update(['user_id' => null]);

            // Hubungkan ke karyawan pilihan baru.
            if (!empty($validated['karyawan_id'])) {
                Karyawan::where('id', $validated['karyawan_id'])
                    ->update(['user_id' => $user->id]);
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Hapus akun user tanpa menghapus data karyawan.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun yang sedang digunakan.'
            );
        }

        DB::transaction(function () use ($user) {
            // Pertahankan data karyawan, lepaskan hubungan akunnya.
            Karyawan::where('user_id', $user->id)
                ->update(['user_id' => null]);

            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun user berhasil dihapus. Data karyawan tetap tersimpan.');
    }
}