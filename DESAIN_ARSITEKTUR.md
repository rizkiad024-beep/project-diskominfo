# Desain Arsitektur Sistem

## Portal Bantuan dan Manajemen Tiket

Sistem menggunakan arsitektur **monolitik MVC** berbasis Laravel 12. Portal pelanggan dan panel staf berjalan dalam satu aplikasi, berbagi basis data serta mekanisme autentikasi Laravel, namun memakai antarmuka dan pembatasan akses yang terpisah.

```mermaid
flowchart TB
    Customer["Pelanggan"] --> Browser["Browser"]
    Admin["Staf Admin"] --> AdminBrowser["Browser"]

    Browser -->|"HTTPS / HTTP"| Routes["Laravel Web Routes"]
    AdminBrowser -->|"/admin"| Filament["Filament Admin Panel"]

    Routes --> Middleware["Middleware\nCSRF • Session • Auth • Guest"]
    Middleware --> Controllers["Controllers\nCustomerAuthController\nSupportPortalController\nUserDashboardController"]
    Controllers --> Views["Blade Views\nHalaman publik, autentikasi, tiket, dashboard"]
    Controllers --> Models["Eloquent Models\nUser • Category • Ticket\nTicketMessage • PortalNotification"]

    Filament --> Models
    Models --> Database[("Database Relasional\nusers • categories • tickets\nticket_messages • portal_notifications")]
    Controllers --> Database
```

## Komponen dan tanggung jawab

| Lapisan | Komponen | Tanggung jawab |
|---|---|---|
| Presentasi pelanggan | Blade (`resources/views`) | Menampilkan beranda, registrasi/login, formulir tiket, pelacakan tiket, dan dashboard pelanggan. |
| Presentasi staf | Filament (`/admin`) | Mengelola tiket, kategori, dan akun admin melalui resource Filament. |
| Routing | `routes/web.php` | Memetakan URL ke controller serta menerapkan middleware `auth` dan `guest`. |
| Aplikasi | Controller Laravel | Validasi input, alur autentikasi, pembuatan tiket, pelacakan tiket, dashboard, dan pesan tiket. |
| Domain/data | Model Eloquent | Merepresentasikan entitas, relasi, nomor tiket otomatis, serta notifikasi perubahan status. |
| Persistensi | Database Laravel | Menyimpan akun, kategori, tiket, pesan, dan notifikasi. |

## Pemisahan akses

```mermaid
flowchart LR
    Guest["Pengunjung"] --> Home["Beranda & cek status tiket"]
    Guest --> Register["Daftar / masuk"]
    Register --> Customer["Pelanggan terautentikasi"]
    Customer --> Ticket["Buat tiket, dashboard, kirim pesan"]

    Staff["Akun dengan is_admin = true"] --> AdminLogin["Login Filament /admin"]
    AdminLogin --> AdminPanel["Kelola tiket, kategori, dan admin"]

    Customer -. "ditolak" .-> AdminPanel
    Staff -. "ditolak pada login pelanggan" .-> Ticket
```

Pelanggan hanya dapat mengirim pesan pada tiket miliknya sendiri. Akses panel Filament diperiksa oleh `User::canAccessPanel()` dan hanya diizinkan bila `is_admin` bernilai `true`.

## Model data dan relasi

```mermaid
erDiagram
    USERS ||--o{ TICKETS : membuat
    CATEGORIES ||--o{ TICKETS : mengelompokkan
    TICKETS ||--o{ TICKET_MESSAGES : memiliki
    USERS ||--o{ TICKET_MESSAGES : menulis
    USERS ||--o{ PORTAL_NOTIFICATIONS : menerima
    TICKETS o|--o{ PORTAL_NOTIFICATIONS : terkait

    USERS {
        bigint id PK
        string name
        string email UK
        boolean is_admin
    }
    CATEGORIES {
        bigint id PK
        string name
        boolean is_active
    }
    TICKETS {
        bigint id PK
        string ticket_number UK
        bigint user_id FK
        bigint category_id FK
        string status
        string priority
    }
    TICKET_MESSAGES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        boolean is_staff
    }
    PORTAL_NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        bigint ticket_id FK
        string type
        datetime read_at
    }
```

Status tiket yang tersedia: `open`, `in_progress`, `resolved`, dan `closed`. Prioritas: `low`, `medium`, dan `high`.

## Alur utama tiket

```mermaid
sequenceDiagram
    actor P as Pelanggan
    participant W as Web Laravel
    participant D as Database
    participant A as Admin Filament

    P->>W: Login lalu kirim formulir tiket
    W->>W: Validasi input & cek kategori aktif
    W->>D: Simpan Ticket dengan nomor TKT-xxxxxx
    W->>D: Simpan notifikasi tiket dibuat
    W-->>P: Tampilkan nomor tiket
    A->>D: Memperbarui status tiket
    D->>D: Model Ticket membuat notifikasi status
    P->>W: Dashboard /dashboard/live
    W->>D: Ambil tiket dan notifikasi terbaru
    W-->>P: Tampilkan pembaruan
```

## Rute inti

| Area | Rute | Fungsi |
|---|---|---|
| Publik | `/` | Beranda dan kategori aktif. |
| Publik | `/check-ticket` | Pelacakan berdasarkan nomor tiket dan email. |
| Pelanggan | `/register`, `/login`, `/logout` | Registrasi dan autentikasi pelanggan. |
| Pelanggan | `/open-ticket` | Membuat tiket baru (wajib login). |
| Pelanggan | `/dashboard` | Daftar tiket dan notifikasi milik pelanggan. |
| Pelanggan | `/dashboard/live` | Data pembaruan dashboard dalam format JSON. |
| Staf | `/admin` | Panel Filament, wajib akun admin. |

## Catatan implementasi

- Nomor tiket dibuat otomatis oleh model `Ticket` saat data pertama disimpan.
- Perubahan `status` tiket memicu pencatatan `PortalNotification` untuk pemilik tiket.
- Validasi input dilakukan pada controller sebelum data disimpan.
- Session, CSRF, password hashing, dan autentikasi menggunakan fasilitas bawaan Laravel.
