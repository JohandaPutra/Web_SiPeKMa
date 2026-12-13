# TL;DR: Class Diagram SIPEKMA

**Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa**  
**Framework:** Laravel 11 | **Database:** MySQL | **Pattern:** MVC + ORM (Eloquent)

---

## 🎯 Sistem Overview

SIPEKMA mengelola **workflow approval bertingkat** untuk kegiatan mahasiswa melalui 4 tahap lifecycle:
1. **Usulan** → 2. **Proposal** → 3. **Pendanaan** → 4. **Laporan**

Setiap tahap memerlukan **approval 3 level**:
- **Level 1**: Pembina HIMA
- **Level 2**: Kaprodi
- **Level 3**: Wadek III

---

## 📦 Core Entities (8 Tables)

### 1. **User** - Aktor Sistem
- **Role-based**: 7 roles (hima, pembina_hima, kaprodi, wadek_iii, super_admin, admin, guest)
- **Relationships**: belongs to Role, belongs to Prodi
- **Behavior**: has many Kegiatans (as creator), has many ApprovalHistories (as approver), has many KegiatanFiles (as uploader)

### 2. **Role** - RBAC Sistem
- **Purpose**: Define permissions & access control
- **Records**: 7 roles (fixed seed data)

### 3. **Prodi** - Program Studi
- **Purpose**: Organizational unit (Fakultas Ekonomi & Bisnis)
- **Records**: ~15 prodi
- **Relationships**: has many Users, has many Kegiatans

### 4. **Kegiatan** ⭐ **CORE ENTITY**
- **Purpose**: Main business object (usulan kegiatan mahasiswa)
- **Lifecycle**: 4 tahap (usulan → proposal → pendanaan → laporan)
- **Status**: draft, dikirim, disetujui, revisi, ditolak
- **Workflow**: Controlled by `current_approver_role` enum
- **Relationships**: 
  - belongs to User (creator)
  - belongs to Prodi
  - belongs to JenisKegiatan
  - belongs to JenisPendanaan
  - has many ApprovalHistories
  - has many KegiatanFiles

### 5. **ApprovalHistory** - Audit Trail
- **Purpose**: Immutable log of approval actions
- **Records**: Every approval/rejection/revision request
- **Key Fields**: approver_user_id, approver_role, action, comment, tahap, approved_at
- **Relationships**: belongs to Kegiatan, belongs to User (approver)

### 6. **KegiatanFile** - Document Management
- **Purpose**: Store files for each tahap (proposal PDF, RAB, LPJ)
- **Tahap**: proposal, pendanaan, laporan
- **Key Fields**: file_name, file_path, file_size, file_type, uploaded_by
- **Relationships**: belongs to Kegiatan, belongs to User (uploader)

### 7. **JenisKegiatan** - Master Data
- **Purpose**: Type of activity (Seminar, Workshop, Kompetisi, dll.)
- **Records**: ~8 types

### 8. **JenisPendanaan** - Master Data
- **Purpose**: Funding source (HIMA, Fakultas, Sponsor, dll.)
- **Records**: ~5 types

---

## 🔗 Relationships Summary

```
User (1) ──< (M) Kegiatan       [User creates many Kegiatans]
User (1) ──< (M) ApprovalHistory [User approves many Kegiatans]
User (1) ──< (M) KegiatanFile   [User uploads many Files]

Kegiatan (M) >── (1) User            [Kegiatan created by User]
Kegiatan (M) >── (1) Prodi           [Kegiatan belongs to Prodi]
Kegiatan (M) >── (1) JenisKegiatan   [Kegiatan has type]
Kegiatan (M) >── (1) JenisPendanaan  [Kegiatan funded by source]
Kegiatan (1) ──< (M) ApprovalHistory [Kegiatan has approval history]
Kegiatan (1) ──< (M) KegiatanFile    [Kegiatan has files]

Role (1) ──< (M) User  [Role defines User permissions]
Prodi (1) ──< (M) User [Prodi has many Users]

ApprovalHistory (M) >── (1) Kegiatan [History tracks Kegiatan]
ApprovalHistory (M) >── (1) User     [History approved by User]

KegiatanFile (M) >── (1) Kegiatan [File attached to Kegiatan]
KegiatanFile (M) >── (1) User     [File uploaded by User]
```

---

## 🎯 Key Business Logic

### Approval Workflow State Machine

```
Status Flow:
draft → dikirim → (disetujui | revisi | ditolak)
               ↓
           disetujui → next level or completed
               ↓
           revisi → back to draft
               ↓
           ditolak → TERMINATED
```

### Multi-Level Approval Logic

```php
current_approver_role progression:
pembina_hima → kaprodi → wadek_iii → completed
```

**Rules:**
- Setiap tahap HARUS melewati 3 approver (sequential)
- Jika **disetujui** di level N → proceed to level N+1
- Jika **revisi** → kembali ke Hima untuk perbaikan
- Jika **ditolak** → workflow terminated
- Jika **completed** (all 3 approved) → bisa lanjut ke tahap berikutnya

### Tahap Lifecycle

| Tahap | File Required | Approval Level |
|-------|---------------|----------------|
| **Usulan** | - (data only) | Pembina → Kaprodi → Wadek |
| **Proposal** | Proposal PDF | Pembina → Kaprodi → Wadek |
| **Pendanaan** | RAB Excel/PDF | Pembina → Kaprodi → Wadek |
| **Laporan** | LPJ PDF | Pembina → Kaprodi → Wadek |

---

## 🔑 Key Methods (Behavior)

### User Model
```php
hasRole(string $roleName): bool     // Check if user has specific role
isHima(): bool                      // Check if role = hima
isPembina(): bool                   // Check if role = pembina_hima
isKaprodi(): bool                   // Check if role = kaprodi
isWadek(): bool                     // Check if role = wadek_iii
isSuperAdmin(): bool                // Check if role = super_admin
isRegularAdmin(): bool              // Check if role = admin
```

### Kegiatan Model
```php
getStatusBadgeAttribute(): string        // Return Bootstrap badge class
getTahapBadgeAttribute(): string         // Return Bootstrap badge class
getFileByTahap(string $tahap): ?KegiatanFile  // Get latest file for tahap
```

### ApprovalHistory Model
```php
getActionBadgeAttribute(): string   // Return badge color (success/warning/danger)
```

### KegiatanFile Model
```php
getFileSizeFormattedAttribute(): string  // Convert bytes to MB/KB/Bytes
```

---

## 🎨 Enum Values

### Kegiatan.tahap
- `usulan`
- `proposal`
- `pendanaan`
- `laporan`

### Kegiatan.status
- `draft` (belum dikirim)
- `dikirim` (waiting approval)
- `disetujui` (approved by current level)
- `revisi` (need revision)
- `ditolak` (rejected)

### Kegiatan.current_approver_role
- `pembina_hima`
- `kaprodi`
- `wadek_iii`
- `completed` (all approved)

### ApprovalHistory.approver_role
- `pembina_hima`
- `kaprodi`
- `wadek_iii`

### ApprovalHistory.action
- `disetujui`
- `revisi`
- `ditolak`

### KegiatanFile.tahap
- `proposal`
- `pendanaan`
- `laporan`

---

## 📊 Database Schema Quick Reference

| Table | Primary Key | Foreign Keys | Indexes |
|-------|-------------|--------------|---------|
| users | id | role_id, prodi_id | email, username |
| roles | id | - | name |
| prodis | id | - | kode |
| kegiatans | id | user_id, prodi_id, jenis_kegiatan_id, jenis_pendanaan_id | status, tahap, current_approver_role |
| approval_histories | id | kegiatan_id, approver_user_id | kegiatan_id, approver_user_id |
| kegiatan_files | id | kegiatan_id, uploaded_by | kegiatan_id, tahap |
| jenis_kegiatans | id | - | nama_jenis |
| jenis_pendanaans | id | - | nama_jenis |

---

## 🔐 Access Control Matrix

| Actor | Create Usulan | Submit | Approve | Manage Master | Manage Users |
|-------|---------------|--------|---------|---------------|--------------|
| **Hima** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Pembina** | ❌ | ❌ | ✅ (Level 1) | ❌ | ❌ |
| **Kaprodi** | ❌ | ❌ | ✅ (Level 2) | ❌ | ❌ |
| **Wadek III** | ❌ | ❌ | ✅ (Level 3) | ✅ | ✅ |
| **Super Admin** | ✅ | ✅ | ✅ (All) | ✅ | ✅ |

---

## 📌 Design Patterns Used

1. **Repository Pattern**: Via Eloquent ORM
2. **Active Record Pattern**: Models inherit from Eloquent Model
3. **Observer Pattern**: Model events (creating, updating, deleting)
4. **Factory Pattern**: Database seeders & factories
5. **State Machine**: Kegiatan status/tahap progression
6. **Role-Based Access Control (RBAC)**: Via Role model

---

## 🚀 How to Use This TL;DR for AI

**Prompt Template:**
```
Saya punya sistem SIPEKMA dengan class diagram berikut:
[Paste TL;DR content atau link ke file PlantUML]

Context: SIPEKMA adalah sistem workflow approval untuk kegiatan mahasiswa 
dengan 4 tahap (usulan → proposal → pendanaan → laporan) dan 
3 level approver (Pembina → Kaprodi → Wadek).

Task: [Your specific request]
- Generate code for [feature]
- Explain relationship between [Entity A] and [Entity B]
- Create migration for [new feature]
- Validate business logic for [scenario]
```

---

## 📚 Related Documentation

- **Full Class Diagram**: `04-class-diagram.puml`
- **ERD**: `DATABASE.md` (in docs/)
- **Use Case**: `01-use-case-improved.mmd`
- **API Routes**: `API-ROUTES.md`
- **Architecture**: `ARCHITECTURE.md`

---

**Generated:** May 18, 2026  
**Version:** 1.0.0  
**Last Updated:** Initial creation
