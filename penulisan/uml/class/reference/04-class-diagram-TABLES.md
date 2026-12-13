# Class Diagram SIPEKMA - Entities & Relations Only

**Version:** Entities-Only (No Methods)  
**Purpose:** Clean entity relationship for documentation/AI consumption

---

## 📦 8 Core Tables

### 1. **users**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| name | string | |
| username | string | UNIQUE |
| email | string | UNIQUE |
| password | string | |
| role_id | bigint | FOREIGN KEY → roles.id |
| prodi_id | bigint | FOREIGN KEY → prodis.id |
| created_at | timestamp | |
| updated_at | timestamp | |

### 2. **roles**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| name | string | UNIQUE |
| display_name | string | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 3. **prodis**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| kode | string | UNIQUE |
| nama_prodi | string | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 4. **kegiatans** ⭐ (Core Entity)
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| user_id | bigint | FOREIGN KEY → users.id |
| prodi_id | bigint | FOREIGN KEY → prodis.id |
| nama_kegiatan | string | |
| deskripsi_kegiatan | text | |
| jenis_kegiatan_id | bigint | FOREIGN KEY → jenis_kegiatans.id |
| tempat_kegiatan | string | |
| tanggal_mulai | date | |
| tanggal_akhir | date | |
| jenis_pendanaan_id | bigint | FOREIGN KEY → jenis_pendanaans.id |
| total_anggaran | decimal(15,2) | |
| tahap | enum | usulan, proposal, pendanaan, laporan |
| status | enum | draft, dikirim, disetujui, revisi, ditolak |
| current_approver_role | enum | pembina_hima, kaprodi, wadek_iii, completed |
| created_at | timestamp | |
| updated_at | timestamp | |

### 5. **approval_histories**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| kegiatan_id | bigint | FOREIGN KEY → kegiatans.id |
| approver_user_id | bigint | FOREIGN KEY → users.id |
| approver_role | enum | pembina_hima, kaprodi, wadek_iii |
| action | enum | disetujui, revisi, ditolak |
| comment | text | |
| tahap | enum | usulan, proposal, pendanaan, laporan |
| approved_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 6. **kegiatan_files**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| kegiatan_id | bigint | FOREIGN KEY → kegiatans.id |
| tahap | enum | proposal, pendanaan, laporan |
| file_name | string | |
| file_path | string | |
| file_size | bigint | |
| file_type | string | |
| uploaded_by | bigint | FOREIGN KEY → users.id |
| uploaded_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 7. **jenis_kegiatans**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| nama_jenis | string | UNIQUE |
| created_at | timestamp | |
| updated_at | timestamp | |

### 8. **jenis_pendanaans**
| Column | Type | Constraint |
|--------|------|------------|
| id | bigint | PRIMARY KEY |
| nama_jenis | string | UNIQUE |
| created_at | timestamp | |
| updated_at | timestamp | |

---

## 🔗 Relationships Matrix

| From Table | Relationship | To Table | Type | Description |
|------------|--------------|----------|------|-------------|
| **users** | belongs to | roles | 1:1 | User has one Role |
| **users** | belongs to | prodis | 1:1 | User belongs to one Prodi |
| **users** | has many | kegiatans | 1:M | User creates many Kegiatans |
| **users** | has many | approval_histories | 1:M | User approves many Kegiatans |
| **users** | has many | kegiatan_files | 1:M | User uploads many Files |
| **roles** | has many | users | 1:M | Role assigned to many Users |
| **prodis** | has many | users | 1:M | Prodi has many Users |
| **prodis** | has many | kegiatans | 1:M | Prodi has many Kegiatans |
| **kegiatans** | belongs to | users | M:1 | Kegiatan created by User |
| **kegiatans** | belongs to | prodis | M:1 | Kegiatan belongs to Prodi |
| **kegiatans** | belongs to | jenis_kegiatans | M:1 | Kegiatan has type |
| **kegiatans** | belongs to | jenis_pendanaans | M:1 | Kegiatan has funding source |
| **kegiatans** | has many | approval_histories | 1:M | Kegiatan has approval history |
| **kegiatans** | has many | kegiatan_files | 1:M | Kegiatan has files |
| **approval_histories** | belongs to | kegiatans | M:1 | History tracks Kegiatan |
| **approval_histories** | belongs to | users | M:1 | History approved by User |
| **kegiatan_files** | belongs to | kegiatans | M:1 | File attached to Kegiatan |
| **kegiatan_files** | belongs to | users | M:1 | File uploaded by User |
| **jenis_kegiatans** | has many | kegiatans | 1:M | Type categorizes Kegiatans |
| **jenis_pendanaans** | has many | kegiatans | 1:M | Funding source for Kegiatans |

---

## 📊 Cardinality Notation

```
1:1  = One-to-One
1:M  = One-to-Many
M:1  = Many-to-One
M:M  = Many-to-Many (not used in this system)
```

---

## 🔑 Foreign Keys Summary

```sql
-- users table
role_id → roles(id)
prodi_id → prodis(id)

-- kegiatans table
user_id → users(id)
prodi_id → prodis(id)
jenis_kegiatan_id → jenis_kegiatans(id)
jenis_pendanaan_id → jenis_pendanaans(id)

-- approval_histories table
kegiatan_id → kegiatans(id)
approver_user_id → users(id)

-- kegiatan_files table
kegiatan_id → kegiatans(id)
uploaded_by → users(id)
```

---

## 📝 Notes

- **RBAC**: 7 roles (hima, pembina_hima, kaprodi, wadek_iii, admin, super_admin, guest)
- **Lifecycle**: 4 tahap (usulan → proposal → pendanaan → laporan)
- **Workflow**: 3 level approval (Pembina HIMA → Kaprodi → Wadek III)
- **Audit Trail**: approval_histories is immutable log
- **File Management**: Files required for tahap proposal, pendanaan, laporan

---

**Files:**
- [04-class-diagram.mmd](04-class-diagram.mmd) - Mermaid diagram (visual)
- [04-class-diagram-entities.mmd](04-class-diagram-entities.mmd) - Duplicate (backup)
- [04-class-diagram-TABLES.md](04-class-diagram-TABLES.md) - This file (text reference)
