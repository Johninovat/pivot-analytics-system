# Dokumentasi Proyek — Pivot Analytics

## 1. Gambaran umum

**Pivot Analytics** adalah sistem informasi analisis teknikal berbasis Laravel 12 dan MySQL. Fokus tugas besar berada pada pengolahan data, calculation engine, database, CRUD, dashboard analitik, pencarian/filter, reporting, export, dan audit trail. Sistem **tidak menggunakan login** agar alur penggunaan aplikasi internal lebih langsung.

## 2. Tujuan

- Mengotomatisasi perhitungan Pivot Point dan Fibonacci.
- Mengurangi kesalahan perhitungan manual.
- Menyimpan histori analisis secara terstruktur.
- Menyediakan master instrumen yang dapat dikelola melalui CRUD.
- Menyediakan dashboard dan grafik untuk membaca pola penggunaan sistem.
- Menyediakan laporan yang dapat difilter, dicetak, dan diekspor.
- Menyediakan activity log untuk menelusuri perubahan penting di sistem.

## 3. Teknologi

| Teknologi | Fungsi |
|---|---|
| PHP 8.2+ | Bahasa backend |
| Laravel 12 | Framework MVC |
| MySQL/MariaDB | Database relasional |
| Eloquent ORM | Akses dan relasi data |
| Blade | Server-side template |
| CSS3 | UI responsif |
| JavaScript | Grafik dashboard tanpa library eksternal |
| Composer | Dependency manager |

## 4. Modul sistem

### Dashboard
Menampilkan KPI, grafik tren 6 bulan, instrumen terpopuler, activity log terbaru, dan kalkulasi terbaru.

### Pivot Point
Input High, Low, Close, instrumen, tanggal, dan catatan. Business logic diletakkan pada `PivotCalculatorService`, bukan di view/controller.

### Fibonacci
Input High, Low, arah trend, instrumen, tanggal, dan catatan. Business logic diletakkan pada `FibonacciCalculatorService`.

### Master Instrumen
CRUD master data serta status aktif/nonaktif. Instrumen yang mempunyai histori tidak langsung dihapus untuk menjaga konsistensi data.

### Histori
Read/detail, search, filter, update catatan, dan delete. Hasil kalkulasi tersimpan sebagai JSON.

### Laporan
Filter data, summary, preview maksimal 100 record, print, dan export CSV.

### Activity Log
Mencatat perubahan penting tanpa ketergantungan pada user account. Data log meliputi action, description, IP address, dan waktu.

## 5. Database

### instruments
Master instrumen: symbol, name, market_type, currency, description, is_active.

### calculations
Menyimpan jenis kalkulasi, tanggal, input harga, trend, hasil JSON, catatan, dan relasi opsional ke instrumen.

### activity_logs
Menyimpan audit trail aktivitas sistem.

Detail diagram ada di `database/ERD.md`.

## 6. Pola MVC + Service Layer

```text
Route
  ↓
Form Request
  ↓
Controller
  ↓
Service (rumus/business logic)
  ↓
Eloquent Model
  ↓
MySQL
```

Pemisahan ini membuat kode lebih mudah diuji dan dipertanggungjawabkan saat presentasi.

## 7. CRUD yang diterapkan

### Instrument
- Create: tambah master instrumen.
- Read: tabel instrumen.
- Update: edit data dan status aktif.
- Delete: hapus jika belum mempunyai histori.

### Calculation/History
- Create: melalui Calculation Engine Pivot/Fibonacci.
- Read: histori dan detail.
- Update: catatan analisis.
- Delete: hapus record histori.

## 8. Search dan filter

Histori dapat difilter berdasarkan:
- kata kunci instrumen/catatan;
- jenis kalkulasi;
- instrumen;
- rentang tanggal.

Activity log dapat difilter berdasarkan:
- kata kunci;
- action;
- rentang tanggal.

Laporan dapat difilter berdasarkan jenis, instrumen, dan periode.

## 9. Grafik

Dashboard menggunakan `<canvas>` dan JavaScript vanilla sehingga tidak memerlukan CDN/library chart tambahan. Grafik yang tersedia:

1. line chart jumlah Pivot dan Fibonacci per bulan selama enam bulan terakhir;
2. horizontal bar chart jumlah histori pada enam instrumen teratas.

## 10. Activity Log

Contoh action:
- `calculation.pivot`
- `calculation.fibonacci`
- `calculation.update`
- `calculation.delete`
- `instrument.create`
- `instrument.update`
- `instrument.delete`
- `report.export`

## 11. Alasan tanpa login

Tidak adanya login merupakan keputusan requirement, bukan karena framework disederhanakan. Sistem ditujukan sebagai aplikasi internal/demonstrasi sehingga fokus teknis dialihkan ke data processing dan lifecycle data. Session Laravel masih digunakan untuk flash message dan CSRF tetap digunakan pada form POST/PUT/PATCH/DELETE.

## 12. Catatan deployment

Tanpa autentikasi, aplikasi **tidak disarankan dibuka ke internet publik** karena siapa pun yang memiliki akses URL dapat mengubah data. Untuk deployment produksi publik, tambahkan autentikasi/otorisasi atau batasi akses pada jaringan internal/VPN.


## Pembaruan Kalkulator (08 Agustus 2026)

- Pivot dan Fibonacci disatukan dalam UI bertab.
- Pivot menerima Open, High, Low, Close; Open disimpan sebagai konteks OHLC.
- Preview hasil dihitung langsung di browser.
- Simpan Histori tetap menggunakan service Laravel sebagai sumber perhitungan server.
- Export lokal tersedia dalam CSV dan PDF melalui print browser.
- Data harga harian LGD pada halaman kalkulator berfungsi sebagai preset input, bukan feed pasar real-time.
