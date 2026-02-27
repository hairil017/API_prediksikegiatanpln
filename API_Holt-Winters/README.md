# API Holt-Winters

API perhitungan **Triple Exponential Smoothing (Holt-Winters)**. Logika dipindahkan dari `PrediksiController` (proyek sistemplngalesong) agar perhitungan bisa dipakai terpusat (misal dari Laravel atau aplikasi lain).

## Lokasi

- Path: `D:\laragon\www\API_Holt-Winters`
- URL: `http://localhost/API_Holt-Winters/` (jika pakai Laragon)

## Endpoint

### 1. Health check

```http
GET /API_Holt-Winters/health
GET /API_Holt-Winters/
```

Response:

```json
{
  "success": true,
  "message": "API Holt-Winters OK",
  "version": "1.0",
  "endpoints": { ... }
}
```

### 2. Prediksi (Holt-Winters)

```http
POST /API_Holt-Winters/predict
Content-Type: application/json
```

Body:

| Field | Wajib | Tipe | Keterangan |
|-------|--------|------|------------|
| `data` | Ya | array number | Data historis (Yₜ), urut waktu. Minimal 2 nilai. |
| `alpha` | Tidak | number | Smoothing level (0–1). Kosong = dicari otomatis (grid search). |
| `beta` | Tidak | number | Smoothing trend. |
| `gamma` | Tidak | number | Smoothing seasonal. |
| `use_fixed_params` | Tidak | boolean | `true` = pakai α=0.3, β=0.4, γ=0.1 (sesuai Kelompok 1). Default: `false`. |

Contoh request (parameter tetap, seperti Kelompok 1):

```json
{
  "data": [0.25, 0.31, 0.28, 0.33, 0.35, 0.30, 0.36, 0.38],
  "use_fixed_params": true
}
```

Contoh request (parameter dicari otomatis):

```json
{
  "data": [0.25, 0.31, 0.28, 0.33, 0.35, 0.30, 0.36, 0.38]
}
```

Contoh response sukses:

```json
{
  "success": true,
  "nextForecast": 0.365551,
  "mape": 7.31,
  "levels": [...],
  "trends": [...],
  "forecasts": [...],
  "lastLevel": 0.36,
  "lastTrend": 0.00024,
  "params": { "alpha": 0.3, "beta": 0.4, "gamma": 0.1 },
  "trainCount": 6,
  "testCount": 2
}
```

- **nextForecast**: nilai prediksi berikutnya (jam desimal).
- **mape**: MAPE (%) hanya dari data testing (20% terakhir).

## Logika (ringkas)

- Pembagian data: 80% training, 20% testing.
- Inisialisasi: L₀ = rata-rata 5 data pertama, T₀ = kenaikan gradual, S₀ = Y₁−(L₀+T₀).
- Rumus: Fₜ = Lₜ₋₁ + Tₜ₋₁ + Sₜ₋₁; Lₜ, Tₜ, Sₜ sesuai Holt-Winters additive.
- MAPE dihitung hanya pada data testing.

## Cara pakai dari Laravel (sistemplngalesong)

1. Ambil data historis dari DB (durasi per record).
2. Kirim array tersebut ke `POST http://localhost/API_Holt-Winters/predict` dengan `data` dan (opsional) `use_fixed_params`.
3. Pakai response `nextForecast`, `mape`, `params` untuk simpan ke `PrediksiKegiatan` atau tampilan.

Contoh dengan `Http::post()`:

```php
use Illuminate\Support\Facades\Http;

$response = Http::post('http://localhost/API_Holt-Winters/predict', [
    'data' => $historicalData,  // array of float
    'use_fixed_params' => $isKelompok1,
]);
$result = $response->json();
if ($result['success'] ?? false) {
    $nextForecast = $result['nextForecast'];
    $mape = $result['mape'];
    $params = $result['params'];
}
```

## Requirement

- PHP 7.4+ (tanpa dependency framework).
- Apache dengan mod_rewrite (atau akses langsung `index.php?...`).
