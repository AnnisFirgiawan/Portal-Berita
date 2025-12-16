Portal Berita - Laravel Application

Portal Website Berita dengan Laravel yang memiliki fitur lengkap sesuai ketentuan tes praktik.
🎯 Fitur Utama
A. Struktur Database

    Tabel User: Primary key, Name, Email, Password, dan kolom tambahan
    Tabel Role: Primary key, Role name, Description
    Tabel Berita:
        Primary key
        Foreign key dari user untuk ID penulis
        Foreign key dari user untuk ID validator
        Judul berita
        Isi berita
        Kategori
        Viewed
        Tanggal publikasi
        Status publikasi (1 = Menunggu validasi, 2 = Sudah dipublikasi)
        Kolom hashtags untuk pencarian

B. Fitur Website
Landing Page (Public)

    Halaman beranda dengan judul website, counter jumlah berita terpublikasi, dan berita terbaru
    Filter pencarian berdasarkan judul, tanggal publikasi, kategori
    Halaman isi berita lengkap
    SEO friendly dengan meta-tag, link menggunakan slug

Dashboard (Authenticated)

    Halaman dan fitur autentikasi (login)
    Home dashboard dengan statistik berita terpublikasi
    List data berita dengan fitur:
        Filter berdasarkan kategori, judul, tanggal
        Edit data berita
        Hapus data berita (soft delete)
        Export data berita ke Excel
        Validasi untuk mengubah status publikasi berita oleh admin
    Halaman penambahan berita baru
    List data user dengan fitur:
        Filter berdasarkan role
        Edit data user
        Hapus data user (soft delete)
        Export data user ke Excel
    Halaman penambahan user baru

C. API Endpoint

Endpoint untuk mengambil data berita melalui API dengan autentikasi Bearer Token:

    Fetch data berita yang sudah dipublikasi berdasarkan kategori (paginated)
    Fetch data berita yang sudah dipublikasi berdasarkan pencarian judul (paginated)
    Fetch data berita yang sudah dipublikasi berdasarkan ID (single item)

D. Deployment

    Project dapat diupload ke GitLab/GitHub dengan public visibility
    Staging development harus jelas dan dipahami untuk tiap fitur
    Commit message yang mudah dimengerti

📋 Bonus Features yang Diimplementasikan

✅ Tabel berita dapat menambahkan kolom hashtag untuk memudahkan pencarian
✅ Menggunakan Laravel migration untuk pembuatan tabel
✅ Menggunakan Laravel seeder untuk pre-fill data seperti user dan role
✅ Model Laravel disesuaikan dengan kolom, dan tipe data enum seperti status di-casting
✅ Menampilkan chart untuk data statistik berita yang terpublikasi
✅ Menggunakan form validation di back-end Laravel pada setiap form input
✅ SEO friendly pada landing page berita menggunakan meta-tag, link berita menggunakan slug
✅ Mengimplementasi fitur softDelete saat menghapus data berita/user, dan fitur restore data
✅ Halaman/fitur log aktivitas CRUD untuk data berita dan data user (dengan timestamp)
✅ Fitur notifikasi untuk setiap aktivitas CRUD yang dilakukan
🛠️ Tech Stack

    Framework: Laravel 11.x
    Database: MySQL/MariaDB
    Frontend: Tailwind CSS, Blade Templates
    Authentication: Laravel Breeze/Sanctum
    Export: Laravel Excel (Maatwebsite)
    API: RESTful API dengan Bearer Token

📦 Instalasi
Prerequisites

    PHP >= 8.2
    Composer
    MySQL/MariaDB
    Node.js & NPM

Langkah Instalasi

    Clone Repository

bash

git clone [your-repo-url]
cd portal-berita

    Install Dependencies

bash

composer install
npm install

    Environment Setup

bash

cp .env.example .env
php artisan key:generate

    Database Configuration Edit file .env:

env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_berita
DB_USERNAME=root
DB_PASSWORD=

    Create Database

bash

mysql -u root -p
CREATE DATABASE portal_berita;
exit;

    Run Migration & Seeder

bash

php artisan migrate:fresh --seed

Note: Gunakan migrate:fresh untuk memastikan database bersih dan urutan migration benar.

    Generate API Token (Sanctum)

bash

php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

    Build Assets

bash

npm run build
# atau untuk development
npm run dev

    Run Application

bash

php artisan serve

Aplikasi akan berjalan di: http://localhost:8000
👤 Default User Credentials

Setelah seeder dijalankan, gunakan kredensial berikut:

Admin:

    Email: admin@portal.com
    Password: password

Editor:

    Email: editor@portal.com
    Password: password

Validator:

    Email: validator@portal.com
    Password: password

🔌 API Documentation
Authentication

Semua endpoint API memerlukan Bearer Token. Generate token melalui:
bash

php artisan tinker
$user = User::find(1);
$token = $user->createToken('api-token')->plainTextToken;

Endpoints

1. Get Berita by Kategori

GET /api/beritas/kategori/{kategori}
Authorization: Bearer {token}
Query Params: ?per_page=10

2. Search Berita by Judul

GET /api/beritas/search?judul={keyword}
Authorization: Bearer {token}
Query Params: ?per_page=10

3. Get Single Berita

GET /api/beritas/{id}
Authorization: Bearer {token}

Example Response
json

{
    "success": true,
    "data": {
        "id": 1,
        "judul_berita": "Judul Berita",
        "isi_berita": "Isi berita lengkap...",
        "kategori": "Teknologi",
        "viewed": 150,
        "tanggal_publikasi": "2024-12-16T10:30:00",
        "status": 2
    }
}

📁 Struktur File Penting

portal-berita/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   └── BeritaController.php
│   │   │   ├── BeritaController.php
│   │   │   ├── LandingController.php
│   │   │   ├── UserController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   └── Berita.php
│   └── Exports/
│       ├── BeritaExport.php
│       └── UserExport.php
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_roles_table.php
│   │   └── create_beritas_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── landing/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── dashboard/
│           ├── berita/
│           └── users/
└── routes/
    ├── web.php
    └── api.php

🎨 Fitur Tambahan
Soft Delete & Restore

Data yang dihapus tidak akan terhapus permanen dari database:
php

// Restore berita
POST /dashboard/beritas/{id}/restore

// Restore user
POST /dashboard/users/{id}/restore

Export to Excel

Export data berita dan user ke format Excel:
php

GET /dashboard/beritas-export
GET /dashboard/users-export

Activity Log

Setiap aktivitas CRUD akan tercatat dengan timestamp dan user yang melakukan aksi.
Chart Statistics

Dashboard menampilkan chart statistik berita menggunakan Chart.js atau Recharts.
🧪 Testing

Untuk menjalankan test:
bash

php artisan test

📝 Git Workflow

Gunakan commit message yang jelas:
bash

git add .
git commit -m "feat: add berita search by hashtag feature"
git commit -m "fix: resolve validation error on berita form"
git commit -m "refactor: optimize berita query performance"

🔒 Security

    Password di-hash menggunakan bcrypt
    API menggunakan Sanctum Bearer Token
    Form validation pada setiap input
    CSRF Protection
    SQL Injection Protection via Eloquent ORM

📄 License

MIT License
👨‍💻 Developer

Developed for Practical Test - Web Application Developer Position

Note: Pastikan semua dependencies terinstall dengan benar dan database configuration sudah sesuai sebelum menjalankan aplikasi.# Portal-Berita
# Portal-Berita
