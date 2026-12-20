# Sistem Informasi Perpustakaan (CodeIgniter 4.7 + MySQL)

## Kebutuhan
- PHP 8.2 atau lebih baru (XAMPP versi 8.2+), ekstensi `intl`, `mbstring`, `mysqli` aktif.
  Di XAMPP, aktifkan `extension=intl` pada `php.ini` bila belum aktif.
- MySQL atau MariaDB.

## Cara menjalankan (Windows + XAMPP)
1. Ekstrak ZIP ke folder baru.
2. Nyalakan MySQL di XAMPP Control Panel.
3. Klik dua kali `JALANKAN.bat`. Database dibuat otomatis; bila MySQL memakai password, Anda akan ditanya.
4. Buka http://localhost:8080

Cara manual: `php pasang.php`, lalu `php spark serve`.

## Akun contoh
| Role    | Email           | Password   |
|---------|-----------------|------------|
| Admin   | admin@perpus.id | admin123   |
| Anggota | budi@email.com  | anggota123 |

## Letak kode
| Bagian              | Lokasi                        |
|---------------------|-------------------------------|
| Rute                | app/Config/Routes.php         |
| Controller          | app/Controllers/              |
| Model               | app/Models/                   |
| Tampilan            | app/Views/                    |
| Hak akses           | app/Filters/RoleFilter.php    |
| CSS                 | public/css/style.css          |

## Catatan
- Stok berkurang saat dipinjam dan bertambah saat dikembalikan (memakai transaksi database).
- Buku/anggota yang punya riwayat peminjaman, dan kategori yang masih dipakai, tidak bisa dihapus.
- Bila ada error saat pengembangan, ubah `CI_ENVIRONMENT` di `.env` menjadi `development`.
- Data dan password contoh hanya untuk latihan.
