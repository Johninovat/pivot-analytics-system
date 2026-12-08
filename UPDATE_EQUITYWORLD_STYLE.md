# Update Pivot & Fibonacci

Pembaruan ini menyesuaikan alur kalkulator dengan halaman referensi Pivot & Fibonacci EquityWorld Futures tanpa menyalin branding atau peringatan perusahaan.

## Perubahan utama

- Halaman Pivot dan Fibonacci menggunakan satu UI bertab.
- Input Pivot: Open, Tertinggi, Terendah, Tutup.
- Tombol Hitung menampilkan hasil langsung di halaman.
- Tombol Reset, Unduh CSV, dan Unduh PDF melalui print browser.
- Tombol Simpan Histori tetap menyimpan hasil melalui Laravel + MySQL.
- Kolom `open` ditambahkan ke `calculations` lewat migration aman.
- Preset tabel harga LGD 17–26 Juni 2026 ditambahkan sebagai data referensi untuk mengisi input.
- Fibonacci: retracement 0%, 23.6%, 38.2%, 50%, 61.8%, 78.6%, 100%.
- Fibonacci extension: 127.2%, 161.8%, 200%, 261.8%.
- Sidebar menyederhanakan menu menjadi `Pivot & Fibonacci`.
- `/calculator` tersedia sebagai alias ke `/pivot`.

## Upgrade project yang sudah terpasang

Jangan gunakan `migrate:fresh` bila data lama ingin dipertahankan.

```powershell
php artisan migrate
```

Lalu jalankan:

```powershell
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000/pivot
```
