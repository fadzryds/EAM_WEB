<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_department', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $departments = $query
            ->withCount('karyawan')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.department.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.department.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_department' => [
                'required',
                'string',
                'max:30',
                'unique:department,kode_department',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        Department::create($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department berhasil ditambahkan.');
    }

    public function show($id)
    {
        $department = Department::withCount('karyawan')
            ->findOrFail($id);

        return view('admin.department.show', compact('department'));
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('admin.department.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'kode_department' => [
                'required',
                'string',
                'max:30',
                Rule::unique('department', 'kode_department')
                    ->ignore($department->id),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $department->update($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
    
        if (
            $department->karyawan()->exists() ||
            $department->unitAset()->exists() ||
            $department->maintenance()->exists()
        ) {
            return back()->with(
                'error',
                'Department tidak dapat dihapus karena masih digunakan oleh data karyawan, aset, atau maintenance.'
            );
        }
    
        $department->delete();
    
        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department berhasil dihapus.');
    }
}
