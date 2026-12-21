# Rencana Implementasi — SAHABIZ HRD & Payroll

## Sasaran dan pendekatan
Membangun aplikasi web SAHABIZ mengikuti blueprint terlampir dengan stack yang diminta: CodeIgniter 4 (PHP), MySQL, HTML, dan CSS. Aplikasi menggunakan pola MVC CodeIgniter, migrations/seeds untuk skema dan data demo, validasi server-side, serta lapisan layanan terpisah untuk alur absensi dan payroll. Database MySQL terkelola digunakan untuk data persisten; `.env`/environment menampung konfigurasi, bukan kredensial di source code.

### Cakupan tahap pertama yang diusulkan
- Kerangka dashboard HRD/payroll dan navigasi lengkap seluruh 27 menu dari blueprint.
- Fondasi aplikasi dan tabel relasional untuk organisasi, karyawan, master payroll, transaksi absensi, permohonan layanan, periode/payroll, slip gaji, dan log aktivitas.
- Fungsi CRUD yang dapat didemonstrasikan untuk master karyawan dan master utama (level grup, PTKP, posisi, shift, hari libur, jenis pendapatan/potongan, jenis absensi, periode payroll).
- Alur absensi demo: pencatatan check-in/check-out, ringkasan, pemeriksaan keterlambatan, dan generate ringkasan absensi per periode; data yang dihasilkan dapat ditinjau sebelum dipakai.
- Alur payroll demo: komponen pendapatan/potongan dan rekap absensi menghasilkan simulasi payroll serta take-home pay; status persetujuan/penguncian ditampilkan sebagai workflow, dengan perhitungan PPh 21 belum dianggap sebagai hasil pajak resmi.
- Halaman slip gaji dan cetak/print-friendly untuk data simulasi; data contoh diberi label demo dan bukan data karyawan nyata.
- Halaman untuk pelamar, cuti, lembur, pinjaman, pengobatan, WhatsApp, absensi wajah, generate slip, proses PPh 21, serta cetak individu/massal/per bank tersedia dalam kerangka menu; setiap integrasi eksternal atau kalkulasi regulasi diberi status belum dikonfigurasi bila belum memiliki provider, kredensial, atau parameter resmi.
- Akses aplikasi memakai Manus OAuth (default autentikasi WebDev) dan pemetaan role/izin aplikasi sesuai kebutuhan HRD; bukan membuat sistem password sendiri.

### Batasan dan keamanan tahap pertama
Ini merupakan MVP/prototipe, bukan sistem payroll siap produksi. Tidak mengklaim liveness detection atau face recognition sungguhan tanpa komponen biometrik khusus; tidak menyimpan template wajah nyata dalam data demo. Modul WhatsApp, email, GPS/geofencing, ekspor bank, BPJS, dan pembayaran tidak akan mengirimkan pesan atau transfer sungguhan tanpa provider, konfigurasi, serta otorisasi terkait. Tarif dan formula PPh 21 harus disesuaikan berdasarkan peraturan dan tahun pajak yang berlaku; hasil demo tidak menjadi nasihat atau pelaporan pajak. Data gaji, rekening, pajak, kesehatan, dan biometrik adalah sensitif: data demo sintetis, pembatasan role, validasi input, CSRF, audit event, serta konfigurasi produksi dan tinjauan keamanan diperlukan sebelum penggunaan nyata. Database proyek dibagi antara development dan deployment, sehingga migration dan seed harus non-destruktif dan tidak menghapus data.

## Desain
Tiga arah visual yang dipertimbangkan: **dashboard enterprise bersih (0.08)**, **editorial korporat hangat (0.05)**, dan **terminal operasional gelap (0.03)**. Dipilih dashboard enterprise bersih, terinspirasi oleh rujukan HR dashboard dalam lampiran.

- **Gerakan desain:** SaaS enterprise kontemporer dengan struktur informasi seperti dashboard HR modern.
- **Prinsip inti:** keterbacaan data lebih utama dari dekorasi; status proses tampak jelas; modul kompleks dibagi menjadi langkah yang mudah dipindai; tindakan penting selalu menunjukkan konteks dan statusnya.
- **Filosofi warna:** biru navy dan teal sebagai dasar kepercayaan dan kontrol operasional, latar putih hangat untuk mengurangi kelelahan membaca, serta aksen amber/coral hanya untuk perhatian, keterlambatan, atau tindakan tertunda.
- **Paradigma layout:** sidebar navigasi tetap untuk kelompok HRD, absensi, layanan, payroll dan laporan; header konteks halaman; konten berlapis berupa ringkasan metrik, filter, lalu tabel/daftar kerja; bukan satu grid kartu generik.
- **Elemen khas:** aksen garis teal pada modul aktif; badge status approval yang konsisten; timeline ringkas untuk alur absensi → payroll → slip.
- **Interaksi:** pencarian dan filter dekat dengan daftar data; form berkelompok per topik; konfirmasi terlihat untuk tindakan mengunci atau menyetujui; aksi destruktif tidak menjadi tombol utama.
- **Animasi:** transisi singkat 120–180 ms untuk sidebar, drawer, dan perubahan status; tanpa animasi dekoratif berulang; hormati `prefers-reduced-motion`.
- **Tipografi:** Inter untuk antarmuka dan angka, dengan hierarki: judul halaman tegas, judul bagian sedang, label/metadata ringkas; gunakan angka tabular untuk nilai rupiah dan metrik.
- **Esensi merek:** ruang kerja HR Indonesia untuk menyatukan administrasi karyawan, kehadiran, dan payroll; karakter tepercaya, tertib, manusiawi.
- **Suara merek:** jelas dan operasional. Contoh: “Periksa ringkasan kehadiran sebelum diproses.” “Simulasi tersimpan; payroll belum disahkan.”
- **Wordmark/logo:** wordmark SAHABIZ dengan monogram geometris “S” yang terinspirasi dari lembar waktu/ledger, dibuat sebagai SVG lokal.
- **Warna merek utama:** teal tua.

## Struktur proyek
- `app/Config/Routes.php` — rute dashboard dan modul.
- `app/Controllers/` — controller per domain: dashboard, karyawan/master, absensi, layanan, payroll, slip, laporan, autentikasi/identitas.
- `app/Models/` — model CodeIgniter per entitas/tabel dengan aturan allowlist field.
- `app/Services/` — layanan domain untuk generate absensi dan simulasi payroll, terpisah dari controller.
- `app/Views/` — layout utama, komponen bersama, formulir, tabel, dashboard, halaman print.
- `app/Database/Migrations/`, `app/Database/Seeds/` — skema bertahap dan data sintetis yang tidak menimpa data.
- `public/assets/css/`, `public/assets/js/`, `public/assets/images/` — stylesheet, interaksi ringan, dan identitas lokal.
- `tests/` — pengujian untuk aturan agregasi absensi dan payroll jika toolchain proyek mendukung.
- `writable/` — cache/log/upload lokal sesuai konfigurasi CodeIgniter; dokumen privat tidak disajikan langsung dari folder publik.

## Alur build dan delivery
1. Setelah rencana ini disetujui, buat `TODO.md` yang memecah hasil produk menjadi kelompok outcome, termasuk syarat dan batasan sumber.
2. Verifikasi dukungan PHP/Composer di workspace dan kemampuan dev server CodeIgniter; gunakan port Preview yang sudah ditetapkan, jangan mengganti stack yang diminta tanpa pembahasan.
3. Daftarkan diagnostics HTML/CSS/JavaScript yang didukung platform; lakukan pemeriksaan PHP melalui alat check/build yang tersedia.
4. Bangun CodeIgniter 4, migrations/seeds non-destruktif, layout responsif, dan modul MVP yang disepakati; buat manifest `/manus-routes.json` sebelum proses server pertama kali dimulai.
5. Konfigurasikan perintah dev server sebagai proses WebDev terkelola, lalu verifikasi respons HTTP dan rute/diagnostics tanpa mengubah data pengguna yang ada.
6. Untuk GitHub, ajukan proses koneksi repository WebDev ke GitHub dan tunggu konfirmasi pemilik melalui kartu platform; repository baru privat adalah default. Setelah target siap, simpan perubahan pada branch utama dan selesaikan transfer/checkpoint sesuai hasil server. Tidak mengirim rahasia atau data HR nyata ke GitHub.
7. Tidak menerbitkan website ke publik pada tahap ini; permintaan saat ini adalah membangun aplikasi dan mengunggah source ke GitHub.
