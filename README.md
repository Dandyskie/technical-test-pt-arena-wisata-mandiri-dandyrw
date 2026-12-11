# Tema WordPress: Fresh Consultant

Tema WordPress custom, responsif, untuk **PT Fresh Galang Mandiri (Fresh Consultant)**, penyedia pelatihan dan sertifikasi K3. Dibuat untuk technical test Fullstack Website Developer di PT Arena Wisata Mandiri.

## Halaman yang dibuat

| Halaman | File | URL |
|---|---|---|
| Beranda | `front-page.php` | `/` |
| Daftar Program Pelatihan | `archive-pelatihan.php` | `/pelatihan/` |
| Detail Pelatihan | `single-pelatihan.php` | `/pelatihan/<slug>/` |
| Pendaftaran Pelatihan (form 3 langkah) | `page-pendaftaran.php` | `/pendaftaran/` |
| Kontak (form) | `page-kontak.php` | `/kontak/` |
| Halaman umum (Tentang Kami, Artikel, Aktivitas) | `page.php` | `/tentang-kami/`, dst. |

## Fitur

- Custom Post Type **Pelatihan** + taxonomy **Jenis Pelatihan** (Sertifikasi / Non Sertifikasi), detail diisi lewat meta box di dashboard.
- Pencarian, filter (jenis, mode, lokasi), pengurutan, dan pagination terpisah per jenis.
- Form pendaftaran bertahap (3 langkah) dan form kontak, dikirim lewat **AJAX**. Data tersimpan di menu **Pendaftaran** pada dashboard.
- **Validasi form** di browser (JavaScript) dan di server (PHP), dengan nonce dan honeypot anti-spam.
- **Notifikasi** (toast) sukses atau gagal.
- **Efek:** animasi muncul saat scroll, transisi antar halaman, hover kartu, efek kilau tombol, header berbayang saat scroll, tombol kembali ke atas, getar pada input yang salah, spinner saat mengirim.
- Responsif: desktop, tablet, HP (menu hamburger). Mendukung `prefers-reduced-motion`.

## Cara install

### Opsi A: Docker (disarankan, tanpa install PHP/MySQL manual)

Kebutuhan: Docker dan Docker Compose, Git.

```bash
git clone <URL-REPO-INI>
cd <nama-folder-repo>
docker compose up -d
```

1. Buka http://localhost:8080 lalu selesaikan instalasi WordPress (nama situs, username, password).
2. Login ke http://localhost:8080/wp-admin.
3. **Appearance → Themes** → aktifkan **Fresh Consultant**.
4. **Settings → Permalinks** → pilih **Post name** → **Save Changes**.
5. Buka kembali halaman dashboard sekali. Data contoh (23 pelatihan dan halaman Pendaftaran, Kontak, dll) dibuat otomatis.
6. Buka http://localhost:8080/pelatihan/.

Berhenti: `docker compose down` (tambahkan `-v` untuk menghapus database).

### Opsi B: WordPress yang sudah ada

1. Salin folder `fresh-consultant/` ke `wp-content/themes/`.
2. Aktifkan tema di **Appearance → Themes**, lalu ikuti langkah 4 sampai 6 di atas.

Kebutuhan: WordPress 6.0+, PHP 7.4+.

## Struktur folder

```
fresh-consultant/
├── style.css               header tema
├── functions.php           setup tema, enqueue aset, menu
├── header.php / footer.php
├── front-page.php, archive-pelatihan.php, single-pelatihan.php
├── page-pendaftaran.php, page-kontak.php, page.php, index.php
├── template-parts/card-pelatihan.php
├── inc/
│   ├── post-types.php      CPT, taxonomy, meta box, query & pagination
│   ├── ajax.php            handler form (validasi server, simpan, email)
│   └── seed.php            data contoh
└── assets/ (css, js, image)
```

## Catatan

- Email notifikasi memakai `wp_mail()`. Di Docker lokal biasanya tidak terkirim. Data tetap tersimpan di dashboard (menu **Pendaftaran**).
- Logo masih berupa teks karena file logo tidak tersedia.

---

## Penjelasan Penggunaan AI

> Sesuai aturan tes, bagian ini menjelaskan bagian mana yang dibantu AI dan mana yang saya kerjakan atau perbaiki sendiri.

### AI yang digunakan
- **Antigravity (asisten AI berbasis agen)**, dipakai di editor.

### Bagian yang dibantu AI
| Bagian | Peran AI |
|---|---|
| Panduan setup | Menjelaskan cara install Docker di Ubuntu dan menjalankan WordPress |
| Kerangka tema | Menulis struktur file awal, `docker-compose.yml`, dan `functions.php` |
| Template halaman | Menulis draf awal `archive-pelatihan.php`, `single-pelatihan.php`, `page-pendaftaran.php`, `page-kontak.php` |
| Backend | Menulis draf CPT, taxonomy, meta box, query filter, dan handler AJAX (`inc/`) |
| Frontend | Menulis draf CSS responsif dan JavaScript (validasi, multi-step, toast, animasi) |
| Dokumentasi | Menulis draf README ini |

### Bagian yang saya kerjakan sendiri
Bagian ini hanya boleh diisi dengan hal yang benar-benar saya lakukan.

- **Desain dan aset:** saya yang menerima desain dari tim, menyiapkan dan menaruh aset gambar (`banner-image`, `engineer-image`, `pendaftaran-image`) di `assets/image/`.
- **Setup lingkungan:** saya yang menginstal Docker di Ubuntu, menjalankan WordPress, dan mengaktifkan tema.
- **Pengujian manual:** saya menguji tampilan di browser dan membandingkannya dengan desain.
- _(Isi di sini: bug yang saya temukan dan perbaiki, bagian kode yang saya ubah atau tulis ulang, dan keputusan desain yang saya ambil. Tulis apa adanya.)_

### Cara saya memverifikasi hasil AI
- Menjalankan tema di WordPress lokal dan mengecek semua halaman.
- Mencoba form dengan input valid dan tidak valid, lalu memastikan notifikasi dan penyimpanan data berjalan.
- Mengecek tampilan di lebar layar desktop, tablet, dan HP.
- _(Tambahkan hal lain yang benar-benar Anda lakukan.)_

### Riwayat kerja
Riwayat commit di repository ini menunjukkan urutan pengerjaan.
