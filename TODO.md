# TODO — SAHABIZ HRD & Payroll MVP

## 1. Fondasi aplikasi CodeIgniter 4, MySQL, dan akses
- [x] Aplikasi adalah web SAHABIZ yang dibangun dengan CodeIgniter 4/PHP, HTML, CSS, dan MySQL, mengikuti blueprint terlampir.
- [x] Gunakan struktur MVC CodeIgniter; gunakan migrations dan seeds untuk skema serta data demo sintetis.
- [x] Migrations/seeds harus deterministik dan non-destruktif; pengembangan dan deployment berbagi database, sehingga jangan menghapus atau menimpa perubahan data yang ada.
- [x] Ambil konfigurasi database dari environment; jangan commit kredensial atau rahasia ke source.
- [x] Implementasikan akses berbasis Manus OAuth (bukan sistem password lokal) dan kerangka pemetaan role/izin HRD sesuai rencana. Akses kini memvalidasi JWT project; role employee belum memiliki self-service dan ditolak dari modul sensitif.
- [ ] Sediakan validasi server-side, perlindungan CSRF, serta pencatatan event aktivitas yang relevan pada alur karyawan, absensi, dan payroll.

## 2. Navigasi dan kerangka dashboard 27 menu
- [x] Tampilkan dashboard HRD/payroll dengan navigasi yang mencakup semua menu: Karyawan; Level Grup; Status Kawin (PTKP); Pelamar; Jenis Pendapatan (Income); Jenis Potongan (Deduct); Posisi/Level Jabatan; Hari Libur; Shift; Lembur; Cuti; Pinjaman; Pengobatan; Periode Penggajian; Jenis Absensi; Absensi Wajah; Integrasi WhatsApp; Generate Absensi; Karyawan Terlambat; Karyawan Lembur; Hitung Gaji; Slip Gaji; Generate Slip Gaji; Proses PPh 21; Cetak Slip Gaji; Cetak Slip Gaji Massal; Cetak Slip Gaji per Bank.
- [x] Gunakan navigasi berkelompok, header konteks halaman, status approval yang konsisten, dan tampilan responsif sesuai desain enterprise bersih yang disetujui.
- [x] Untuk menu yang belum masuk fungsi demo MVP, tampilkan kerangka halaman/status integrasi belum dikonfigurasi secara transparan, bukan mengklaim proses eksternal sungguhan.

## 3. Data karyawan dan master payroll
- [x] Sediakan CRUD yang dapat didemonstrasikan untuk Karyawan dan master utama: Level Grup, Status Kawin/PTKP, Posisi/Level Jabatan, Shift, Hari Libur, Jenis Pendapatan, Jenis Potongan, Jenis Absensi, dan Periode Penggajian.
- [ ] Data karyawan menyertakan field operasional utama dari blueprint, antara lain identitas/NIK/nama, kontak, status dan tanggal kerja, grup, departemen/cabang/jabatan, shift, komponen gaji, PTKP, metode pembayaran, serta informasi absensi yang relevan.
- [x] Master utama mendukung pencarian/daftar dan form tambah/ubah yang relevan untuk alur inti; relasi data harus konsisten.
- [x] Data seed adalah sintetis dan diberi label demo; tidak menggunakan atau meminta data pegawai nyata.

## 4. Absensi dan generate ringkasan
- [x] Sediakan pencatatan absensi demo check-in/check-out dan daftar transaksi absensi dengan waktu serta status yang dapat ditinjau.
- [x] Sediakan ringkasan kehadiran dan tampilan pemantauan karyawan terlambat serta karyawan lembur.
- [ ] Generate Absensi mengolah transaksi demo untuk periode terpilih menjadi rekap per karyawan, termasuk jumlah hadir/tidak hadir, keterlambatan/menit terlambat, jam kerja, dan lembur bila tersedia.
- [ ] Hasil generate dapat ditinjau sebelum dipakai; UI menandai data yang belum lengkap atau terduplikasi bila terdeteksi.
- [ ] Face recognition, liveness, GPS/geofencing, lokasi kantor, dan validasi perangkat tidak boleh diklaim bekerja secara nyata tanpa integrasi biometrik/lokasi khusus; jangan simpan template wajah atau data wajah nyata pada demo.

## 5. Simulasi payroll, persetujuan, dan penguncian
- [ ] Simulasi payroll memakai master karyawan, komponen pendapatan/potongan, dan rekap absensi untuk menghitung total pendapatan, total potongan, serta take-home pay pada data demo.
- [ ] Tampilkan rincian komponen dan status hitung/approval; simulasi ditinjau sebelum persetujuan dan hasil yang disahkan dapat ditandai terkunci.
- [x] Payroll demo tidak melakukan pembayaran nyata dan tidak mengklaim perhitungan BPJS atau PPh 21 resmi.
- [ ] PPh 21 disajikan sebagai kerangka belum aktif untuk tarif/parameter tahun pajak dan aturan TER/masa pajak terakhir yang membutuhkan verifikasi resmi; hasil demo bukan nasihat, bukti potong, atau pelaporan pajak.

## 6. Slip gaji dan halaman layanan/integrasi
- [x] Sediakan daftar/preview slip gaji berbasis payroll demo dan versi halaman print-friendly untuk pencetakan individual.
- [x] Sediakan kerangka untuk generate slip, cetak massal, serta cetak per bank sesuai menu blueprint; jangan mengekspor atau membayar data bank sungguhan.
- [x] Sediakan kerangka halaman Pelamar, Cuti, Lembur, Pinjaman, dan Pengobatan sesuai struktur menu yang direncanakan.
- [x] Sediakan kerangka konfigurasi/aktivitas WhatsApp dan pengiriman pesan; jangan mengirim pesan atau slip melalui provider tanpa konfigurasi serta kredensial.
- [x] Email, pembayaran, ekspor bank, dan integrasi pihak ketiga tetap berstatus belum dikonfigurasi apabila tidak ada provider, parameter, dan otorisasi yang diperlukan.

## 7. Keamanan dan batasan data sensitif
- [ ] Perlakukan data gaji, rekening, pajak, kesehatan, dan biometrik sebagai sensitif; terapkan pembatasan izin sesuai role dan jangan masukkan data nyata ke seed, log, atau repository.
- [ ] Jangan sajikan dokumen privat/upload secara langsung dari folder publik; rahasia provider harus berasal dari environment/secret configuration.
- [x] Nyatakan aplikasi ini MVP/prototipe, belum payroll siap produksi; integrasi eksternal dan kewajiban konfigurasi keamanan perlu diselesaikan sebelum penggunaan nyata.

## 8. Route, runtime, dan delivery GitHub
- [x] Sebelum dev server pertama berjalan, sediakan `public/manus-routes.json` yang memuat semua rute halaman aplikasi yang benar-benar ada; verifikasi file dikembalikan sebagai JSON valid.
- [x] Gunakan port runtime 3000 yang sudah disediakan dan deklarasikan dev server CodeIgniter sebagai proses WebDev terkelola setelah konten aplikasi bermakna.
- [x] Periksa diagnostics HTML/CSS/JavaScript yang tersedia dan jalankan pemeriksaan sintaks/build PHP yang dapat digunakan pada runtime proyek.
- [ ] Hubungkan source ke repository GitHub baru privat melalui alur konfirmasi repository milik pemilik; jangan membuat atau mengirim repository sebelum kartu konfirmasi platform selesai.
- [ ] Push source aplikasi dan dokumentasi yang relevan ke branch utama GitHub setelah sinkronisasi branch terbaru; jangan push rahasia, file environment, atau data HR nyata.
- [x] Permintaan adalah membangun dan mengunggah kode ke GitHub; jangan menerbitkan website ke publik tanpa permintaan terpisah.
