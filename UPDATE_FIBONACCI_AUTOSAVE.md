# Update Fibonacci — Auto Save MySQL

Alur baru:

1. Isi nilai Terendah dan Tertinggi pada Uptrend atau Downtrend.
2. Klik **Hitung**.
3. Browser mengirim data ke endpoint `POST /fibonacci` dalam format JSON.
4. Laravel melakukan validasi dan menghitung Fibonacci menggunakan `FibonacciCalculatorService`.
5. Dalam request yang sama Laravel membuat record baru di tabel `calculations` dengan `calculation_type = fibonacci`.
6. Setelah database berhasil menyimpan, hasil perhitungan ditampilkan dan counter Histori Fibonacci langsung bertambah.
7. Status di bawah tombol menunjukkan ID histori yang baru dibuat dan menyediakan tautan ke detail histori.

Tidak ada lagi tombol **Simpan Histori** untuk Fibonacci.

Jika MySQL mati atau database belum dimigrasikan, halaman menampilkan status gagal simpan dan tidak mengklaim data sudah masuk histori.
