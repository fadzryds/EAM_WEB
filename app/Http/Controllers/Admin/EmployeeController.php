<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\User;
use App\Models\Department;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Menampilkan daftar karyawan.
     */
    public function index(Request $request)
    {
        $query = Karyawan::with(['user', 'department', 'status']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('No_Karyawan', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $karyawan = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $statuses = Status::orderBy('nama_status')->get();

        return view('admin.management.index', [
            'tab' => 'employee',
            'karyawan' => $karyawan,
            'departments' => $departments,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Menampilkan form tambah karyawan.
     */
    public function create()
    {
        // Hanya tampilkan akun yang belum terhubung ke karyawan.
        $users = User::whereDoesntHave('karyawan')
            ->orderBy('username')
            ->get();

        $departments = Department::orderBy('name')->get();
        $statuses = Status::orderBy('nama_status')->get();

        return view('admin.employee.create', compact(
            'users',
            'departments',
            'statuses'
        ));
    }

    /**
     * Menyimpan data karyawan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                'exists:user,id',
                'unique:karyawan,user_id',
            ],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'No_Karyawan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'agama' => ['nullable', 'string', 'max:50'],
            'status_id' => ['required', 'exists:status,id'],
            'department_id' => ['required', 'exists:department,id'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
        ]);

        Karyawan::create($validated);

        return redirect()
            ->route('admin.employee.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail karyawan.
     */
    public function show($id)
    {
        $karyawan = Karyawan::with([
            'user',
            'department',
            'status',
        ])->findOrFail($id);

        return view('admin.employee.show', compact('karyawan'));
    }

    /**
     * Menampilkan form edit karyawan.
     */
    public function edit($id)
    {
        $karyawan = Karyawan::with('user')->findOrFail($id);

        // Akun yang belum digunakan ditambah akun yang sedang terhubung.
        $users = User::whereDoesntHave('karyawan')
            ->orWhere('id', $karyawan->user_id)
            ->orderBy('username')
            ->get();

        $departments = Department::orderBy('name')->get();
        $statuses = Status::orderBy('nama_status')->get();

        return view('admin.employee.edit', compact(
            'karyawan',
            'users',
            'departments',
            'statuses'
        ));
    }

    /**
     * Memperbarui data karyawan.
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $validated = $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                'exists:user,id',
                Rule::unique('karyawan', 'user_id')->ignore($karyawan->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'No_Karyawan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'agama' => ['nullable', 'string', 'max:50'],
            'status_id' => ['required', 'exists:status,id'],
            'department_id' => ['required', 'exists:department,id'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
        ]);

        $karyawan->update($validated);

        return redirect()
            ->route('admin.employee.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Menghapus data karyawan saja, bukan akun user.
     */
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Jangan hapus karyawan yang masih memiliki riwayat transaksi.
        if (
            $karyawan->instalasi()->exists() ||
            $karyawan->maintenanceDiajukan()->exists() ||
            $karyawan->maintenanceDitangani()->exists()
        ) {
            return back()->with(
                'error',
                'Data karyawan tidak dapat dihapus karena masih memiliki riwayat transaksi.'
            );
        }

        $karyawan->delete();

        return redirect()
            ->route('admin.employee.index')
            ->with('success', 'Data karyawan berhasil dihapus. Akun user tetap tersimpan.');
    }
}