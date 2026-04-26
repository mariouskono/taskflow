# TaskFlow - PHP Murni

TaskFlow adalah aplikasi manajemen tugas (To-Do List) sederhana berbasis web. Proyek ini dibangun dari awal menggunakan **PHP Murni (Native PHP)** tanpa framework apapun (seperti Laravel atau CodeIgniter), namun tetap menerapkan struktur folder modular yang rapi menyerupai pola arsitektur **MVC (Model-View-Controller)**.

Aplikasi ini menggunakan **SQLite** sebagai basis datanya, sehingga sangat ringan dan tidak memerlukan instalasi server database eksternal seperti MySQL. Untuk antarmukanya, aplikasi ini menggunakan CDN **Tailwind CSS** untuk *styling*, **Lucide Icons** untuk ikonografi, dan mendukung fitur **Dark Mode / Light Mode**.

## Fitur Utama
- **Modular Codebase**: Kode dipisahkan ke dalam `Controllers`, `Models`, `Views`, dan `Helpers` layaknya framework modern.
- **Operasi CRUD Lengkap**: Tambah, Baca, Edit, dan Hapus tugas.
- **Tandai Selesai (Checklist)**: Ubah status tugas menjadi selesai atau belum selesai dengan satu klik.
- **Dark Mode**: Tema gelap dan terang yang disesuaikan dengan preferensi browser/sistem, dilengkapi tombol *toggle* manual.
- **Keamanan Dasar**: Dilengkapi dengan sistem CSRF Token sederhana berbasis Session.

---

## 🚀 Cara Instalasi & Menjalankan di Lokal

Karena aplikasi ini menggunakan SQLite, Anda tidak perlu repot melakukan *setup* database MySQL/MariaDB. Cukup pastikan **PHP** sudah terinstal di komputer Anda (misal bawaan XAMPP, Laragon, atau instalasi PHP mandiri).

### 1. Ambil Kode Proyek (Clone / Download)

Anda dapat mengambil kode ini melalui Git (Clone) atau mendownloadnya secara langsung.

**Opsi A: Menggunakan Git Clone (Direkomendasikan)**
Buka terminal/command prompt dan jalankan:
```bash
git clone https://github.com/mariouskono/taskflow.git
cd taskflow
```

**Opsi B: Download ZIP File**
1. Klik tombol hijau **"Code"** di bagian atas halaman repositori ini.
2. Pilih **"Download ZIP"**.
3. Ekstrak file ZIP tersebut ke folder kerja Anda (contoh: `C:\xampp\htdocs\taskflow` atau `Documents\taskflow`).
4. Buka terminal dan arahkan ke folder hasil ekstrak tersebut (`cd path/ke/folder/taskflow`).

### 2. Inisialisasi Database

Sebelum menjalankan aplikasi, Anda harus membuat file database SQLite beserta tabelnya. Jalankan perintah berikut di terminal:
```bash
php database/setup.php
```
*Output yang diharapkan: "Tabel 'tasks' berhasil dibuat atau sudah ada."*

### 3. Jalankan Local Server

Gunakan Built-in Web Server bawaan PHP dengan mengarahkan *document root* ke folder `public`. Jalankan perintah ini di terminal:
```bash
php -S localhost:8000 -t public
```

### 4. Akses Aplikasi

Buka web browser favorit Anda dan akses URL berikut:
👉 **[http://localhost:8000](http://localhost:8000)**

---

## 🛠️ Struktur Direktori

```text
taskflow/
├── app/
│   ├── Controllers/
│   │   └── TaskController.php   # Menangani logika request user
│   ├── Models/
│   │   └── Task.php             # Menangani kueri ke database SQLite
│   └── Helpers.php              # Kumpulan fungsi bantuan (Waktu, CSRF, dll)
├── config/
│   └── database.php             # Konfigurasi koneksi PDO SQLite
├── database/
│   ├── setup.php                # Script untuk membuat tabel database
│   └── database.sqlite          # File database (terbuat otomatis setelah setup)
├── public/
│   └── index.php                # Entry point dan router aplikasi
└── views/
    ├── layouts/
    │   └── app.php              # Kerangka utama HTML, CSS & Script
    └── tasks/
        └── index.php            # Tampilan antarmuka utama (Daftar Tugas)
```

## Lisensi
Proyek ini dibuat untuk tujuan pembelajaran (*open-source*). Silakan dimodifikasi dan dikembangkan lebih lanjut!
