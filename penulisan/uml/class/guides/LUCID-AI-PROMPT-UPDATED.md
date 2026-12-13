# 🎯 PROMPT UNTUK LUCID AI - SIPEKMA CLASS DIAGRAM (UPDATED)

**Version:** 2.0 - Compliant dengan Standar Skripsi UML  
**Updates:** ✅ Visibility Modifier | ✅ Lowercase Types | ✅ Methods | ✅ Specific Multiplicity

---

## ⚠️ CRITICAL FORMATTING RULES

Diagram HARUS memenuhi:
1. ✅ **Visibility Modifier**: `-` untuk atribut (private), `+` untuk method (public)
2. ✅ **Data Types**: Lowercase semua (varchar, bigint, datetime, text, decimal, enum)
3. ✅ **Multiplicity**: Spesifik `1`, `0..*`, `1..*` (BUKAN hanya `*`)
4. ✅ **Relationship Labels**: Kata kerja Bahasa Inggris pada setiap garis
5. ✅ **Class Structure**: 3 sections (ClassName | Attributes | Methods)

---

## 📋 Prompt Version 1: Complete & Detailed (RECOMMENDED)

```
Create a UML Class Diagram for SIPEKMA (Student Activity Management System) following STRICT UML standards:

MANDATORY FORMATTING:
- Prefix ALL attributes with MINUS (-) for private visibility
- Prefix ALL methods with PLUS (+) for public visibility
- Use lowercase for ALL data types: varchar, bigint, datetime, text, decimal, enum
- Use specific multiplicity: 1, 0..*, 1..* (NEVER just *)
- Add English verb labels on ALL relationship lines
- Structure each class: ClassName | Attributes (-) | Methods (+)

═══════════════════════════════════════════════
CLASS 1: User
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- name: varchar(255)
- username: varchar(255) {unique}
- email: varchar(255) {unique}
- password: varchar(255)
- role_id: bigint {FK}
- prodi_id: bigint {FK}
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ login(email: varchar, password: varchar): boolean
+ logout(): void
+ hasRole(roleName: varchar): boolean
+ isHima(): boolean
+ isPembina(): boolean
+ isKaprodi(): boolean
+ isWadek(): boolean

Note: RBAC Actor with 7 roles

═══════════════════════════════════════════════
CLASS 2: Role
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- name: varchar(100) {unique}
- display_name: varchar(255)
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ assignToUser(userId: bigint): boolean
+ getUserCount(): integer
+ hasPermission(permission: varchar): boolean

═══════════════════════════════════════════════
CLASS 3: Prodi
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- kode: varchar(50) {unique}
- nama_prodi: varchar(255)
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ getUserList(): collection
+ getKegiatanList(): collection
+ getTotalKegiatan(): integer

═══════════════════════════════════════════════
CLASS 4: Kegiatan [MAIN ENTITY - HIGHLIGHT IN ORANGE]
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- user_id: bigint {FK}
- prodi_id: bigint {FK}
- nama_kegiatan: varchar(255)
- deskripsi_kegiatan: text
- jenis_kegiatan_id: bigint {FK}
- tempat_kegiatan: varchar(255)
- tanggal_mulai: date
- tanggal_akhir: date
- jenis_pendanaan_id: bigint {FK}
- total_anggaran: decimal(15,2)
- tahap: enum(usulan, proposal, pendanaan, laporan)
- status: enum(draft, dikirim, disetujui, revisi, ditolak)
- current_approver_role: enum(pembina_hima, kaprodi, wadek_iii, completed)
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ submit(): boolean
+ approve(approverUserId: bigint): boolean
+ reject(approverUserId: bigint, reason: text): boolean
+ requestRevision(comment: text): boolean
+ getStatusBadge(): varchar
+ canBeApproved(): boolean

Note: CORE ENTITY with 4-stage lifecycle and 3-level approval

═══════════════════════════════════════════════
CLASS 5: ApprovalHistory [HIGHLIGHT IN YELLOW]
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- kegiatan_id: bigint {FK}
- approver_user_id: bigint {FK}
- approver_role: enum(pembina_hima, kaprodi, wadek_iii)
- action: enum(disetujui, revisi, ditolak)
- comment: text
- tahap: enum(usulan, proposal, pendanaan, laporan)
- approved_at: datetime
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ record(kegiatanId: bigint, action: varchar): boolean
+ getActionLabel(): varchar
+ getActionBadge(): varchar
+ getTimeline(): collection

Note: AUDIT TRAIL - Immutable log

═══════════════════════════════════════════════
CLASS 6: KegiatanFile
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- kegiatan_id: bigint {FK}
- tahap: enum(proposal, pendanaan, laporan)
- file_name: varchar(255)
- file_path: varchar(500)
- file_size: bigint
- file_type: varchar(100)
- uploaded_by: bigint {FK}
- uploaded_at: datetime
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ upload(filePath: varchar): boolean
+ delete(): boolean
+ download(): file
+ getFileSizeFormatted(): varchar
+ validateFileType(): boolean

═══════════════════════════════════════════════
CLASS 7: JenisKegiatan [HIGHLIGHT IN GREEN]
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- nama_jenis: varchar(255) {unique}
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ create(namaJenis: varchar): boolean
+ update(namaJenis: varchar): boolean
+ delete(): boolean
+ getKegiatanCount(): integer

═══════════════════════════════════════════════
CLASS 8: JenisPendanaan [HIGHLIGHT IN GREEN]
═══════════════════════════════════════════════
Attributes (Private):
- id: bigint {PK}
- nama_jenis: varchar(255) {unique}
- created_at: datetime
- updated_at: datetime

Methods (Public):
+ create(namaJenis: varchar): boolean
+ update(namaJenis: varchar): boolean
+ delete(): boolean
+ getKegiatanCount(): integer

═══════════════════════════════════════════════
RELATIONSHIPS (20 connections with LABELS & MULTIPLICITY)
═══════════════════════════════════════════════

1. User (1) ──["belongs to"]──> (1) Role
2. User (1) ──["belongs to"]──> (1) Prodi
3. User (1) ──["creates"]──────> (0..*) Kegiatan
4. User (1) ──["approves"]─────> (0..*) ApprovalHistory
5. User (1) ──["uploads"]──────> (0..*) KegiatanFile

6. Role (1) ──["has"]──────────> (0..*) User

7. Prodi (1) ─["has"]──────────> (0..*) User
8. Prodi (1) ─["owns"]─────────> (0..*) Kegiatan

9. Kegiatan (0..*) ──["created by"]────> (1) User
10. Kegiatan (0..*) ──["belongs to"]────> (1) Prodi
11. Kegiatan (0..*) ──["categorized by"]> (1) JenisKegiatan
12. Kegiatan (0..*) ──["funded by"]─────> (1) JenisPendanaan
13. Kegiatan (1) ────["has"]────────────> (0..*) ApprovalHistory
14. Kegiatan (1) ────["attaches"]───────> (0..*) KegiatanFile

15. ApprovalHistory (0..*) ──["tracks"]────> (1) Kegiatan
16. ApprovalHistory (0..*) ──["approved by"]> (1) User

17. KegiatanFile (0..*) ──["attached to"]──> (1) Kegiatan
18. KegiatanFile (0..*) ──["uploaded by"]──> (1) User

19. JenisKegiatan (1) ──["categorizes"]────> (0..*) Kegiatan

20. JenisPendanaan (1) ──["funds"]─────────> (0..*) Kegiatan

═══════════════════════════════════════════════
STYLING REQUIREMENTS
═══════════════════════════════════════════════
- Use UML Class notation with 3 compartments
- Show visibility modifiers (-, +)
- Mark constraints: {PK}, {FK}, {unique}
- Use specific multiplicity notation: 1, 0..*, 1..*
- Color scheme:
  * Blue (#2196F3): User, Role (User Management)
  * Orange (#FF9800): Kegiatan (Core Entity) - HIGHLIGHT
  * Yellow (#FFC107): ApprovalHistory (Audit)
  * Green (#4CAF50): JenisKegiatan, JenisPendanaan (Master Data)
  * Grey (#9E9E9E): Prodi, KegiatanFile (Support)
- Add notes for Kegiatan, ApprovalHistory, User
- Layout: Hierarchical top-to-bottom with Kegiatan as center

═══════════════════════════════════════════════
LAYOUT SUGGESTION
═══════════════════════════════════════════════
Top Tier: Role, Prodi
Second Tier: User
Center (Main): Kegiatan (ORANGE, enlarged)
Side Tiers: JenisKegiatan, JenisPendanaan (GREEN)
Bottom Tier: ApprovalHistory (YELLOW), KegiatanFile (GREY)
```

---

## 📋 Prompt Version 2: Concise with Rules (Quick Generation)

```
Generate UML Class Diagram for SIPEKMA with STRICT formatting:

RULES:
- Attributes: prefix with MINUS (-)
- Methods: prefix with PLUS (+)
- Data types: lowercase (varchar, bigint, datetime, text)
- Multiplicity: specific (1, 0..*, 1..*) NOT just *
- Relationships: labeled with English verbs

8 CLASSES (each with Attributes + Methods):

User (-9 attrs, +7 methods) → Role, Prodi (1:1) | creates Kegiatan (1:0..*) | approves ApprovalHistory (1:0..*) | uploads KegiatanFile (1:0..*) | Methods: login(), logout(), hasRole(), isHima(), isPembina(), isKaprodi(), isWadek()

Role (-5 attrs, +3 methods) → has User (1:0..*) | Methods: assignToUser(), getUserCount(), hasPermission()

Prodi (-5 attrs, +3 methods) → has User, Kegiatan (1:0..*) | Methods: getUserList(), getKegiatanList(), getTotalKegiatan()

Kegiatan [CORE, ORANGE] (-16 attrs, +6 methods) → User, Prodi, JenisKegiatan, JenisPendanaan (0..*:1) | has ApprovalHistory, KegiatanFile (1:0..*) | Methods: submit(), approve(), reject(), requestRevision(), getStatusBadge(), canBeApproved()

ApprovalHistory [AUDIT, YELLOW] (-10 attrs, +4 methods) → Kegiatan, User (0..*:1) | Methods: record(), getActionLabel(), getActionBadge(), getTimeline()

KegiatanFile (-11 attrs, +5 methods) → Kegiatan, User (0..*:1) | Methods: upload(), delete(), download(), getFileSizeFormatted(), validateFileType()

JenisKegiatan [GREEN] (-4 attrs, +4 methods) → categorizes Kegiatan (1:0..*) | Methods: create(), update(), delete(), getKegiatanCount()

JenisPendanaan [GREEN] (-4 attrs, +4 methods) → funds Kegiatan (1:0..*) | Methods: create(), update(), delete(), getKegiatanCount()

CRITICAL: Show visibility (-/+), lowercase types, specific multiplicity (1, 0..*, 1..*), verb labels on all lines.
Layout: Hierarchical, Kegiatan center, color-coded.
```

---

## 📋 Prompt Version 3: Step-by-Step Incremental (For Complex AI)

```
Build UML Class Diagram incrementally with STRICT UML standards:

FORMAT RULES (Apply to ALL steps):
- Attributes: private, prefix with MINUS (-)
- Methods: public, prefix with PLUS (+)
- Types: lowercase (varchar, bigint, datetime)
- Multiplicity: specific (1, 0..*, 1..*), never just *
- Relationships: labeled with English verbs

STEP 1: User Management Layer
Create User class:
- Attributes (9 private with -): id (bigint PK), name (varchar 255), username (varchar 255 unique), email (varchar 255 unique), password (varchar 255), role_id (bigint FK), prodi_id (bigint FK), created_at (datetime), updated_at (datetime)
- Methods (7 public with +): login(), logout(), hasRole(), isHima(), isPembina(), isKaprodi(), isWadek()
- Color: Blue

Create Role class:
- Attributes (5 private with -): id (bigint PK), name (varchar 100 unique), display_name (varchar 255), created_at (datetime), updated_at (datetime)
- Methods (3 public with +): assignToUser(), getUserCount(), hasPermission()
- Color: Blue

Create Prodi class:
- Attributes (5 private with -): id (bigint PK), kode (varchar 50 unique), nama_prodi (varchar 255), created_at (datetime), updated_at (datetime)
- Methods (3 public with +): getUserList(), getKegiatanList(), getTotalKegiatan()
- Color: Grey

Connect:
- User (1) ──["belongs to"]──> (1) Role
- User (1) ──["belongs to"]──> (1) Prodi
- Role (1) ──["has"]──────────> (0..*) User
- Prodi (1) ─["has"]──────────> (0..*) User

STEP 2: Core Business Layer
Create Kegiatan class [MAIN, ORANGE, ENLARGED]:
- Attributes (16 private with -): id (bigint PK), user_id (bigint FK), prodi_id (bigint FK), nama_kegiatan (varchar 255), deskripsi_kegiatan (text), jenis_kegiatan_id (bigint FK), tempat_kegiatan (varchar 255), tanggal_mulai (date), tanggal_akhir (date), jenis_pendanaan_id (bigint FK), total_anggaran (decimal 15,2), tahap (enum), status (enum), current_approver_role (enum), created_at (datetime), updated_at (datetime)
- Methods (6 public with +): submit(), approve(), reject(), requestRevision(), getStatusBadge(), canBeApproved()
- Note: CORE ENTITY - 4 stage lifecycle

Connect:
- User (1) ──["creates"]──> (0..*) Kegiatan
- Kegiatan (0..*) ──["created by"]──> (1) User
- Prodi (1) ─["owns"]──> (0..*) Kegiatan
- Kegiatan (0..*) ──["belongs to"]──> (1) Prodi

STEP 3: Audit Layer
Create ApprovalHistory class [YELLOW]:
- Attributes (10 private with -): id (bigint PK), kegiatan_id (bigint FK), approver_user_id (bigint FK), approver_role (enum), action (enum), comment (text), tahap (enum), approved_at (datetime), created_at (datetime), updated_at (datetime)
- Methods (4 public with +): record(), getActionLabel(), getActionBadge(), getTimeline()
- Note: AUDIT TRAIL

Connect:
- User (1) ──["approves"]──> (0..*) ApprovalHistory
- Kegiatan (1) ──["has"]──> (0..*) ApprovalHistory
- ApprovalHistory (0..*) ──["tracks"]──> (1) Kegiatan
- ApprovalHistory (0..*) ──["approved by"]──> (1) User

STEP 4: File Management Layer
Create KegiatanFile class [GREY]:
- Attributes (11 private with -): id (bigint PK), kegiatan_id (bigint FK), tahap (enum), file_name (varchar 255), file_path (varchar 500), file_size (bigint), file_type (varchar 100), uploaded_by (bigint FK), uploaded_at (datetime), created_at (datetime), updated_at (datetime)
- Methods (5 public with +): upload(), delete(), download(), getFileSizeFormatted(), validateFileType()

Connect:
- User (1) ──["uploads"]──> (0..*) KegiatanFile
- Kegiatan (1) ──["attaches"]──> (0..*) KegiatanFile
- KegiatanFile (0..*) ──["attached to"]──> (1) Kegiatan
- KegiatanFile (0..*) ──["uploaded by"]──> (1) User

STEP 5: Master Data Layer
Create JenisKegiatan class [GREEN]:
- Attributes (4 private with -): id (bigint PK), nama_jenis (varchar 255 unique), created_at (datetime), updated_at (datetime)
- Methods (4 public with +): create(), update(), delete(), getKegiatanCount()

Create JenisPendanaan class [GREEN]:
- Attributes (4 private with -): id (bigint PK), nama_jenis (varchar 255 unique), created_at (datetime), updated_at (datetime)
- Methods (4 public with +): create(), update(), delete(), getKegiatanCount()

Connect:
- Kegiatan (0..*) ──["categorized by"]──> (1) JenisKegiatan
- Kegiatan (0..*) ──["funded by"]──> (1) JenisPendanaan
- JenisKegiatan (1) ──["categorizes"]──> (0..*) Kegiatan
- JenisPendanaan (1) ──["funds"]──> (0..*) Kegiatan

FINAL: Apply hierarchical layout, verify all visibility modifiers (-, +), confirm lowercase types, check specific multiplicity (1, 0..*, 1..*), ensure all relationships labeled.
```

---

## ✅ Post-Generation Checklist

After AI generates, verify:

### Format Compliance ✓
- [ ] All attributes have `-` prefix
- [ ] All methods have `+` prefix
- [ ] All data types lowercase (varchar, bigint, datetime)
- [ ] No uppercase types (String, Bigint, Timestamp)

### Multiplicity ✓
- [ ] No bare `*` (must be `0..*` or `1..*`)
- [ ] Format is `1`, `0..*`, `1..*`, `0..1`
- [ ] Both ends of relationships have multiplicity

### Relationships ✓
- [ ] All 20 relationships present
- [ ] Each line has English verb label
- [ ] Labels are: "belongs to", "has", "creates", "approves", "uploads", "owns", "created by", "categorized by", "funded by", "tracks", "approved by", "attaches", "attached to", "uploaded by", "categorizes", "funds"

### Structure ✓
- [ ] Each class has 3 sections (Name | Attributes | Methods)
- [ ] Attributes section shows visibility (-) and types
- [ ] Methods section shows visibility (+) and return types
- [ ] PK, FK, unique constraints marked

### Styling ✓
- [ ] Colors applied: Blue (User/Role), Orange (Kegiatan), Yellow (ApprovalHistory), Green (Masters), Grey (Support)
- [ ] Kegiatan is highlighted/enlarged
- [ ] Layout is hierarchical
- [ ] Notes added for key entities

---

## 🔧 Common AI Mistakes to Fix

### Mistake 1: Using `+` for attributes
```
❌ WRONG:
+ id: bigint

✅ CORRECT:
- id: bigint
```

### Mistake 2: Uppercase types
```
❌ WRONG:
- name: String
- id: Bigint
- created_at: Timestamp

✅ CORRECT:
- name: varchar(255)
- id: bigint
- created_at: datetime
```

### Mistake 3: Bare `*` multiplicity
```
❌ WRONG:
User "1" --> "*" Kegiatan

✅ CORRECT:
User "1" --> "0..*" Kegiatan
```

### Mistake 4: Missing relationship labels
```
❌ WRONG:
User --> Kegiatan

✅ CORRECT:
User --["creates"]--> Kegiatan
```

### Mistake 5: No method section
```
❌ WRONG:
User
─────────
- id: bigint
- name: varchar

✅ CORRECT:
User
─────────
- id: bigint
- name: varchar
─────────
+ login(): boolean
+ logout(): void
```

---

## 📚 Files Reference

Supporting files:
- `04-class-diagram-STANDARD.txt` - Complete text format
- `sipekma-classes-drawio.csv` - Entity definitions
- `sipekma-relationships-drawio.csv` - Relationship definitions
- `DRAWIO-GUIDE.md` - Draw.io manual guide
- `LUCID-AI-PROMPT-UPDATED.md` - This file

---

**Last Updated:** May 19, 2026  
**Version:** 2.0 - Compliant Edition  
**For:** Lucid AI auto-generation with UML standards
