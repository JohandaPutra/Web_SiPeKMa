# 🎯 PROMPT UNTUK LUCID AI - SIPEKMA CLASS DIAGRAM

**Copy-paste prompt ini ke Lucid AI untuk auto-generate diagram**

---

## Prompt Version 1: Detailed (Recommended)

```
Create a UML Class Diagram for a student activity management system (SIPEKMA) with the following specifications:

IMPORTANT FORMATTING RULES:
- Use MINUS (-) for all attributes (private)
- Use PLUS (+) for all methods (public)
- All data types in LOWERCASE (varchar, bigint, datetime, text, decimal)
- Multiplicity must be specific: 1, 0..*, 1..* (NOT just *)
- All relationship lines must have LABELS (English verbs)
- Each class must have 3 sections: ClassName | Attributes | Methods

ENTITIES (8 tables):

1. User
   Attributes (Private with - prefix):
   - id: bigint {PK}
   - name: varchar(255)
   - username: varchar(255) {unique}
   - email: varchar(255) {unique}
   - password: varchar(255)
   - role_id: bigint {FK → roles.id}
   - prodi_id: bigint {FK → prodis.id}
   - created_at: datetime
   - updated_at: datetime
   
   Methods (Public with + prefix):
   + login(email: varchar, password: varchar): boolean
   + logout(): void
   + hasRole(roleName: varchar): boolean
   + isHima(): boolean
   + isPembina(): boolean
   + isKaprodi(): boolean
   + isWadek(): boolean
   
   Note: RBAC Actor with 7 roles

2. Role
   Attributes (Private with - prefix):
   - id: bigint {PK}
   - name: varchar(100) {unique}
   - display_name: varchar(255)
   - created_at: datetime
   - updated_at: datetime
   
   Methods (Public with + prefix):
   + assignToUser(userId: bigint): boolean
   + getUserCount(): integer

3. Prodi
   Attributes: id (bigint, PK), kode (string, unique), nama_prodi (string), created_at (timestamp), updated_at (timestamp)

4. Kegiatan [MAIN ENTITY]
   Attributes: id (bigint, PK), user_id (bigint, FK → users.id), prodi_id (bigint, FK → prodis.id), nama_kegiatan (string), deskripsi_kegiatan (text), jenis_kegiatan_id (bigint, FK → jenis_kegiatans.id), tempat_kegiatan (string), tanggal_mulai (date), tanggal_akhir (date), jenis_pendanaan_id (bigint, FK → jenis_pendanaans.id), total_anggaran (decimal), tahap (enum: usulan|proposal|pendanaan|laporan), status (enum: draft|dikirim|disetujui|revisi|ditolak), current_approver_role (enum: pembina_hima|kaprodi|wadek_iii|completed), created_at (timestamp), updated_at (timestamp)
   Note: 4-stage lifecycle with 3-level approval workflow

5. ApprovalHistory
   Attributes: id (bigint, PK), kegiatan_id (bigint, FK → kegiatans.id), approver_user_id (bigint, FK → users.id), approver_role (enum: pembina_hima|kaprodi|wadek_iii), action (enum: disetujui|revisi|ditolak), comment (text), tahap (enum: usulan|proposal|pendanaan|laporan), approved_at (timestamp), created_at (timestamp), updated_at (timestamp)
   Note: AUDIT TRAIL - Immutable log

6. KegiatanFile
   Attributes: id (bigint, PK), kegiatan_id (bigint, FK → kegiatans.id), tahap (enum: proposal|pendanaan|laporan), file_name (string), file_path (string), file_size (bigint), file_type (string), uploaded_by (bigint, FK → users.id), uploaded_at (timestamp), created_at (timestamp), updated_at (timestamp)

7. JenisKegiatan
   Attributes: id (bigint, PK), nama_jenis (string, unique), created_at (timestamp), updated_at (timestamp)

8. JenisPendanaan
   Attributes: id (bigint, PK), nama_jenis (string, unique), created_at (timestamp), updated_at (timestamp)

RELATIONSHIPS (20 connections):

User (1) → (1) Role: belongs to
User (1) → (1) Prodi: belongs to
User (1) → (0..*) Kegiatan: creates
User (1) → (0..*) ApprovalHistory: approves
User (1) → (0..*) KegiatanFile: uploads

Role (1) → (0..*) User: has users

Prodi (1) → (0..*) User: has users
Prodi (1) → (0..*) Kegiatan: has kegiatans

Kegiatan (1) → (1) User: created by
Kegiatan (1) → (1) Prodi: in
Kegiatan (1) → (1) JenisKegiatan: has type
Kegiatan (1) → (1) JenisPendanaan: funded by
Kegiatan (1) → (0..*) ApprovalHistory: has history
Kegiatan (1) → (0..*) KegiatanFile: has files

ApprovalHistory (0..*) → (1) Kegiatan: tracks
ApprovalHistory (0..*) → (1) User: approved by

KegiatanFile (0..*) → (1) Kegiatan: attached to
KegiatanFile (0..*) → (1) User: uploaded by

JenisKegiatan (1) → (0..*) Kegiatan: categorizes

JenisPendanaan (1) → (0..*) Kegiatan: funds

STYLING:
- Use UML class notation
- Show all attributes with data types
- Mark Primary Keys (PK) and Foreign Keys (FK)
- Mark unique constraints
- Use cardinality notation (1, 0..*)
- Color scheme: Blue for User/Role, Orange for Kegiatan (highlight as main), Yellow for ApprovalHistory, Green for master data (JenisKegiatan, JenisPendanaan), Grey for Prodi/KegiatanFile
- Add notes for important entities
- Layout: hierarchical top-to-bottom with Kegiatan as central entity

LAYOUT SUGGESTION:
Place Role and Prodi at the top, User below them, Kegiatan in the center, master data (JenisKegiatan, JenisPendanaan) on the sides, and ApprovalHistory/KegiatanFile at the bottom.
```

---

## Prompt Version 2: Concise (Quick Generation)

```
Generate UML Class Diagram for Laravel system SIPEKMA:

8 Entities:
• User (9 attrs) → Role, Prodi (1:1) | creates Kegiatan (1:M) | approves ApprovalHistory (1:M) | uploads KegiatanFile (1:M)
• Role (5 attrs) → has User (1:M)
• Prodi (5 attrs) → has User, Kegiatan (1:M each)
• Kegiatan [CORE] (16 attrs) → User, Prodi, JenisKegiatan, JenisPendanaan (M:1) | has ApprovalHistory, KegiatanFile (1:M)
• ApprovalHistory [AUDIT] (10 attrs) → Kegiatan, User (M:1)
• KegiatanFile (11 attrs) → Kegiatan, User (M:1)
• JenisKegiatan (4 attrs) → categorizes Kegiatan (1:M)
• JenisPendanaan (4 attrs) → funds Kegiatan (1:M)

Show: PK, FK, unique constraints, data types, UML notation, cardinality.
Colors: Blue (User), Orange (Kegiatan), Yellow (ApprovalHistory), Green (masters), Grey (support).
Layout: Hierarchical, Kegiatan as center.
```

---

## Prompt Version 3: Step-by-Step (For Incremental Build)

```
Step 1: Create 3 base entities
- User (id PK, name, username unique, email unique, password, role_id FK, prodi_id FK, timestamps)
- Role (id PK, name unique, display_name, timestamps)
- Prodi (id PK, kode unique, nama_prodi, timestamps)
Connect: User belongs to Role (M:1), User belongs to Prodi (M:1)

Step 2: Add main entity
- Kegiatan (id PK, user_id FK, prodi_id FK, nama_kegiatan, deskripsi_kegiatan text, jenis_kegiatan_id FK, tempat_kegiatan, tanggal_mulai date, tanggal_akhir date, jenis_pendanaan_id FK, total_anggaran decimal, tahap enum, status enum, current_approver_role enum, timestamps)
Connect: Kegiatan belongs to User (M:1), Kegiatan belongs to Prodi (M:1)
Note: CORE ENTITY - 4 stage lifecycle

Step 3: Add audit entity
- ApprovalHistory (id PK, kegiatan_id FK, approver_user_id FK, approver_role enum, action enum, comment text, tahap enum, approved_at timestamp, timestamps)
Connect: ApprovalHistory belongs to Kegiatan (M:1), ApprovalHistory belongs to User as approver (M:1)
Note: AUDIT TRAIL

Step 4: Add file management
- KegiatanFile (id PK, kegiatan_id FK, tahap enum, file_name, file_path, file_size bigint, file_type, uploaded_by FK, uploaded_at timestamp, timestamps)
Connect: KegiatanFile belongs to Kegiatan (M:1), KegiatanFile belongs to User as uploader (M:1)

Step 5: Add master data
- JenisKegiatan (id PK, nama_jenis unique, timestamps)
- JenisPendanaan (id PK, nama_jenis unique, timestamps)
Connect: Kegiatan belongs to JenisKegiatan (M:1), Kegiatan belongs to JenisPendanaan (M:1)

Apply colors: Blue for Step 1, Orange for Step 2, Yellow for Step 3, Grey for Step 4, Green for Step 5.
```

---

## 📋 Checklist After Generation

- [ ] All 8 entities displayed
- [ ] All attributes with correct data types
- [ ] PK and FK markers visible
- [ ] Unique constraints marked
- [ ] All 20 relationships connected
- [ ] Cardinality notation correct (1, 0..*)
- [ ] Labels on relationships
- [ ] Color coding applied
- [ ] Notes added to Kegiatan and ApprovalHistory
- [ ] Layout is readable and hierarchical

---

## 🔧 Fallback: Manual CSV Import

Jika Lucid AI belum support auto-generation, gunakan CSV import:

1. Import `sipekma-entities.csv` untuk entities
2. Import `sipekma-relationships.csv` untuk relationships
3. Adjust layout manually
4. Apply color scheme manually

---

## 📸 Expected Result

Final diagram should show:
- **Top tier**: Role, Prodi (organizational)
- **Second tier**: User (actor)
- **Center**: Kegiatan (main business entity) - highlighted in orange
- **Third tier**: JenisKegiatan, JenisPendanaan (master data on sides)
- **Bottom tier**: ApprovalHistory, KegiatanFile (supporting entities)

**Total connections**: 20 association lines with proper cardinality

---

**Tips:**
- Start with Version 1 (Detailed) for complete auto-generation
- If timeout/error, use Version 3 (Step-by-Step) untuk incremental build
- Version 2 (Concise) untuk quick preview
- Always verify FK relationships match PK in target tables

**Files provided:**
- `sipekma-entities.csv` - Entity definitions
- `sipekma-relationships.csv` - Relationship definitions
- `04-class-diagram-LUCID-GUIDE.md` - Complete manual guide

---

**Generated:** May 19, 2026  
**For:** Lucid AI auto-generation  
**System:** SIPEKMA Class Diagram
