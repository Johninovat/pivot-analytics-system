# ERD — Pivot Analytics Tanpa Login

Sistem tidak memiliki tabel pengguna karena seluruh modul digunakan langsung sebagai aplikasi internal.

```text
INSTRUMENTS (1) --------------------< (N) CALCULATIONS

+---------------------+               +-------------------------+
| instruments         |               | calculations            |
+---------------------+               +-------------------------+
| PK id               |<--------------| FK instrument_id        |
| symbol (unique)     |               | PK id                   |
| name                |               | calculation_type        |
| market_type         |               | calculation_date        |
| currency            |               | high                    |
| description         |               | low                     |
| is_active           |               | close nullable          |
| timestamps          |               | trend nullable          |
+---------------------+               | result JSON             |
                                      | notes                   |
                                      | timestamps              |
                                      +-------------------------+

+-------------------------+
| activity_logs           |
+-------------------------+
| PK id                   |
| action                  |
| description             |
| ip_address nullable     |
| timestamps              |
+-------------------------+
```

## Penjelasan relasi

- Satu `instrument` dapat mempunyai banyak `calculations`.
- `instrument_id` pada `calculations` boleh `NULL` agar input manual tetap dapat disimpan.
- Jika instrumen yang belum memiliki histori dihapus, record master dapat dihapus. Instrumen yang sudah memiliki histori sebaiknya dinonaktifkan agar integritas data tetap terjaga.
- `activity_logs` tidak berelasi ke user karena sistem sengaja berjalan tanpa autentikasi. Log menyimpan aksi, deskripsi, IP address, dan timestamp.
- Output Pivot/Fibonacci disimpan pada `result` bertipe JSON agar snapshot hasil kalkulasi tetap terdokumentasi.
