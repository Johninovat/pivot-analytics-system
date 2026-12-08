# Update Fibonacci Layout

Perubahan khusus halaman Fibonacci berdasarkan screenshot referensi pengguna:

- Layout dua kolom: Uptrend dan Downtrend.
- Diagram Fibonacci visual dibuat ulang sebagai SVG lokal (tanpa dependency eksternal).
- Input terpisah untuk Uptrend dan Downtrend.
- Hasil langsung diperbarui pada tabel dan label harga di diagram.
- Retracement: 23.6%, 38.2%, 50%, 61.8%, 78.6%.
- Projection: 138.2%, 150%, 161.8%, 200%, 238.2%, 261.8%.
- Form penyimpanan histori tetap dipertahankan sebagai panel opsional.
- Tabel LGD Daily full-width dengan data contoh 29 Jul–07 Aug 2026, filter tanggal, CSV, dan Print/PDF.
- Formula backend FibonacciCalculatorService disamakan dengan level yang tampil di UI.
- Pivot dan modul lain tidak diubah.

## Uji

Jalankan:

```bash
php tests/formula_check.php
```

Semua pemeriksaan formula Pivot dan Fibonacci harus berstatus PASS.
