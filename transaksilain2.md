# Spesifikasi Fitur: Transaksi Lain-Lain (Dashboard Mandala)

## 1. Ringkasan Tujuan
Tambahkan menu dan halaman **Transaksi Lain-Lain** pada sidebar dashboard **Mandala** untuk mencatat transaksi pemasukan dan pengeluaran di luar transaksi utama. Setiap transaksi harus mendukung filter tanggal, pencarian, alur pengisian bertahap (*progress tracker*), pemetaan akun **COA** (*Chart of Accounts* — **Debit** untuk pemasukan, **Kredit** untuk pengeluaran), serta unggah bukti nota/struk transaksi.

---

## 2. Navigasi Sidebar
* **Nama Menu:** `Transaksi Lain-Lain`
* **Lokasi:** Sidebar utama dashboard **Mandala**
* **Aksi:** Mengarahkan pengguna ke halaman daftar/riwayat **Transaksi Lain-Lain**.

---

## 3. Halaman Utama: Daftar Transaksi Lain-Lain
Komponen utama pada halaman ini:
1. **Filter Tanggal:** Memungkinkan penyaringan data transaksi berdasarkan tanggal atau rentang tanggal (*date / date range filter*).
2. **Field Pencarian:** Input pencarian teks untuk mencari transaksi berdasarkan kata kunci (misalnya jenis transaksi, catatan/deskripsi, atau kode/akun COA).
3. **Tombol "Tambah Transaksi" (Dropdown):**
   * Saat diklik, menampilkan menu *dropdown* dengan 2 pilihan:
     * **Pemasukan** → membuka halaman/form tambah transaksi dengan mode **Pemasukan**.
     * **Pengeluaran** → membuka halaman/form tambah transaksi dengan mode **Pengeluaran**.
4. **Tabel / Daftar Data Transaksi:** Menampilkan riwayat transaksi beserta informasi tanggal, tipe (pemasukan/pengeluaran), jenis, akun COA & posisi jurnal (Debit/Kredit), nominal, dan bukti nota.

---

## 4. Halaman Tambah Transaksi Lain-Lain
Halaman ini menyesuaikan field dan alurnya berdasarkan pilihan dari tombol **Tambah Transaksi** (**Pemasukan** atau **Pengeluaran**).

### A. Progress Tracker (Alur Bertahap)
Di bagian bawah/utama form terdapat **Progress Tracker** yang menunjukkan tahapan pengisian data dari awal hingga selesai, misalnya:
1. **Informasi Dasar & Jenis Transaksi** (tanggal, jenis pemasukan/pengeluaran, detail/nominal)
2. **Pemetaan Akun COA & Jurnal** (menghubungkan transaksi ke akun COA dengan aturan Debit/Kredit)
3. **Upload Nota Transaksi** (unggah gambar bukti transaksi)

### B. Field Input Utama
* **Tanggal Transaksi:** Input tanggal (`date picker`) terjadinya transaksi.
* **Jenis Transaksi (Kondisional sesuai mode):**
  * Jika mode **Pemasukan**, tampilkan dropdown **Jenis Pemasukan** dengan opsi:
    * `Pendapatan Donasi`
    * `Danusan`
  * Jika mode **Pengeluaran**, tampilkan dropdown **Jenis Pengeluaran** dengan opsi:
    * `Acara`
    * `Pengeluaran Donasi`
* **Field Pendukung Transaksi:** Nominal/jumlah uang, deskripsi/catatan singkat, serta pemilihan akun **COA** (*Chart of Accounts*).

### C. Aturan Akuntansi / Pemetaan COA
Data transaksi yang disimpan harus terhubung dengan **COA** dengan ketentuan:
* **Pemasukan** → dicatat sebagai **Debit** pada akun terkait.
* **Pengeluaran** → dicatat sebagai **Kredit** pada akun terkait.

*(Catatan implementasi: pastikan struktur data menyimpan referensi/ID akun COA, jenis transaksi, posisi `DEBIT` atau `KREDIT`, dan nominal agar konsisten saat dilaporkan atau diolah lebih lanjut).*

### D. Tahap Akhir: Upload Gambar Nota Transaksi
* Komponen unggah file gambar (*image upload*, misalnya `.jpg`, `.jpeg`, `.png`, dengan *preview* gambar sebelum disimpan).
* Menjadi langkah penutup pada *progress tracker* sebelum transaksi disubmit/disimpan.

---

## 5. Instruksi Output untuk AI (Saat Minta Dibuatkan Kode / UI / Schema)
Jika kamu menempelkan prompt ini ke ChatGPT, tambahkan salah satu instruksi berikut di akhir:
* *"Buatkan struktur komponen React/Next.js + Tailwind CSS beserta state dan validasi form-nya."*
* *"Buatkan skema database (SQL/Prisma) dan payload JSON untuk fitur ini."*
* *"Buatkan wireframe UI/UX lengkap per komponen beserta alur interaksi pengguna."*