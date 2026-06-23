# OpsFlow 🚀

**Modern Project Management & Team Collaboration Platform**

OpsFlow adalah platform SaaS manajemen proyek dan kolaborasi tim yang dirancang untuk membantu individu maupun tim mengelola alur kerja secara efisien dengan antarmuka yang modern, bersih, dan intuitif. Dibangun di atas Laravel yang tangguh dengan Tailwind CSS v4 dan Alpine.js.

---

## ✨ Fitur Utama

### Dashboard
- Statistik real-time: total proyek, tugas aktif, tugas selesai, tingkat penyelesaian
- Daftar proyek terbaru dan tugas mendekati deadline

### Manajemen Proyek
- Buat, edit, hapus proyek
- Setiap proyek punya warna tema, deskripsi, deadline, budget, dan status
- Progress bar otomatis berdasarkan jumlah task selesai
- Filter & search proyek berdasarkan nama dan status (active/completed/archived)

### Kanban Board
- Visualisasi alur kerja dengan kolom yang bisa dikustomisasi
- **Drag & Drop** task antar kolom (otomatis update status)
- **Inline task creation** langsung dari setiap kolom
- **Edit task** via modal: judul, deskripsi, prioritas, status, due date, estimasi jam
- **Delete task** dengan konfirmasi
- Tambah & hapus kolom board sesuai kebutuhan
- Badge prioritas berwarna: Urgent, High, Medium, Low
- Indikator overdue (merah) jika task melewati deadline

### Analytics
- Skor produktivitas personal (donut chart)
- Distribusi task berdasarkan prioritas
- Trend task mingguan (bar chart)
- Progress setiap proyek
- Tabel riwayat task terbaru

### UX Modern
- **Dark Mode** persisten (tersimpan di localStorage)
- **Responsive** penuh — sidebar mobile dengan animasi slide
- Flash messages sukses/error yang auto-dismiss
- Validasi form real-time

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP 8.3) |
| Frontend | Blade Templates + Alpine.js v3 |
| CSS | Tailwind CSS v4 |
| Database | SQLite (default) / MySQL / PostgreSQL |
| Bundler | Vite 8 |
| Auth | Laravel Breeze |

---

## 🚀 Instalasi

### Prasyarat
- PHP >= 8.3
- Composer
- Node.js >= 18
- NPM

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/Binyok/opsflow.git
cd opsflow

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Setup environment
cp .env.example .env
php artisan key:generate

# 5. Migrasi database & isi data demo
php artisan migrate:fresh --seed

# 6. Build frontend assets
npm run build

# 7. Jalankan server
php artisan serve
```

Buka browser di: **http://localhost:8000**

---

## 👤 Demo Account

| Nama | Email | Password |
|---|---|---|
| Abimanyu | abimanyu@example.com | password |
| Demo User | admin@admin.com | password |

---

## 📁 Struktur Project

```
opsflow/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php   # Dashboard & Analytics
│   │   ├── ProjectController.php     # CRUD Project
│   │   ├── TaskController.php        # CRUD Task + Move (drag & drop)
│   │   └── BoardController.php       # CRUD Board/Column
│   └── Models/
│       ├── Project.php
│       ├── Board.php
│       └── Task.php
├── resources/
│   ├── views/
│   │   ├── layouts/                  # App layout + Sidebar
│   │   ├── projects/                 # Index, Show (Kanban), Create, Edit
│   │   ├── analytics/                # Analytics page
│   │   └── dashboard.blade.php
│   ├── css/app.css                   # Tailwind CSS v4
│   └── js/app.js                     # Alpine.js
├── routes/web.php                    # Semua routes
└── database/seeders/                 # Demo data seeder
```

---

## 📸 Halaman

- `/` — Landing Page (Hero, Features, Pricing, CTA)
- `/dashboard` — Dashboard dengan statistik
- `/projects` — Daftar proyek + search & filter
- `/projects/create` — Form buat proyek baru
- `/projects/{id}` — Kanban board proyek
- `/projects/{id}/edit` — Edit proyek
- `/analytics` — Halaman analytics & produktivitas

---

## 📄 License

MIT License — bebas digunakan, dimodifikasi, dan dijual.

---

> Dibuat dengan ❤️ menggunakan Laravel + Tailwind CSS + Alpine.js
