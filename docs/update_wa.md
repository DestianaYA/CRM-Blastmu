# Dokumentasi Update Fitur WhatsApp Inbox & Webhook

Dokumen ini menjelaskan integrasi fitur baru **WhatsApp Inbox & Webhook** menggunakan **Fonnte API** pada aplikasi **WaBlast**. Fitur ini dirancang seperti WhatsApp Web yang dinamis dengan visual premium, mendukung manajemen kontak, pengiriman pesan secara langsung, dan penerimaan pesan masuk secara real-time via webhook.

---

## 1. Daftar & Penempatan Berkas (File Structures)

Berikut adalah penempatan seluruh berkas yang dibuat maupun dimodifikasi untuk mendukung fitur ini:

### 📂 Database & Migrasi
* **Migration**: `database/migrations/2026_06_05_000001_create_contacts_conversations_and_messages_tables.php`
  * Membuat tabel `contacts` (manajemen kontak user).
  * Membuat tabel `conversations` (menyimpan sesi chat/utas pesan antara nomor WhatsApp device dengan kontak).
  * Membuat tabel `whatsapp_messages` (riwayat pesan masuk dan keluar untuk WhatsApp Inbox, dipisahkan dari tabel `messages` pesanan agar tidak terjadi konflik data).

### 📂 Models (Entitas Data)
* **Contact**: `app/Models/Contact.php`
* **Conversation**: `app/Models/Conversation.php`
* **WhatsappMessage**: `app/Models/WhatsappMessage.php`

### 📂 Controllers (Logika Bisnis)
* **ContactController**: `app/Http/Controllers/ContactController.php`
  * Menangani operasi CRUD (Create, Read, Update, Delete) kontak yang terikat dengan user yang sedang login.
* **InboxController**: `app/Http/Controllers/InboxController.php`
  * Menampilkan halaman Inbox, memuat utas pesan secara asinkronus (AJAX), dan mengirimkan pesan keluar.
* **FonnteWebhookController**: `app/Http/Controllers/FonnteWebhookController.php`
  * Menangani request pesan masuk dari Fonnte. Mendaftarkan kontak baru secara otomatis jika nomor tidak dikenal, membuat percakapan baru, dan menandai pesan masuk sebagai belum dibaca (`unread_count`).

### 📂 Views (Tampilan Antarmuka)
* **contacts.blade.php**: `resources/views/contacts.blade.php`
  * Antarmuka card modern untuk menambah, mengedit, mencari, dan menghapus kontak.
* **inbox.blade.php**: `resources/views/inbox.blade.php`
  * Dashboard chat bergaya WhatsApp Web (2-column layout) asinkronus dengan AJAX.
* **agent/pesan.blade.php**: `resources/views/agent/pesan.blade.php`
  * Panel chat dinamis khusus untuk role Agent.
* **client/pesan.blade.php**: `resources/views/client/pesan.blade.php`
  * Panel chat dinamis khusus untuk role Client.

### 📂 Services & Routing
* **FonnteService**: `app/Services/FonnteService.php`
  * Berisi modul `sendMessage` yang mengirim API request ke endpoint Gateway Fonnte.
* **web.php**: `routes/web.php`
  * Pendaftaran rute web untuk Kontak, Inbox, dan Webhook Fonnte.
* **VerifyCsrfToken**: `app/Http/Middleware/VerifyCsrfToken.php`
  * Dikonfigurasi untuk mengecualikan route `/webhook/fonnte` dari validasi CSRF token agar server Fonnte dapat mengirimkan data webhook secara normal.

---

## 2. Detil Fitur & Ketentuan Bisnis

### 🔒 Pembatasan 1 User 1 Device
* Aplikasi memeriksa kepemilikan device WhatsApp pada tabel `whatsapp_devices`.
* 1 user hanya diperbolehkan mendaftarkan 1 device Fonnte.
* Jika user belum memiliki device terhubung, halaman chat akan menampilkan pesan peringatan untuk menambahkan device terlebih dahulu.
* Sistem otomatis menggunakan token Fonnte dari device aktif milik user yang sedang login tanpa perlu memilih device di form chat.

### 📞 Normalisasi Otomatis Nomor Telepon
* Seluruh input nomor telepon kontak maupun tujuan pesan otomatis dikonversi ke format standar internasional Indonesia (`62...`).
* Contoh: Input `0812345678` atau `812345678` otomatis diubah menjadi `62812345678` di sisi server sebelum disimpan atau dikirim ke API Fonnte.

### 📥 Real-time Webhook Penerima Pesan
* Integrasi asinkronus melalui Fonnte Webhook. Ketika ada pesan masuk ke nomor WA yang terhubung di Fonnte:
  1. Fonnte mengirimkan data ke route `/webhook/fonnte` aplikasi.
  2. Aplikasi mencari pemilik nomor device.
  3. Jika nomor pengirim belum terdaftar sebagai kontak, sistem otomatis membuat kontak baru dengan label `"Auto Created"`.
  4. Pesan disimpan pada tabel `whatsapp_messages` dengan status `received` dan timestamp `received_at`.
  5. Menambah nilai `unread_count` di sidebar percakapan dan memicu notifikasi visual (snackbars) di antarmuka web.

### 💬 Fitur Pengiriman Pesan
* Pengiriman pesan asinkron menggunakan AJAX agar tidak mengganggu navigasi.
* Pesan yang dikirim dicatat pertama kali dengan status `pending` di database, lalu dikirim ke API Fonnte.
* Status diperbarui menjadi `sent` (sukses) atau `failed` (gagal) berdasarkan respons API Fonnte, lengkap dengan ID pesan dari Fonnte (`fonnte_message_id`).

---

## 3. Cara Pengujian & Setup Webhook

1. **Jalankan Migrasi Database**:
   Jalankan perintah berikut di terminal:
   ```bash
   php artisan migrate
   ```

2. **Pengujian Fitur Otomatis (Feature Testing)**:
   Gunakan test suite Laravel untuk memvalidasi alur asinkronus, CRUD kontak, webhook palsu, dan service mock:
   ```bash
   php artisan test tests/Feature/WhatsappInboxTest.php
   ```

3. **Menghubungkan Webhook Fonnte (Staging / Production)**:
   * Nyalakan `ngrok` untuk membuat terowongan lokal ke publik:
     ```bash
     .\ngrok.exe http 127.0.0.1:8080 --host-header=rewrite
     ```
   * Salin URL publik `https` dari ngrok (contoh: `https://abcd-123.ngrok-free.app`).
   * Buka dashboard akun Fonnte Anda pada menu Webhook.
   * Masukkan URL webhook Anda dengan format: `https://[domain-ngrok-anda]/webhook/fonnte`.
   * Simpan pengaturan. Kini pesan masuk dari WhatsApp akan otomatis terkirim langsung ke Inbox aplikasi Anda secara real-time.
