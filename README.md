Kedai Kopi Senja
Sistem Informasi Manajemen Kedai Kopi Senja merupakan aplikasi berbasis web yang dirancang untuk membantu proses operasional kedai kopi, mulai dari pengelolaan menu, bahan baku, stok masuk, hingga pencatatan pesanan dan transaksi. Sistem ini memiliki dua peran utama pada aplikasi web, yaitu Manajer dan Kasir. Manajer bertugas mengelola data dan memantau persediaan melalui dashboard administrasi, sedangkan Kasir bertugas melayani pesanan pelanggan, mengelola keranjang, memproses pembayaran, dan melihat struk transaksi. Pengembangan aplikasi pelanggan berbasis Android dan integrasi API masih dalam tahap pengembangan.

1. Ringkasan
Nama Sistem: Kedai Kopi Senja
Deskripsi:
Kedai Kopi Senja merupakan sistem informasi yang dibuat untuk membantu digitalisasi kegiatan operasional kedai kopi. Sistem ini bertujuan mengurangi pencatatan manual, mempermudah pengelolaan bahan baku, dan membantu kasir melakukan transaksi dengan lebih terstruktur.
Sistem dirancang untuk tiga kelompok pengguna:
•   Manajer: Mengelola data master, menu, bahan baku, dan memantau operasional.
•   Kasir: Melayani pesanan, mengelola keranjang, melakukan checkout, serta melihat struk.
•   Pelanggan: Direncanakan menggunakan aplikasi Android untuk melakukan pemesanan secara mandiri. Fitur ini belum selesai dikembangkan.

2. Teknologi
Teknologi yang digunakan atau direncanakan dalam pengembangan sistem:
Bagian  Teknologi Keterangan
Bahasa pemrograman server PHP Menangani logika aplikasi dan proses backend
Framework backend Laravel 12  Mengatur routing, controller, model, autentikasi, dan database
Framework administrasi  Filament 4  Membuat dashboard dan pengelolaan data untuk Manajer
Tampilan web Blade Membuat halaman web untuk Kasir
Styling CSS dan Tailwind CSS Mengatur tampilan dan tata letak antarmuka
Database MySQL/MariaDB Menyimpan data pengguna, menu, bahan, pesanan, dan transaksi
Aplikasi Android Belum selesai Aplikasi pelanggan masih dalam tahap pengembangan
API Belum terintegrasi Komunikasi antara server dan aplikasi Android belum selesai

3. Cara Menjalankan Server
A. Persyaratan perangkat
Panduan ini ditujukan untuk lingkungan pengembangan:
•   Sistem operasi: Windows 10/11.
•   PHP 8.2 atau versi yang sesuai dengan composer.json.
•   Composer.
•   MySQL/MariaDB melalui XAMPP.
•   Git.
•   Node.js dan npm untuk menjalankan proses build Vite, apabila aset frontend perlu dibangun ulang.
B. Mengambil repositori
Clone repositori proyek:
git clone <URL_REPOSITORY>
Masuk ke folder proyek:
cd <NAMA_FOLDER_PROYEK>
C. Instalasi dependency Laravel
Jalankan:
composer install
Jika proyek menggunakan Vite, jalankan:
npm install
D. Menyiapkan file konfigurasi
Salin file konfigurasi:
copy .env.example .env
Buka file .env, kemudian sesuaikan konfigurasi database.
Contoh:
APP_NAME="Kedai Kopi Senja"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai_kopi_senja
DB_USERNAME=root
DB_PASSWORD=
Sesuaikan nama database, username, dan password dengan konfigurasi MySQL/MariaDB pada perangkat.

E. Membuat database
1.  Jalankan Apache dan MySQL melalui XAMPP.
2.  Buka phpMyAdmin.
3.  Buat database dengan nama ukk.
4.  Pastikan nama database sesuai dengan konfigurasi .env.
5.  File sql tersedia di Folder perancangan

F. Generate application key
Jalankan:
php artisan key:generate

G. Menjalankan migrasi
Jalankan:
php artisan migrate
Perintah tersebut akan membuat tabel berdasarkan file migration yang tersedia di proyek.
Catatan: Seeder data demo dan proses impor data awal CSV belum selesai. Oleh karena itu, data awal belum dapat dipastikan terisi otomatis melalui satu perintah instalasi.
Jangan menjalankan migrate:fresh pada database yang berisi data penting karena perintah tersebut akan menghapus seluruh tabel dan membuatnya kembali.

H. Build aset frontend
Jika dependency frontend sudah terpasang:
npm run build
Untuk mode pengembangan:
npm run dev

I. Menjalankan server
Jalankan:
php artisan serve
Buka browser:
http://127.0.0.1:8000
Halaman login yang tersedia:
•   Login Manajer: http://127.0.0.1:8000/admin/login
•   Login Kasir: http://127.0.0.1:8000/kasir/login

J. Konfigurasi API dan API Key
Harga bahan dari supplier dikonfigurasi melalui `.env`, bukan ditulis di dalam kode aplikasi:
SUPPLIER_API_URL=https://ukksmkn1katapang.next-it.co.id/kafe/harga-bahan
SUPPLIER_API_KEY=isi_api_key_supplier

Nilai tersebut dibaca dari `config/services.php`. Endpoint menerima API key melalui header `X-API-KEY`. Jangan membagikan atau memasukkan API key produksi ke repositori.

Setelah menjalankan migrasi (`php artisan migrate`), masuk ke panel Manajer di `/admin` dan buka **Harga Supplier** atau `/admin/supplier-prices`. Tombol **Sinkronkan Harga** mengambil harga supplier berdasarkan kode bahan. Halaman menampilkan harga tersimpan terakhir dan tanggalnya; bila supplier tidak dapat dihubungi, API key salah, atau respons tidak valid, sinkronisasi menampilkan notifikasi gagal dan tidak mengubah harga maupun tanggal yang tersimpan.

Untuk menguji fallback saat demonstrasi:
1. Pastikan bahan sudah memiliki harga tersimpan dan periksa halaman **Harga Supplier**.
2. Ubah `SUPPLIER_API_URL` menjadi alamat yang salah atau `SUPPLIER_API_KEY` menjadi nilai yang salah di `.env`.
3. Jika aplikasi menggunakan cache konfigurasi, jalankan `php artisan config:clear`.
4. Klik **Sinkronkan Harga**. Pastikan notifikasi menyatakan sinkronisasi gagal, sementara harga terakhir dan tanggalnya tetap sama.
5. Pulihkan konfigurasi yang benar setelah pengujian.

Tanggal dari supplier digunakan jika tersedia; jika tidak, waktu sinkronisasi disimpan sebagai tanggal pembaruan harga.

4. Cara Memasang APK
Belum tersedia.

5. Akun Uji
Berikut akun contoh yang disiapkan untuk pengujian sistem.
Peran   Email   Password
Manajer : manajer@gmail.com
password123
Kasir   : kasir@gmail.com
password123
Pelanggan Android Belum tersedia    Belum tersedia
Catatan penting:
Login masih hanya dapat satu user aktif, keluarlah dari halaman aktif untuk masuk ke halaman role lainnya.

6. Letak Berkas
Berikut lokasi berkas penting dalam proyek Laravel:
Berkas  Lokasi
Migration   database/migrations/
Seeder  database/seeders/
Model   app/Models/
Controller  app/Http/Controllers/
Filament Resource   app/Filament/Resources/
Konfigurasi route   routes/web.php
Halaman Blade   resources/views/
CSS resources/css/
JavaScript  resources/js/
Konfigurasi database    .env
Konfigurasi dependency PHP  composer.json
Konfigurasi frontend    package.json
Data CSV awal   
Menjalankan seeder Belum ditetapkan
Seeder data demo belum selesai dikembangkan.

7. Keputusan Anda

8. Lembar Self-Check
Tabel berikut menggunakan 14 butir penerimaan dari UKK RPL 2026/2027, Soal 3 Varian C (Kafe), SMKN 1 Katapang × PT Niaga Expert Teknologi, halaman 9.
Keterangan:
•   Ya: Fitur sudah memiliki implementasi yang dapat ditunjukkan berdasarkan kode yang telah dikerjakan.
•   Tidak: Fitur belum selesai, belum tersedia, atau belum dapat dibuktikan melalui pengujian.
No. Butir penerimaan    Klaim (Ya/Tidak)    Langkah uji singkat

1   Kelola bahan (satuan dasar, nama tidak ganda), menu (bisa dinonaktifkan), dan resep (multi bahan, takaran). 
Ya  Tambahkan bahan dan menu, periksa validasi nama ganda, nonaktifkan menu, lalu buat resep dengan beberapa bahan dan takaran.

2   Pencatatan stok masuk; batas minimum per bahan diatur Manajer dan daftar bahan menipis langsung mengikutinya.   
ya  Login sebagai Manajer, catat stok masuk, atur batas minimum, kemudian periksa apakah daftar bahan menipis berubah sesuai stok.

3   Pesanan dengan beberapa item; stok bahan berkurang sesuai resep × jumlah porsi; menu tanpa resep atau nonaktif tidak dapat dipesan. 
Ya  Buat pesanan dengan beberapa menu, periksa pengurangan stok berdasarkan resep dan jumlah pesanan, lalu coba pesan menu tanpa resep atau yang nonaktif.

4   Pesanan ditolak bila bahan tidak cukup dan kebutuhan gabungan antaritem dihitung dengan benar. (Butir inti)
Ya  Buat pesanan yang membutuhkan bahan sama dari beberapa menu. Periksa total kebutuhan bahan dan coba pesan ketika stok tidak mencukupi.

5   Menu otomatis berstatus Habis bila bahan tidak cukup untuk satu porsi.  Tidak   Kurangi stok bahan hingga tidak mencukupi satu porsi, kemudian periksa apakah status menu otomatis berubah menjadi Habis.
6   Status pesanan berjenjang, loncat ditolak; pembatalan hanya saat Baru, hanya oleh Kasir, dan stok kembali.  
ya  Uji perubahan status Baru → Diproses → Selesai, coba melewati tahapan, lalu uji pembatalan oleh Kasir dan periksa pengembalian stok.

7   Struk: subtotal, service 5%, pajak 10% dengan urutan benar, total; struk lama tidak berubah bila harga jual menu diubah. (Butir inti)   
Ya  Buat transaksi dengan subtotal Rp100.000. Periksa service Rp5.000, pajak Rp10.500, total Rp115.500, lalu ubah harga menu dan periksa struk transaksi lama.

8   HPP dan margin per menu dihitung berdasarkan resep. 
ya  Periksa perhitungan HPP dari harga bahan dan takaran resep, kemudian bandingkan dengan harga jual untuk memperoleh margin.

9   Laporan penjualan per menu, bahan menipis, margin per menu; hak akses pengelolaan hanya Manajer. Kasir melihat menu tanpa resep, HPP, dan margin. Manajer tidak membuat pesanan dan tidak mengubah statusnya.   
ya  Uji laporan dan akses setiap role. Coba buka halaman Manajer secara langsung menggunakan akun Kasir, serta coba akses transaksi menggunakan akun Manajer.

10  Data awal CSV: satuan dinormalkan, nama bahan salah ketik di resep dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0. 
ya  Impor CSV yang telah disiapkan, periksa normalisasi satuan, pencocokan nama bahan, penolakan bahan tidak dikenal, dan batas minimum awal.

11  Integrasi Supplier dengan API key, fallback harga terakhir dan tanggal. 
Ya  Konfigurasikan URL dan API key di `.env`, sinkronkan melalui halaman Harga Supplier, lalu ubah konfigurasi menjadi salah dan pastikan harga beserta tanggal tersimpan tidak berubah.

12  Akun pelanggan lengkap (APK): daftar sendiri dengan nomor HP unik dan password minimal 8 karakter, login dengan nomor HP, ganti password, lupa password direset Kasir (wajib ganti saat login berikutnya), dan logout.  
Tidak   Uji registrasi, validasi nomor HP, login, ganti password, reset password oleh Kasir, kewajiban mengganti password, dan logout pada aplikasi Android.

13  Pelanggan (APK) memesan dengan memilih nomor meja; aturan pesanan dan stok sama dengan pesanan Kasir; hanya boleh satu pesanan berstatus Baru pada satu waktu.  
Tidak   Login sebagai pelanggan, pilih nomor meja, buat pesanan, lalu coba membuat pesanan Baru kedua sebelum pesanan pertama berubah status.

14  Pelanggan (APK) memantau status dan struk pesanannya sendiri; pesanan orang lain 
tidak bisa dibuka. Tidak   Login menggunakan dua akun pelanggan, periksa status dan struk masing-masing, kemudian coba membuka pesanan milik akun lain.

9. Belum Selesai / Keterbatasan
Berikut beberapa bagian yang masih dalam tahap pengembangan:
No. Fitur   Status
1   Seeder data demo    Belum selesai
2   Integrasi API mengambil harga produk sudah diselesaikan
3   Aplikasi Android pelanggan  Belum selesai
4   File APK pelanggan  Belum tersedia
5   Pengujian komunikasi server dengan Android  Belum dilakukan
6   Pengujian keseluruhan berdasarkan Lampiran A Belum lengkap

10. Referensi dan Bantuan
Berikut sumber dan alat yang digunakan selama pengembangan:
No. Alat / Referensi    Kegunaan
        
1   ChatGPT (AI)    Membantu memahami kode, menyusun struktur controller, memperbaiki kesalahan, dan memberikan arahan implementasi fitur
Penggunaan AI
ChatGPT digunakan sebagai alat bantu selama proses pengembangan, khususnya untuk:
•   Memahami struktur dan alur kerja Laravel.
•   Membantu menyusun model, relasi, controller, dan route.
•   Membantu pembuatan halaman Blade.
•   Membantu memahami penggunaan Filament.
•   Membantu menganalisis kesalahan program dan memberikan alternatif perbaikan.


