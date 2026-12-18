<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\StockAset;
use App\Models\AsetMasuk;
use App\Models\UnitAset;
use App\Models\Pengadaan;
use App\Models\Status;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Manoar\QrCode\Facades\QrCode;
use RuntimeException;
use Throwable;

class StockService
{
    public function barangMasuk(
        int $pengadaanId,
        int $jumlah,
        ?string $tanggalMasuk = null,
        array $serialNumbers = []
    ): AsetMasuk {

        // 1. Validasi jumlah penerimaan.
        if ($jumlah <= 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah barang masuk harus lebih dari 0.',
            ]);
        }

        if (count($serialNumbers) > $jumlah) {
            throw ValidationException::withMessages([
                'serialNumbers' => 'Jumlah serial number melebihi jumlah barang yang diterima.',
            ]);
        }

        // 2. Normalisasi serial number.
        $serialNumbers = array_values($serialNumbers);

        $serialNumbers = array_map(function ($serial) {
            if ($serial === null || trim((string) $serial) === '') {
                return null;
            }

            return trim((string) $serial);
        }, $serialNumbers);

        $serialNumbers = array_pad($serialNumbers, $jumlah, null);

        // 3. Periksa duplikasi serial number dalam input.
        $serialTerisi = array_values(
            array_filter(
                $serialNumbers,
                fn ($value) => $value !== null
            )
        );

        if (count($serialTerisi) !== count(array_unique($serialTerisi))) {
            throw ValidationException::withMessages([
                'serialNumbers' => 'Terdapat serial number yang duplikat.',
            ]);
        }

        // Menyimpan daftar file QR yang berhasil dibuat.
        $fileQrDibuat = [];

        try {

            return DB::transaction(function () use (
                $pengadaanId,
                $jumlah,
                $tanggalMasuk,
                $serialNumbers,
                $serialTerisi,
                &$fileQrDibuat
            ) {

                // 4. Ambil dan kunci pengadaan.
                $pengadaan = Pengadaan::whereKey($pengadaanId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // 5. Ambil status pengadaan.
                $statusDisetujui = Status::where('jenis_status', 'Pengadaan')
                    ->where('nama_status', 'Disetujui')
                    ->where('is_active', 1)
                    ->value('id');

                $statusSelesai = Status::where('jenis_status', 'Pengadaan')
                    ->where('nama_status', 'Selesai')
                    ->where('is_active', 1)
                    ->value('id');

                if (!$statusDisetujui || !$statusSelesai) {
                    throw ValidationException::withMessages([
                        'pengadaan_id' => 'Status Pengadaan Disetujui atau Selesai tidak ditemukan atau tidak aktif.',
                    ]);
                }

                // 6. Pastikan PO berstatus Disetujui.
                if ((int) $pengadaan->status_id !== (int) $statusDisetujui) {
                    throw ValidationException::withMessages([
                        'pengadaan_id' => 'Barang hanya dapat diterima dari PO berstatus Disetujui.',
                    ]);
                }

                // 7. Hitung jumlah yang sudah diterima.
                $jumlahDiterima = (int) AsetMasuk::where(
                    'pengadaan_id',
                    $pengadaan->id
                )->sum('jumlah');

                // 8. Hitung sisa pesanan.
                $sisaPesanan = (int) $pengadaan->jumlah_barang - $jumlahDiterima;

                if ($sisaPesanan <= 0) {
                    throw ValidationException::withMessages([
                        'pengadaan_id' => 'Seluruh barang dari PO ini sudah diterima.',
                    ]);
                }

                if ($jumlah > $sisaPesanan) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Jumlah melebihi sisa PO. Sisa pesanan: {$sisaPesanan} unit.",
                    ]);
                }

                // 9. Kunci data barang.
                $barang = Barang::whereKey($pengadaan->barang_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // 10. Pastikan serial number belum terdaftar.
                if (!empty($serialTerisi)) {
                    $serialSudahAda = UnitAset::whereIn(
                        'serial_number',
                        $serialTerisi
                    )->exists();

                    if ($serialSudahAda) {
                        throw ValidationException::withMessages([
                            'serialNumbers' => 'Salah satu serial number sudah terdaftar pada unit aset lain.',
                        ]);
                    }
                }

                // 11. Cari atau buat stok barang.
                $stock = StockAset::where('barang_id', $barang->id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock) {

                    do {
                        $kodeStock = 'STK-' . Str::upper(Str::random(8));
                    } while (StockAset::where('kode_stock', $kodeStock)->exists());

                    $stock = StockAset::create([
                        'barang_id' => $barang->id,
                        'masuk_id' => null,
                        'keluar_id' => null,
                        'kode_stock' => $kodeStock,
                        'total' => 0,
                    ]);
                }

                // 12. Buat kode transaksi masuk yang unik.
                do {
                    $kodeMasuk = 'IN-' . Str::upper(Str::random(10));
                } while (AsetMasuk::where('kode_masuk', $kodeMasuk)->exists());

                // 13. Buat transaksi aset masuk.
                $transaksi = AsetMasuk::create([
                    'stock_id' => $stock->id,
                    'barang_id' => $barang->id,
                    'pengadaan_id' => $pengadaan->id,
                    'kode_masuk' => $kodeMasuk,
                    'jumlah' => $jumlah,
                    'tanggal_masuk' => $tanggalMasuk ?? now()->toDateString(),
                ]);

                // 14. Ambil status awal unit aset.
                $statusTersedia = Status::where('jenis_status', 'Barang')
                    ->where('nama_status', 'Tersedia')
                    ->where('is_active', 1)
                    ->value('id');

                if (!$statusTersedia) {
                    throw ValidationException::withMessages([
                        'status_id' => 'Status Barang Tersedia tidak ditemukan atau tidak aktif.',
                    ]);
                }

                // 15. Siapkan direktori QR Code.
                Storage::disk('public')->makeDirectory('qrcodes');

                // 16. Buat satu unit aset untuk setiap barang fisik.
                foreach ($serialNumbers as $serialNumber) {

                    // Nomor sementara untuk memenuhi kolom UNIQUE.
                    $nomorSementara = 'TMP-' . Str::uuid();

                    $unit = UnitAset::create([
                        'barang_id' => $barang->id,
                        'no_assets' => $nomorSementara,
                        'serial_number' => $serialNumber,
                        'department_id' => $pengadaan->department_id,
                        'status_id' => $statusTersedia,
                        'lokasi_jenis' => 'DEPARTMENT',
                        'customer' => null,
                        'alamat_lokasi' => null,
                        'qr_code' => null,
                        'tanggal_perolehan' => $tanggalMasuk
                            ?? now()->toDateString(),
                    ]);

                    // Nomor aset perusahaan berdasarkan ID unit.
                    $noAssets = 'AST-' . str_pad(
                        (string) $unit->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    );

                    $unit->no_assets = $noAssets;
                    $unit->save();

                    // 17. Generate QR Code.
                    $qrPath = 'qrcodes/' . $noAssets . '.svg';

                    $qrContent = (string) QrCode::format('svg')
                        ->size(300)
                        ->margin(2)
                        ->generate($noAssets);

                    $berhasilDisimpan = Storage::disk('public')->put(
                        $qrPath,
                        $qrContent
                    );

                    if (!$berhasilDisimpan) {
                        throw new RuntimeException(
                            "Gagal menyimpan QR Code untuk {$noAssets}."
                        );
                    }

                    $fileQrDibuat[] = $qrPath;

                    // 18. Simpan path QR Code.
                    $unit->qr_code = $qrPath;
                    $unit->save();
                }

                // 19. Perbarui total stok.
                $stock->total = (int) $stock->total + $jumlah;
                $stock->masuk_id = $transaksi->id;
                $stock->save();

                // 20. Periksa apakah seluruh PO sudah diterima.
                $totalDiterimaSekarang = $jumlahDiterima + $jumlah;

                if ($totalDiterimaSekarang >= (int) $pengadaan->jumlah_barang) {
                    $pengadaan->status_id = $statusSelesai;
                    $pengadaan->save();
                }

                return $transaksi;

            }, 1);

        } catch (Throwable $e) {

            // Bersihkan file QR jika transaksi gagal.
            foreach ($fileQrDibuat as $file) {
                Storage::disk('public')->delete($file);
            }

            throw $e;
        }
    }
}