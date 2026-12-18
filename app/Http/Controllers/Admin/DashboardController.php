<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. DATA KARYAWAN
        // ==========================================
        $karyawan = DB::table('karyawan as k')
            ->leftJoin('department as d', 'd.id', '=', 'k.department_id')
            ->leftJoin('status as s', 's.id', '=', 'k.status_id')
            ->select(
                'k.id',
                'k.nama',
                'k.No_Karyawan',
                'k.jabatan',
                'k.no_telepon',
                'd.name as nama_department',
                's.nama_status as status_karyawan'
            )
            ->orderByDesc('k.id')
            ->limit(5)
            ->get();


        // ==========================================
        // 2. LATEST DISPATCH
        // ==========================================
        $latestDispatch = DB::table('aset_keluar as ak')
            ->join('barang as b', 'b.id', '=', 'ak.barang_id')
            ->leftJoin(
                'instalasi_detail as idt',
                'idt.id',
                '=',
                'ak.instalasi_detail_id'
            )
            ->leftJoin('instalasi as i', 'i.id', '=', 'idt.instalasi_id')
            ->leftJoin('unit_aset as ua', 'ua.id', '=', 'idt.unit_aset_id')
            ->leftJoin('department as d', 'd.id', '=', 'ua.department_id')
            ->leftJoin('karyawan as k', 'k.id', '=', 'i.karyawan_id')
            ->select(
                'ak.id',
                'ak.kode_keluar',
                'ak.jumlah',
                'ak.tanggal_keluar',
                'b.nama_barang',
                'ua.no_assets',
                'b.gambar',
                'd.name as assigned_designation',
                'k.jabatan as assigned_work',
                'i.nomor_tiket',
                'i.customer',
                'i.jenis_pekerjaan'
            )
            ->orderByDesc('ak.tanggal_keluar')
            ->orderByDesc('ak.id')
            ->first();


        
        // ==========================================
        // 3. MAINTENANCE HISTORY
        // ==========================================
        $maintenanceHistory = DB::table('maintenance_detail as md')
            ->join('maintenance as m', 'm.id', '=', 'md.maintenance_id')
            ->join('unit_aset as ua', 'ua.id', '=', 'md.unit_aset_id')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->leftJoin('department as d', 'd.id', '=', 'm.department_id')
            ->leftJoin('karyawan as k', 'k.id', '=', 'm.teknisi_id')
            ->leftJoin('status as s', 's.id', '=', 'm.status_id')
            ->select(
                'md.id',
                'md.tindakan',
                'md.keterangan',
                'md.created_at',
                'ua.no_assets',
                'b.nama_barang',
                DB::raw('1 as jumlah'),
                'm.nomor_tiket',
                'm.jenis_maintenance',
                'm.tanggal_pengajuan',
                'm.tanggal_mulai',
                'm.tanggal_selesai',
                'm.keluhan',
                'm.catatan',
                'd.name as nama_department',
                'k.nama as nama_teknisi',
                's.nama_status as status_maintenance'
            )
            ->orderByDesc('md.created_at')
            ->orderByDesc('md.id')
            ->limit(5)
            ->get();



        // ==========================================
        // 4. DATA DEPARTMENT
        // ==========================================
        $departments = DB::table('department as d')
            ->leftJoin('karyawan as k', 'k.department_id', '=', 'd.id')
            ->select(
                'd.id',
                'd.kode_department',
                'd.name',
                'd.is_active',
                DB::raw('COUNT(k.id) as total_karyawan')
            )
            ->groupBy(
                'd.id',
                'd.kode_department',
                'd.name',
                'd.is_active'
            )
            ->orderBy('d.name')
            ->get();


        // ==========================================
        // 5. DATA RINGKASAN DASHBOARD
        // ==========================================
        $totalKaryawan = DB::table('karyawan')->count();

        $totalDepartment = DB::table('department')->count();

        $totalPurchasingOrder = DB::table('pengadaan')->count();

        $totalMaintenanceRequest = DB::table('maintenance')->count();


        // ==========================================
        // 6. KIRIM DATA KE VIEW
        // ==========================================
        return view('admin.dashboard.index', compact(
            'karyawan',
            'latestDispatch',
            'maintenanceHistory',
            'departments',
            'totalKaryawan',
            'totalDepartment',
            'totalPurchasingOrder',
            'totalMaintenanceRequest'
        ));
    }
}
