<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    /**
     * Menampilkan daftar seluruh barang inventory.
     */
    public function index()
    {
        $query = DB::table('barang as b')
            ->leftJoin('kategori_barang as kb', 'kb.id', '=', 'b.kategori_id')
            ->leftJoin('stock_aset as sa', 'sa.barang_id', '=', 'b.id')
            ->select(
                'b.id',
                'b.kode_barang',
                'b.nama_barang',
                'b.merk',
                'b.gambar',
                'kb.nama_kategori',
                'kb.jenis_kategori',
                DB::raw('COALESCE(sa.total, 0) as total_stok')
            );

        // Pencarian kode barang, nama barang, dan merk
        if (request()->filled('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('b.kode_barang', 'like', "%{$search}%")
                    ->orWhere('b.nama_barang', 'like', "%{$search}%")
                    ->orWhere('b.merk', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if (request()->filled('kategori_id')) {
            $query->where('b.kategori_id', request('kategori_id'));
        }

        // Filter merk
        if (request()->filled('merk')) {
            $query->where('b.merk', request('merk'));
        }

        $inventory = $query
            ->orderBy('b.nama_barang')
            ->paginate(10)
            ->withQueryString();

        // Pilihan kategori untuk filter
        $kategori = DB::table('kategori_barang')
            ->orderBy('jenis_kategori')
            ->get();

        // Pilihan merk untuk filter
        $merkList = DB::table('barang')
            ->whereNotNull('merk')
            ->where('merk', '!=', '')
            ->distinct()
            ->orderBy('merk')
            ->pluck('merk');

        $totalStok = (int) DB::table('stock_aset')->sum('total');

        $totalKategori = DB::table('kategori_barang')->count();

        return view('admin.inventory.index', compact(
            'inventory',
            'kategori',
            'merkList',
            'totalStok',
            'totalKategori'
        ));
    }


    /**
     * Menampilkan detail seluruh unit aset berdasarkan barang.
     */
    public function show($id)
    {
        // Ambil informasi utama barang
        $barang = DB::table('barang as b')
            ->leftJoin('kategori_barang as kb', 'kb.id', '=', 'b.kategori_id')
            ->leftJoin('stock_aset as sa', 'sa.barang_id', '=', 'b.id')
            ->where('b.id', $id)
            ->select(
                'b.*',
                'kb.nama_kategori',
                'kb.jenis_kategori',
                DB::raw('COALESCE(sa.total, 0) as total_stok')
            )
            ->first();

        abort_if(!$barang, 404);

        // Ambil daftar unit aset berdasarkan barang
        $unitAset = DB::table('unit_aset as ua')
            ->leftJoin('department as d', 'd.id', '=', 'ua.department_id')
            ->leftJoin('status as s', 's.id', '=', 'ua.status_id')
            ->where('ua.barang_id', $id)
            ->select(
                'ua.id',
                'ua.no_assets',
                'ua.serial_number',
                'ua.lokasi_jenis',
                'ua.customer',
                'ua.alamat_lokasi',
                'ua.tanggal_perolehan',
                'ua.qr_code',
                'd.name as nama_department',
                's.nama_status'
            )
            ->orderBy('ua.no_assets')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventory.show', compact(
            'barang',
            'unitAset'
        ));
    }

         /**
         * Menampilkan form edit master barang.
         */
        public function editBarang($id)
        {
            $barang = DB::table('barang')
                ->where('id', $id)
                ->first();

            abort_if(!$barang, 404);

            $kategori = DB::table('kategori_barang')
                ->orderBy('jenis_kategori')
                ->get();

            return view('admin.inventory.edit-barang', compact(
                'barang',
                'kategori'
            ));
        }


        /**
         * Memperbarui data master barang.
         */
        public function updateBarang(Request $request, $id)
        {
            $barang = DB::table('barang')
                ->where('id', $id)
                ->first();

            abort_if(!$barang, 404);

            $validated = $request->validate([
                'kode_barang' => [
                    'required',
                    'string',
                    'max:50',
                    Rule::unique('barang', 'kode_barang')->ignore($id),
                ],
                'nama_barang' => [
                    'required',
                    'string',
                    'max:100',
                ],
                'kategori_id' => [
                    'required',
                    'exists:kategori_barang,id',
                ],
                'merk' => [
                    'required',
                    'string',
                    'max:50',
                ],
                'umur_ekonomis_tahun' => [
                    'required',
                    'integer',
                    'min:1',
                ],
                'spesifikasi' => [
                    'required',
                    'string',
                ],
                'gambar' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ]);

            $data = [
                'kode_barang' => $validated['kode_barang'],
                'nama_barang' => $validated['nama_barang'],
                'kategori_id' => $validated['kategori_id'],
                'merk' => $validated['merk'],
                'umur_ekonomis_tahun' => $validated['umur_ekonomis_tahun'],
                'spesifikasi' => $validated['spesifikasi'],
                'updated_at' => now(),
            ];

            if ($request->hasFile('gambar')) {
                $directory = public_path('storage/barang');

                if (!File::exists($directory)) {
                    File::makeDirectory($directory, 0755, true);
                }

                $gambar = $request->file('gambar');

                $filename = Str::uuid() . '.' . $gambar->getClientOriginalExtension();

                $gambar->move($directory, $filename);

                $data['gambar'] = $filename;

                // Hapus gambar lama jika memang tersimpan di folder barang.
                if (!empty($barang->gambar)) {
                    $oldImage = public_path(
                        'storage/barang/' . basename($barang->gambar)
                    );

                    if (File::exists($oldImage)) {
                        File::delete($oldImage);
                    }
                }
            }

            DB::table('barang')
                ->where('id', $id)
                ->update($data);

            return redirect()
                ->route('admin.inventory.show', $id)
                ->with('success', 'Data barang berhasil diperbarui.');
        }

    /**
     * Menampilkan form edit unit aset.
     */
    public function editUnit($id)
    {
        $unit = DB::table('unit_aset as ua')
            ->leftJoin('barang as b', 'b.id', '=', 'ua.barang_id')
            ->leftJoin('department as d', 'd.id', '=', 'ua.department_id')
            ->leftJoin('status as s', 's.id', '=', 'ua.status_id')
            ->where('ua.id', $id)
            ->select(
                'ua.*',
                'b.nama_barang',
                'd.name as nama_department',
                's.nama_status'
            )
            ->first();

        abort_if(!$unit, 404);

        $departments = DB::table('department')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $statuses = DB::table('status')
            ->where('is_active', 1)
            ->orderBy('nama_status')
            ->get();

        return view('admin.inventory.edit-unit', compact(
            'unit',
            'departments',
            'statuses'
        ));
    }

    /**
     * Memperbarui data unit aset.
     */
    public function updateUnit(Request $request, $id)
    {
        $unit = DB::table('unit_aset')
            ->where('id', $id)
            ->first();

        abort_if(!$unit, 404);

        $validated = $request->validate([
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('unit_aset', 'serial_number')
                    ->ignore($id),
            ],
            'department_id' => [
                'required',
                'exists:department,id',
            ],
            'status_id' => [
                'required',
                'exists:status,id',
            ],
            'lokasi_jenis' => [
                'required',
                Rule::in(['DEPARTMENT', 'CUSTOMER']),
            ],
            'customer' => [
                'nullable',
                'string',
                'max:150',
            ],
            'alamat_lokasi' => [
                'nullable',
                'string',
            ],
            'tanggal_perolehan' => [
                'nullable',
                'date',
            ],
        ]);

        // Validasi tambahan lokasi.
        if ($validated['lokasi_jenis'] === 'CUSTOMER') {
            $request->validate([
                'customer' => ['required', 'string', 'max:150'],
                'alamat_lokasi' => ['required', 'string'],
            ]);
        }

        if ($validated['lokasi_jenis'] === 'DEPARTMENT') {
            $validated['customer'] = null;
            $validated['alamat_lokasi'] = null;
        }

        DB::table('unit_aset')
            ->where('id', $id)
            ->update([
                'serial_number' => $validated['serial_number'],
                'department_id' => $validated['department_id'],
                'status_id' => $validated['status_id'],
                'lokasi_jenis' => $validated['lokasi_jenis'],
                'customer' => $validated['customer'],
                'alamat_lokasi' => $validated['alamat_lokasi'],
                'tanggal_perolehan' => $validated['tanggal_perolehan'],
                'updated_at' => now(),

                // qr_code sengaja tidak dimasukkan.
                // no_assets dan barang_id juga tidak diubah.
            ]);

        return redirect()
            ->route('admin.inventory.show', $unit->barang_id)
            ->with('success', 'Data unit aset berhasil diperbarui.');
    }

    /**
     * Menampilkan detail satu unit aset untuk Admin.
     */
    public function showUnit($id)
    {
        $unit = DB::table('unit_aset as ua')
            ->leftJoin('barang as b', 'b.id', '=', 'ua.barang_id')
            ->leftJoin('kategori_barang as kb', 'kb.id', '=', 'b.kategori_id')
            ->leftJoin('department as d', 'd.id', '=', 'ua.department_id')
            ->leftJoin('status as s', 's.id', '=', 'ua.status_id')
            ->where('ua.id', $id)
            ->select(
                'ua.*',
                'b.kode_barang',
                'b.nama_barang',
                'b.merk',
                'b.spesifikasi',
                'kb.nama_kategori',
                'd.name as nama_department',
                's.nama_status',
                's.jenis_status'
            )
            ->first();
    
        abort_if(!$unit, 404);
    
        return view('admin.inventory.unit-show', compact('unit'));
    }


    /**
     * Menampilkan detail satu unit aset dari hasil scan QR Code.
     * Halaman ini dapat diakses secara publik.
     */
    public function unitShow($id)
    {
        $unit = DB::table('unit_aset as ua')
            ->join('barang as b', 'b.id', '=', 'ua.barang_id')
            ->leftJoin('kategori_barang as kb', 'kb.id', '=', 'b.kategori_id')
            ->leftJoin('department as d', 'd.id', '=', 'ua.department_id')
            ->leftJoin('status as s', 's.id', '=', 'ua.status_id')
            ->where('ua.id', $id)
            ->select(
                'ua.id',
                'ua.no_assets',
                'ua.serial_number',
                'ua.lokasi_jenis',
                'ua.tanggal_perolehan',
                'b.kode_barang',
                'b.nama_barang',
                'b.merk',
                'b.gambar',
                'b.spesifikasi',
                'kb.nama_kategori',
                'kb.jenis_kategori',
                'd.name as nama_department',
                's.nama_status'
            )
            ->first();

        abort_if(!$unit, 404);

        return view('inventory.qr-detail', compact('unit'));
    }

    public function generateQrCodes($id)
    {
        $barang = DB::table('barang')
            ->where('id', $id)
            ->first();

        abort_if(!$barang, 404);

        $units = DB::table('unit_aset')
            ->where('barang_id', $id)
            ->get();

        if ($units->isEmpty()) {
            return back()->with('error', 'Belum ada unit aset untuk barang ini.');
        }

        $directory = public_path('storage/qrcode');

        File::ensureDirectoryExists($directory);

        $writer = new PngWriter();
        $jumlahDibuat = 0;

        foreach ($units as $unit) {

            $filename = $unit->no_assets . '.png';
            $relativePath = 'qrcode/' . $filename;
            $fullPath = $directory . DIRECTORY_SEPARATOR . $filename;

            // QR yang sudah ada tidak dibuat ulang.
            if (
                $unit->qr_code &&
                File::exists(public_path('storage/' . $unit->qr_code))
            ) {
                continue;
            }

            $url = route('inventory.unit.scan', $unit->id);

            $qrCode = new QrCode(
                data: $url,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 350,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(0, 0, 0),
                backgroundColor: new Color(255, 255, 255)
            );

            $result = $writer->write($qrCode);
            $result->saveToFile($fullPath);

            DB::table('unit_aset')
                ->where('id', $unit->id)
                ->update([
                    'qr_code' => $relativePath,
                    'updated_at' => now(),
                ]);

            $jumlahDibuat++;
        }

        return back()->with(
            'success',
            $jumlahDibuat . ' QR Code berhasil dibuat.'
        );
    }

    public function destroyUnit($id)
    {
        $unit = DB::table('unit_aset')
            ->where('id', $id)
            ->first();
    
        abort_if(!$unit, 404);
    
        // Cek riwayat instalasi
        $hasInstalasi = DB::table('instalasi_detail')
            ->where('unit_aset_id', $id)
            ->exists();
    
        // Cek riwayat maintenance
        $hasMaintenance = DB::table('maintenance_detail')
            ->where('unit_aset_id', $id)
            ->exists();
    
        if ($hasInstalasi || $hasMaintenance) {
            return back()->with(
                'error',
                'Unit aset tidak dapat dihapus karena sudah memiliki riwayat instalasi atau maintenance.'
            );
        }
    
        // Ambil data QR sebelum unit dihapus
        $qrCode = $unit->qr_code;
    
        DB::transaction(function () use ($unit) {
    
            // Unit yang masih berada di department dihitung sebagai stok perusahaan
            if ($unit->lokasi_jenis === 'DEPARTMENT') {
    
                $stock = DB::table('stock_aset')
                    ->where('barang_id', $unit->barang_id)
                    ->lockForUpdate()
                    ->first();
    
                if (!$stock || $stock->total <= 0) {
                    throw new \RuntimeException(
                        'Jumlah stok tidak valid. Unit tidak dapat dihapus.'
                    );
                }
    
                DB::table('stock_aset')
                    ->where('barang_id', $unit->barang_id)
                    ->decrement('total');
            }
    
            // Hapus data unit
            DB::table('unit_aset')
                ->where('id', $unit->id)
                ->delete();
        });
    
        // Hapus file QR setelah data berhasil dihapus
        if ($qrCode && File::exists(public_path('storage/' . $qrCode))) {
            File::delete(public_path('storage/' . $qrCode));
        }
    
        return redirect()
            ->route('admin.inventory.show', $unit->barang_id)
            ->with('success', 'Unit aset berhasil dihapus.');
    }
}