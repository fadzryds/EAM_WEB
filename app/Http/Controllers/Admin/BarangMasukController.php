<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Pengadaan;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BarangMasukController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Menampilkan halaman barang masuk.
     */
    public function index()
    {
        $barangMasuk = \App\Models\AsetMasuk::with([
            'stock.barang',
        ])
            ->latest()
            ->paginate(10);

        return view('admin.barang-masuk.index', compact('barangMasuk'));
    }

    /**
     * Menampilkan form barang masuk.
     */
    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();

        $pengadaan = Pengadaan::latest()->get();

        return view('admin.barang-masuk.create', compact(
            'barang',
            'pengadaan'
        ));
    }

    /**
     * Menyimpan transaksi barang masuk.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => [
                'required',
                'exists:barang,id',
            ],

            'pengadaan_id' => [
                'required',
                'exists:pengadaan,id',
            ],

            'jumlah' => [
                'required',
                'integer',
                'min:1',
            ],

            'tanggal_masuk' => [
                'required',
                'date',
            ],
        ]);

        $this->stockService->barangMasuk(
            (int) $validated['barang_id'],
            (int) $validated['pengadaan_id'],
            (int) $validated['jumlah'],
            $validated['tanggal_masuk']
        );

        return redirect()
            ->route('admin.barang-masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil disimpan.');
    }
}