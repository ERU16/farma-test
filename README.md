# Farmagitechs Internship Test — Request Management

Aplikasi CRUD Request Feature untuk Internship Test Farmagitechs, dibangun menggunakan **PHP native (procedural)** dan **Bootstrap 5**.

## Framework / Library yang Digunakan

- **PHP 8.3.8 (native, tanpa framework) — server-side logic & routing sederhana berbasis file.
- **cURL (ext-curl)** — untuk komunikasi ke REST API Farmagitechs.
- **Bootstrap 5.3** (via CDN) — styling UI, form, table, alert, badge.
- **PHP Session** — menyimpan `access_token` hasil login (server-side, tidak disimpan di localStorage/cookie klien).

Tidak ada dependency composer — seluruh kode adalah PHP native agar mudah dijalankan tanpa build step.

## Struktur Folder

```
farma-test/
├── includes/
│   ├── config.php         # Konfigurasi base URL API, session, helper require_login()
│   ├── api_client.php     # Wrapper cURL generik untuk semua request ke API
│   ├── request_api.php    # Fungsi-fungsi khusus Product & Request (list, detail, add, update)
│   └── navbar.php         # Partial navbar (dipakai di semua halaman setelah login)
├── login.php               # Halaman login
├── login_process.php       # Handler submit login → panggil Login API → simpan access_token
├── logout.php              # Hapus session, redirect ke login
├── request_list.php        # List request + filter (start_date, end_date, product_id) + pagination
├── request_add.php         # Form tambah request
├── request_add_process.php # Handler submit tambah request → Request Add API
├── request_update.php      # Form edit request (data awal dari Request Detail API)
├── request_update_process.php # Handler submit edit request → Request Update API
├── request_detail.php      # Halaman lihat detail request (content dirender sebagai HTML)
└── README.md
```

## Cara Menjalankan di Local

### Opsi 1 — PHP Built-in Server (paling simpel)

Pastikan PHP sudah terinstall (PHP 8.0+ disarankan, dengan ekstensi `curl` aktif).

```bash
cd farma-test
php -S localhost:8000
```

Buka browser ke `http://localhost:8000/login.php`.

### Opsi 2 — XAMPP / Laragon

1. Copy folder `farma-test` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Aktifkan extension `curl` di `php.ini` (`extension=curl`), biasanya sudah aktif secara default.
3. Jalankan Apache.
4. Akses `http://localhost/farma-test/login.php`.

Tidak perlu setup database — semua data diambil langsung dari REST API Farmagitechs (`http://45.149.93.234:9006`).

## Alur Aplikasi

1. **Login** (`login.php`) — submit username & password ke `POST /api/keycloak_auth/login`. Jika berhasil, `access_token` disimpan di PHP session (server-side) dan digunakan otomatis untuk semua request berikutnya lewat header `Authorization: Bearer <token>`. Token disimpan apa adanya tanpa tambahan double quote.
2. **List Request** (`request_list.php`) — menampilkan tabel request (No, Title + preview content singkat, Hospital Name, Product, Status, Request Time) dengan filter `start_date`, `end_date`, `product_id` (dropdown diisi dari Product List API dengan `page=0` agar semua product tampil), serta pagination sesuai `page`, `limit`, `total` dari API.
3. **Tambah Request** (`request_add.php` → `request_add_process.php`) — form dengan dropdown Product, input Title, dan textarea Content. Validasi field wajib dilakukan di server sebelum submit ke `POST /api/request/add`. Pesan sukses/gagal dari API ditampilkan.
4. **Edit Request** (`request_update.php` → `request_update_process.php`) — data awal form diambil dari `GET /api/request/get_by_uuid`, lalu perubahan dikirim ke `PUT /api/request/update` (status selalu dikirim `waiting` sesuai ketentuan API).
5. **Lihat Data Request** (`request_detail.php`) — menampilkan Request Title, Hospital Name, Product Name, Status, Request Time, dan Content. Content dirender langsung sebagai HTML (tanpa parsing manual) karena field `content` memang berasal dari editor berformat HTML.

## Penanganan Error & UX

- **Loading state**: tidak ada JS async (form native submit + server-side render), jadi tidak ada spinner terpisah; response ditampilkan langsung setelah halaman selesai render/redirect.
- **Empty state**: tabel list menampilkan pesan "Tidak ada data request untuk filter yang dipilih." jika data kosong.
- **Error state**: jika API gagal diakses (timeout, 4xx, 5xx), halaman tetap menampilkan alert error berisi pesan dari API (atau pesan koneksi) — tidak crash / fatal error.
- **Flash message**: pesan sukses/gagal dari Add/Update ditampilkan sebagai Bootstrap alert setelah redirect ke halaman List.

## Catatan / Fitur yang Belum Selesai

- **Rich text editor** untuk field Content masih menggunakan `<textarea>` biasa (sesuai catatan di instruksi test bahwa ini diperbolehkan). Nilai plus menggunakan library editor (misal Quill/TinyMCE) belum diimplementasikan pada versi ini — bisa ditambahkan berikutnya jika diperlukan.
- Tidak ada fitur delete request karena tidak diminta di instruksi test (tidak ada Request Delete API yang didokumentasikan).
- `hospital_id` pada Add/Update di-hardcode `1` sesuai ketentuan data testing di dokumentasi API.
