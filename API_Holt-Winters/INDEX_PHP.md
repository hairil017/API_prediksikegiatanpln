# Penjelasan index.php (API Holt-Winters)

File **index.php** adalah **entry point** (pintu masuk) utama API Holt-Winters. Semua request HTTP ke API akan diproses melalui file ini.

---

## Tujuan Utama

1. **Menerima request** dari client (browser, Laravel, Postman, dll.).
2. **Menentukan endpoint** yang dipanggil (health check atau prediksi).
3. **Memanggil logika** perhitungan di class `HoltWinters`.
4. **Mengembalikan response** dalam bentuk JSON.

Tanpa index.php, API tidak punya “pintu” untuk diakses dari luar; hanya ada class PHP yang berisi rumus.

---

## Bagian-bagian index.php

### 1. Header HTTP (baris 12–15)

```php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
```

| Header | Tujuan |
|--------|--------|
| `Content-Type: application/json` | Semua response API berupa JSON. |
| `Access-Control-Allow-Origin: *` | Mengizinkan request dari domain lain (CORS), misalnya dari Laravel di URL berbeda. |
| `Access-Control-Allow-Methods` | Hanya GET, POST, dan OPTIONS yang diizinkan. |
| `Access-Control-Allow-Headers: Content-Type` | Client boleh mengirim header `Content-Type` (untuk JSON body). |

### 2. Preflight OPTIONS (baris 17–20)

```php
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
```

**Tujuan:** Menangani **preflight request** CORS. Sebelum kirim POST dari domain lain, browser kadang kirim request OPTIONS dulu. Dengan merespons 204 dan exit, browser tahu bahwa method POST diizinkan dan request asli bisa dilanjutkan.

### 3. Load class HoltWinters (baris 22–24)

```php
require_once __DIR__ . '/src/HoltWinters.php';
$hw = new HoltWinters();
```

**Tujuan:** Memuat class yang berisi semua rumus Holt-Winters dan membuat satu instance untuk dipakai di endpoint prediksi.

### 4. Routing (baris 26–32)

```php
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
$base = 'API_Holt-Winters';
$path = preg_replace('#^' . preg_quote($base, '#') . '/?#', '', $path);
if ($path === '') {
    $path = ($_SERVER['REQUEST_METHOD'] === 'GET') ? 'health' : 'predict';
}
```

**Tujuan:** Menentukan “path” yang dipanggil setelah base URL.

- Dari `REQUEST_URI` diambil **path**-nya (tanpa query string).
- Bagian **base** (`API_Holt-Winters`) dibuang agar yang tersisa hanya nama endpoint.
- Contoh:
  - `http://localhost/API_Holt-Winters/`         → path kosong → GET = `health`, POST = `predict`
  - `http://localhost/API_Holt-Winters/health`   → path = `health`
  - `http://localhost/API_Holt-Winters/predict`  → path = `predict`

Jadi index.php bertugas **merutekan** request ke salah satu dari dua endpoint: **health** atau **predict**.

### 5. Endpoint GET health (baris 34–45)

```php
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($path === 'health' || $path === '')) {
    echo json_encode([...]);
    exit;
}
```

**Tujuan:** Memberi tahu pemanggil bahwa API hidup dan siap dipakai.

- Dipanggil dengan **GET** ke `/API_Holt-Winters/` atau `/API_Holt-Winters/health`.
- Response berisi `success`, `message`, `version`, dan daftar endpoint.
- Berguna untuk: cek dari browser, monitoring, atau tes koneksi dari Laravel.

### 6. Endpoint POST predict (baris 47–78)

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === 'predict') {
    $input = file_get_contents('php://input');
    $body = json_decode($input, true);
    // validasi body & "data"
    $result = $hw->predict($data, $alpha, $beta, $gamma, $useFixedParams);
    echo json_encode($result);
    exit;
}
```

**Tujuan:** Menerima data deret waktu, memanggil perhitungan Holt-Winters, lalu mengembalikan hasil (prediksi, MAPE, parameter, dll.).

- Hanya **POST** ke path **predict**.
- Body harus JSON dengan key **`data`** (array angka). Key lain (`alpha`, `beta`, `gamma`, `use_fixed_params`) opsional.
- Jika body invalid → response 400 dan pesan error.
- Jika `$hw->predict()` gagal → response 500 dan pesan error.
- Jika sukses → response 200 dengan JSON hasil perhitungan.

Jadi **index.php** di sini hanya: baca body → validasi → panggil `$hw->predict()` → kirim hasil/error ke client.

### 7. Response 404 (baris 80–82)

```php
http_response_code(404);
echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan...']);
```

**Tujuan:** Jika method atau path tidak cocok dengan health maupun predict (misal GET `/predict` atau POST `/salah`), API mengembalikan 404 dan pesan bahwa endpoint tidak ditemukan.

---

## Ringkasan alur request

```
Client (Laravel/Browser/Postman)
        │
        ▼
   index.php
        │
        ├── OPTIONS?     → 204 No Content (CORS preflight)
        │
        ├── GET / atau /health  → JSON health (API OK + daftar endpoint)
        │
        ├── POST /predict       → baca body → validasi → HoltWinters::predict() → JSON hasil/error
        │
        └── Lainnya             → 404 + JSON "Endpoint tidak ditemukan"
```

---

## Kesimpulan

| Aspek | Peran index.php |
|-------|------------------|
| **Tujuan** | Entry point: terima request, tentukan endpoint, panggil logika, kembalikan JSON. |
| **Routing** | Memisahkan request ke **health** (GET) dan **predict** (POST). |
| **CORS & OPTIONS** | Mengatur header agar API bisa dipanggil dari domain lain dan menangani preflight. |
| **Validasi** | Memastikan body POST predict berisi `data` (array) dan format benar. |
| **Error** | Memberi response 400/404/500 dan pesan JSON yang konsisten. |

Logika matematika Holt-Winters ada di **src/HoltWinters.php**. **index.php** hanya mengurus HTTP, routing, dan memanggil class tersebut.
