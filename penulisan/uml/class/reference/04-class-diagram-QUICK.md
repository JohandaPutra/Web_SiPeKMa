# 📝 Class Diagram SIPEKMA - Quick Reference

**One-Pager untuk AI Assistant**

---

## System: SIPEKMA (Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa)

**Tech:** Laravel 11 + MySQL | **Pattern:** MVC + Eloquent ORM

---

## 🎯 Core Concept

**Workflow approval 3-level untuk kegiatan mahasiswa dengan 4 tahap lifecycle**

```
Tahap: Usulan → Proposal → Pendanaan → Laporan
Approvers: Pembina HIMA → Kaprodi → Wadek III
Status: draft → dikirim → (disetujui | revisi | ditolak)
```

---

## 📦 8 Entities

1. **User** - Actors (7 roles: hima, pembina, kaprodi, wadek, admin, super_admin, guest)
2. **Role** - RBAC definition
3. **Prodi** - Program Studi (organizational unit)
4. **Kegiatan** ⭐ - Main entity (kegiatan mahasiswa with workflow)
5. **ApprovalHistory** - Audit trail (immutable log)
6. **KegiatanFile** - Document storage (proposal, RAB, LPJ)
7. **JenisKegiatan** - Master data (type of activity)
8. **JenisPendanaan** - Master data (funding source)

---

## 🔗 Relationships

```
User (1) ──< (M) Kegiatan, ApprovalHistory, KegiatanFile
Role (1) ──< (M) User
Prodi (1) ──< (M) User, Kegiatan
JenisKegiatan (1) ──< (M) Kegiatan
JenisPendanaan (1) ──< (M) Kegiatan
Kegiatan (1) ──< (M) ApprovalHistory, KegiatanFile
```

---

## ⚙️ Key Enums

**Kegiatan:**
- `tahap`: usulan | proposal | pendanaan | laporan
- `status`: draft | dikirim | disetujui | revisi | ditolak
- `current_approver_role`: pembina_hima | kaprodi | wadek_iii | completed

**ApprovalHistory:**
- `action`: disetujui | revisi | ditolak
- `approver_role`: pembina_hima | kaprodi | wadek_iii

**KegiatanFile:**
- `tahap`: proposal | pendanaan | laporan

---

## 🎯 Business Rules

1. **Sequential Approval**: Setiap tahap HARUS disetujui 3 level (pembina → kaprodi → wadek)
2. **State Machine**: 
   - `disetujui` → next level
   - `revisi` → back to draft
   - `ditolak` → terminated
3. **File Required**: Tahap proposal/pendanaan/laporan wajib upload file
4. **Immutable History**: ApprovalHistory tidak bisa diedit/dihapus

---

## 🔐 Access Control

| Role | Create | Submit | Approve L1 | Approve L2 | Approve L3 | Admin |
|------|--------|--------|------------|------------|------------|-------|
| Hima | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Pembina | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Kaprodi | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ |
| Wadek | ❌ | ❌ | ❌ | ❌ | ✅ | ✅ |

---

## 📊 Database Foreign Keys

```sql
users: role_id → roles, prodi_id → prodis
kegiatans: user_id → users, prodi_id → prodis, 
           jenis_kegiatan_id → jenis_kegiatans, 
           jenis_pendanaan_id → jenis_pendanaans
approval_histories: kegiatan_id → kegiatans, approver_user_id → users
kegiatan_files: kegiatan_id → kegiatans, uploaded_by → users
```

---

## 🎨 Key Methods

**User:** `hasRole()`, `isHima()`, `isPembina()`, `isKaprodi()`, `isWadek()`  
**Kegiatan:** `getStatusBadgeAttribute()`, `getTahapBadgeAttribute()`, `getFileByTahap()`  
**ApprovalHistory:** `getActionBadgeAttribute()`  
**KegiatanFile:** `getFileSizeFormattedAttribute()`

---

## 📁 Files

- **Full Diagram**: `04-class-diagram.puml` (PlantUML)
- **Detailed TL;DR**: `04-class-diagram-TLDR.md`
- **This Quick Ref**: `04-class-diagram-QUICK.md`

---

**Use for:** AI prompts, documentation, onboarding, quick reference during development
