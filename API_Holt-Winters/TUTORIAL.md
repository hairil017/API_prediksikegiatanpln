# Tutorial: Menjalankan API Holt-Winters

Panduan langkah demi langkah untuk menjalankan API perhitungan Holt-Winters dan menggunakannya dari aplikasi Laravel (sistemplngalesong).

---

## Persyaratan

- **Laragon** (atau XAMPP/WAMP) dengan PHP 7.4+ dan Apache
- Proyek **sistemplngalesong** sudah ada di `D:\laragon\www\sistemplngalesong`
- Folder **API_Holt-Winters** ada di `D:\laragon\www\API_Holt-Winters`

---

## Bagian 1: Menjalankan API Holt-Winters

### Langkah 1.1: Pastikan folder API ada

Pastikan struktur folder seperti berikut:

```
D:\laragon\www\
├── API_Holt-Winters\
│   ├── src\
│   │   └── HoltWinters.php
│   ├── index.php
│   ├── .htaccess
│   ├── README.md
│   └── TUTORIAL.md
└── sistemplngalesong\
    └── ...
```

### Langkah 1.2: Nyalakan Laragon

1. Buka **Laragon**.
2. Klik **Start All** (Apache + MySQL).
3. Tunggu sampai status Apache dan MySQL hijau.

### Langkah 1.3: Cek API lewat browser

1. Buka browser (Chrome, Edge, Firefox).
2. Akses: **http://localhost/API_Holt-Winters/**
3. Jika API berjalan, Anda akan melihat JSON seperti:

```json
{
  "success": true,
  "message": "API Holt-Winters OK",
  "version": "1.0",
  "endpoints": { ... }
}
```

Jika muncul JSON di atas, API siap dipakai.

### Langkah 1.4: Uji endpoint prediksi (opsional)

Bisa pakai **Postman**, **Insomnia**, atau **curl**.

**Contoh dengan curl (PowerShell):**

```powershell
$body = '{"data":[0.25,0.31,0.28,0.33,0.35,0.30,0.36,0.38],"use_fixed_params":true}'
Invoke-RestMethod -Uri "http://localhost/API_Holt-Winters/predict" -Method POST -Body $body -ContentType "application/json"
```

**Contoh dengan curl (CMD/Git Bash):**

```bash
curl -X POST "http://localhost/API_Holt-Winters/predict" -H "Content-Type: application/json" -d "{\"data\":[0.25,0.31,0.28,0.33,0.35,0.30,0.36,0.38],\"use_fixed_params\":true}"
```

Response sukses kurang lebih:

```json
{
  "success": true,
  "nextForecast": 0.365551,
  "mape": 7.31,
  "params": { "alpha": 0.3, "beta": 0.4, "gamma": 0.1 },
  ...
}
```

---

## Bagian 2: Menjalankan Aplikasi Laravel (sistemplngalesong)

### Langkah 2.1: Pastikan API sudah jalan

Sebelum pakai fitur prediksi di Laravel, pastikan **Bagian 1** sudah berhasil (GET http://localhost/API_Holt-Winters/ mengembalikan JSON).

### Langkah 2.2: Konfigurasi URL API (opsional)

Jika API di **localhost** dan path persis `http://localhost/API_Holt-Winters`, tidak wajib ubah apa pun.

Jika URL API beda (misal port lain atau server lain), atur di file `.env` proyek Laravel:

```env
# Contoh: API di localhost
HOLT_WINTERS_API_URL=http://localhost/API_Holt-Winters

# Contoh: API di server lain
# HOLT_WINTERS_API_URL=http://192.168.1.100/API_Holt-Winters
```

Lalu jalankan:

```bash
cd D:\laragon\www\sistemplngalesong
php artisan config:clear
```

### Langkah 2.3: Jalankan Laravel

1. Buka Laragon, pastikan **Apache** dan **MySQL** sudah Start.
2. Buka browser, akses URL aplikasi Anda, misalnya:
   - **http://sistemplngalesong.test** (jika pakai virtual host Laragon), atau
   - **http://localhost/sistemplngalesong/public** (jika pakai path default).
3. Login ke aplikasi (sebagai atasan/karyawan sesuai role).

### Langkah 2.4: Generate prediksi

1. Masuk ke menu **Generate Prediksi / Generate Kegiatan** (sesuai menu di aplikasi).
2. Pilih **Kelompok**.
3. Pilih **Jenis Kegiatan** (atau "Semua").
4. Klik tombol **Generate** / **Generate Prediksi**.
5. Aplikasi akan:
   - Mengambil data historis dari database,
   - Mengirim data ke **http://localhost/API_Holt-Winters/predict**,
   - Menampilkan hasil prediksi (jam, MAPE, dll) dan menyimpan ke database.

Jika muncul hasil prediksi dan MAPE, integrasi Laravel ↔ API berjalan dengan benar.

---

## Bagian 3: Troubleshooting

### API tidak bisa diakses (404 / tidak ada response)

- Pastikan Laragon **Start All**.
- Cek URL: harus **http://localhost/API_Holt-Winters/** (dengan huruf dan path persis).
- Jika pakai virtual host, pastikan document root Laragon tetap mengarah ke `D:\laragon\www` (bukan hanya satu folder proyek).

### Laravel: "API Holt-Winters tidak merespons"

- Pastikan **GET http://localhost/API_Holt-Winters/** di browser mengembalikan JSON.
- Cek `.env`: `HOLT_WINTERS_API_URL` (kalau ada) harus tanpa slash di akhir, contoh: `http://localhost/API_Holt-Winters`.
- Jalankan `php artisan config:clear` setelah ubah `.env`.

### Prediksi tidak muncul / "Tidak ada data historis"

- Bukan error API. Pastikan di database sudah ada **laporan karyawan** dengan **durasi waktu** untuk kelompok dan jenis kegiatan yang dipilih.
- Pastikan tabel terkait (misal `laporan_karyawan`) terisi dan bisa dibaca aplikasi.

### Port 80 dipakai aplikasi lain

- Ubah port Apache di Laragon (Menu → Preferences → Apache → Port).
- Sesuaikan URL API di `.env`: misal `http://localhost:8080/API_Holt-Winters`.

---

## Ringkasan alur

1. **Laragon** nyala (Apache + MySQL).
2. **API**: buka **http://localhost/API_Holt-Winters/** → dapat JSON health.
3. **Laravel**: buka aplikasi → login → menu Generate Prediksi → pilih kelompok & jenis kegiatan → Generate.
4. Hasil prediksi dan MAPE tampil dari response API Holt-Winters.

Dengan ini API Holt-Winters sudah berjalan dan terintegrasi dengan sistemplngalesong.
