# Tutorial: Alur Kodingan & Perhitungan Prediksi

Dokumen ini menjelaskan alur teknis proses generate prediksi serta cara perhitungan durasi kegiatan yang menjadi sumber data prediksi.

---

## Bagian A: Alur Kodingan Generate Prediksi

## 1. Interaksi di Tampilan (View)
File: [admin/generate-kegiatan.blade.php](file:///d:/laragon/www/sistemplngalesong/resources/views/admin/prediksi/generate-kegiatan.blade.php) atau [kelompok/generate-kegiatan.blade.php](file:///d:/laragon/www/sistemplngalesong/resources/views/kelompok/prediksi/generate-kegiatan.blade.php)

Saat Anda menekan tombol **"🎯 Generate Prediksi"**, sistem menggunakan framework **Alpine.js** untuk mengirim data tanpa reload halaman.

### Kode Tombol & Form:
(Lihat: [Form Generate Prediksi](file:///d:/laragon/www/sistemplngalesong/resources/views/admin/prediksi/generate-kegiatan.blade.php#L29-L85))
```html
<form @submit.prevent="generatePrediksi()">
    <!-- Dropdown Kelompok & Jenis Kegiatan -->
    <select x-model="form.kelompok_id">...</select>
    <button type="submit">🎯 Generate Prediksi</button>
</form>
```

### Logika JavaScript (Alpine.js):
Fungsi `generatePrediksi()` (Lihat: [Script generatePrediksi](file:///d:/laragon/www/sistemplngalesong/resources/views/admin/prediksi/generate-kegiatan.blade.php#L195-L251)) akan melakukan request `fetch` (AJAX) ke server:
```javascript
async generatePrediksi() {
    this.loading = true;
    const response = await fetch('{{ route("admin.prediksi.generate-kegiatan.post") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', ... },
        body: JSON.stringify(this.form) // Mengirim kelompok_id & jenis_kegiatan
    });
    const result = await response.json();
    // Menampilkan hasil ke grafik (Chart.js) dan tabel (DataTables)
}
```

---

## 2. Penghubung Jalur (Route)
File: [web.php](file:///d:/laragon/www/sistemplngalesong/routes/web.php)

Penerimaan request POST dibedakan berdasarkan level user:

*   **Atasan (Admin):** (Lihat: [Route Admin POST](file:///d:/laragon/www/sistemplngalesong/routes/web.php#L73))
    ```php
    Route::post('prediksi/generate-kegiatan', [PrediksiController::class, 'generatePrediksiKegiatan'])
        ->name('admin.prediksi.generate-kegiatan.post');
    ```

*   **Kelompok (Karyawan):** (Lihat: [Route Kelompok POST](file:///d:/laragon/www/sistemplngalesong/routes/web.php#L90))
    ```php
    Route::post('prediksi/generate-kegiatan', [PrediksiController::class, 'generatePrediksiKegiatanKaryawan'])
        ->name('kelompok.prediksi.generate-kegiatan.post');
    ```

---

## 3. Pengolahan di Controller
File: [PrediksiController.php](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/Admin/PrediksiController.php)

Di sinilah logika utama dijalankan. Berikut adalah langkah-langkahnya:

### Langkah A: Menerima Input & Menentukan Jadwal
Fungsi `generatePrediksiKegiatan` (Lihat: [Fungsi generatePrediksiKegiatan](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/Admin/PrediksiController.php#L405-L462)) mengambil ID Kelompok dan menentukan tanggal prediksi berikutnya:
```php
public function generatePrediksiKegiatan(Request $request) {
    $kelompokId = $request->kelompok_id;
    $jenisFilter = $request->jenis_kegiatan ?? 'all'; // Misal: 'Perbaikan Meteran'
    
    // Menghitung tanggal jadwal kerja berikutnya untuk kelompok tersebut
    $tanggalPrediksi = $this->getNextWorkDate($kelompokId);
}
```

### Langkah B: Mengambil Data Historis (Kunci Prediksi)
Controller memanggil fungsi `processPrediction` (Lihat: [Fungsi processPrediction](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/Admin/PrediksiController.php#L283-L337)) yang di dalamnya mengambil data dari **Model [LaporanKaryawan.php](file:///d:/laragon/www/sistemplngalesong/app/Models/LaporanKaryawan.php)** melalui fungsi `getHistoricalData` (Lihat: [Fungsi getHistoricalData](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/Admin/PrediksiController.php#L70-L88)).
```php
// Bagian di dalam processPrediction()
private function getHistoricalData(string $kelompokId, string $jenisKegiatan) {
    return LaporanKaryawan::query()
        ->where('kelompok_id', $kelompokId) // Memfilter berdasarkan kelompok yang dipilih
        ->where('jenis_kegiatan', $jenisKegiatan) // Memfilter jenis kerja (misal: Perbaikan Meteran)
        ->whereNotNull('durasi_waktu')
        ->orderBy('tanggal') // Mengurutkan dari data terlama ke terbaru
        ->get(['durasi_waktu']); // Hanya mengambil angka durasi (jam)
}
```

### Langkah C: Menghitung dengan Algoritma
Data durasi tadi dimasukkan ke algoritma **Holt-Winters** melalui fungsi `runHoltWinters` (Lihat: [Fungsi runHoltWinters](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/Admin/PrediksiController.php#L149-L188)):
```php
// Menjalankan perhitungan statistik
$result = $this->runHoltWinters($historicalData, $alpha, $beta, $gamma, $init);
$hasilJam = $result['nextForecast']; // Angka prediksi jam hasil hitungan
```

### Langkah D: Menyimpan Hasil
Setelah angka didapat, sistem menyimpannya ke **Model [PrediksiKegiatan.php](file:///d:/laragon/www/sistemplngalesong/app/Models/PrediksiKegiatan.php)** (Lihat: [Bagian Simpan Data](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/Admin/PrediksiController.php#L435-L443)):
```php
PrediksiKegiatan::create([
    'kelompok_id' => $kelompokId,
    'jenis_kegiatan' => $norm,
    'tanggal_prediksi' => $tanggalPrediksi,
    'prediksi_jam' => $hasilJam,
    'mape' => $pred['mape'], // Tingkat error
    'waktu_generate' => Carbon::now(),
]);
```

---

## 4. Kembali ke Tampilan
Setelah data disimpan, Controller mengirim respon JSON kembali ke browser. Alpine.js menerima data tersebut dan:
1.  **Chart.js**: Menggambar grafik batang perbandingan waktu.
2.  **DataTables**: Mengisi tabel hasil dengan angka prediksi dan nilai MAPE.

---

---

## Bagian B: Tutorial Perhitungan Durasi Jam (Alur Data)
Bagian ini menjelaskan bagaimana sistem memproses angka **"Durasi Waktu"** mulai dari definisi di database hingga menjadi laporan yang siap digunakan sebagai bahan prediksi.

### 1. Model: Definisi Struktur Data
File: [LaporanKaryawan.php](file:///d:/laragon/www/sistemplngalesong/app/Models/LaporanKaryawan.php)

Di dalam model, kita mendefinisikan kolom `durasi_waktu` (Lihat: [Baris 28](file:///d:/laragon/www/sistemplngalesong/app/Models/LaporanKaryawan.php#L28)) sebagai tempat menyimpan hasil hitungan jam. Kita menggunakan `cast` (Lihat: [Baris 38](file:///d:/laragon/www/sistemplngalesong/app/Models/LaporanKaryawan.php#L38)) agar angka desimalnya tetap presisi (6 angka di belakang koma).

### 2. View: Input dari Pengguna
File: [dashboard/kelompok/laporan.blade.php](file:///d:/laragon/www/sistemplngalesong/resources/views/dashboard/kelompok/laporan.blade.php)

Pada tampilan, terdapat form input untuk **"Waktu Mulai"** dan **"Waktu Selesai"** (Lihat: [Input Waktu](file:///d:/laragon/www/sistemplngalesong/resources/views/dashboard/kelompok/laporan.blade.php#L325-L357)):
```html
<!-- Input Waktu Mulai -->
<input type="time" name="waktu_mulai_kegiatan">
<!-- Input Waktu Selesai -->
<input type="time" name="waktu_selesai_kegiatan">
```
Data ini dikirim ke server saat karyawan menekan tombol simpan laporan.

### 3. Controller: Proses Perhitungan
File: [LaporanKaryawanController.php](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/LaporanKaryawanController.php)

Saat data diterima, Controller melakukan hal berikut:
1.  **Validasi**: Memastikan format waktu benar.
2.  **Hitung**: Memanggil fungsi `calculateDurasiFromWaktuMulaiSelesai` (Lihat: [Logika Hitung](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/LaporanKaryawanController.php#L121-L139)) untuk mengubah selisih waktu menjadi jam desimal.
3.  **Simpan**: Memasukkan hasil hitungan ke kolom `durasi_waktu` (Lihat: [Proses Simpan](file:///d:/laragon/www/sistemplngalesong/app/Http/Controllers/LaporanKaryawanController.php#L187-L202)).

### 4. Route: Jalur Pengiriman
File: [web.php](file:///d:/laragon/www/sistemplngalesong/routes/web.php)

Semua proses di atas dihubungkan melalui route POST (Lihat: [Route Simpan Laporan](file:///d:/laragon/www/sistemplngalesong/routes/web.php#L125)):
```php
Route::post('/laporan-karyawan', [LaporanKaryawanController::class, 'store']);
```

---
### Kesimpulan Alur Perhitungan:
**Database (Model)** menyiapkan tempat ⮕ **Form (View)** menerima jam dari user ⮕ **Logika (Controller)** menghitung selisihnya ⮕ **Endpoint (Route)** menyatukan seluruh proses.
