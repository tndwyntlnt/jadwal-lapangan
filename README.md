# Jadwal Kegiatan Lapangan

Aplikasi internal untuk menjadwalkan kegiatan luar ruangan berdasarkan prakiraan cuaca 3 hari dari BMKG.

## Cara menjalankan

Kebutuhan: PHP 8.3 atau lebih baru, Composer, dan koneksi internet.

```bash
git clone https://github.com/tndwyntlnt/jadwal-lapangan.git
cd jadwal-lapangan
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Jika `migrate` menanyakan pembuatan file database SQLite, jawab `yes`. Buka http://127.0.0.1:8000.

Menjalankan test:

```bash
php artisan test
```

## Asumsi

- Lokasi dipilih dari daftar 7 kelurahan di Tangerang dan Jakarta (`config/lokasi.php`).
- Semua waktu memakai WIB.
- Tanggal yang bisa dipilih: hari ini sampai 2 hari ke depan.
- Slot mengikuti data BMKG, yaitu per 3 jam.
- Slot yang dipilih diperiksa ulang di server sebelum disimpan.
- Tidak ada login karena tidak diminta.
- Slot yang dipilih tersimpan sebagai jadwal belum dikonfirmasi. Konfirmasi dilakukan di halaman `/jadwal`.
- Prakiraan BMKG disimpan di cache selama 30 menit.
- Dashboard hanya menampilkan jadwal yang waktunya belum lewat.

## Catatan desain

### Definisi cuaca baik

Sebuah slot dianggap baik jika:

1. Kode cuaca BMKG 0 sampai 3 (Cerah, Cerah Berawan, Berawan).
2. Jam 07.00 sampai 17.00 WIB.
3. Waktunya belum lewat.

Alasannya, kegiatan lapangan seperti kunjungan atau perawatan perlu kondisi tanpa hujan dan dilakukan pada jam kerja. Berawan Tebal, kabut, asap, hujan, dan petir tidak disarankan.

### Masalah yang dihadapi

Prakiraan BMKG untuk hari ini masih memuat jam yang sudah lewat, sehingga filter yang hanya melihat cuaca dan jam kerja bisa menyarankan waktu yang tidak mungkin dipakai. Solusinya, setiap slot dibandingkan dengan waktu saat ini dalam WIB (memakai `local_datetime`, bukan waktu UTC). Pemeriksaan yang sama dijalankan lagi saat menyimpan, karena slot bisa sudah lewat sejak halaman dibuka. Perilaku ini diuji di `FilterSlotTest`.

### Perbaikan jika ada waktu lebih

- Pencarian seluruh kelurahan di Indonesia, termasuk zona WITA dan WIT.
- Ubah dan batalkan jadwal, serta pencegahan jadwal ganda.
- Mempertimbangkan kecepatan angin dan suhu dalam definisi cuaca baik.

### Penggunaan AI

Saya memakai Claude sebagai asisten untuk merencanakan tahapan, menulis kode dan draf README, serta membantu setup environment. Kode saya jalankan, uji, dan commit per tahap.

## Sumber data

Prakiraan cuaca: BMKG (Badan Meteorologi, Klimatologi, dan Geofisika).