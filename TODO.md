# TODO Aplikasi Kalender BPS DKI Jakarta

## Fitur Utama ✅
1. ✅ Ganti nama aplikasi menjadi **Kalender BPS DKI Jakarta**
2. ✅ Implementasi **Login Page** dengan email & password
3. ✅ Migrasi tabel `users` dengan 4 akun dummy (admin & user)
4. ✅ Proteksi halaman (wajib login untuk akses kalender & daftar)
5. ✅ Logika Kepemilikan (Ownership):
   - ✅ User hanya bisa menghapus kegiatan yang dibuat sendiri
   - ✅ Admin bisa menghapus semua kegiatan
   - ✅ Modal detail menampilkan informasi pembuat kegiatan ("Dibuat Oleh")
6. ✅ Validasi kondisional berdasarkan jenis kegiatan (App & DB level):
   - ✅ **Rapat Online**: Wajib Tim & Host Zoom (`NOT NULL`)
   - ✅ **Rapat Offline**: Wajib Tim & Ruangan (`NOT NULL`)
   - ✅ **Rapat Hybrid**: Wajib Tim, Ruangan, & Host Zoom (`NOT NULL`)
   - ✅ **Perjalanan Dinas**: Wajib Tim (`NOT NULL`)
7. ✅ Fitur Ketersediaan (Resource Occupancy):
   - ✅ Halaman Daftar Ketersediaan (Ruangan & Zoom)
   - ✅ Timeline penggunaan per hari
   - ✅ Detail pembooking (Nama & Tim) terlihat transparan
8. ✅ Fitur Integrasi Kalender:
   - ✅ Tombol "Tambah ke Kalender" di detail kegiatan
   - ✅ Support Google Calendar & Outlook / Office 365
   - ✅ Export universal file `.ics`
9. ✅ Fitur Filter Canggih:
   - ✅ Fitur Pencarian (Search) di dropdown Tim & Ruangan pada Kalender
   - ✅ Fitur "Pilih Semua" dan "Hapus Semua" untuk semua filter
   - ✅ Fitur Filter (Jenis, Tim, Ruangan, Host) di halaman Daftar Rapat
10. ✅ Integrasi Zoom Otomatis:
   - ✅ Request create meeting ke API Zoom saat simpan
   - ✅ Request delete meeting ke API Zoom saat hapus
   - ✅ Menampilkan Meeting ID, Password, dan Join URL di detail
11. ✅ Migrasi & Seeding:
   - ✅ Update migration untuk `NOT NULL` constraints
   - ✅ Refresh database & fresh seeding
8. ✅ Infrastruktur & Hosting:
   - ✅ Pindah `index.php` ke root folder untuk hosting mudah
   - ✅ Konfigurasi Friendly URL (hapus `index.php` dari URL)
   - ✅ Update `baseURL` di `.env`
9. ✅ Perbaikan sidebar:
   - ✅ Hapus menu "Jadwalkan"
   - ✅ Ganti "Daftar" menjadi dropdown (Rapat & Perjalanan)
7. ✅ Kolom "Pembuat" ditambahkan ke tabel Daftar Rapat & Daftar Perjalanan

## Validasi & Keamanan ✅
- ✅ Validasi waktu: `mulai < selesai`
- ✅ Cek bentrokan ruangan secara real-time
- ✅ Cek bentrokan host Zoom secara real-time
- ✅ CSRF protection diaktifkan untuk semua form

---
*Status: Semua permintaan user telah diimplementasikan dan diverifikasi.*
