# 🎴 SIPEKMA Class Diagram - Quick Reference Card

**Print this page for quick reference while creating diagram in Lucid AI**

---

## 📊 ENTITIES SUMMARY (8 Tables)

| # | Entity | Fields | Key Relationships | Color |
|---|--------|--------|-------------------|-------|
| 1 | **User** | 9 | → Role, Prodi (1:1)<br>→ Kegiatan, ApprovalHistory, KegiatanFile (1:M) | 🔵 Blue |
| 2 | **Role** | 5 | → User (1:M) | 🔵 Blue |
| 3 | **Prodi** | 5 | → User, Kegiatan (1:M) | ⚪ Grey |
| 4 | **Kegiatan** ⭐ | 16 | → User, Prodi, JenisKegiatan, JenisPendanaan (M:1)<br>→ ApprovalHistory, KegiatanFile (1:M) | 🟠 Orange |
| 5 | **ApprovalHistory** | 10 | → Kegiatan, User (M:1) | 🟡 Yellow |
| 6 | **KegiatanFile** | 11 | → Kegiatan, User (M:1) | ⚪ Grey |
| 7 | **JenisKegiatan** | 4 | → Kegiatan (1:M) | 🟢 Green |
| 8 | **JenisPendanaan** | 4 | → Kegiatan (1:M) | 🟢 Green |

**Total Relationships:** 20 connections

---

## 🔑 ATTRIBUTES QUICK LIST

### User
```
- id: bigint PK
- name: string
- username: string UNIQUE
- email: string UNIQUE
- password: string
- role_id: bigint FK
- prodi_id: bigint FK
- created_at: timestamp
- updated_at: timestamp
```

### Role
```
- id: bigint PK
- name: string UNIQUE
- display_name: string
- created_at: timestamp
- updated_at: timestamp
```

### Prodi
```
- id: bigint PK
- kode: string UNIQUE
- nama_prodi: string
- created_at: timestamp
- updated_at: timestamp
```

### Kegiatan ⭐
```
- id: bigint PK
- user_id: bigint FK
- prodi_id: bigint FK
- nama_kegiatan: string
- deskripsi_kegiatan: text
- jenis_kegiatan_id: bigint FK
- tempat_kegiatan: string
- tanggal_mulai: date
- tanggal_akhir: date
- jenis_pendanaan_id: bigint FK
- total_anggaran: decimal(15,2)
- tahap: enum
- status: enum
- current_approver_role: enum
- created_at: timestamp
- updated_at: timestamp
```

### ApprovalHistory
```
- id: bigint PK
- kegiatan_id: bigint FK
- approver_user_id: bigint FK
- approver_role: enum
- action: enum
- comment: text
- tahap: enum
- approved_at: timestamp
- created_at: timestamp
- updated_at: timestamp
```

### KegiatanFile
```
- id: bigint PK
- kegiatan_id: bigint FK
- tahap: enum
- file_name: string
- file_path: string
- file_size: bigint
- file_type: string
- uploaded_by: bigint FK
- uploaded_at: timestamp
- created_at: timestamp
- updated_at: timestamp
```

### JenisKegiatan
```
- id: bigint PK
- nama_jenis: string UNIQUE
- created_at: timestamp
- updated_at: timestamp
```

### JenisPendanaan
```
- id: bigint PK
- nama_jenis: string UNIQUE
- created_at: timestamp
- updated_at: timestamp
```

---

## 🔗 RELATIONSHIPS TABLE

| # | From | Rel | To | Label | Card. |
|---|------|-----|----|----- |-------|
| 1 | User | → | Role | belongs to | 1:1 |
| 2 | User | → | Prodi | belongs to | 1:1 |
| 3 | User | → | Kegiatan | creates | 1:M |
| 4 | User | → | ApprovalHistory | approves | 1:M |
| 5 | User | → | KegiatanFile | uploads | 1:M |
| 6 | Role | → | User | has users | 1:M |
| 7 | Prodi | → | User | has users | 1:M |
| 8 | Prodi | → | Kegiatan | has kegiatans | 1:M |
| 9 | Kegiatan | → | User | created by | M:1 |
| 10 | Kegiatan | → | Prodi | in | M:1 |
| 11 | Kegiatan | → | JenisKegiatan | has type | M:1 |
| 12 | Kegiatan | → | JenisPendanaan | funded by | M:1 |
| 13 | Kegiatan | → | ApprovalHistory | has history | 1:M |
| 14 | Kegiatan | → | KegiatanFile | has files | 1:M |
| 15 | ApprovalHistory | → | Kegiatan | tracks | M:1 |
| 16 | ApprovalHistory | → | User | approved by | M:1 |
| 17 | KegiatanFile | → | Kegiatan | attached to | M:1 |
| 18 | KegiatanFile | → | User | uploaded by | M:1 |
| 19 | JenisKegiatan | → | Kegiatan | categorizes | 1:M |
| 20 | JenisPendanaan | → | Kegiatan | funds | 1:M |

**Notation:** 1:1 = One-to-One | 1:M = One-to-Many | M:1 = Many-to-One

---

## 📐 LAYOUT GUIDE

```
        ┌────────┐      ┌────────┐
        │  Role  │      │ Prodi  │
        └───┬────┘      └───┬────┘
            │              │
            └─────┬────────┘
                  │
            ┌─────▼─────┐
            │   User    │
            └─────┬─────┘
                  │
    ┌─────────────┼─────────────┐
    │             │             │
┌───▼────────┐    │    ┌────────▼───┐
│JenisKegiatan│   │    │JenisPendanaan│
└───┬────────┘    │    └────────┬───┘
    │       ┌─────▼──────┐      │
    └───────►  Kegiatan  ◄──────┘
            └─────┬──────┘
                  │
        ┌─────────┴──────────┐
        │                    │
┌───────▼──────┐    ┌────────▼─────┐
│ApprovalHistory│    │ KegiatanFile │
└──────────────┘    └──────────────┘
```

**Tiers:**
1. **Top**: Role, Prodi
2. **Second**: User
3. **Center**: Kegiatan (MAIN)
4. **Sides**: JenisKegiatan, JenisPendanaan
5. **Bottom**: ApprovalHistory, KegiatanFile

---

## 🎨 COLOR SCHEME

| Color | Hex Code | Entities | Meaning |
|-------|----------|----------|---------|
| 🔵 **Blue** | `#2196F3` | User, Role | User Management |
| 🟠 **Orange** | `#FF9800` | Kegiatan | Core Business Entity |
| 🟡 **Yellow** | `#FFC107` | ApprovalHistory | Audit/Log |
| 🟢 **Green** | `#4CAF50` | JenisKegiatan, JenisPendanaan | Master Data |
| ⚪ **Grey** | `#9E9E9E` | Prodi, KegiatanFile | Support |

---

## 📝 NOTES TO ADD

**Kegiatan:**
```
CORE ENTITY
4 Tahap Lifecycle:
  Usulan → Proposal → Pendanaan → Laporan

3 Level Approval:
  Pembina HIMA → Kaprodi → Wadek III
```

**ApprovalHistory:**
```
AUDIT TRAIL
- Immutable log
- Tracks approval workflow
- Required for compliance
```

**User:**
```
RBAC Actor
7 Roles:
  hima, pembina_hima, kaprodi,
  wadek_iii, admin, super_admin, guest
```

---

## ⚙️ ENUM VALUES

### Kegiatan.tahap
- `usulan`
- `proposal`
- `pendanaan`
- `laporan`

### Kegiatan.status
- `draft`
- `dikirim`
- `disetujui`
- `revisi`
- `ditolak`

### Kegiatan.current_approver_role
- `pembina_hima`
- `kaprodi`
- `wadek_iii`
- `completed`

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

## ✅ COMPLETION CHECKLIST

### Entities
- [ ] User (9 fields)
- [ ] Role (5 fields)
- [ ] Prodi (5 fields)
- [ ] Kegiatan (16 fields) ⭐
- [ ] ApprovalHistory (10 fields)
- [ ] KegiatanFile (11 fields)
- [ ] JenisKegiatan (4 fields)
- [ ] JenisPendanaan (4 fields)

### Relationships
- [ ] User connections (5)
- [ ] Role connections (1)
- [ ] Prodi connections (2)
- [ ] Kegiatan connections (8)
- [ ] ApprovalHistory connections (2)
- [ ] KegiatanFile connections (2)
- [ ] JenisKegiatan connections (1)
- [ ] JenisPendanaan connections (1)

### Styling
- [ ] All PK marked
- [ ] All FK marked
- [ ] UNIQUE constraints marked
- [ ] Colors applied
- [ ] Notes added
- [ ] Layout organized
- [ ] Cardinality notation correct

---

## 🚀 QUICK START

1. Open Lucid → New Document
2. Select **UML Class Diagram** template
3. Use **LUCID-AI-PROMPT.md** for auto-generation
   OR
4. Follow **04-class-diagram-LUCID-GUIDE.md** for manual
5. Import **sipekma-entities.csv** if available
6. Check against this reference card
7. Export as PNG/PDF

---

**Print-Friendly:** Yes | **Last Updated:** May 19, 2026 | **Page:** 1 of 1
