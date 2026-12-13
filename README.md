<p align="center">
  <img src="docs/assets/readme/emergencychain-logo.png" alt="EmergencyChain" width="420">
</p>

<h1 align="center">EmergencyChain</h1>

<p align="center">
  <strong>Integrated Digital System for Emergency Service Coordination</strong>
  <br>
  Menghubungkan pelaporan, pencocokan sumber daya, penugasan, dan koordinasi rujukan dalam satu alur digital.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4+">
  <img src="https://img.shields.io/badge/PostgreSQL-17-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL 17">
  <img src="https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Compose">
</p>

<p align="center">
  <a href="#tentang-emergencychain">Tentang</a> •
  <a href="#preview-aplikasi">Preview</a> •
  <a href="#workflow-sistem">Workflow</a> •
  <a href="#fitur-utama">Fitur</a> •
  <a href="#technology-stack">Technology Stack</a> •
  <a href="#quick-start">Quick Start</a> •
  <a href="#batasan-sistem">Batasan</a> •
  <a href="#development-team">Tim</a>
</p>

---

## Tentang EmergencyChain

**EmergencyChain** adalah aplikasi web untuk mendukung koordinasi penanganan kejadian darurat yang melibatkan masyarakat, Petugas EmergencyChain, instansi penanganan, dan rumah sakit.

Dalam proses konvensional, informasi kejadian, kebutuhan unit, penugasan, dan rujukan dapat tersebar pada beberapa pihak. EmergencyChain dikembangkan untuk menghubungkan proses tersebut melalui satu platform terpusat, sehingga perkembangan laporan dan penanganannya dapat dipantau berdasarkan peran masing-masing pengguna.

Sistem mendukung pelaporan kejadian, pencocokan kebutuhan dengan sumber daya yang tersedia (*Resource Matching*), pembuatan penugasan (*Assignment*), pemantauan status penanganan, serta pencarian dan koordinasi rujukan rumah sakit (*Hospital Matching*).

> **Project notice:** EmergencyChain merupakan prototipe akademik yang dikembangkan untuk mata kuliah Praktik Pengembangan Perangkat Lunak (PPL). Sistem ini tidak terhubung dengan layanan darurat resmi dan tidak boleh digunakan sebagai pengganti layanan darurat dalam situasi nyata.

## Preview Aplikasi

Berikut merupakan tampilan awal aplikasi EmergencyChain pada halaman login.

<p align="center">
  <img src="docs/assets/readme/login-page.png" alt="Halaman login EmergencyChain" width="100%">
</p>

<p align="center">
  <sub>Halaman login EmergencyChain</sub>
</p>

## Workflow Sistem

Alur EmergencyChain dimulai ketika Pelapor mengirimkan laporan kejadian. Setelah laporan divalidasi dan disimpan, sistem mengidentifikasi kebutuhan penanganan, mencocokkan kebutuhan tersebut dengan sumber daya yang tersedia, lalu membentuk Assignment untuk unit yang sesuai.

Apabila kasus membutuhkan penanganan medis lanjutan atau rujukan, sistem melanjutkan proses *Hospital Matching*. Rumah sakit memberikan respons terhadap permintaan rujukan, sementara instansi menjalankan penanganan di lapangan. Perkembangan kasus dipantau sampai seluruh penugasan terkait selesai.

<p align="center">
  <img src="docs/assets/readme/workflow-emergencychain.jpeg" alt="Diagram workflow EmergencyChain" width="100%">
</p>

<p align="center">
  <sub>Diagram metodologi sistem EmergencyChain.</sub>
</p>

### Tahapan proses

1. **Pelaporan Kejadian** — Pelapor mengirimkan informasi kejadian, kondisi, kebutuhan penanganan, dan lokasi.
2. **Validasi Emergency Case** — Sistem menyimpan laporan untuk dipantau dan diproses lebih lanjut oleh Petugas EC.
3. **Resource Matching** — Sistem mencocokkan jenis kebutuhan dengan resource yang tersedia berdasarkan jenis resource dan jarak.
4. **Assignment Otomatis** — Sistem membuat penugasan kepada unit yang memenuhi kriteria. Jika hanya sebagian jenis resource tersedia, penugasan yang berhasil tetap dapat dibuat sementara kebutuhan yang belum terpenuhi tetap dipantau.
5. **Penanganan Instansi** — Instansi menerima penugasan dan memperbarui status proses penanganan.
6. **Hospital Matching (jika diperlukan)** — Sistem mencari kandidat rumah sakit berdasarkan kebutuhan dan informasi ketersediaan yang tersimpan.
7. **Konfirmasi Rumah Sakit** — Rumah sakit dapat menerima atau menolak permintaan rujukan. Jika kandidat tidak dapat menerima, proses dapat dilanjutkan ke kandidat berikutnya sesuai alur aplikasi.
8. **Status dan Penyelesaian** — Perkembangan kasus dan riwayat penanganan dipantau hingga seluruh Assignment terkait selesai.

## Aktor dan Fitur Utama

EmergencyChain memiliki empat kategori pengguna dengan hak akses dan tanggung jawab yang berbeda.

### 1. Pelapor

Pengguna masyarakat yang membuat laporan kejadian dan memantau perkembangan laporan miliknya.

- Registrasi dan login akun Pelapor.
- Membuat laporan Emergency Case.
- Mengisi jenis kejadian, kondisi, kebutuhan, dan lokasi.
- Menggunakan lokasi GPS browser atau memasukkan lokasi secara manual.
- Melihat status dan detail perkembangan laporan.
- Menerima notifikasi terkait laporan.

### 2. Petugas EmergencyChain (Petugas EC)

Petugas yang memantau dan mengoordinasikan proses penanganan Emergency Case.

- Melihat ringkasan kasus melalui dashboard.
- Memantau daftar dan detail Emergency Case.
- Memeriksa serta memperbarui informasi kasus sesuai kewenangan.
- Memantau hasil Resource Matching dan Assignment.
- Memantau proses Hospital Matching dan status rujukan.
- Menerima notifikasi terkait perkembangan kasus dan penanganan.

> Resource Matching dan pembentukan Assignment dirancang berjalan otomatis berdasarkan aturan sistem. Petugas EC berperan memantau dan mengoordinasikan hasil proses tersebut.

### 3. Instansi Penanganan

Instansi yang menyediakan unit atau sumber daya untuk menangani kejadian, seperti ambulans, kepolisian, dan pemadam kebakaran.

- Mengelola data unit/resource milik instansi.
- Memperbarui ketersediaan unit.
- Melihat daftar dan detail Assignment.
- Memperbarui status penugasan dan penanganan.
- Melihat informasi serta riwayat penanganan yang relevan.
- Menerima notifikasi penugasan dan pembaruan status.

### 4. Rumah Sakit

Pengguna rumah sakit yang terlibat dalam proses rujukan dan penanganan korban.

- Melihat permintaan rujukan yang masuk.
- Menerima atau menolak permintaan rujukan.
- Melihat informasi pasien yang dirujuk.
- Mengelola perkembangan status penanganan pasien.
- Melihat riwayat penanganan pasien.
- Menerima notifikasi terkait permintaan dan pembaruan rujukan.

### Fitur lintas modul

| Fitur | Keterangan |
|---|---|
| Authentication & Authorization | Login, registrasi Pelapor, logout, dan pembatasan akses berdasarkan role. |
| Emergency Case Reporting | Pelaporan kejadian dengan informasi kebutuhan dan lokasi. |
| Emergency Case Management | Pemantauan serta pengelolaan informasi kasus oleh Petugas EC. |
| Resource Management | Pengelolaan unit/resource dan status ketersediaannya. |
| Resource Matching | Pencocokan kebutuhan kejadian dengan resource berdasarkan kriteria sistem, termasuk penanganan kebutuhan yang belum terpenuhi (*Partial Assignment*). |
| Assignment Management | Pembentukan dan pemantauan penugasan unit. |
| Emergency Status Tracking | Pemantauan perkembangan status Emergency Case dan Assignment. |
| Hospital Matching & Referral | Pencarian kandidat rumah sakit dan pengelolaan respons rujukan. |
| Patient Management | Pengelolaan penerimaan, status, dan riwayat penanganan pasien. |
| Notification | Penyampaian informasi dan pembaruan melalui notifikasi dalam aplikasi. |
| Dashboard & Monitoring | Ringkasan dan pemantauan informasi berdasarkan role. |

## Technology Stack

EmergencyChain dikembangkan menggunakan teknologi berikut.

| Kategori | Teknologi | Peran |
|---|---|---|
| Backend Framework | Laravel 13 | Routing, controller, autentikasi, validasi, dan proses bisnis. |
| Programming Language | PHP 8.4+ | Implementasi backend. |
| Database | PostgreSQL 17 | Penyimpanan data aplikasi. |
| ORM | Laravel Eloquent ORM | Interaksi model dan relasi database. |
| Frontend | Laravel Blade, HTML, JavaScript | Antarmuka dan interaksi pengguna. |
| CSS Framework | Tailwind CSS 4 | Styling dan layout antarmuka. |
| Asset Bundler | Vite 7 | Pengelolaan dan build aset frontend. |
| Map Library | Leaflet.js | Visualisasi peta dan marker lokasi. |
| Map Data | OpenStreetMap | Penyedia tile peta. |
| Geolocation | Browser Geolocation API | Pengambilan koordinat perangkat dengan izin pengguna. |
| Distance Calculation | Haversine Formula | Perhitungan jarak antar koordinat. |
| Containerization | Docker & Docker Compose | Menjalankan aplikasi dan database pada lingkungan terkontainerisasi. |
| E2E Testing | Playwright | Otomatisasi pengujian melalui browser. |
| BDD | playwright-bdd & Gherkin | Penulisan skenario pengujian berbasis perilaku. |
| Backend Testing | PHPUnit / Laravel Test | Pengujian aplikasi Laravel. |
| Code Formatting | Laravel Pint | Pemeriksaan konsistensi format kode. |
| Deployment | Coolify | Pengelolaan deployment aplikasi. |
| Version Control | Git & GitHub | Kolaborasi dan pengelolaan source code. |

Versi minor dan patch mengikuti dependency serta konfigurasi yang tersedia pada repository.

### Partial Assignment

EmergencyChain mendukung penanganan parsial ketika tidak semua jenis resource yang dibutuhkan tersedia pada saat matching. Assignment untuk resource yang tersedia tetap dapat diproses, sedangkan kebutuhan yang belum terpenuhi tetap dipantau. Status Emergency Case diselesaikan setelah seluruh Assignment yang terkait mencapai status selesai.

## Arsitektur Sistem

EmergencyChain menggunakan arsitektur aplikasi Laravel dengan pola **Model–View–Controller (MVC)** dan pemisahan logika bisnis ke dalam service.

- **Model** — merepresentasikan entitas, data, dan relasi database.
- **View** — menyajikan antarmuka menggunakan Laravel Blade dan Tailwind CSS.
- **Controller** — menangani HTTP request, validasi, serta koordinasi proses aplikasi.
- **Service** — mengelola logika bisnis, seperti Resource Matching, Assignment, Hospital Matching, dan Notification.
- **Migration & Seeder** — mengelola struktur database serta data awal untuk kebutuhan aplikasi.

Pemisahan tersebut membantu menjaga tanggung jawab setiap komponen agar pengembangan dan pengujian modul lebih terstruktur.

## Quick Start

Panduan berikut ditujukan untuk menyiapkan **lingkungan lokal dari clean install** menggunakan Docker Compose.

### Prerequisites

Pastikan perangkat telah memiliki:

- Git
- Docker Desktop
- Docker Compose V2
- Koneksi internet untuk mengambil dependency dan image Docker

Untuk pengembangan frontend atau menjalankan BDD langsung dari host, siapkan juga Node.js dan npm.

### 1. Clone repository

```bash
git clone https://github.com/AgilePemdigi-2026/EmergencyChain.git
cd EmergencyChain
```

### 2. Siapkan environment

Buat file environment lokal dari template yang tersedia.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
Copy-Item .env.docker.example .env.docker
```

**Linux / macOS:**

```bash
cp .env.example .env
cp .env.docker.example .env.docker
```

Sesuaikan konfigurasi lokal berdasarkan template repository. Untuk koneksi PostgreSQL di jaringan Docker, konfigurasi database menggunakan service host `db` dan port internal `5432`.

Pastikan nilai database lokal pada konfigurasi aplikasi dan Docker konsisten. Jangan memasukkan kredensial production ke konfigurasi lokal.

> **Security:** File `.env` dan `.env.docker` berisi konfigurasi lokal. Jangan mengunggah kredensial, password, atau `APP_KEY` ke repository.

### 3. Build Docker image

Jalankan dari root repository:

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml build
```

### 4. Jalankan seluruh service

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml up -d
```

Service yang digunakan:

| Service | Fungsi |
|---|---|
| `web` | Aplikasi Laravel yang disajikan melalui Apache. |
| `db` | Database PostgreSQL. |
| `worker` | Menjalankan proses Laravel queue worker. |

### 5. Generate application key

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml exec web php artisan key:generate
```

### 6. Jalankan migration dan seeder

Untuk database lokal baru yang masih kosong, jalankan perintah berikut:

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml exec web php artisan migrate --seed
```

Perintah tersebut menjalankan seluruh migration dan `DatabaseSeeder` untuk menyiapkan struktur database serta data awal aplikasi.

Pada lingkungan lokal (`APP_ENV=local`), `DatabaseSeeder` menjalankan dua seeder:

1. **MasterDataSeeder** – menyiapkan data master awal aplikasi, termasuk data instansi, rumah sakit, resource, dan akun demo bawaan.
2. **SurabayaMasterDataSeeder** – menambahkan data master instansi, resource, rumah sakit, serta akun pengguna untuk lima wilayah Surabaya, yaitu Surabaya Utara, Selatan, Timur, Barat, dan Pusat.

`SurabayaMasterDataSeeder` hanya dapat dijalankan pada environment lokal. Seeder ini tidak ditujukan untuk environment production.

> **Peringatan:** Langkah ini ditujukan untuk database lokal baru. Jangan menjalankan seeder berulang kali pada database yang telah berisi data tanpa memeriksa efeknya. Seeder menggunakan mekanisme `firstOrCreate()`, sehingga data yang sudah ditemukan tidak otomatis diperbarui, termasuk password akun yang sudah terdaftar.

Jangan menjalankan `migrate:fresh`, `db:wipe`, atau menghapus volume database hanya untuk memperbaiki instalasi.

### Memperbarui Master Data Lokal

Apabila terdapat perubahan pada source code seeder setelah Docker image dibuat, lakukan build ulang pada service `web` agar perubahan tersebut diterapkan ke dalam container.

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml build web
```

Jalankan kembali service `web`:

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml up -d --no-deps web
```

Setelah container menggunakan image terbaru, jalankan seeder yang diperlukan:

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml exec web php artisan db:seed --class=SurabayaMasterDataSeeder
```

Perintah `db:seed` hanya menjalankan seeder tanpa mengulang migration.

**Catatan:** Build ulang diperlukan ketika source code seeder berubah karena perubahan tersebut belum otomatis tersedia di dalam Docker image. Selain itu, mekanisme `firstOrCreate()` tidak memperbarui data yang sudah ada. Perubahan email atau password akun yang telah terdaftar memerlukan pembaruan data secara terpisah.

### 7. Bersihkan cache Laravel

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml exec web php artisan optimize:clear
```

### 8. Periksa service

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml ps
```

Jika seluruh service berjalan, aplikasi lokal dapat diakses melalui:

```text
http://127.0.0.1:8080
```

### Perintah Docker yang berguna

Semua perintah dijalankan dari root repository.

**Melihat log aplikasi:**

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml logs --tail=100 web
```

**Melihat log worker:**

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml logs --tail=100 worker
```

**Menjalankan Artisan:**

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml exec web php artisan route:list
```

**Menghentikan service tanpa menghapus data database:**

```powershell
docker compose --env-file .env.docker -f compose.yaml -f compose.local.yaml down
```

> Hindari `docker compose down -v` karena opsi `-v` dapat menghapus volume database.

## Batasan Sistem

EmergencyChain dikembangkan sebagai prototipe akademik. Beberapa batasan yang perlu diperhatikan:

1. **Data resource bersifat terbatas.** Nama unit, jumlah personel, kapasitas operasional, dan ketersediaan unit menggunakan data yang disiapkan untuk kebutuhan proyek atau simulasi. Data tersebut tidak otomatis merepresentasikan kondisi lapangan terkini.
2. **Data kapasitas rumah sakit bergantung pada input.** Ketersediaan tempat tidur dan kapasitas rumah sakit mengikuti data yang tersimpan pada sistem, bukan integrasi otomatis dengan sistem informasi rumah sakit.
3. **Matching bergantung pada kualitas data.** Hasil Resource Matching dan Hospital Matching dipengaruhi oleh kelengkapan, ketepatan, dan pembaruan data lokasi serta ketersediaan resource.
4. **Informasi lokasi membutuhkan dukungan perangkat.** Pengambilan GPS bergantung pada izin browser, perangkat, dan ketersediaan layanan lokasi. Tampilan peta membutuhkan koneksi internet untuk memuat tile OpenStreetMap.

## Development Team

- **Program Studi:** Sistem Informasi
- **Fakultas:** Sains dan Teknologi
- **Universitas:** Universitas Airlangga

**Anggota Tim:**
- Veriska Zidane Haqiqi
- Lintang Hassya Arundaya W.
- Isyana Azhara Fajrizqi

## Repository

Laporan hasil eksekusi pengujian otomatis yang tersimpan di repository dapat dilihat pada folder `playwright-reports/`.

Source code dan perkembangan proyek tersedia pada GitHub:

[AgilePemdigi-2026 / EmergencyChain](https://github.com/AgilePemdigi-2026/EmergencyChain)

---

<p align="center">
  <strong>EmergencyChain</strong>
  <br>
  <em>Connecting Emergency Reports with Coordinated Response.</em>
</p>
