<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class MaintenanceController extends Controller
{
    // ==========================================
    // INDEX
    // ==========================================
    
    public function index(Request $request)
    {
        $query = DB::table('maintenance_detail as md')
            ->join('maintenance as m', 'm.id', '=', 'md.maintenance_id')
            ->join('unit_aset as ua', 'ua.id', '=', 'md.unit_aset_id')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->leftJoin('kategori_barang as kb', 'kb.id', '=', 'b.kategori_id')
            ->leftJoin('department as d', 'd.id', '=', 'm.department_id')
            ->leftJoin('karyawan as k', 'k.id', '=', 'm.teknisi_id')
            ->leftJoin('status as s', 's.id', '=', 'm.status_id')
            ->select(
                'md.id as detail_id',
                'm.id as maintenance_id',
                'ua.no_assets',
                'b.nama_barang',
                'k.nama as nama_teknisi',
                'm.tanggal_pengajuan as tanggal_maintenance',
                'd.name as nama_department',
                'kb.nama_kategori',
                's.nama_status as status_is'
            );

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('ua.no_assets', 'like', "%{$search}%")
                    ->orWhere('b.nama_barang', 'like', "%{$search}%")
                    ->orWhere('m.nomor_tiket', 'like', "%{$search}%")
                    ->orWhere('d.name', 'like', "%{$search}%")
                    ->orWhere('k.nama', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('b.kategori_id', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('s.nama_status', $request->status);
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'm.tanggal_pengajuan',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'm.tanggal_pengajuan',
                '<=',
                $request->tanggal_selesai
            );
        }

        $maintenance = $query
            ->orderByDesc('m.tanggal_pengajuan')
            ->orderByDesc('md.id')
            ->paginate(10)
            ->withQueryString();

        // Kategori: tetap berupa objek karena Blade menggunakan $item->id
        $kategori = DB::table('kategori_barang')
            ->orderBy('jenis_kategori')
            ->get();

        // Status: harus berupa string karena Blade menggunakan {{ $status }}
        $statusMaintenance = DB::table('status')
            ->where('is_active', 1)
            ->orderBy('nama_status')
            ->pluck('nama_status');

        return view('admin.maintenance.index', compact(
            'maintenance',
            'kategori',
            'statusMaintenance'
        ));
    }


    // ==========================================
    // CREATE
    // ==========================================
    public function create()
    {
        // DATA KARYAWAN
        // Pemohon: seluruh karyawan aktif
        $karyawan = DB::table('karyawan')
            ->where('status_id', 1)
            ->orderBy('nama')
            ->get();

        // Teknisi: hanya karyawan dengan jabatan Teknisi
        $teknisi = DB::table('karyawan')
            ->where('jabatan', 'Teknisi')
            ->where('status_id', 1)
            ->orderBy('nama')
            ->get();

        // DATA DEPARTMENT
        $department = DB::table('department')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        // DATA STATUS MAINTENANCE
        $statusMaintenance = DB::table('status')
            ->where('jenis_status', 'Maintenance')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();

        // DATA UNIT ASET
        $barang = DB::table('unit_aset as ua')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->select(
                'ua.id',
                'ua.no_assets',
                'ua.department_id',
                'b.nama_barang'
            )
            ->orderBy('ua.no_assets')
            ->get();

        return view('admin.maintenance.create', compact(
            'karyawan',
            'teknisi',
            'department',
            'statusMaintenance',
            'barang'
        ));
    }

    // ==========================================
    // STORE
    // ==========================================
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:department,id'],
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'teknisi_id' => [
                'required',
                Rule::exists('karyawan', 'id')
                    ->where('jabatan', 'Teknisi')
                    ->where('status_id', 1),
            ],
            'status_id' => [
                    'required',
                    Rule::exists('status', 'id')
                        ->where('jenis_status', 'Maintenance')
                        ->where('is_active', 1),
            ],
            'tanggal_pengajuan' => ['required', 'date'],
            'jenis_maintenance' => ['required', 'string', 'max:50'],
            'keluhan' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],

            'barang' => ['required', 'array', 'min:1'],
            'barang.*.unit_aset_id' => [
                'required',
                'distinct',
                'exists:unit_aset,id'
            ],
            'barang.*.tindakan' => [
                'required',
                'string',
                'max:50'
            ],
            'barang.*.keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $nomorTiket = 'TKT-MTN-' . now()->format('Ymd')
                . '-' . strtoupper(Str::random(5));

            $maintenanceId = DB::table('maintenance')->insertGetId([
                'nomor_tiket' => $nomorTiket,
                'department_id' => $validated['department_id'],
                'karyawan_id' => $validated['karyawan_id'],
                'teknisi_id' => $validated['teknisi_id'],
                'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
                'jenis_maintenance' => $validated['jenis_maintenance'],
                'keluhan' => $validated['keluhan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'status_id' => $validated['status_id'],
                'created_at' => now(),
            ]);

            foreach ($validated['barang'] as $item) {
                DB::table('maintenance_detail')->insert([
                    'maintenance_id' => $maintenanceId,
                    'unit_aset_id' => $item['unit_aset_id'],
                    'tindakan' => $item['tindakan'],
                    'keterangan' => $item['keterangan'] ?? null,
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('admin.maintenance.index')
            ->with('success', 'Maintenance berhasil dibuat.');
    }


    // ==========================================
    // SHOW
    // ==========================================
    public function show(string $id)
    {
        // DATA UTAMA MAINTENANCE
        $maintenance = DB::table('maintenance as m')
            ->leftJoin('department as d', 'd.id', '=', 'm.department_id')
            ->leftJoin('karyawan as k', 'k.id', '=', 'm.karyawan_id')
            ->leftJoin('karyawan as teknisi', 'teknisi.id', '=', 'm.teknisi_id')
            ->leftJoin('status as s', 's.id', '=', 'm.status_id')
            ->where('m.id', $id)
            ->select(
                'm.*',
                'm.id as maintenance_id',
                'd.name as nama_department',
                'k.nama as nama_pemohon',
                'teknisi.nama as nama_teknisi',
                's.nama_status'
            )
            ->first();

        abort_if(!$maintenance, 404);

        // DETAIL UNIT ASET MAINTENANCE
        $details = DB::table('maintenance_detail as md')
            ->join('unit_aset as ua', 'ua.id', '=', 'md.unit_aset_id')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->where('md.maintenance_id', $id)
            ->select(
                'md.id',
                'md.maintenance_id',
                'md.unit_aset_id',
                'md.tindakan',
                'md.keterangan',
                'ua.no_assets',
                'b.nama_barang'
            )
            ->orderBy('md.id')
            ->get();

        // Status tiket maintenance
        foreach ($details as $item) {
            $item->status_is = $maintenance->nama_status;
        }

        return view('admin.maintenance.show', compact(
            'maintenance',
            'details'
        ));
    }



    // ==========================================
    // EDIT
    // ==========================================
    
    public function edit(string $id)
    {
        // DATA UTAMA MAINTENANCE
        $maintenance = DB::table('maintenance as m')
            ->leftJoin('department as d', 'd.id', '=', 'm.department_id')
            ->leftJoin('karyawan as k', 'k.id', '=', 'm.karyawan_id')
            ->leftJoin('karyawan as teknisi', 'teknisi.id', '=', 'm.teknisi_id')
            ->leftJoin('status as s', 's.id', '=', 'm.status_id')
            ->where('m.id', $id)
            ->select(
                'm.*',
                'm.id as maintenance_id',
                'm.tanggal_pengajuan as tanggal_maintenance',
                DB::raw('NULL as customer'),
                'd.name as nama_department',
                'k.nama as nama_karyawan',
                'teknisi.nama as nama_teknisi',
                's.nama_status'
            )
            ->first();

        abort_if(!$maintenance, 404);

        // DATA KARYAWAN / TEKNISI
        // Pemohon: seluruh karyawan aktif
        $karyawan = DB::table('karyawan')
            ->where('status_id', 1)
            ->orderBy('nama')
            ->get();

        // Teknisi: hanya karyawan dengan jabatan Teknisi
        $teknisi = DB::table('karyawan')
            ->where('jabatan', 'Teknisi')
            ->where('status_id', 1)
            ->orderBy('nama')
            ->get();

        // DATA DEPARTMENT
        $department = DB::table('department')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        // DATA STATUS
        $statusMaintenance = DB::table('status')
            ->where('jenis_status', 'Maintenance')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();

        // DAFTAR UNIT ASET
        $barang = DB::table('unit_aset as ua')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->select(
                'ua.id',
                'ua.no_assets',
                'ua.department_id',
                'b.nama_barang'
            )
            ->orderBy('ua.no_assets')
            ->get();

        // DETAIL UNIT ASET YANG SUDAH TERDAFTAR
        $details = DB::table('maintenance_detail as md')
            ->join('unit_aset as ua', 'ua.id', '=', 'md.unit_aset_id')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->join('maintenance as m', 'm.id', '=', 'md.maintenance_id')
            ->leftJoin('status as s', 's.id', '=', 'm.status_id')
            ->where('md.maintenance_id', $id)
            ->select(
                'md.id',
                'md.maintenance_id',
                'md.unit_aset_id',
                'md.unit_aset_id as barang_id',
                'md.tindakan',
                'md.keterangan',
                'md.created_at',
                'ua.no_assets',
                'b.nama_barang',
                DB::raw('1 as jumlah'),
                's.nama_status as status_is'
            )
            ->orderBy('md.id')
            ->get();

            return view('admin.maintenance.edit', compact(
                'maintenance',
                'details',
                'karyawan',
                'teknisi',
                'department',
                'statusMaintenance',
                'barang'
            ));
        }

        
        // ==========================================
        // UPDATE
        // ==========================================
        public function update(Request $request, string $id)
        {
            $validated = $request->validate([
                'department_id' => ['required', 'exists:department,id'],
                'karyawan_id' => ['required', 'exists:karyawan,id'],
                'teknisi_id' => [
                    'required',
                    Rule::exists('karyawan', 'id')
                        ->where('jabatan', 'Teknisi')
                        ->where('status_id', 1),
                ],
                'status_id' => [
                    'required',
                    Rule::exists('status', 'id')
                        ->where('jenis_status', 'Maintenance')
                        ->where('is_active', 1),
                ],
                'tanggal_pengajuan' => ['required', 'date'],
                'tanggal_mulai' => ['nullable', 'date'],
                'tanggal_selesai' => ['nullable', 'date'],
                'jenis_maintenance' => ['required', 'string', 'max:50'],
                'keluhan' => ['nullable', 'string'],
                'catatan' => ['nullable', 'string'],

                'barang' => ['required', 'array', 'min:1'],

                'barang.*.unit_aset_id' => [
                    'required',
                    'distinct',
                    Rule::exists('unit_aset', 'id')
                        ->where('department_id', $request->department_id),
                ],
                
                'barang.*.tindakan' => [
                    'required',
                    'string',
                    'max:50',
                ],
                
                'barang.*.keterangan' => [
                    'nullable',
                    'string',
                ],
            ]);

            DB::transaction(function () use ($validated, $id) {
                $record = DB::table('maintenance')
                    ->where('id', $id)
                    ->first();

                abort_if(!$record, 404);

                DB::table('maintenance')
                    ->where('id', $id)
                    ->update([
                        'department_id' => $validated['department_id'],
                        'karyawan_id' => $validated['karyawan_id'],
                        'teknisi_id' => $validated['teknisi_id'],
                        'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
                        'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
                        'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
                        'jenis_maintenance' => $validated['jenis_maintenance'],
                        'keluhan' => $validated['keluhan'] ?? null,
                        'catatan' => $validated['catatan'] ?? null,
                        'status_id' => $validated['status_id'],
                    ]);

                DB::table('maintenance_detail')
                    ->where('maintenance_id', $id)
                    ->delete();

                foreach ($validated['barang'] as $item) {
                    DB::table('maintenance_detail')->insert([
                        'maintenance_id' => $id,
                        'unit_aset_id' => $item['unit_aset_id'],
                        'tindakan' => $item['tindakan'],
                        'keterangan' => $item['keterangan'] ?? null,
                        'created_at' => now(),
                    ]);
                }
            });

            return redirect()
                ->route('admin.maintenance.show', $id)
                ->with('success', 'Maintenance berhasil diperbarui.');
        }


        // ==========================================
        // DESTROY
        // ========================================== 
        public function destroy(string $id)
        {
            $record = DB::table('maintenance')
                ->where('id', $id)
                ->first();

            abort_if(!$record, 404);

            DB::transaction(function () use ($id) {
                DB::table('maintenance_detail')
                    ->where('maintenance_id', $id)
                    ->delete();

                DB::table('maintenance')
                    ->where('id', $id)
                    ->delete();
            });

            return redirect()
                ->route('admin.maintenance.index')
                ->with('success', 'Maintenance berhasil dihapus.');
        }

}   