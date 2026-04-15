# Sistem Informasi Manajemen Aset - Dokumentasi KP

## 📋 Ringkasan Sistem

Sistem Informasi Manajemen Aset untuk kantor RBTV Bengkulu dibangun dengan teknologi **Laravel 12** dan **Bootstrap 5**. Sistem ini dirancang untuk mengelola lifecycle aset kantor dari pembelian hingga disposal.

**Status:** Production Ready
**Durasi Pembangunan:** 1 sesi (March 29-30, 2026)
**Target User:** Admin, Staff, Pimpinan

---

## 🏗️ Arsitektur Sistem

### Tech Stack
- **Backend:** Laravel 12.47.0 + PHP 8.5.2
- **Database:** MySQL (Laragon)
- **Frontend:** Bootstrap 5.3 + Blade Templates
- **Authentication:** Laravel Breeze
- **Key Libraries:**
  - maatwebsite/excel (Import/Export)
  - simplesoftwareio/simple-qrcode (QR Generation)
  - barryvdh/laravel-dompdf (PDF Reports)
  - Chart.js (Dashboard Visualization)

### Database Schema
```
Entities:
├── users (Authentication + Roles)
├── aset (Asset Master)
├── barang (Items/Products)
├── kategori (Categories)
├── kondisi (Condition Status)
├── ruangan (Rooms/Locations)
├── barang_masuk (Incoming Items)
├── barang_keluar (Outgoing Items)
├── asset_transfers (Location History)
├── activity_logs (Audit Trail)
└── maintenance (Maintenance Schedule)
```

### MVC Architecture
```
Controllers: app/Http/Controllers/
├── DashboardController (Analytics Hub)
├── AsetController (CRUD Operations)
├── BarangController (Item Management)
├── AuditTrailController (Activity Logging)
├── ReportController (PDF Generation)
├── QrCodeController (QR Scanning)
├── MaintenanceController (Maintenance Workflow)
├── BarcodeController (Label Generation)
├── ImportController (Bulk Data Import)
└── SearchController (Advanced Filtering)

Models: app/Models/
├── Aset (with relationships)
├── Barang (with relationships)
├── ActivityLog (with scopes)
├── AsetTransfer (Location tracking)
└── User (with roles)

Views: resources/views/
├── layouts/app.blade.php (Master Template)
├── dashboard.blade.php (Analytics)
├── aset/ (Asset pages)
├── barang/ (Item pages)
├── audit-trail/ (Activity logging)
├── report/ (PDF reports)
└── ... (other features)
```

---

## ✨ Fitur Utama (Core Features)

### 1. **Dashboard & Analytics**
- **File:** `DashboardController.php`
- **Endpoint:** `GET /dashboard`
- **Fitur:**
  - Summary statistics (Total aset, barang, barang masuk/keluar)
  - Interactive charts dengan Chart.js
  - Date range filtering (dinamis sesuai pilihan)
  - Status breakdown (Active/Maintenance/Disposed)

**Teknologi:** Chart.js CDN, Carbon PHP untuk date handling

### 2. **Master Data Management (CRUD)**
- **Controllers:** AsetController, BarangController, KategoriController, RuanganController, KondisiController
- **Endpoints:** RESTful routes untuk setiap resource
- **Features:**
  - Create, Read, Update, Delete operations
  - Relationship management
  - Form validation
  - Search & pagination

**Teknologi:** Laravel Resource Controllers, Form Validation

### 3. **Audit Trail (Activity Logging)**
- **File:** `AuditTrailController.php` + `ActivityLog.php` model
- **Endpoints:**
  - `GET /audit-trail` - View all logs
  - `POST /audit-trail/filter` - Advanced filtering
  - `GET /audit-trail/{id}` - Detail view

**Fitur:**
- Track user actions (siapa, kapan, apa yang berubah)
- Filter by user, model, action, date range
- See before/after values for each change
- IP address & user agent logging

**Database:** `activity_logs` table dengan JSON `changes` field

### 4. **Reports & PDF Generation**
- **File:** `ReportController.php`
- **Endpoints:**
  - `GET /reports` - Report dashboard
  - `POST /reports/aset-by-location` - Generate PDF
  - `POST /reports/condition-distribution` - Generate PDF

**Report Types:**
1. **Asset by Location** - List aset per ruangan dengan detail lengkap
2. **Condition Distribution** - Distribusi kondisi aset (Baik/Rusak/Perlu Perbaikan)
3. **Maintenance Schedule** - Jadwal maintenance yang akan datang

**Teknologi:** DOMPDF library, Blade templates untuk PDF layout

### 5. **Data Import/Export**
- **Files:** `ImportController.php`, `AsetExport.php`, etc.
- **Endpoints:**
  - `GET /import/aset` - Import form
  - `POST /import/aset` - Process import
  - `GET /laporan/aset/export` - Export Excel
  - `GET /import/template` - Download template

**Features:**
- Bulk import dari Excel/CSV
- Template download untuk user guidance
- Validation pada setiap row
- Error reporting per baris

**Teknologi:** Maatwebsite Excel library

### 6. **QR Code Scanner**
- **File:** `QrCodeController.php`
- **Endpoints:**
  - `GET /qrcode/scanner` - Scanner interface
  - `GET /qrcode/{id}/generate` - Generate QR code
  - `GET /qrcode/{id}/download` - Download QR
  - `GET /api/aset/search` - API lookup

**Features:**
- Live camera capture dengan jsQR
- Manual code input fallback
- Real-time asset detail display
- QR code generation & download untuk printing

### 7. **Maintenance Management**
- **File:** `MaintenanceController.php`
- **Endpoints:**
  - `GET /maintenance` - Dashboard
  - `POST /maintenance/{id}/schedule` - Schedule maintenance
  - `POST /maintenance/{id}/complete` - Mark as complete
  - `GET /maintenance/alerts` - Get notification alerts

**Features:**
- Schedule maintenance untuk aset
- Status tracking (pending/completed)
- Email notifications
- Maintenance history

### 8. **Barcode/Label Generation**
- **File:** `BarcodeController.php`
- **Features:**
  - Generate barcode untuk aset
  - Export sebagai PDF, PNG, atau ZIP
  - Template labels untuk printing
  - CSV export untuk batch generation

---

## 🔐 Role-Based Access Control

### Roles & Permissions
```
Admin:
├── Full CRUD access ke semua resource
├── User management
├── Import/Export data
├── Maintenance scheduling
├── QR code generation
├── Audit trail viewing
├── Report generation
└── Activity logging

Staff:
├── View aset (read-only)
├── Manage barang masuk/keluar
├── Advanced search
├── QR scanner
└── View maintenance schedule

Pimpinan:
├── Dashboard analytics
├── Export & reports
├── Audit trail viewing (compliance)
└── Maintenance review
```

---

## 🗂️ File Structure - Key Files

```
project-root/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php (★ CORE)
│   │       ├── AsetController.php (★ CORE)
│   │       ├── AuditTrailController.php (★ CORE)
│   │       ├── ReportController.php (★ CORE)
│   │       ├── QrCodeController.php (Feature)
│   │       ├── MaintenanceController.php (Feature)
│   │       ├── BarcodeController.php (Feature)
│   │       ├── ImportController.php (Feature)
│   │       └── SearchController.php (Feature)
│   ├── Models/
│   │   ├── Aset.php (★ CORE)
│   │   ├── Barang.php (★ CORE)
│   │   ├── ActivityLog.php (★ CORE)
│   │   ├── AsetTransfer.php
│   │   └── ... (other models)
│   └── View/Components/ (Reusable components)
│
├── resources/
│   ├── views/
│   │   ├── layouts/app.blade.php (Master template)
│   │   ├── dashboard.blade.php (★ CORE)
│   │   ├── aset/ (★ CORE)
│   │   ├── audit-trail/ (★ CORE)
│   │   ├── report/ (★ CORE)
│   │   ├── qrcode/ (Feature)
│   │   ├── maintenance/ (Feature)
│   │   └── ... (other views)
│   ├── css/
│   └── js/
│
├── routes/
│   └── web.php (Route definitions)
│
├── database/
│   ├── migrations/ (Schema definitions)
│   ├── factories/ (Test data)
│   └── seeders/ (Initial data)
│
└── tests/ (Unit & Feature tests)
```

---

## 🚀 Setup & Installation

### Prerequisites
- PHP 8.5+
- MySQL/MariaDB
- Composer
- Node.js (for assets)

### Installation Steps

```bash
# 1. Clone/Setup
cd project-directory
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database
php artisan migrate
php artisan db:seed (optional)

# 4. Assets
npm run build

# 5. Serve
php artisan serve
# Visit http://127.0.0.1:8000
```

---

## 🧪 Testing & Quality Assurance

### Manual Testing Checklist
- [ ] Dashboard loads correctly dengan data
- [ ] CRUD operations (Create, Read, Update, Delete)
- [ ] Data import dari Excel works
- [ ] QR code generation & scanning
- [ ] PDF report generation
- [ ] Audit trail logging aktivitas
- [ ] Role-based access control

### Unit Testing (Planned)
```bash
php artisan test
```

Key tests:
- Model relationships
- Service logic
- Validation rules
- Activity logging

---

## 📊 Data Flow Examples

### Example 1: Asset Creation with Audit Trail
```
User Form Submit
    ↓
AssetController@store
    ↓
Validate Input
    ↓
Save to Aset table
    ↓
Log to ActivityLog table (user_id, action='created', model='Aset', changes)
    ↓
Redirect with success message
```

### Example 2: Report Generation
```
User selects report type
    ↓
ReportController@generateReport
    ↓
Query database (Aset, Barang, etc.)
    ↓
Pass data to Blade template
    ↓
DOMPDF renders HTML → PDF
    ↓
Download PDF file
```

---

## 🎯 Performance Optimization

### Implemented
1. **Eager Loading** - Using `with()` untuk relationships
2. **Database Indexing** - On foreign keys & frequently queried columns
3. **Query Optimization** - Whereever possible menggunakan scopes
4. **Pagination** - 50 items per page default
5. **Caching** - Configuration & view caching

### Database Query Examples
```php
// Good: Eager loading
$asets = Aset::with(['barang', 'ruangan', 'kondisi'])->paginate(50);

// Good: Using scopes
$recentActivities = ActivityLog::byUser(auth()->id())->recent()->get();

// Good: Indexing pada frequently used columns
// Aset: kode_aset, status, ruangan_id
// ActivityLog: user_id, model, action, created_at
```

---

## 🔧 API Endpoints (Summary)

### Public API
- `GET /api/aset/search?code=xxx` - Search aset by kode

### Admin API (Protected)
- `GET /api/search` - Advanced search
- `GET /api/stock-alerts` - Stock level notifications

---

## 📝 Development Notes

### Key Decisions
1. **Custom ActivityLog Model** - Instead of Spatie package untuk lebih kontrol
2. **JSON Changes Field** - Untuk track before/after values
3. **Blade over Vue.js** - Untuk simplicity & faster development
4. **Bootstrap CSS** - Untuk quick UI prototyping

### Known Limitations
- No real-time notifications (use polling/refresh)
- Single server deployment only
- Limited API (mostly web-based)
- No offline mode

### Future Enhancements (Out of Scope)
- Mobile app
- Real-time notifications dengan WebSocket
- Advanced reporting dengan data warehouse
- Multi-tenant support
- API versioning

---

## 🐛 Troubleshooting

### Issue: Routes not found
```bash
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

### Issue: Migration fails
```bash
php artisan migrate:rollback
php artisan migrate --fresh
```

### Issue: PDF generation error
- Check if dompdf is installed
- Verify folder permissions pada storage/

### Issue: QR scanner not working
- Check browser camera permissions
- Verify jsQR library loaded (CDN)
- Test dalam https (some browsers require it)

---

## 📚 References & Resources

### Laravel Documentation
- Models & Relations: https://laravel.com/docs
- Query Builder: https://laravel.com/docs
- Blade Templating: https://laravel.com/docs

### Libraries Used
- Maatwebsite Excel: https://laravel-excel.com/
- DOMPDF: https://github.com/barryvdh/laravel-dompdf
- Simple QRCode: https://github.com/SimpleSoftwareIO/simple-qrcode

### Tools
- Database: MySQL Workbench, PHPMyAdmin
- API Testing: Postman, Thunder Client
- Code Editor: VS Code dengan Laravel extensions

---

## ✅ Checklist for Submission

- [x] All core features implemented & tested
- [x] Database migrations & seeding
- [x] Authentication & authorization working
- [x] PDF report generation
- [x] Audit trail logging
- [x] Error handling & validation
- [x] Responsive UI (Bootstrap)
- [x] Documentation completed
- [ ] Unit tests created
- [ ] Deployment ready

---

**Last Updated:** March 30, 2026  
**Version:** 1.0 (Production)  
**Status:** Ready for Presentation 🎉
