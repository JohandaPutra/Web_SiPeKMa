# Entity Relationship Diagram - SIPEKMA

## 📋 Deskripsi

ERD (Entity Relationship Diagram) untuk database SIPEKMA dengan **16 tables** dan berbagai relationships.

---

## 🗄️ Database Information

| Item | Detail |
|------|--------|
| **DBMS** | MySQL 8.4 |
| **Database Name** | `db_sipekma_2` |
| **Charset** | utf8mb4 |
| **Collation** | utf8mb4_unicode_ci |
| **Total Tables** | 16 tables (8 core + 8 framework) |

---

## 📊 Tables Overview

### **Core Application Tables** (8 tables)

1. **roles** - Role definitions (6 roles)
2. **prodis** - Program Studi (15+ prodis)
3. **users** - User accounts (~50 users)
4. **kegiatans** - Kegiatan mahasiswa (~100+ records)
5. **approval_histories** - Approval audit trail (~200+ records)
6. **kegiatan_files** - File attachments (~150+ records)
7. **jenis_kegiatans** - Jenis kegiatan (8 types)
8. **jenis_pendanaans** - Jenis pendanaan (5 types)

### **Laravel Framework Tables** (8 tables)

9. **migrations** - Migration tracking
10. **password_reset_tokens** - Password reset tokens
11. **sessions** - User session storage
12. **cache** - Cache storage
13. **cache_locks** - Cache locking mechanism
14. **jobs** - Queue jobs
15. **job_batches** - Batched jobs
16. **failed_jobs** - Failed queue jobs

---

## 🔗 Key Relationships

### **1. User ↔ Role** (Many-to-One)
```
users.role_id → roles.id
```
- Setiap user memiliki 1 role
- 1 role dapat dimiliki banyak users

### **2. User ↔ Prodi** (Many-to-One)
```
users.prodi_id → prodis.id (nullable)
```
- User (kecuali Super Admin) belongs to 1 prodi
- 1 prodi dapat memiliki banyak users

### **3. User ↔ Kegiatan** (One-to-Many as Creator)
```
kegiatans.user_id → users.id
```
- Hima (user) membuat banyak kegiatan
- 1 kegiatan dibuat oleh 1 Hima

### **4. Kegiatan ↔ Prodi** (Many-to-One)
```
kegiatans.prodi_id → prodis.id
```
- Kegiatan belongs to 1 prodi
- 1 prodi memiliki banyak kegiatan

### **5. Kegiatan ↔ JenisKegiatan** (Many-to-One)
```
kegiatans.jenis_kegiatan_id → jenis_kegiatans.id
```
- Kegiatan memiliki 1 jenis (Seminar/Workshop/dll)

### **6. Kegiatan ↔ JenisPendanaan** (Many-to-One)
```
kegiatans.jenis_pendanaan_id → jenis_pendanaans.id
```
- Kegiatan memiliki 1 jenis pendanaan

### **7. Kegiatan ↔ ApprovalHistory** (One-to-Many)
```
approval_histories.kegiatan_id → kegiatans.id (CASCADE DELETE)
```
- 1 kegiatan memiliki banyak approval history records
- Audit trail untuk tracking approval

### **8. User ↔ ApprovalHistory** (One-to-Many as Approver)
```
approval_histories.approver_user_id → users.id
```
- 1 approver (Pembina/Kaprodi/Wadek) approve banyak kegiatan
- 1 approval dilakukan oleh 1 approver

### **9. Kegiatan ↔ KegiatanFile** (One-to-Many)
```
kegiatan_files.kegiatan_id → kegiatans.id (CASCADE DELETE)
```
- 1 kegiatan memiliki banyak files (Proposal, RAB, LPJ)
- 1 file belongs to 1 kegiatan

---

## 🎨 ERD Visualization

### **Cara Melihat ERD di dbdiagram.io**

1. Buka https://dbdiagram.io/d
2. Click **"Import"** → **"From DBML"**
3. Copy seluruh konten file `database-schema.dbml`
4. Paste di dialog import
5. Click **"Import"**
6. ERD akan ter-generate otomatis dengan layout yang rapi

**Export Options**:
- PNG (untuk laporan print)
- PDF (vector, scalable)
- SQL Script (untuk re-create database)

---

## 📋 Table Details

### **kegiatans** (Core Entity)

**Purpose**: Menyimpan data kegiatan mahasiswa dengan 4-stage lifecycle

**Key Columns**:
- `tahap`: enum('usulan', 'proposal', 'pendanaan', 'laporan')
- `status`: enum('draft', 'dikirim', 'disetujui', 'revisi', 'ditolak')
- `current_approver_role`: enum('pembina_hima', 'kaprodi', 'wadek_iii', 'completed')

**Indexes** (for performance):
- `idx_kegiatans_tahap_status` (composite untuk filter)
- `idx_kegiatans_approver` (untuk approval queue)
- `idx_kegiatans_user` (untuk filter by creator)
- `idx_kegiatans_prodi` (untuk filter by prodi)

---

### **approval_histories** (Audit Trail)

**Purpose**: Immutable log untuk tracking approval workflow

**Key Columns**:
- `approver_role`: enum('pembina_hima', 'kaprodi', 'wadek_iii')
- `action`: enum('disetujui', 'revisi', 'ditolak')
- `tahap`: Tahap kegiatan saat approval dilakukan

**Business Rule**: Record tidak boleh di-update/delete setelah created (audit trail)

---

### **kegiatan_files** (File Storage)

**Purpose**: Metadata file attachments untuk setiap tahap

**Key Columns**:
- `tahap`: enum('proposal', 'pendanaan', 'laporan')
  - Note: Usulan tidak perlu file
- `file_path`: Path relatif ke storage (`uploads/{tahap}/{filename}`)

**Unique Constraint**: `(kegiatan_id, tahap)` - 1 kegiatan = max 1 file per tahap

---

## 🔧 Database Conventions

### **Naming Conventions**
- Tables: plural, lowercase, snake_case (`kegiatans`, `approval_histories`)
- Columns: singular, lowercase, snake_case (`user_id`, `created_at`)
- Foreign keys: `{table_singular}_id` (`user_id`, `kegiatan_id`)
- Enum values: lowercase, snake_case (`pembina_hima`, `wadek_iii`)

### **Standard Columns**
Semua tables memiliki:
- `id` (bigint PK auto-increment)
- `created_at` (timestamp)
- `updated_at` (timestamp)

### **Soft Deletes**
Tidak menggunakan soft deletes (belum implemented), menggunakan hard delete dengan cascade.

---

## 📚 Referensi

- **Full Documentation**: `docs/DATABASE.md`
- **Migrations**: `database/migrations/`
- **Seeders**: `database/seeders/`
- **Models**: `app/Models/`

---

**Dibuat**: April 2026  
**Format**: DBML (Database Markup Language)  
**Tools**: dbdiagram.io, MySQL Workbench  
**Status**: ✅ Production-ready
