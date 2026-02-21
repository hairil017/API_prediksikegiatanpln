<?php

namespace App\Http\Controllers;

use App\Models\LaporanKaryawan;
use App\Models\Kelompok;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanKaryawanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Base query
        $query = LaporanKaryawan::with('kelompok');

        // If user is karyawan, only show their group's reports
        if ($user->isKaryawan() && $user->kelompok_id) {
            $query->where('kelompok_id', $user->kelompok_id);
        }

        // Calculate statistics
        $totalLaporan = (clone $query)->count();
        $laporanHariIni = (clone $query)->whereDate('tanggal', today())->count();
        $laporanBulanIni = (clone $query)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        // Apply filters
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        if ($request->filled('instansi')) {
            $query->where('instansi', 'like', '%' . $request->instansi . '%');
        }

        $laporans = $query->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $statistics = [
            'totalLaporan' => $totalLaporan,
            'laporanHariIni' => $laporanHariIni,
            'laporanBulanIni' => $laporanBulanIni,
        ];

        // Get karyawan from the same kelompok
        $karyawans = collect([]);
        if ($user->isKaryawan() && $user->kelompok_id) {
            $karyawans = Karyawan::where('kelompok_id', $user->kelompok_id)
                ->orderBy('nama', 'asc')
                ->get();
        }

        return view('dashboard.kelompok.laporan', compact('laporans', 'statistics', 'karyawans'));
    }

    public function getLaporans()
    {
        $user = Auth::user();
        $query = LaporanKaryawan::with('kelompok');

        if ($user->isKaryawan() && $user->kelompok_id) {
            $query->where('kelompok_id', $user->kelompok_id);
        }

        $laporans = $query->orderBy('created_at', 'desc')->get();
        return response()->json($laporans);
    }

    /**
     * Nilai kosong atau placeholder (--:--, --:--:--, dll) dianggap null agar validasi nullable/regex tidak error.
     */
    private function emptyTimeToNull($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $v = trim((string)$value);
        if ($v === '' || str_contains($v, '--')) {
            return null;
        }
        return $v;
    }

    /**
     * Normalisasi waktu ke H:i:s (untuk simpan ke DB). Menerima "H:i" atau "H:i:s".
     * Durasi HANYA dihitung dari waktu_mulai_kegiatan dan waktu_selesai_kegiatan (bukan jam_masuk).
     */
    private function normalizeTimeToHis(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $value = trim($value);
        if (preg_match('/^(\d{1,2}):(\d{2}):(\d{2})$/', $value)) {
            return $value;
        }
        if (preg_match('/^(\d{1,2}):(\d{2})$/', $value)) {
            return $value . ':00';
        }
        return null;
    }

    /** Hitung durasi (jam) dari waktu_mulai dan waktu_selesai saja, presisi 6 desimal (sama seperti seeder/import). */
    private function calculateDurasiFromWaktuMulaiSelesai(?string $waktuMulai, ?string $waktuSelesai): float
    {
        $mulai = $this->normalizeTimeToHis($waktuMulai);
        $selesai = $this->normalizeTimeToHis($waktuSelesai);
        if (!$mulai || !$selesai) {
            return 0.0;
        }
        try {
            $m = \Carbon\Carbon::createFromFormat('H:i:s', $mulai);
            $s = \Carbon\Carbon::createFromFormat('H:i:s', $selesai);
            if ($s->lt($m)) {
                $s->addDay();
            }
            return round($m->diffInSeconds($s) / 3600, 6);
        }
        catch (\Throwable $e) {
            return 0.0;
        }
    }

    public function store(Request $request)
    {
        $request->merge([
            'waktu_mulai_kegiatan' => $this->emptyTimeToNull($request->waktu_mulai_kegiatan),
            'waktu_selesai_kegiatan' => $this->emptyTimeToNull($request->waktu_selesai_kegiatan),
        ]);
        $request->validate([
            'hari' => 'required|string',
            'tanggal' => 'required|date',
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'jam_masuk' => 'required|string|max:255',
            'jenis_kegiatan' => 'nullable|in:Perbaikan Meteran,Perbaikan Sambungan Rumah,Pemeriksaan Gardu,Jenis Kegiatan lainnya',
            'deskripsi_kegiatan' => 'nullable|string|required_if:jenis_kegiatan,Jenis Kegiatan lainnya',
            'waktu_mulai_kegiatan' => ['nullable', 'regex:#^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$#'],
            'waktu_selesai_kegiatan' => ['nullable', 'regex:#^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$#'],
            'alamat_tujuan' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'deskripsi_kegiatan.required_if' => 'Deskripsi Jenis Kegiatan lainnya wajib diisi ketika jenis kegiatan adalah Jenis Kegiatan lainnya.',
        ]);

        $user = Auth::user();

        if ($user->isKaryawan() && !$user->kelompok_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum terdaftar dalam kelompok'
            ], 400);
        }

        // Durasi HANYA dari waktu_mulai_kegiatan & waktu_selesai_kegiatan (bukan jam_masuk), presisi 6 desimal
        $durasiWaktu = $this->calculateDurasiFromWaktuMulaiSelesai(
            $request->waktu_mulai_kegiatan,
            $request->waktu_selesai_kegiatan
        );
        $waktuMulaiHis = $this->normalizeTimeToHis($request->waktu_mulai_kegiatan);
        $waktuSelesaiHis = $this->normalizeTimeToHis($request->waktu_selesai_kegiatan);

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('laporan-dokumentasi', $fileName, 'public');
        }

        $laporan = LaporanKaryawan::create([
            'id' => Str::uuid(),
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'jam_masuk' => $request->jam_masuk,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'deskripsi_kegiatan' => $request->deskripsi_kegiatan,
            'waktu_mulai_kegiatan' => $waktuMulaiHis ?? $request->waktu_mulai_kegiatan,
            'waktu_selesai_kegiatan' => $waktuSelesaiHis ?? $request->waktu_selesai_kegiatan,
            'durasi_waktu' => $durasiWaktu,
            'alamat_tujuan' => $request->alamat_tujuan,
            'file_path' => $filePath,
            'kelompok_id' => $user->kelompok_id,
        ]);

        return response()->json($laporan->load('kelompok'));
    }

    public function show($id)
    {
        $laporan = LaporanKaryawan::with('kelompok')->findOrFail($id);
        return response()->json($laporan);
    }

    public function update(Request $request, $id)
    {
        $request->merge([
            'waktu_mulai_kegiatan' => $this->emptyTimeToNull($request->waktu_mulai_kegiatan),
            'waktu_selesai_kegiatan' => $this->emptyTimeToNull($request->waktu_selesai_kegiatan),
        ]);
        $request->validate([
            'hari' => 'required|string',
            'tanggal' => 'required|date',
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'jam_masuk' => 'required|string|max:255',
            'jenis_kegiatan' => 'nullable|in:Perbaikan Meteran,Perbaikan Sambungan Rumah,Pemeriksaan Gardu,Jenis Kegiatan lainnya',
            'deskripsi_kegiatan' => 'nullable|string',
            'waktu_mulai_kegiatan' => ['nullable', 'regex:#^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$#'],
            'waktu_selesai_kegiatan' => ['nullable', 'regex:#^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$#'],
            'alamat_tujuan' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Validasi khusus: deskripsi wajib jika jenis kegiatan adalah Jenis Kegiatan lainnya
        if ($request->jenis_kegiatan === 'Jenis Kegiatan lainnya' && empty($request->deskripsi_kegiatan)) {
            return response()->json([
                'success' => false,
                'message' => 'Deskripsi Jenis Kegiatan lainnya wajib diisi ketika jenis kegiatan adalah Jenis Kegiatan lainnya.',
                'errors' => [
                    'deskripsi_kegiatan' => ['Deskripsi Jenis Kegiatan lainnya wajib diisi.']
                ]
            ], 422);
        }

        $laporan = LaporanKaryawan::findOrFail($id);

        // Durasi HANYA dari waktu_mulai_kegiatan & waktu_selesai_kegiatan (bukan jam_masuk), presisi 6 desimal
        $durasiWaktu = $this->calculateDurasiFromWaktuMulaiSelesai(
            $request->waktu_mulai_kegiatan,
            $request->waktu_selesai_kegiatan
        );
        $waktuMulaiHis = $this->normalizeTimeToHis($request->waktu_mulai_kegiatan);
        $waktuSelesaiHis = $this->normalizeTimeToHis($request->waktu_selesai_kegiatan);

        $updateData = [
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'jam_masuk' => $request->jam_masuk,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'deskripsi_kegiatan' => $request->deskripsi_kegiatan,
            'waktu_mulai_kegiatan' => $waktuMulaiHis ?? $request->waktu_mulai_kegiatan,
            'waktu_selesai_kegiatan' => $waktuSelesaiHis ?? $request->waktu_selesai_kegiatan,
            'durasi_waktu' => $durasiWaktu,
            'alamat_tujuan' => $request->alamat_tujuan,
        ];

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($laporan->file_path && Storage::disk('public')->exists($laporan->file_path)) {
                Storage::disk('public')->delete($laporan->file_path);
            }

            // Upload new file
            $file = $request->file('file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('laporan-dokumentasi', $fileName, 'public');
            $updateData['file_path'] = $filePath;
        }

        $laporan->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil diperbarui',
            'data' => $laporan->load('kelompok')
        ]);
    }

    public function destroy($id)
    {
        $laporan = LaporanKaryawan::findOrFail($id);

        // Delete file if exists
        if ($laporan->file_path && Storage::disk('public')->exists($laporan->file_path)) {
            Storage::disk('public')->delete($laporan->file_path);
        }

        $laporan->delete();

        return response()->json(['success' => true]);
    }

    public function downloadFile($id)
    {
        $laporan = LaporanKaryawan::findOrFail($id);

        if (!$laporan->file_path || !Storage::disk('public')->exists($laporan->file_path)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        return Storage::disk('public')->download($laporan->file_path);
    }

}
