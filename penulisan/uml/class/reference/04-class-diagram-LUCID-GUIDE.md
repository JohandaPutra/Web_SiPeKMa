# 📐 Panduan Membuat Class Diagram SIPEKMA di Lucid AI

**Target Tool:** LucidChart / Lucid AI  
**Diagram Type:** UML Class Diagram  
**Total Entities:** 8 tables

---

## 🚀 Metode 1: Manual Input di Lucid AI (RECOMMENDED)

### Step 1: Buka Lucid dan Pilih Template

1. Login ke [lucid.app](https://lucid.app)
2. Create New → **Blank Document** atau pilih **UML Class Diagram** template
3. Pilih **Class Diagram** dari shape library

### Step 2: Tambah 8 Class Entities

Drag **Class shape** dari library, kemudian double-click untuk edit.

---

#### **Class 1: User**

```
User
─────────────────────
- id: bigint {PK}
- name: string
- username: string {unique}
- email: string {unique}
- password: string
- role_id: bigint {FK}
- prodi_id: bigint {FK}
- created_at: timestamp
- updated_at: timestamp
```

**Notes:** RBAC Actor | 7 Roles: hima, pembina_hima, kaprodi, wadek_iii, admin, super_admin, guest

---

#### **Class 2: Role**

```
Role
─────────────────────
- id: bigint {PK}
- name: string {unique}
- display_name: string
- created_at: timestamp
- updated_at: timestamp
```

---

#### **Class 3: Prodi**

```
Prodi
─────────────────────
- id: bigint {PK}
- kode: string {unique}
- nama_prodi: string
- created_at: timestamp
- updated_at: timestamp
```

---

#### **Class 4: Kegiatan** ⭐ (CORE ENTITY)

```
Kegiatan
─────────────────────
- id: bigint {PK}
- user_id: bigint {FK}
- prodi_id: bigint {FK}
- nama_kegiatan: string
- deskripsi_kegiatan: text
- jenis_kegiatan_id: bigint {FK}
- tempat_kegiatan: string
- tanggal_mulai: date
- tanggal_akhir: date
- jenis_pendanaan_id: bigint {FK}
- total_anggaran: decimal(15,2)
- tahap: enum
- status: enum
- current_approver_role: enum
- created_at: timestamp
- updated_at: timestamp
```

**Notes:** 
- 4 Tahap Lifecycle: Usulan → Proposal → Pendanaan → Laporan
- 3 Level Approval: Pembina → Kaprodi → Wadek III

---

#### **Class 5: ApprovalHistory**

```
ApprovalHistory
─────────────────────
- id: bigint {PK}
- kegiatan_id: bigint {FK}
- approver_user_id: bigint {FK}
- approver_role: enum
- action: enum
- comment: text
- tahap: enum
- approved_at: timestamp
- created_at: timestamp
- updated_at: timestamp
```

**Notes:** AUDIT TRAIL | Immutable log | Tracks approval workflow

---

#### **Class 6: KegiatanFile**

```
KegiatanFile
─────────────────────
- id: bigint {PK}
- kegiatan_id: bigint {FK}
- tahap: enum
- file_name: string
- file_path: string
- file_size: bigint
- file_type: string
- uploaded_by: bigint {FK}
- uploaded_at: timestamp
- created_at: timestamp
- updated_at: timestamp
```

---

#### **Class 7: JenisKegiatan**

```
JenisKegiatan
─────────────────────
- id: bigint {PK}
- nama_jenis: string {unique}
- created_at: timestamp
- updated_at: timestamp
```

---

#### **Class 8: JenisPendanaan**

```
JenisPendanaan
─────────────────────
- id: bigint {PK}
- nama_jenis: string {unique}
- created_at: timestamp
- updated_at: timestamp
```

---

### Step 3: Tambahkan Relationships

Gunakan **Association** connector dengan cardinality notation.

| From | To | Type | Label | From Cardinality | To Cardinality |
|------|----|----- |-------|------------------|----------------|
| User | Role | Association | belongs to | 1 | 1 |
| User | Prodi | Association | belongs to | 1 | 1 |
| User | Kegiatan | Association | creates | 1 | 0..* |
| User | ApprovalHistory | Association | approves | 1 | 0..* |
| User | KegiatanFile | Association | uploads | 1 | 0..* |
| Role | User | Association | has users | 1 | 0..* |
| Prodi | User | Association | has users | 1 | 0..* |
| Prodi | Kegiatan | Association | has kegiatans | 1 | 0..* |
| Kegiatan | User | Association | created by | 1 | 1 |
| Kegiatan | Prodi | Association | in | 1 | 1 |
| Kegiatan | JenisKegiatan | Association | has type | 1 | 1 |
| Kegiatan | JenisPendanaan | Association | funded by | 1 | 1 |
| Kegiatan | ApprovalHistory | Association | has history | 1 | 0..* |
| Kegiatan | KegiatanFile | Association | has files | 1 | 0..* |
| ApprovalHistory | Kegiatan | Association | tracks | 0..* | 1 |
| ApprovalHistory | User | Association | approved by | 0..* | 1 |
| KegiatanFile | Kegiatan | Association | attached to | 0..* | 1 |
| KegiatanFile | User | Association | uploaded by | 0..* | 1 |
| JenisKegiatan | Kegiatan | Association | categorizes | 1 | 0..* |
| JenisPendanaan | Kegiatan | Association | funds | 1 | 0..* |

**Cara menambah relationship di Lucid:**
1. Pilih **Association/Dependency line** dari toolbar
2. Drag dari class pertama ke class kedua
3. Double-click line untuk edit label
4. Klik ujung line untuk set cardinality (1, 0..*, dll)

---

### Step 4: Layout & Styling

**Recommended Layout:**

```
                [Role]    [Prodi]
                   |         |
                   └─[User]──┘
                      |   |
        ┌─────────────┴───┴─────────────┐
        |                               |
  [JenisKegiatan]                 [JenisPendanaan]
        |                               |
        └────────[Kegiatan]─────────────┘
                    |   |
        ┌───────────┴───┴────────────┐
        |                            |
  [ApprovalHistory]          [KegiatanFile]
```

**Color Scheme:**
- **Core Entity (Kegiatan)**: Orange (#FF9800)
- **Audit/Log (ApprovalHistory)**: Yellow (#FFC107)
- **User Management (User, Role)**: Blue (#2196F3)
- **Master Data (JenisKegiatan, JenisPendanaan)**: Green (#4CAF50)
- **Support (Prodi, KegiatanFile)**: Grey (#9E9E9E)

---

## 🤖 Metode 2: Import CSV ke Lucid

Lucid mendukung import CSV. Simpan file berikut sebagai `sipekma-entities.csv`:

```csv
Name,Type,Attributes
User,Class,"- id: bigint {PK}\n- name: string\n- username: string {unique}\n- email: string {unique}\n- password: string\n- role_id: bigint {FK}\n- prodi_id: bigint {FK}\n- created_at: timestamp\n- updated_at: timestamp"
Role,Class,"- id: bigint {PK}\n- name: string {unique}\n- display_name: string\n- created_at: timestamp\n- updated_at: timestamp"
Prodi,Class,"- id: bigint {PK}\n- kode: string {unique}\n- nama_prodi: string\n- created_at: timestamp\n- updated_at: timestamp"
Kegiatan,Class,"- id: bigint {PK}\n- user_id: bigint {FK}\n- prodi_id: bigint {FK}\n- nama_kegiatan: string\n- deskripsi_kegiatan: text\n- jenis_kegiatan_id: bigint {FK}\n- tempat_kegiatan: string\n- tanggal_mulai: date\n- tanggal_akhir: date\n- jenis_pendanaan_id: bigint {FK}\n- total_anggaran: decimal\n- tahap: enum\n- status: enum\n- current_approver_role: enum\n- created_at: timestamp\n- updated_at: timestamp"
ApprovalHistory,Class,"- id: bigint {PK}\n- kegiatan_id: bigint {FK}\n- approver_user_id: bigint {FK}\n- approver_role: enum\n- action: enum\n- comment: text\n- tahap: enum\n- approved_at: timestamp\n- created_at: timestamp\n- updated_at: timestamp"
KegiatanFile,Class,"- id: bigint {PK}\n- kegiatan_id: bigint {FK}\n- tahap: enum\n- file_name: string\n- file_path: string\n- file_size: bigint\n- file_type: string\n- uploaded_by: bigint {FK}\n- uploaded_at: timestamp\n- created_at: timestamp\n- updated_at: timestamp"
JenisKegiatan,Class,"- id: bigint {PK}\n- nama_jenis: string {unique}\n- created_at: timestamp\n- updated_at: timestamp"
JenisPendanaan,Class,"- id: bigint {PK}\n- nama_jenis: string {unique}\n- created_at: timestamp\n- updated_at: timestamp"
```

**Cara import:**
1. Lucid → File → Import Data
2. Pilih CSV file
3. Map columns ke Class shape
4. Generate diagram

---

## 🎨 Metode 3: Lucid AI Prompt (Jika tersedia)

Jika Lucid sudah support AI generation, gunakan prompt ini:

```
Create a UML Class Diagram for a Laravel system with 8 entities:

1. User (9 attributes: id PK, name, username unique, email unique, password, role_id FK, prodi_id FK, created_at, updated_at)
   - belongs to Role (1:1)
   - belongs to Prodi (1:1)
   - has many Kegiatan (1:many)
   - has many ApprovalHistory as approver (1:many)
   - has many KegiatanFile as uploader (1:many)

2. Role (5 attributes: id PK, name unique, display_name, created_at, updated_at)
   - has many User (1:many)

3. Prodi (5 attributes: id PK, kode unique, nama_prodi, created_at, updated_at)
   - has many User (1:many)
   - has many Kegiatan (1:many)

4. Kegiatan (16 attributes: id PK, user_id FK, prodi_id FK, nama_kegiatan, deskripsi_kegiatan, jenis_kegiatan_id FK, tempat_kegiatan, tanggal_mulai, tanggal_akhir, jenis_pendanaan_id FK, total_anggaran, tahap enum, status enum, current_approver_role enum, created_at, updated_at)
   - belongs to User (many:1)
   - belongs to Prodi (many:1)
   - belongs to JenisKegiatan (many:1)
   - belongs to JenisPendanaan (many:1)
   - has many ApprovalHistory (1:many)
   - has many KegiatanFile (1:many)
   - Note: CORE ENTITY - 4 stage lifecycle (usulan→proposal→pendanaan→laporan), 3-level approval

5. ApprovalHistory (10 attributes: id PK, kegiatan_id FK, approver_user_id FK, approver_role enum, action enum, comment, tahap enum, approved_at, created_at, updated_at)
   - belongs to Kegiatan (many:1)
   - belongs to User as approver (many:1)
   - Note: AUDIT TRAIL - immutable log

6. KegiatanFile (11 attributes: id PK, kegiatan_id FK, tahap enum, file_name, file_path, file_size, file_type, uploaded_by FK, uploaded_at, created_at, updated_at)
   - belongs to Kegiatan (many:1)
   - belongs to User as uploader (many:1)

7. JenisKegiatan (4 attributes: id PK, nama_jenis unique, created_at, updated_at)
   - has many Kegiatan (1:many)

8. JenisPendanaan (4 attributes: id PK, nama_jenis unique, created_at, updated_at)
   - has many Kegiatan (1:many)

Use UML notation with cardinality (1, 0..*). Show all attributes with data types. Use colors: blue for User/Role, orange for Kegiatan, yellow for ApprovalHistory, green for master data, grey for support tables.
```

---

## 📋 Checklist Sebelum Submit

- [ ] Semua 8 class entities sudah dibuat
- [ ] Semua attributes sudah diinput dengan tipe data
- [ ] PK (Primary Key) dan FK (Foreign Key) sudah ditandai
- [ ] UNIQUE constraint sudah ditandai
- [ ] Semua 20 relationships sudah ditambahkan
- [ ] Cardinality notation sudah benar (1, 0..*, dll)
- [ ] Label relationship sudah deskriptif
- [ ] Notes/comments sudah ditambahkan untuk entity penting
- [ ] Layout rapi dan mudah dibaca
- [ ] Color coding applied untuk grouping

---

## 🎯 Tips untuk Lucid AI

1. **Group Related Entities**: Gunakan container/frame untuk group entities
   - User Management: User, Role
   - Master Data: JenisKegiatan, JenisPendanaan, Prodi
   - Core Business: Kegiatan
   - Supporting: ApprovalHistory, KegiatanFile

2. **Use Layers**: Buat layer terpisah untuk relationships agar tidak tumpang tindih

3. **Add Legend**: Buat legend box untuk menjelaskan:
   - PK = Primary Key
   - FK = Foreign Key
   - enum = Enumeration type
   - Cardinality notation (1 = exactly one, 0..* = zero or many)

4. **Export Options**:
   - PNG (untuk dokumen Word/PDF)
   - SVG (untuk vector scaling)
   - PDF (untuk print)

---

## 📚 Resources

- **Lucid Tutorial**: [lucid.app/documents/learn](https://lucid.app/documents/learn)
- **UML Class Diagram Guide**: [UML basics](https://www.lucidchart.com/pages/uml-class-diagram)
- **Import Data**: [CSV import guide](https://lucid.co/help/import-data)

---

**Generated:** May 19, 2026  
**For:** SiPeKMa Skripsi Documentation  
**Author:** GitHub Copilot
