# Sistem Informasi Antrean & Rekam Kunjungan Klinik Hewan (VetCare Clinic)

Aplikasi web berbasis PHP dan MySQL untuk mengelola pendaftaran pasien hewan, antrean prioritas darurat, riwayat kunjungan, serta ringkasan keluhan menggunakan AI (OmniRoute).

## A. Daftar Kebutuhan Sistem (Berdasarkan Keputusan Akhir)
1. **Autentikasi Petugas:** Hanya staf dan dokter yang dapat masuk menggunakan username dan kata sandi (bukan kata sandi WiFi `klinik123`). Pemilik hewan tidak login ke aplikasi.
2. **Manajemen Data Pasien Hewan:** Menyimpan nama hewan, jenis (kucing, anjing, kelinci, dll.), umur, nama pemilik, dan nomor HP pemilik.
3. **Pencarian & Riwayat Kunjungan:** Petugas dapat mencari pasien lama berdasarkan **nama hewan** atau **nomor HP pemilik**, serta melihat seluruh riwayat kunjungannya.
4. **Antrean Prioritas Darurat:** Pasien dengan status urgensi **Darurat** otomatis naik ke urutan paling atas. Pasien selain darurat (Sedang & Rendah) diurutkan berdasarkan waktu kedatangan (tidak saling menyalip).
5. **Status Kunjungan Tanpa Hapus:** Status kunjungan terdiri dari `menunggu`, `diperiksa`, `selesai`, dan `batal`. Layar antrean hanya menampilkan status `menunggu` dan `diperiksa`. Data kunjungan **tidak dapat dihapus**; jika salah input atau batal, status diubah menjadi `batal` agar tetap tersimpan di riwayat.
6. **Asisten AI (OmniRoute):** Meringkas keluhan pemilik menjadi 1–2 kalimat singkat dan mengusulkan tingkat urgensi (`rendah`, `sedang`, `darurat`) tanpa memberikan diagnosis maupun saran obat. Petugas tetap dapat mengubah urgensi, dan pendaftaran tetap berjalan manual apabila koneksi AI gagal.

*(Fitur pembayaran QRIS/struk/laporan keuangan dan notifikasi WhatsApp otomatis tidak disertakan sesuai keputusan akhir).*

---

## B. Daftar Endpoint API

### 1. Login Petugas
* **Metode:** `POST`
* **Alamat:** `/api/login.php`
* **Fungsi:** Memverifikasi akun staf/dokter dan membuat sesi login.
* **Contoh Permintaan (Body JSON):**
```json
{
  "username": "staf",
  "password": "stafaman99"
}
```
* **Contoh Jawaban (200 OK):**
```json
{
  "status": true,
  "message": "Login berhasil",
  "data": {
    "id": 2,
    "username": "staf",
    "nama_lengkap": "Peter (Resepsionis)"
  }
}
```

### 2. Logout Petugas
* **Metode:** `POST` / `GET`
* **Alamat:** `/api/logout.php`
* **Fungsi:** Menghapus sesi login petugas.
* **Contoh Jawaban (200 OK):**
```json
{
  "status": true,
  "message": "Berhasil keluar"
}
```

### 3. Cari & Tambah Data Hewan
* **Metode:** `GET` (Cari) & `POST` (Tambah)
* **Alamat:** `/api/hewan.php`
* **Fungsi:** Mencari data hewan beserta riwayat kunjungannya berdasarkan nama hewan atau nomor HP (`?q=bilo`), atau mendaftarkan hewan baru.
* **Contoh Permintaan `POST` (Body JSON):**
```json
{
  "nama_hewan": "Bilo",
  "jenis": "Kucing",
  "umur": "2 Tahun",
  "nama_pemilik": "Budi Santoso",
  "no_hp": "081234567890"
}
```
* **Contoh Jawaban (200 OK):**
```json
{
  "status": true,
  "message": "Data hewan berhasil disimpan",
  "id": 3
}
```

### 4. Ringkasan Keluhan & Usulan Urgensi AI
* **Metode:** `POST`
* **Alamat:** `/api/ai_ringkasan.php`
* **Fungsi:** Mengirim keluhan ke API OmniRoute untuk diringkas (1–2 kalimat) dan mendapatkan usulan urgensi tanpa diagnosis/obat, dilengkapi fallback jika AI gagal.
* **Contoh Permintaan (Body JSON):**
```json
{
  "keluhan": "Dok kucing saya dari kemarin lemas terus pagi ini muntah setelah makan ikan tetangga."
}
```
* **Contoh Jawaban (200 OK):**
```json
{
  "status": true,
  "data": {
    "ringkasan": "Kucing tampak lemas sejak kemarin dan mengalami muntah pagi ini setelah mengonsumsi makanan dari luar.",
    "urgensi": "sedang"
  }
}
```

### 5. Daftar Antrean Aktif
* **Metode:** `GET`
* **Alamat:** `/api/antrean.php`
* **Fungsi:** Mengambil daftar antrean aktif (`menunggu` & `diperiksa`) dengan prioritas `darurat` paling atas dan sisanya sesuai urutan datang.
* **Contoh Jawaban (200 OK):**
```json
{
  "status": true,
  "data": [
    {
      "id": 1,
      "nama_hewan": "Bilo",
      "jenis": "Kucing",
      "urgensi": "sedang",
      "status": "menunggu",
      "ringkasan_ai": "Kucing tampak lemas sejak kemarin disertai muntah."
    }
  ]
}
```

### 6. Tambah Kunjungan & Ubah Status Kunjungan
* **Metode:** `POST` (Daftar Kunjungan) & `PUT` (Ubah Status)
* **Alamat:** `/api/kunjungan.php`
* **Fungsi:** Mendaftarkan kunjungan ke antrean atau mengubah status kunjungan (`menunggu`, `diperiksa`, `selesai`, `batal`). Metode `DELETE` dinonaktifkan agar riwayat tidak hilang.
* **Contoh Permintaan `PUT` (Body JSON):**
```json
{
  "id": 1,
  "status": "selesai"
}
```
* **Contoh Jawaban (200 OK):**
```json
{
  "status": true,
  "message": "Status kunjungan diperbarui menjadi selesai"
}
```