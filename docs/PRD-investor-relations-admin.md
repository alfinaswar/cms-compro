# PRD: Pembenahan Alur Input Admin Investor Relations (V1)

## 1. Ringkasan & Tujuan (Objective)
Membenahi cara input dan pengelolaan data **Investor Relations** di panel admin CMS agar lebih terstruktur, anti-salah periode, cepat dioperasikan, dan 100% sinkron dengan halaman publik yang sudah ada — **tanpa mengubah desain visual frontend (FE) saat ini**.

**Pengguna Target:** Admin Konten / Tim Corporate Secretary & Investor Relations.

**Masalah Saat Ini:**
1. **Laporan Keuangan:** Admin wajib masuk lewat tabel CRUD `Jenis Laporan` (rawan ubah/hapus slug yang di-hardcode FE), input periode memakai `<input type="date">` (rawan salah penempatan kuartal Q1–Q4), dan Annual Report belum punya upload cover.
2. **Informasi Finansial:** Form **Informasi Saham JTPE** tidak tampil di UI admin (meski route & controller sudah ada), dan **Struktur Kepemilikan Saham** menumpuk semua periode bulan/tahun dalam satu tabel tanpa filter periode, validasi total 100%, atau salin periode.
3. **Tata Kelola (GCG) & Informasi Lainnya:** Daftar manajemen, dokumen GCG, RUPS, dan keterbukaan informasi tidak punya filter kategori/tahun di admin; modal edit masih memakai atribut HTML `data-*` yang rentan rusak oleh tanda kutip/newline pada teks panjang; flash alert di halaman GCG belum tampil.

---

## 2. Asumsi yang Digunakan
1. Desain tampilan publik 4 tab Investor Relations tetap seperti sekarang (penyesuaian FE hanya 1 blok opsional untuk menampilkan gambar `PathCover` Annual Report jika diunggah, dengan fallback ke cover 3D CSS bawaan).
2. Struktur menu sidebar admin tetap terpisah per modul seperti sekarang (`Laporan Keuangan`, `Ringkasan Kinerja 5 Thn`, `Informasi Finansial`, `Tata Kelola (GCG)`, `Informasi Lainnya`).
3. Database tetap MySQL dengan schema eksisting; hanya menambah 1 kolom nullable (`PathCover` pada `laporan_keuangan_details`).
4. Route lama (`jenis-laporan.*`, `admin.investor.*`) tetap dipertahankan kompatibilitasnya agar permission Spatie (`investor.view/create/edit/delete`) dan bookmark admin tidak rusak.

---

## 3. Peta Modul & Urutan Pengerjaan (Capability Map)

| Module ID | Ruang Lingkup | Ketergantungan | Prioritas |
| :--- | :--- | :--- | :--- |
| `ir-laporan-keuangan` | Input langsung 3 tab (Prospektus, Annual Report + Cover, Quarterly Q1–Q4) tanpa CRUD Jenis Laporan | — | P0 (Utama) |
| `ir-informasi-finansial` | Kembalikan tab Informasi Saham + filter/validasi/duplikat periode Struktur Kepemilikan | — | P1 |
| `ir-tata-kelola` | Flash alert, filter kategori/tahun (Manajemen, Dokumen GCG, RUPS), modal edit JSON-safe | — | P2 |
| `ir-informasi-lainnya` | Filter tahun/kategori/search Keterbukaan Informasi, modal edit JSON-safe | — | P2 |

Urutan eksekusi: `ir-laporan-keuangan` → `ir-informasi-finansial` → `ir-tata-kelola` → `ir-informasi-lainnya`.

---

## 4. Kebutuhan Fungsional per Modul

### Modul 1: `ir-laporan-keuangan`
- **Akses Langsung 3 Tab:** Membuka menu *Laporan Keuangan* (`GET /admin/jenis-laporan`) langsung menampilkan halaman 3 tab (bukan tabel daftar jenis laporan):
  1. **Prospektus** (`slug: prospektus-keterbukaan-informasi`)
  2. **Laporan Tahunan / Annual Report** (`slug: annual-report`)
  3. **Laporan Triwulanan / Quarterly Report** (`slug: quarterly-report`)
- **Auto-ensure Kategori Baku:** Controller otomatis memastikan ke-3 slug di atas ada via `firstOrCreate` sehingga FE tidak pernah kosong akibat slug terhapus/berubah.
- **Form Input Terstruktur per Tipe:**
  - **Prospektus:** Judul, Deskripsi, Tahun/Tanggal Periode, Bahasa (`ID`/`EN`), File PDF (`max 10MB`), Status (`Aktif`/`Nonaktif`), Urutan.
  - **Annual Report:** Judul, Deskripsi, **Tahun (`YYYY`)** (otomatis disimpan sebagai `YYYY-12-31`), Bahasa (`ID`/`EN`), **Cover Image opsional** (`PathCover`, `jpg/png/webp`, max `3MB`, tampil preview thumbnail), File PDF (`max 10MB`), Status, Urutan. Menampilkan kolom jumlah unduhan (`JumlahDownload`).
  - **Quarterly Report:** Filter Tahun di bagian atas + tampilan **4 Slot Kuartal (`Q1`, `Q2`, `Q3`, `Q4`)** untuk tahun terpilih agar langsung terlihat kuartal yang sudah/belum terisi. Form input memakai pilihan **Tahun (`YYYY`)** + **Kuartal (`Q1: 31 Mar`, `Q2: 30 Jun`, `Q3: 30 Sep`, `Q4: 31 Des`)** yang otomatis dikonversi ke `TahunPeriode` sesuai logika grouping FE (`ceil(bulan / 3)`).
- **Sinkronisasi FE Minimal:** Pada `resources/views/frontend/laporan-keuangan.blade.php`, jika `PathCover` terisi, tampilkan gambar cover di dalam frame `book-3d`; jika kosong, tetap gunakan cover 3D CSS bawaan.

### Modul 2: `ir-informasi-finansial`
- **Tab Informasi Saham JTPE:** Munculkan kembali tab pertama di `resources/views/master/investor/informasi-finansial/index.blade.php` yang terhubung ke `POST /admin/investor/finansial/update-saham` beserta flash alert sukses/error.
- **Tab Struktur Kepemilikan Saham:**
  - Filter periode **Bulan & Tahun** di bagian atas tabel (default ke periode terbaru yang ada di DB).
  - Ringkasan indikator **Total Persentase** (`Pemodal Nasional + Pemodal Asing`): badge hijau jika tepat `100.00%`, badge peringatan jika `!= 100%`.
  - Fitur **Salin dari Periode Lain** (`POST /admin/investor/finansial/duplicate-struktur`): menyalin seluruh baris aktif dari `(bulan_asal, tahun_asal)` ke `(bulan_tujuan, tahun_tujuan)` dalam 1 klik (menolak jika periode tujuan sudah punya data agar tidak dobel).
- **Tab Bagan Pengendali & Entitas Anak:** Pertahankan struktur eksisting dengan feedback alert konsisten.

### Modul 3: `ir-tata-kelola`
- Tambahkan flash alert sukses/validasi di bagian atas halaman.
- Filter cepat per kategori pada **Manajemen** (`Semua`, `Dewan Komisaris`, `Direksi Perseroan`), per kategori pada **Dokumen GCG & Kebijakan**, dan filter **Tahun** pada **RUPS**.
- Ganti transfer data ke modal edit dari atribut HTML `data-*` ke objek JSON aman (`@json(...)`) agar karakter kutip/baris baru pada `ProfilLengkap` atau `Deskripsi` tidak mematahkan tombol edit.

### Modul 4: `ir-informasi-lainnya`
- Tambahkan filter inline (**Tahun**, **Kategori**, dan **Pencarian judul**) pada tab **Keterbukaan Informasi**.
- Ganti transfer data ke modal edit Lembaga Penunjang & Keterbukaan Informasi ke objek JSON aman (`@json(...)`).

---

## 5. Kontrak Data & Skema
- **Migrasi Baru (1 file):** `add_path_cover_to_laporan_keuangan_details_table` → menambah `PathCover` (`string`, `nullable`, setelah `PathFile`) pada `laporan_keuangan_details`.
- **Route Baru (1 endpoint):** `POST /admin/investor/finansial/duplicate-struktur/` → `admin.investor.finansial.duplicate-struktur` (middleware `permission:investor.create`).
- **File Upload Storage:** Cover Annual Report disimpan di `storage/app/public/laporan-keuangan/covers` dan otomatis dihapus saat diganti atau data dihapus.

---

## 6. Batasan (Boundaries)
- **Wajib dilakukan:** Validasi input di setiap endpoint, hapus file lama saat ganti/hapus file, catat `activity()` log, pertahankan middleware `permission:investor.*`, uji `php -l` dan `route:list`.
- **Tanya dulu sebelum mengubah:** Penambahan kolom database selain `PathCover`, perubahan tampilan FE di luar slot cover Annual Report, atau penghapusan route lama.
- **Dilarang:** Mengubah desain layout FE eksisting, menghapus data existing di tabel investor, menambah library JS/PHP baru.

---

## 7. Kriteria Keberhasilan (Success Criteria)
1. Admin dapat menambah/mengedit Prospektus, Annual Report (+ Cover), dan Quarterly Report (Q1–Q4) langsung dari 1 halaman 3 tab tanpa pernah membuka CRUD Jenis Laporan; seluruh laporan tampil benar di `/id/laporan-investor/` & `/en/investor-relations/` dan link unduhan menambah `JumlahDownload`.
2. Pemilihan Kuartal (`Q1–Q4`) selalu menempatkan laporan di slot kuartal yang tepat di FE.
3. Admin dapat mengedit Informasi Saham JTPE, memfilter Struktur Kepemilikan per Bulan/Tahun, melihat status total `100%`, dan menyalin periode kepemilikan dalam 1 klik tanpa duplikasi.
4. Modal edit Manajemen, Dokumen GCG, RUPS, Lembaga Penunjang, dan Keterbukaan Informasi berfungsi normal meski berisi tanda kutip (`"`, `'`) dan multi-baris, serta filter kategori/tahun bekerja akurat.
5. Seluruh file PHP lulus `php -l`, migrasi berjalan bersih (`DONE`), dan tidak ada error pada halaman admin maupun FE.

---

## 8. Di Luar Ruang Lingkup (Out of Scope / V2 Backlog)
- Input bilingual (`ID` & `EN`) terpisah untuk seluruh tabel investor (Manajemen, Dokumen GCG, RUPS, Keterbukaan Informasi) — memerlukan migrasi kolom `En` / tabel translasi baru.
- Redesain visual halaman publik Investor Relations mengikuti `jasuindo.com/investor/`.
- Otomatisasi feed harga saham IDX via API eksternal.
- Import massal Excel untuk Ringkasan Kinerja 5 Tahun atau Struktur Kepemilikan.
