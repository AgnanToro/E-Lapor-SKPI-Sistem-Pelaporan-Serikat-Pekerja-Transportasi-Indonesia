# E-Lapor SPTI
## Elektronik Laporan Serikat Pekerja Transportasi Indonesia

Aplikasi web untuk sistem pelaporan digital yang memungkinkan anggota SPTI melaporkan pelanggaran hak pekerja, keluhan kondisi kerja, kecelakaan kerja, dan aspirasi lainnya.

## 🎯 Fitur Utama

### Untuk User:
- **Login/Register**: Sistem autentikasi untuk anggota SPTI
- **Dashboard User**: Statistik laporan pribadi dan akses cepat
- **Buat Laporan**: Form lengkap dengan upload bukti pendukung
- **Riwayat Laporan**: Tracking status dan detail laporan
- **Profil**: Manajemen data pribadi

### Untuk Admin:
- **Dashboard Admin**: Overview statistik dengan chart interaktif
- **Kelola Laporan**: Review, update status, dan berikan tanggapan
- **Kelola Pengguna**: Monitor dan kelola akun user
- **Analitik**: Laporan dan analisa data dengan visualisasi
- **Export Data**: Export laporan dalam format CSV

## 🛠️ Teknologi

- **Framework**: CodeIgniter 4
- **Database**: MySQL
- **Frontend**: HTML, CSS (Tailwind CSS), JavaScript
- **Charts**: Chart.js
- **Icons**: Remix Icon

## 📋 Kategori Laporan

1. **Pelanggaran Upah Minimum**
2. **PHK Sepihak** 
3. **Tidak Ada Jaminan Kesehatan**
4. **Tidak Ada Keselamatan Kerja**
5. **Pelecehan atau Diskriminasi**
6. **Kecelakaan di Tempat Kerja**

## 🔧 Instalasi

### Prerequisites
- PHP 8.1 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Composer
- Web server (Apache/Nginx)

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone [repository-url]
   cd SKPI
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Database**
   - Buat database MySQL baru bernama `elapor_spti`
   - Import file `database_setup.sql` ke database
   ```sql
   mysql -u root -p elapor_spti < database_setup.sql
   ```

4. **Konfigurasi Database**
   - Edit file `app/Config/Database.php`
   - Sesuaikan username, password, dan hostname database

5. **Setup Environment**
   ```bash
   cp env .env
   ```
   Edit file `.env` dan sesuaikan konfigurasi:
   ```
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost/SKPI/'
   ```

6. **Set Permissions**
   ```bash
   chmod -R 777 writable/
   ```

7. **Akses Aplikasi**
   - Buka browser dan akses: `http://localhost/SKPI/`
   - Login dengan akun demo:
     - **Admin**: admin@spti.or.id / password
     - **User**: user@spti.or.id / password

## 📁 Struktur Database

### Tabel Users
- `id` - Primary key
- `username` - Username unik
- `email` - Email unik
- `password` - Password terenkripsi
- `role` - admin/user
- `full_name` - Nama lengkap
- `phone` - Nomor telepon
- `status` - active/inactive

### Tabel Reports
- `id` - Primary key
- `report_code` - Kode laporan unik
- `user_id` - Foreign key ke users
- `category` - Kategori laporan
- `title` - Judul laporan
- `description` - Deskripsi detail
- `location` - Lokasi kejadian
- `incident_date` - Tanggal kejadian
- `status` - pending/processing/completed/rejected
- `admin_response` - Tanggapan admin
- `processed_by` - Admin yang memproses

### Tabel Report_Files
- `id` - Primary key
- `report_id` - Foreign key ke reports
- `file_name` - Nama file asli
- `file_path` - Path file di server
- `file_size` - Ukuran file
- `file_type` - Tipe MIME file

## 🚀 Fitur Unggulan

### Dashboard Interaktif
- **Chart Laporan Bulanan**: Visualisasi trend laporan per bulan
- **Distribusi Kategori**: Pie chart kategori laporan
- **Statistik Real-time**: Update statistik secara real-time

### Manajemen File
- **Upload Multiple**: Upload hingga 5 file per laporan
- **Validasi File**: Validasi tipe dan ukuran file
- **Preview**: Preview gambar sebelum upload

### Security
- **Authentication**: Sistem login yang aman
- **Authorization**: Role-based access control
- **CSRF Protection**: Perlindungan dari CSRF attack
- **Data Validation**: Validasi input yang ketat

## 🎨 Interface

### User Interface
- **Responsive Design**: Optimal di desktop, tablet, dan mobile
- **User-Friendly**: Interface yang intuitif dan mudah digunakan
- **Modern UI**: Menggunakan Tailwind CSS dengan design modern

### Admin Interface
- **Comprehensive Dashboard**: Overview lengkap sistem
- **Advanced Filtering**: Filter laporan berdasarkan berbagai kriteria
- **Bulk Actions**: Aksi massal untuk efisiensi admin

## 📊 Akun Demo

### Admin
- **Email**: admin@spti.or.id
- **Password**: password
- **Akses**: Full access ke semua fitur admin

### User
- **Email**: user@spti.or.id  
- **Password**: password
- **Akses**: Fitur user standar

## 🛡️ Keamanan

- Password hashing menggunakan PHP password_hash()
- CSRF protection pada semua form
- SQL injection protection melalui CodeIgniter Query Builder
- File upload validation
- Session management yang aman

## 📱 Responsive Design

Aplikasi dioptimalkan untuk berbagai ukuran layar:
- Desktop (1024px+)
- Tablet (768px - 1023px)
- Mobile (320px - 767px)

## 🔄 Status Laporan

1. **Pending**: Laporan baru yang belum ditinjau
2. **Processing**: Laporan sedang dalam proses investigasi
3. **Completed**: Laporan telah diselesaikan
4. **Rejected**: Laporan ditolak dengan alasan tertentu

## 📈 Analytics

Admin dapat melihat:
- Trend laporan bulanan
- Distribusi kategori laporan
- Statistik pengguna aktif
- Waktu rata-rata penyelesaian laporan

## 🚀 Pengembangan Selanjutnya

- [ ] Notifikasi email otomatis
- [ ] Chat real-time antara user dan admin
- [ ] Export to Excel/PDF
- [ ] API untuk mobile app
- [ ] Multi-language support
- [ ] Advanced reporting & analytics

## 📞 Support

Untuk pertanyaan atau bantuan teknis, hubungi:
- **Email**: support@spti.or.id
- **Phone**: 0800-1234-5678

## 📄 License

Copyright © 2025 E-Lapor SPTI. All rights reserved.
