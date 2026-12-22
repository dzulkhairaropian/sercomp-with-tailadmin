# Portal SerComp

Satu aplikasi Laravel melayani lima host. Keempat portal operasional memakai koneksi database bawaan. Demo menjalankan controller yang sama dengan koneksi SQLite khusus dan nama cookie sesi tersendiri.

| Host produksi | Jalur lokal | Fungsi |
| --- | --- | --- |
| sercomp.my.id | / | Beranda |
| customer.sercomp.my.id | /user-panel | Pelacakan, reservasi, faktur, riwayat |
| admin.sercomp.my.id | /admin | Operasional, kasir, pelanggan, data master |
| teknisi.sercomp.my.id | /teknisi | Antrean pribadi, meja kerja, stok |
| demo.sercomp.my.id | /demo | Simulasi dengan data contoh |

## Pengembangan di Laragon

Gunakan APP_ENV=local dan biarkan SERCOMP_DOMAIN tidak disetel untuk mempertahankan jalur lokal. Jalankan npm run build dan siapkan database utama sesuai konfigurasi proyek. Login staf di /admin/login atau /teknisi/login. Untuk mencoba tiap peran dengan data fiktif, buka /demo/admin/login dan /demo/teknisi/login. Gunakan profil browser terpisah bila ingin mencoba dua peran demo secara bersamaan.

## Penyiapan database demo

Aktifkan pdo_sqlite pada PHP web dan CLI. Beri proses PHP izin menulis file dan jurnal SQLite di direktori database. Jalankan perintah berikut dari root proyek **hanya untuk penyiapan awal demo**. File database/demo.sqlite tidak masuk Git. Pastikan koneksi utama tidak menggunakan file tersebut.

```sh
php -r "if (!file_exists('database/demo.sqlite')) { touch('database/demo.sqlite'); }"
php artisan migrate --database=demo --seed --force
```

Untuk pembaruan berikutnya, jalankan `php artisan migrate --database=demo --force` tanpa seed. Simpan file SQLite di penyimpanan persisten saat mengganti rilis aplikasi. Jika file tidak tersedia, demo mengembalikan HTTP 503. Jangan menjalankan seeder contoh pada database operasional. Ganti akun atau kata sandi bawaan sebelum menggunakan data pelanggan.

Demo menampilkan data bersama untuk seluruh pengunjung. Jangan masukkan data pribadi. Email otomatis dinonaktifkan, unggahan demo disimpan di direktori public disk terpisah dengan awalan demo/. Aksi simulasi pembayaran QRIS dan uji waktu SLA hanya tersedia pada rute demo. Di portal operasional, setelah estimasi disetujui, kasir mencatat pembayaran melalui menu kasir. Belum ada integrasi verifikasi QRIS dengan penyedia pembayaran.

## Aktivasi domain

1. Arahkan DNS kelima host ke layanan web yang sama dan pasang sertifikat TLS untuk domain utama serta empat subdomain. Atur document root ke direktori public milik proyek. Teruskan host dan skema HTTPS yang benar ke Laravel.
2. Atur variabel berikut pada server. Gunakan nama domain tanpa protokol atau port untuk SERCOMP_DOMAIN. Cookie tetap khusus masing-masing host.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sercomp.my.id
SERCOMP_DOMAIN=sercomp.my.id
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
```

3. Setelah aplikasi, aset, APP_KEY, serta kedua database siap, jalankan perintah berikut. Ulangi pembuatan cache bila domain berubah.

```sh
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan route:list
```

4. Pastikan / pada setiap host menampilkan portal yang tepat. Login staf produksi berada di /login pada host masing-masing. Jalur internal demo seperti /admin/login dan /booking harus tetap berada di host demo. Periksa juga unggahan gambar melalui symlink public/storage jika mengaktifkan fitur foto.

## Alur penjemputan

Jalankan migrasi aplikasi pada koneksi utama dan demo setelah memperbarui kode.

~~~sh
php artisan migrate
php artisan migrate --database=demo
~~~

1. Pelanggan memilih **Dijemput teknisi** dan mengisi alamat. Tiket jemput berstatus Booking otomatis masuk ke menu **Penjemputan**. Tiket yang sebelumnya sudah masuk workshop tidak dikembalikan ke antrean.
2. Admin memilih teknisi aktif. Penugasan bisa diganti sebelum teknisi berangkat.
3. Teknisi membuka menu **Penjemputan**, menghubungi pelanggan, lalu memilih **Mulai penjemputan**. Setelah mengambil unit, teknisi mengunggah foto perangkat dan mengonfirmasi pengambilan.
4. Pelanggan bisa mengonfirmasi penyerahan dari halaman pelacakan dengan sesi reservasi atau PIN tiket. Konfirmasi pelanggan terpisah dari penerimaan di workshop.
5. Admin atau teknisi yang ditugaskan memilih **Terima di workshop** saat unit benar-benar tiba. Status servis berubah ke Di Workshop dan meja kerja terbuka. Riwayat tersedia di tab **Sudah tiba**.

Foto jemput disimpan di disk lokal privat, di folder pickups atau demo/pickups. Pertahankan storage/app/private antar-rilis. Hanya admin dan teknisi yang ditugaskan yang dapat membuka bukti dari portal staf.

## Pengujian

Jalankan `php artisan test` dengan cache konfigurasi dan rute lokal dinonaktifkan. Tes fitur menggunakan SQLite in-memory dan domain sercomp.test. Gunakan helper portal_route() untuk tautan dan redirect antarhalaman agar pengunjung demo tetap berada di data simulasi.
