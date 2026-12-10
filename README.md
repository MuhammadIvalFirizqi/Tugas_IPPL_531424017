# CatatTugas

Aplikasi web sederhana untuk mencatat daftar tugas kuliah mahasiswa dalam satu tempat.

## Masalah Nyata & Pengguna

**Masalah:** Mahasiswa sering mendapatkan banyak tugas dari berbagai mata kuliah, tetapi tidak mencatat semua daftar tugas tersebut secara teratur. Akibatnya mereka sering lupa tenggat waktu (*deadline*) atau keteteran mengatur prioritas karena informasi tugas tersebar di chat grup, papan tulis, dan catatan pribadi.

**Siapa yang mengalami:** Mahasiswa yang mengambil beberapa mata kuliah sekaligus dan harus mengerjakan tugas dengan tenggat waktu yang berbeda-beda.

**Solusi:** CatatTugas menyediakan satu halaman sederhana untuk mencatat tugas kuliah — nama tugas, mata kuliah, dan tenggat waktu — lalu menampilkannya kembali dalam tabel yang rapi dan terurut berdasarkan tenggat waktu terdekat.

## Fitur Utama

Saat ini aplikasi hanya memiliki satu fitur inti:

1. **Daftar tugas sebagai fokus halaman** yang menampilkan setiap tugas dalam kartu rapi: nama tugas, mata kuliah, detail tugas, tenggat waktu, dan penanda sisa hari (terdekat, mendesak, atau terlambat). Daftar diurutkan otomatis dari tenggat waktu terdekat.
2. **Popup form tambah tugas** (Bootstrap modal) yang dibuka melalui tombol **Tambah Tugas Baru** di atas daftar tugas, dengan empat isian:
   - Nama Tugas
   - Mata Kuliah
   - Detail Tugas (opsional) — keterangan tambahan seperti cakupan materi, format pengumpulan, atau catatan kelompok
   - Tenggat Waktu (tanggal)
3. **Data contoh otomatis** — saat pertama kali dibuka, aplikasi sudah berisi 3 tugas contoh sehingga tampilan tabel bisa langsung dilihat.

Catatan ruang lingkup: aplikasi ini adalah tahap awal tugas. Belum ada fitur login, edit, hapus, filter, maupun tanda selesai. Aplikasi dapat langsung dicoba tanpa login.

## Teknologi

- PHP Native (satu file `index.php`, tanpa framework)
- Penyimpanan data menggunakan `$_SESSION` PHP (tanpa database MySQL)
- Bootstrap 5 melalui CDN untuk tampilan form dan tabel

## Struktur Proyek

```
CatatTugas/
├── index.php    # Seluruh logika aplikasi dan tampilan
└── README.md
```

## Cara Menjalankan di Komputer Lokal

### Opsi 1 — PHP Built-in Server

Prasyarat: PHP 7.4 atau lebih baru sudah terpasang.

1. Clone atau unduh repositori ini.
2. Buka terminal di folder proyek.
3. Jalankan:

   ```bash
   php -S localhost:8000
   ```

4. Buka browser ke <http://localhost:8000>.

### Opsi 2 — XAMPP

1. Install [XAMPP](https://www.apachefriends.org/) jika belum ada.
2. Salin folder proyek ke dalam folder `htdocs` XAMPP, misalnya:
   - Windows: `C:\xampp\htdocs\CatatTugas`
   - macOS: `/Applications/XAMPP/htdocs/CatatTugas`
3. Jalankan **Apache** dari XAMPP Control Panel.
4. Buka browser ke <http://localhost/CatatTugas/>.

Tidak perlu membuat database atau mengimpor file SQL apa pun.

## Cara Menggunakan

1. Buka halaman aplikasi. Tiga tugas contoh akan tampil di tabel.
2. Klik tombol **Tambah Tugas Baru** di kanan atas daftar. Sebuah popup form akan muncul di tengah layar.
3. Isi **Nama Tugas**, **Mata Kuliah**, **Detail Tugas** (boleh dikosongkan), dan **Tenggat Waktu**, lalu klik **Simpan Tugas**.
4. Popup tertutup dan tugas baru langsung muncul sebagai kartu di daftar, terurut berdasarkan tenggat waktu. Klik **Batal**, tombol silang, atau area di luar popup untuk menutupnya tanpa menyimpan.

## Catatan Penyimpanan Data

Data disimpan di `$_SESSION`, sehingga:

- Data bertahan saat halaman di-refresh atau saat berpindah halaman dalam aplikasi.
- Data hanya tersimpan selama sesi browser aktif dan akan kembali ke 3 data contoh jika sesi dihapus atau browser ditutup (tergantung pengaturan sesi browser), atau jika server PHP di-restart untuk beberapa konfigurasi.
- Pendekatan ini dipilih agar aplikasi bisa langsung dicoba tanpa instalasi database.
