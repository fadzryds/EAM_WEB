<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instalasi;
use App\Models\InstalasiDetail;
use App\Models\Karyawan;
use App\Models\Status;
use App\Models\UnitAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InstalasiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Instalasi::with([
            'karyawan',
            'status',
        ])->withCount('details');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                    ->orWhere('customer', 'like', "%{$search}%")
                    ->orWhereHas('karyawan', function ($karyawan) use ($search) {
                        $karyawan->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $instalasis = $query
            ->orderByDesc('tanggal_instalasi')
            ->paginate(10)
            ->withQueryString();

        $statuses = $this->instalasiStatuses();

        return view('admin.instalasi.index', compact(
            'instalasis',
            'statuses'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $karyawanList = Karyawan::where('jabatan', 'Teknisi')
            ->orderBy('nama')
            ->get();

        $units = $this->availableUnits();

        return view('admin.instalasi.create', compact(
            'karyawanList',
            'units'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer' => [
                'required',
                'string',
                'max:150',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'karyawan_id' => [
                'nullable',
                'integer',
                Rule::exists('karyawan', 'id')
                    ->where('jabatan', 'Teknisi'),
            ],

            'tanggal_instalasi' => [
                'required',
                'date',
            ],

            'jenis_pekerjaan' => [
                'nullable',
                'string',
                'max:100',
            ],

            'keluhan' => [
                'nullable',
                'string',
            ],

            'catatan' => [
                'nullable',
                'string',
            ],

            'unit_aset_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'unit_aset_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:unit_aset,id',
            ],
        ]);

        $pendingStatusId = $this->getInstalasiStatusId('Pending');

        DB::transaction(function () use (
            $validated,
            $pendingStatusId
        ) {
            $unitIds = array_map('intval', $validated['unit_aset_ids']);

            $units = UnitAset::whereIn('id', $unitIds)
                ->lockForUpdate()
                ->get();

            if ($units->count() !== count($unitIds)) {
                throw ValidationException::withMessages([
                    'unit_aset_ids' => 'Terdapat unit aset yang tidak ditemukan.',
                ]);
            }

            // Semua unit baru wajib tersedia.
            $this->validateAvailableUnits($units);

            $instalasi = Instalasi::create([
                'nomor_tiket' => $this->generateTicketNumber(),
                'customer' => $validated['customer'],
                'alamat' => $validated['alamat'],
                'karyawan_id' => $validated['karyawan_id'] ?? null,
                'tanggal_instalasi' => $validated['tanggal_instalasi'],
                'jenis_pekerjaan' => $validated['jenis_pekerjaan'] ?? null,
                'keluhan' => $validated['keluhan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'status_id' => $pendingStatusId,
            ]);

            foreach ($unitIds as $unitId) {
                InstalasiDetail::create([
                    'instalasi_id' => $instalasi->id,
                    'unit_aset_id' => $unitId,
                    'tindakan' => 'Instalasi',
                    'keterangan' => null,
                ]);
            }
        });

        return redirect()
            ->route('admin.instalasi.index')
            ->with('success', 'Tiket instalasi berhasil dibuat.');
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $instalasi = Instalasi::with([
            'karyawan',
            'status',
            'details.unitAset.barang',
            'details.unitAset.department',
            'details.unitAset.status',
            'details.pengembalian',
        ])->findOrFail($id);

        return view('admin.instalasi.show', compact('instalasi'));
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $instalasi = Instalasi::with([
            'status',
            'details.unitAset.barang',
            'details.unitAset.department',
            'details.unitAset.status',
        ])->findOrFail($id);

        $statusSekarang = $instalasi->status->nama_status ?? '';

        if (!in_array($statusSekarang, ['Pending', 'In Progress'], true)) {
            return redirect()
                ->route('admin.instalasi.show', $instalasi->id)
                ->with('error', 'Tiket instalasi ini tidak dapat diedit.');
        }

        $karyawanList = Karyawan::orderBy('nama')->get();

        $statuses = $this->instalasiStatuses();

        /*
         * Unit dari tiket saat ini tetap ditampilkan,
         * meskipun sudah memiliki transaksi aset keluar.
         */
        $units = $this->availableUnits($instalasi->id);

        return view('admin.instalasi.edit', compact(
            'instalasi',
            'karyawanList',
            'statuses',
            'units'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'customer' => [
                'required',
                'string',
                'max:150',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'karyawan_id' => [
                'nullable',
                'integer',
                Rule::exists('karyawan', 'id')
                    ->where('jabatan', 'Teknisi'),
            ],

            'tanggal_instalasi' => [
                'required',
                'date',
            ],

            'jenis_pekerjaan' => [
                'nullable',
                'string',
                'max:100',
            ],

            'keluhan' => [
                'nullable',
                'string',
            ],

            'catatan' => [
                'nullable',
                'string',
            ],

            'status_id' => [
                'required',
                'integer',
                Rule::exists('status', 'id')
                    ->where('jenis_status', 'Instalasi')
                    ->where('is_active', 1),
            ],

            'unit_aset_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'unit_aset_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:unit_aset,id',
            ],
        ]);

        DB::transaction(function () use ($validated, $id) {

            // Kunci tiket agar tidak diubah bersamaan.
            $instalasi = Instalasi::with('status')
                ->lockForUpdate()
                ->findOrFail($id);

            $statusLama = $instalasi->status->nama_status ?? '';

            if (!in_array($statusLama, ['Pending', 'In Progress'], true)) {
                throw ValidationException::withMessages([
                    'status_id' => 'Tiket yang sudah Complete atau Cancelled tidak dapat diubah.',
                ]);
            }

            $statusBaru = Status::findOrFail($validated['status_id']);

            /*
             * Aturan perpindahan status:
             *
             * Pending     -> Pending / In Progress / Cancelled
             * In Progress -> In Progress / Complete / Cancelled
             *
             * Complete tidak boleh langsung dari Pending.
             */
            if (
                $statusBaru->nama_status === 'Complete' &&
                $statusLama !== 'In Progress'
            ) {
                throw ValidationException::withMessages([
                    'status_id' => 'Tiket harus berstatus In Progress sebelum diselesaikan.',
                ]);
            }

            if (
                $statusLama === 'In Progress' &&
                $statusBaru->nama_status === 'Pending'
            ) {
                throw ValidationException::withMessages([
                    'status_id' => 'Tiket In Progress tidak dapat dikembalikan menjadi Pending.',
                ]);
            }

            $unitIds = array_map('intval', $validated['unit_aset_ids']);

            // Ambil detail lama.
            $detailsLama = $instalasi->details()
                ->lockForUpdate()
                ->get();

            $unitIdsLama = $detailsLama
                ->pluck('unit_aset_id')
                ->map(fn ($value) => (int) $value)
                ->toArray();

            // Ambil semua unit yang dipilih.
            $units = UnitAset::whereIn('id', $unitIds)
                ->lockForUpdate()
                ->get();

            if ($units->count() !== count($unitIds)) {
                throw ValidationException::withMessages([
                    'unit_aset_ids' => 'Terdapat unit aset yang tidak ditemukan.',
                ]);
            }

            /*
             * Bedakan unit lama dan unit baru.
             * Unit lama tidak perlu divalidasi sebagai unit tersedia,
             * karena bisa saja sudah memiliki transaksi aset keluar.
             */
            $unitIdsBaru = array_values(array_diff(
                $unitIds,
                $unitIdsLama
            ));

            if (!empty($unitIdsBaru)) {
                $unitsBaru = $units->whereIn('id', $unitIdsBaru);

                $this->validateAvailableUnits($unitsBaru);
            }

            /*
             * Identifikasi detail yang hendak dilepas.
             */
            $removedDetails = $detailsLama->whereNotIn(
                'unit_aset_id',
                $unitIds
            );

            /*
             * Detail dengan transaksi aset keluar atau pengembalian
             * tidak boleh dihapus.
             */
            foreach ($removedDetails as $detail) {
                if ($this->detailHasTransactions($detail->id)) {
                    throw ValidationException::withMessages([
                        'unit_aset_ids' =>
                            "Unit {$detail->unit_aset_id} sudah memiliki transaksi aset keluar atau pengembalian. Unit tersebut tidak boleh dilepas dari tiket.",
                    ]);
                }
            }

            /*
             * Jika tiket akan dibatalkan, jangan izinkan pembatalan
             * jika sudah ada transaksi aset keluar.
             */
            if ($statusBaru->nama_status === 'Cancelled') {
                foreach ($detailsLama as $detail) {
                    if ($this->detailHasAsetKeluar($detail->id)) {
                        throw ValidationException::withMessages([
                            'status_id' =>
                                'Tiket tidak dapat dibatalkan karena sudah memiliki transaksi aset keluar.',
                        ]);
                    }
                }
            }

            /*
             * Simpan perubahan tiket.
             */
            $instalasi->update([
                'customer' => $validated['customer'],
                'alamat' => $validated['alamat'],
                'karyawan_id' => $validated['karyawan_id'] ?? null,
                'tanggal_instalasi' => $validated['tanggal_instalasi'],
                'jenis_pekerjaan' => $validated['jenis_pekerjaan'] ?? null,
                'keluhan' => $validated['keluhan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'status_id' => $validated['status_id'],
            ]);

            /*
             * Hapus hanya detail yang:
             * 1. Tidak lagi dipilih.
             * 2. Tidak memiliki transaksi yang bergantung padanya.
             */
            if ($removedDetails->isNotEmpty()) {
                $removedIds = $removedDetails->pluck('id')->toArray();

                InstalasiDetail::whereIn('id', $removedIds)->delete();
            }

            /*
             * Tambahkan detail baru.
             * Detail lama tidak dibuat ulang sehingga ID-nya tetap.
             */
            foreach ($unitIdsBaru as $unitId) {
                InstalasiDetail::create([
                    'instalasi_id' => $instalasi->id,
                    'unit_aset_id' => $unitId,
                    'tindakan' => 'Instalasi',
                    'keterangan' => null,
                ]);
            }

            /*
             * Jika status menjadi Complete,
             * pindahkan unit ke lokasi Customer.
             */
            if ($statusBaru->nama_status === 'Complete') {

                $digunakanStatusId = $this->getBarangStatusId('Digunakan');

                foreach ($units as $unit) {
                    $unit->update([
                        'status_id' => $digunakanStatusId,
                        'lokasi_jenis' => 'CUSTOMER',
                        'customer' => $validated['customer'],
                        'alamat_lokasi' => $validated['alamat'],
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.instalasi.show', $id)
            ->with('success', 'Tiket instalasi berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $instalasi = Instalasi::with('status')
                ->lockForUpdate()
                ->findOrFail($id);

            $status = $instalasi->status->nama_status ?? '';

            // Hanya tiket Pending yang boleh dihapus.
            if ($status !== 'Pending') {
                throw ValidationException::withMessages([
                    'delete' => 'Hanya tiket dengan status Pending yang dapat dihapus.',
                ]);
            }

            $details = $instalasi->details()
                ->lockForUpdate()
                ->get();

            /*
             * Jangan hapus tiket jika ada detail yang direferensikan
             * oleh aset_keluar atau pengembalian.
             */
            foreach ($details as $detail) {
                if ($this->detailHasTransactions($detail->id)) {
                    throw ValidationException::withMessages([
                        'delete' =>
                            'Tiket tidak dapat dihapus karena salah satu unit sudah memiliki transaksi aset keluar atau pengembalian.',
                    ]);
                }
            }

            /*
             * Semua detail aman dihapus.
             */
            $instalasi->details()->delete();

            $instalasi->delete();
        });

        return redirect()
            ->route('admin.instalasi.index')
            ->with('success', 'Tiket instalasi berhasil dihapus.');
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: CEK TRANSAKSI DETAIL
    |--------------------------------------------------------------------------
    */

    private function detailHasTransactions(int $detailId): bool
    {
        return $this->detailHasAsetKeluar($detailId)
            || InstalasiDetail::find($detailId)
                ?->pengembalian()
                ->exists();
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: CEK ASET KELUAR
    |--------------------------------------------------------------------------
    */

    private function detailHasAsetKeluar(int $detailId): bool
    {
        return DB::table('aset_keluar')
            ->where('instalasi_detail_id', $detailId)
            ->exists();
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: DAFTAR STATUS INSTALASI
    |--------------------------------------------------------------------------
    */

    private function instalasiStatuses()
    {
        return Status::where('jenis_status', 'Instalasi')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: UNIT YANG TERSEDIA
    |--------------------------------------------------------------------------
    */
    private function availableUnits($currentInstalasiId = null)
    {
        $tersediaStatusId = $this->getBarangStatusId('Tersedia');

        $activeInstalasiStatusIds = [
            $this->getInstalasiStatusId('Pending'),
            $this->getInstalasiStatusId('In Progress'),
        ];

        // Ambil ID unit yang sedang dipesan tiket aktif lain.
        $reservedUnitIds = InstalasiDetail::whereHas('instalasi', function ($query) use (
            $activeInstalasiStatusIds,
            $currentInstalasiId
        ) {
            $query->whereIn('status_id', $activeInstalasiStatusIds);

            if ($currentInstalasiId) {
                $query->where('id', '!=', $currentInstalasiId);
            }
        })
            ->pluck('unit_aset_id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        // Unit yang sudah menjadi bagian tiket saat ini.
        $currentUnitIds = [];

        if ($currentInstalasiId) {
            $currentUnitIds = InstalasiDetail::where(
                'instalasi_id',
                $currentInstalasiId
            )
                ->pluck('unit_aset_id')
                ->map(fn ($id) => (int) $id)
                ->toArray();
        }

        // Tampilkan seluruh unit aset, termasuk yang tidak tersedia.
        $units = UnitAset::with([
            'barang',
            'department',
            'status',
        ])
            ->orderBy('no_assets')
            ->get();

        return $units->map(function ($unit) use (
            $tersediaStatusId,
            $reservedUnitIds,
            $currentUnitIds
        ) {
            $isCurrentUnit = in_array(
                (int) $unit->id,
                $currentUnitIds,
                true
            );

            $isReserved = in_array(
                (int) $unit->id,
                $reservedUnitIds,
                true
            );

            $isAvailable = (
                (int) $unit->status_id === $tersediaStatusId &&
                $unit->lokasi_jenis === 'DEPARTMENT' &&
                !$isReserved
            );

            $unit->can_select = $isCurrentUnit || $isAvailable;

            if ($isCurrentUnit) {
                $unit->availability_label = 'Unit pada tiket ini';
            } elseif ($isReserved) {
                $unit->availability_label = 'Dipesan tiket lain';
            } elseif ($unit->lokasi_jenis === 'CUSTOMER') {
                $unit->availability_label = 'Berada di Customer';
            } elseif ((int) $unit->status_id !== $tersediaStatusId) {
                $unit->availability_label =
                    $unit->status->nama_status ?? 'Tidak tersedia';
            } else {
                $unit->availability_label = 'Tersedia';
            }

            return $unit;
        });
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: VALIDASI KETERSEDIAAN UNIT
    |--------------------------------------------------------------------------
    */

    private function validateAvailableUnits($units)
    {
        $tersediaStatusId = $this->getBarangStatusId('Tersedia');

        $activeInstalasiStatusIds = [
            $this->getInstalasiStatusId('Pending'),
            $this->getInstalasiStatusId('In Progress'),
        ];

        foreach ($units as $unit) {

            // Unit wajib tersedia di Department.
            if (
                (int) $unit->status_id !== $tersediaStatusId ||
                $unit->lokasi_jenis !== 'DEPARTMENT'
            ) {
                throw ValidationException::withMessages([
                    'unit_aset_ids' =>
                        "Unit {$unit->no_assets} tidak tersedia di Department.",
                ]);
            }

            // Unit tidak boleh sudah dipesan tiket aktif lain.
            $alreadyReserved = InstalasiDetail::where(
                'unit_aset_id',
                $unit->id
            )
                ->whereHas('instalasi', function ($query) use (
                    $activeInstalasiStatusIds
                ) {
                    $query->whereIn(
                        'status_id',
                        $activeInstalasiStatusIds
                    );
                })
                ->exists();

            if ($alreadyReserved) {
                throw ValidationException::withMessages([
                    'unit_aset_ids' =>
                        "Unit {$unit->no_assets} sudah digunakan pada tiket instalasi lain.",
                ]);
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: AMBIL ID STATUS INSTALASI
    |--------------------------------------------------------------------------
    */

    private function getInstalasiStatusId(string $namaStatus): int
    {
        $id = Status::where('jenis_status', 'Instalasi')
            ->where('nama_status', $namaStatus)
            ->where('is_active', 1)
            ->value('id');

        if (!$id) {
            throw ValidationException::withMessages([
                'status_id' =>
                    "Status instalasi {$namaStatus} belum tersedia atau tidak aktif.",
            ]);
        }

        return (int) $id;
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: AMBIL ID STATUS BARANG
    |--------------------------------------------------------------------------
    */

    private function getBarangStatusId(string $namaStatus): int
    {
        $id = Status::where('jenis_status', 'Barang')
            ->where('nama_status', $namaStatus)
            ->where('is_active', 1)
            ->value('id');

        if (!$id) {
            throw ValidationException::withMessages([
                'unit_aset_ids' =>
                    "Status barang {$namaStatus} belum tersedia atau tidak aktif.",
            ]);
        }

        return (int) $id;
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER: GENERATE NOMOR TIKET
    |--------------------------------------------------------------------------
    */

    private function generateTicketNumber(): string
    {
        do {
            $number = 'INS-' . now()->format('Ymd') . '-' .
                Str::upper(Str::random(5));

        } while (
            Instalasi::where('nomor_tiket', $number)->exists()
        );

        return $number;
    }
}