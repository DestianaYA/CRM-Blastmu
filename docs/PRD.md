# Dokumen Kebutuhan Produk (Product Requirement Document - PRD)
## Project: BlastMU - WhatsApp Gateway & Broadcast System

---

## 1. Pendahuluan & Ringkasan Eksekutif
**BlastMU** adalah platform berbasis web (Laravel) yang dirancang untuk kebutuhan pengiriman pesan massal (*broadcast message/blast*) melalui media WhatsApp secara cepat (*real-time*) maupun terjadwal (*scheduled*). Sistem ini mengusung model bisnis **Keagenan Multi-Tier (Superadmin, Admin, Agent, dan Client)** yang terintegrasi dengan Payment Gateway **Midtrans** untuk pembelian kuota/saldo secara otomatis dan aman.

---

## 2. Tujuan & Visi Produk
1. **Solusi Marketing Massal**: Mempermudah pelaku bisnis, agen, dan klien untuk mengirimkan pesan informasi maupun promosi kepada ratusan hingga ribuan nomor kontak secara efisien.
2. **Model Bisnis Keagenan**: Menyediakan sistem berjenjang di mana *Agent* dapat mendaftarkan dan mengelola *Client* (Mitra) mereka sendiri, menciptakan ekosistem bisnis berjenjang dengan pembagian level kategori agen berdasarkan jumlah mitra yang mereka miliki.
3. **Keandalan Finansial**: Memfasilitasi pembayaran top-up saldo secara otomatis menggunakan Midtrans dengan keamanan tingkat tinggi (mencegah *double-crediting* menggunakan metode database locking).
4. **Optimasi & Skalabilitas**: Mendukung basis data yang teroptimasi dengan baik untuk menangani pengiriman pesan skala besar tanpa degradasi performa.

---

## 3. Matriks Peran Pengguna (User Roles & Matrix)
Sistem memiliki 4 peran pengguna utama dengan wewenang yang diatur menggunakan `spatie/laravel-permission`:

| Peran (Role) | Deskripsi Utama | Wewenang & Hak Akses |
| :--- | :--- | :--- |
| **Superadmin** | Pengelola sistem tingkat tertinggi. | <ul><li>Mengakses Superadmin Dashboard.</li><li>Melihat statistik total pengguna (Admins, Agents, Clients).</li><li>Melihat dan memantau total pendapatan/omset sistem secara keseluruhan.</li></ul> |
| **Admin** | Pengelola operasional sistem. | <ul><li>Mengelola kategori agen dan syarat minimum anggota/mitra (`kategoris`).</li><li>Mengatur tarif komisi dasar/harga per pesan (`hargas`).</li><li>Mengelola konten promosi/landing page.</li><li>Mengelola data pengguna (melihat detail, mengedit profil, menghapus akun).</li></ul> |
| **Agent** | Mitra bisnis berjenjang yang memiliki klien sendiri. | <ul><li>Mengakses Agent Dashboard untuk melihat saldo (*balance*), total pengiriman, dan grafik transaksi.</li><li>Mendaftarkan (*create*), melihat (*index*), memperbarui (*edit*), dan menghapus (*delete*) data **Mitra/Client** di bawah jaringannya.</li><li>Melakukan top-up saldo via Midtrans Snap.</li><li>Melakukan broadcast pesan real-time atau terjadwal.</li><li>Kategori level Agent akan otomatis diperbarui (*upgrade*) berdasarkan jumlah mitra yang aktif.</li></ul> |
| **Client** | Pengguna akhir (*end-user*) yang menggunakan layanan broadcast. | <ul><li>Mengakses Client Dashboard untuk memantau sisa saldo dan kuota pesan.</li><li>Mengirimkan pesan broadcast realtime atau menjadwalkan pengiriman.</li><li>Melakukan pemindaian QR Code WhatsApp (`whatsapp-qr`) untuk menghubungkan nomor WhatsApp pribadi sebagai pengirim.</li><li>Melakukan top-up saldo secara mandiri via Midtrans Snap.</li><li>Melihat riwayat transaksi dan pesan terkirim.</li></ul> |

---

## 4. Alur Kerja Utama & Fitur Unggulan (Core Workflows)

### 4.1. Sistem Keagenan & Kategori Otomatis (Mitra Tiering)
* **Pendaftaran Mitra**: Seorang *Agent* dapat mendaftarkan *Client* baru melalui dashboard mereka. Setiap client yang didaftarkan akan otomatis terhubung ke `agent_id` dari Agent tersebut.
* **Auto-Upgrade Kategori**: Setiap kali jumlah mitra yang terdaftar di bawah seorang Agent bertambah, sistem akan menjalankan fungsi `updateKategori()`. Fungsi ini akan memeriksa tabel `kategoris` untuk mencocokkan jumlah anggota minimum (`jumlah_anggota` / `jumlah_member`) dan otomatis meng-upgrade kelas/kategori Agent tersebut. Kategori yang lebih tinggi biasanya berhak mendapatkan tarif biaya (*fee*) pengiriman yang lebih murah.

### 4.2. Transaksi Keuangan & Top-Up Saldo Aman (Midtrans Integration)
Proses pengisian saldo (*top-up*) dirancang sangat ketat untuk menghindari celah kecurangan atau kegagalan pencatatan saldo (*double-crediting*):
1. **Inisiasi Pembayaran**: Pengguna (Agent/Client) memasukkan nominal top-up (minimal Rp 10.000). Sistem membuat data top-up dengan status `pending` dan menghasilkan token pembayaran dari Midtrans Snap API.
2. **Metode Konsistensi Saldo**:
   * **Callback Langsung (JS snap onSuccess)**: Ketika transaksi berhasil di browser klien, ia mengirimkan request ke `/topups/confirm-success`. Sistem akan mengunci (*lockForUpdate*) baris database `top_ups` untuk memastikan status belum diperbarui ke `success`, kemudian mengubah statusnya dan menambahkan saldo ke tabel `balances` secara atomik (`increment`).
   * **Webhook Asinkron (Midtrans HTTP Notification)**: Midtrans mengirimkan notifikasi ke endpoint `/midtrans/notification`. Jika status settlement/capture diterima, sistem mengulangi proses kunci (*lockForUpdate*) dan melakukan increment saldo.
   * **Active Polling / Check State**: Setiap kali halaman top-up atau halaman utama dimuat, controller memanggil fungsi `checkAndUpdatePendingTopUps()` untuk memvalidasi status transaksi pending langsung ke API Midtrans. Hal ini menjamin bahwa saldo akan diperbarui meskipun pengguna menutup halaman pembayaran sebelum diarahkan kembali.

### 4.3. Fitur Broadcast & Penjadwalan Pesan (Broadcast Engine)
* **Real-time Broadcast**: Mengirimkan pesan WhatsApp seketika ke nomor tujuan menggunakan API gateway terintegrasi (Twilio API atau custom gateway).
* **Broadcast Terjadwal**: Memungkinkan pengguna memasukkan daftar jadwal pengiriman agar pesan dikirim secara berkala pada jam-jam tertentu yang telah dikonfigurasi.
* **Unggah Penerima berbasis CSV**: Pengguna dapat mengunduh format template csv, mengisi nomor-nomor kontak tujuan, dan mengunggahnya kembali. Sistem akan memproses dan menghitung jumlah penerima secara otomatis berdasarkan jumlah baris file CSV sebelum menyimpan detail `Order`.

---

## 5. Arsitektur & Skema Database (Database Schema)

Struktur tabel dioptimalkan untuk skalabilitas tinggi, menjaga integritas referensial data dengan foreign key, dan menggunakan indeks pada kolom pencarian dinamis:

### 5.1. Deskripsi Model & Relasi
* **`User`**: Menyimpan identitas pengguna, tipe peran (`role`), relasi ke `agent_id` (jika user adalah client dari agen), serta `kategori_id` (kategori level agen).
* **`Balance`**: Menyimpan jumlah saldo saat ini dari masing-masing user (1-to-1 dengan tabel `User`).
* **`TopUp`**: Menyimpan data pengisian saldo, status pembayaran dari Midtrans (`pending`, `success`, `failed`), dan nominal top-up.
* **`Kategori`**: Menyimpan konfigurasi level keagenan, fee per transaksi/pesan, dan target jumlah anggota untuk naik level.
* **`Harga`**: Menyimpan pengaturan harga per pesan untuk tiap user secara spesifik.
* **`Message`**: Menyimpan pesan template atau konten broadcast yang dibuat oleh user.
* **`Order`**: Menyimpan antrean/daftar pesanan broadcast, format file CSV yang diunggah, serta jumlah baris/penerima pesan.

### 5.2. Skema Optimasi Database
* **Foreign Key Constraints**: Integrasi penuh pada `cascade delete` untuk data relasional (seperti menghapus user akan otomatis membersihkan saldo dan riwayat harga) untuk mencegah *orphaned records*.
* **Indexing**:
  * Indeks pada kolom `agent_id` di tabel `users` untuk mempermudah query pencarian klien berdasarkan agen.
  * Indeks pada kolom `status` di tabel `orders` dan `items` untuk mempercepat query penarikan status antrean broadcast oleh background worker.

---

## 6. Integrasi Pihak Ketiga (Third-Party Integrations)
1. **Midtrans Snap API & Webhook Notification**: Digunakan sebagai payment gateway utama untuk memproses pembayaran instan seperti E-Wallet (GoPay, ShopeePay), Transfer Bank (Virtual Account), dan kartu kredit.
2. **Twilio WhatsApp API**: Digunakan oleh `TwilioService` di dalam folder `app/Http/Service/TwilioService.php` sebagai infrastruktur pengiriman pesan WhatsApp secara global dan aman menggunakan format nomor pengirim sandbox maupun nomor korporasi resmi.
3. **Local API Gateway**: Menyediakan alternatif pengiriman melalui `WhtasappController` menggunakan API Key lokal ke platform pengiriman WhatsApp eksternal lainnya.

---

## 7. Kebutuhan Non-Fungsional (Non-Functional Requirements)

### 7.1. Keamanan & Validasi Transaksi
* Transaksi finansial wajib menggunakan isolasi transaksi (`DB::transaction`) dan penguncian baris database (`lockForUpdate()`) agar tidak terjadi penambahan saldo berlebih dari notifikasi ganda (*race conditions*).
* Middleware role `check.role:superadmin`, `check.role:admin`, `check.role:agent`, `check.role:client` membatasi akses URL secara ketat agar satu level pengguna tidak dapat mengakses dashboard level pengguna lainnya.

### 7.2. Tampilan & Pengalaman Pengguna (UI/UX)
* Menggunakan font modern **Plus Jakarta Sans** (untuk body) dan **Outfit** (untuk heading).
* Memiliki skema warna premium bertemakan biru (*premium blue gradient*), *glassmorphism navbar*, dan desain kartu fitur yang interaktif dengan efek melayang (*hover-effects*).
* Responsif secara penuh di berbagai perangkat mobile maupun desktop menggunakan Bootstrap framework.

---

## 8. Alur Validasi Sistem (System Verification Plan)
Untuk memastikan sistem berjalan dengan baik, pengujian berikut harus dilakukan:
1. **Pengujian Integrasi Midtrans**: Simulasi pembayaran pending, sukses, kedaluwarsa, dan gagal menggunakan simulator Midtrans Sandbox. Verifikasi bahwa saldo bertambah tepat satu kali dan status top-up terupdate dengan benar.
2. **Pengujian Auto-Upgrade Agen**: Uji dengan mendaftarkan sejumlah klien di bawah satu Agent. Verifikasi bahwa kategori agen otomatis berubah setelah batas kuota anggota terlampaui.
3. **Pengujian Unggah CSV & Hitung Baris**: Mengunggah file CSV penerima dengan berbagai format jumlah baris untuk memastikan kalkulasi kuota biaya order akurat.
4. **Pengujian Pengiriman WhatsApp**: Mengirimkan pesan blast secara real-time dan terjadwal ke nomor tujuan dan memantau status pengiriman pada log internal.
