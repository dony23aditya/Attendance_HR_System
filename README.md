# SAHABIZ HRD & Payroll MVP

Aplikasi web HRD/payroll berbasis CodeIgniter 4, PHP 8.3, dan MySQL. Workspace ini mengimplementasikan navigasi blueprint 27 menu, CRUD demo untuk karyawan/master utama, absensi check-in/out demo, generate ringkasan absensi, simulasi payroll, serta slip print-friendly. Akses aplikasi memakai sesi project Manus yang ditandatangani dan role internal.

> **Peringatan:** ini prototipe MVP dengan data sintetis. Tidak menjalankan face recognition/liveness, validasi GPS/geofence, WhatsApp/email, PPh 21 resmi, BPJS, ekspor transfer bank, atau pembayaran. Jangan gunakan untuk data pribadi nyata atau keputusan payroll.

## Setup
1. Salin `env` menjadi `.env` dan isi environment `DATABASE_URL` dari penyedia MySQL. Jangan commit `.env`.
2. Pasang dependensi: `composer install`.
3. Jalankan skema: `php spark migrate --all`.
4. Isi data sintetis: `php spark db:seed DatabaseSeeder` (seed hanya mengisi tabel demo yang masih kosong).
5. Jalankan server lokal: `php spark serve --host 0.0.0.0 --port 3000`.

Development dan deployment menggunakan database MySQL terkelola yang sama pada project ini. Migration menambah tabel/kolom secara aditif; rollback aplikasi sengaja tidak menghapus tabel/data bersama, dan seed tidak menimpa tabel berisi data. Tinjau koneksi dan backup sebelum penggunaan selain demo.

Pada awal penggunaan, akun Manus pertama yang berhasil diverifikasi saat tabel `app_users` masih kosong diberi role `super_admin` melalui slot database unik; akun berikutnya memperoleh role `employee`. Untuk melindungi data, role employee belum mendapat akses dashboard atau self-service dalam MVP ini; role HR/payroll tambahan perlu diberikan lewat pengelolaan akses terkontrol sebelum akun dipakai. Jaga visibilitas project tetap privat. Cookie sesi aplikasi disetel untuk konteks HTTPS Preview.

## Modul yang dapat didemonstrasikan
Karyawan; Level Grup; PTKP; Jenis Pendapatan; Jenis Potongan; Posisi/Level Jabatan; Hari Libur; Shift; Jenis Absensi; Periode Penggajian; Absensi demo; Generate Absensi; pemantauan absensi; simulasi payroll; slip gaji demo dan print preview.

Menu Pelamar, Lembur, Cuti, Pinjaman, Pengobatan, Absensi Wajah, WhatsApp, PPh 21, cetak massal, dan cetak per bank hadir sebagai kerangka/status belum dikonfigurasi pada tahap pertama. Pengelolaan admin untuk role HR/payroll, self-service karyawan, proses produksi, dan integrasi provider harus ditinjau serta diselesaikan sebelum data nyata digunakan.
