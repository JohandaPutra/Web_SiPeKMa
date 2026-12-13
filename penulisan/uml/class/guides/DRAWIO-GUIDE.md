# 📐 Panduan Lengkap: Membuat Class Diagram SIPEKMA di Draw.io

**Target Output:** Class Diagram dengan standar UML untuk skripsi  
**Tool:** Draw.io (diagrams.net)  
**Compliance:** ✅ Visibility Modifier | ✅ Kardinalitas Spesifik | ✅ Label Relasi | ✅ Tipe Data Lowercase

---

## 🎯 Checklist Standar Skripsi

Diagram Anda WAJIB memenuhi:
- [x] **Visibility Modifier**: `-` untuk atribut (private), `+` untuk method (public)
- [x] **Tipe Data**: Lowercase semua (varchar, bigint, datetime, text)
- [x] **Kardinalitas**: Format `1..*` atau `0..*`, bukan hanya `*`
- [x] **Label Relasi**: Kata kerja pada setiap garis (Bahasa Inggris standar UML)
- [x] **Format**: 3 section per class (Class Name | Attributes | Methods)

---

## 🚀 Metode 1: Import CSV (FASTEST - 5-10 menit)

### Step 1: Download File CSV

Anda memerlukan 2 file:
1. `sipekma-classes-drawio.csv` - Definisi class
2. `sipekma-relationships-drawio.csv` - Definisi relasi

### Step 2: Buka Draw.io

1. Buka [app.diagrams.net](https://app.diagrams.net) atau [draw.io](https://draw.io)
2. Pilih **Create New Diagram**
3. Pilih **Blank Diagram**
4. Nama file: `Class-Diagram-SIPEKMA`

### Step 3: Import CSV Classes

⚠️ **Note:** Draw.io tidak support direct CSV import untuk UML Class Diagram. Anda harus manual atau gunakan CSV sebagai referensi.

**Alternative:** Gunakan CSV sebagai **checklist** saat membuat manual.

---

## 🛠️ Metode 2: Manual dengan Panduan (RECOMMENDED - 30-45 menit)

### Step 1: Setup Draw.io

1. Buka [app.diagrams.net](https://app.diagrams.net)
2. Create New Diagram
3. Di sidebar kiri, pilih **UML** → **Class Diagram**
4. Pastikan shape library "UML" aktif

### Step 2: Buat 8 Class Entities

Drag **Class** shape dari library untuk setiap entity.

#### 📦 Class 1: User

**Cara membuat:**
1. Drag **Class** shape ke canvas
2. Double-click pada nama, ganti menjadi `User`
3. Klik pada bagian attributes, masukkan:

```
- id: bigint {PK}
- name: varchar(255)
- username: varchar(255) {unique}
- email: varchar(255) {unique}
- password: varchar(255)
- role_id: bigint {FK}
- prodi_id: bigint {FK}
- created_at: datetime
- updated_at: datetime
```

4. Klik pada bagian methods, masukkan:

```
+ login(email: varchar, password: varchar): boolean
+ logout(): void
+ hasRole(roleName: varchar): boolean
+ isHima(): boolean
+ isPembina(): boolean
+ isKaprodi(): boolean
+ isWadek(): boolean
```

**Tips:**
- Pastikan tanda `-` untuk attributes (private)
- Pastikan tanda `+` untuk methods (public)
- Semua tipe data lowercase (varchar, bigint, datetime)

---

#### 📦 Class 2: Role

```
Role
─────────────────────────
- id: bigint {PK}
- name: varchar(100) {unique}
- display_name: varchar(255)
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ assignToUser(userId: bigint): boolean
+ getUserCount(): integer
+ hasPermission(permission: varchar): boolean
```

---

#### 📦 Class 3: Prodi

```
Prodi
─────────────────────────
- id: bigint {PK}
- kode: varchar(50) {unique}
- nama_prodi: varchar(255)
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ getUserList(): collection
+ getKegiatanList(): collection
+ getTotalKegiatan(): integer
```

---

#### 📦 Class 4: Kegiatan ⭐ (CORE ENTITY)

```
Kegiatan
─────────────────────────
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
- tahap: enum
- status: enum
- current_approver_role: enum
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ submit(): boolean
+ approve(approverUserId: bigint): boolean
+ reject(approverUserId: bigint, reason: text): boolean
+ requestRevision(comment: text): boolean
+ getStatusBadge(): varchar
+ canBeApproved(): boolean
```

**Highlight Kegiatan:**
- Right-click pada class box
- Format Style → Fill Color → Orange (#FF9800)

---

#### 📦 Class 5: ApprovalHistory

```
ApprovalHistory
─────────────────────────
- id: bigint {PK}
- kegiatan_id: bigint {FK}
- approver_user_id: bigint {FK}
- approver_role: enum
- action: enum
- comment: text
- tahap: enum
- approved_at: datetime
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ record(kegiatanId: bigint, action: varchar): boolean
+ getActionLabel(): varchar
+ getActionBadge(): varchar
+ getTimeline(): collection
```

**Color:** Yellow (#FFC107) untuk audit trail

---

#### 📦 Class 6: KegiatanFile

```
KegiatanFile
─────────────────────────
- id: bigint {PK}
- kegiatan_id: bigint {FK}
- tahap: enum
- file_name: varchar(255)
- file_path: varchar(500)
- file_size: bigint
- file_type: varchar(100)
- uploaded_by: bigint {FK}
- uploaded_at: datetime
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ upload(filePath: varchar): boolean
+ delete(): boolean
+ download(): file
+ getFileSizeFormatted(): varchar
+ validateFileType(): boolean
```

---

#### 📦 Class 7: JenisKegiatan

```
JenisKegiatan
─────────────────────────
- id: bigint {PK}
- nama_jenis: varchar(255) {unique}
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ create(namaJenis: varchar): boolean
+ update(namaJenis: varchar): boolean
+ delete(): boolean
+ getKegiatanCount(): integer
```

**Color:** Green (#4CAF50) untuk master data

---

#### 📦 Class 8: JenisPendanaan

```
JenisPendanaan
─────────────────────────
- id: bigint {PK}
- nama_jenis: varchar(255) {unique}
- created_at: datetime
- updated_at: datetime
─────────────────────────
+ create(namaJenis: varchar): boolean
+ update(namaJenis: varchar): boolean
+ delete(): boolean
+ getKegiatanCount(): integer
```

**Color:** Green (#4CAF50) untuk master data

---

### Step 3: Tambahkan 20 Relationships

#### Cara Menambah Relasi di Draw.io:

1. Pilih **Association/Directed Association** dari UML toolbar
2. Drag dari Class A ke Class B
3. Double-click pada garis untuk edit properties:
   - **Label**: Masukkan kata kerja (contoh: "creates", "belongs to")
   - **Source Multiplicity**: Kardinalitas dari class awal (contoh: "1")
   - **Target Multiplicity**: Kardinalitas ke class tujuan (contoh: "0..*")

#### 📊 Daftar Lengkap 20 Relasi:

| # | From | To | Label | From Card. | To Card. |
|---|------|----|----- |------------|----------|
| 1 | User | Role | belongs to | 1 | 1 |
| 2 | User | Prodi | belongs to | 1 | 1 |
| 3 | User | Kegiatan | creates | 1 | 0..* |
| 4 | User | ApprovalHistory | approves | 1 | 0..* |
| 5 | User | KegiatanFile | uploads | 1 | 0..* |
| 6 | Role | User | has | 1 | 0..* |
| 7 | Prodi | User | has | 1 | 0..* |
| 8 | Prodi | Kegiatan | owns | 1 | 0..* |
| 9 | Kegiatan | User | created by | 0..* | 1 |
| 10 | Kegiatan | Prodi | belongs to | 0..* | 1 |
| 11 | Kegiatan | JenisKegiatan | categorized by | 0..* | 1 |
| 12 | Kegiatan | JenisPendanaan | funded by | 0..* | 1 |
| 13 | Kegiatan | ApprovalHistory | has | 1 | 0..* |
| 14 | Kegiatan | KegiatanFile | attaches | 1 | 0..* |
| 15 | ApprovalHistory | Kegiatan | tracks | 0..* | 1 |
| 16 | ApprovalHistory | User | approved by | 0..* | 1 |
| 17 | KegiatanFile | Kegiatan | attached to | 0..* | 1 |
| 18 | KegiatanFile | User | uploaded by | 0..* | 1 |
| 19 | JenisKegiatan | Kegiatan | categorizes | 1 | 0..* |
| 20 | JenisPendanaan | Kegiatan | funds | 1 | 0..* |

**Cara Cepat:**
- Buat relasi satu-satu dengan referensi tabel di atas
- Copy file `sipekma-relationships-drawio.csv` sebagai checklist
- Centang setiap relasi yang sudah dibuat

---

### Step 4: Layout & Styling

#### Recommended Layout (Hierarchical):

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
            │  (CORE)    │
            └─────┬──────┘
                  │
        ┌─────────┴──────────┐
        │                    │
┌───────▼──────┐    ┌────────▼─────┐
│ApprovalHistory│    │ KegiatanFile │
└──────────────┘    └──────────────┘
```

**Cara Apply Layout:**
1. Select all shapes (Ctrl+A)
2. Arrange → Layout → Hierarchical
3. Adjust spacing: Arrange → Layout → Horizontal/Vertical Spacing

#### Color Scheme:

| Entity | Color | Hex Code | Purpose |
|--------|-------|----------|---------|
| User, Role | Blue | #2196F3 | User Management |
| Kegiatan | Orange | #FF9800 | Core Entity |
| ApprovalHistory | Yellow | #FFC107 | Audit Trail |
| JenisKegiatan, JenisPendanaan | Green | #4CAF50 | Master Data |
| Prodi, KegiatanFile | Grey | #9E9E9E | Support |

**Cara Apply Color:**
1. Select class box
2. Right-click → Edit Style → Fill
3. Masukkan hex code

---

### Step 5: Tambahkan Notes (Optional tapi Recommended)

**Note untuk Kegiatan:**
1. Drag **Note** shape dari UML library
2. Posisikan di samping Kegiatan
3. Isi text:
```
CORE ENTITY
4 Stage Lifecycle:
  Usulan → Proposal → 
  Pendanaan → Laporan

3 Level Approval:
  Pembina HIMA → Kaprodi → 
  Wadek III
```
4. Connect note ke Kegiatan dengan dashed line

**Note untuk ApprovalHistory:**
```
AUDIT TRAIL
- Immutable log
- Tracks every approval action
- Required for compliance
```

**Note untuk User:**
```
RBAC Actor
7 Roles:
  hima, pembina_hima, 
  kaprodi, wadek_iii,
  admin, super_admin, guest
```

---

## ✅ Validation Checklist

Sebelum export, pastikan:

### Entities ✓
- [ ] 8 class boxes created
- [ ] Each class has 3 sections (Name | Attributes | Methods)
- [ ] All attributes have `-` (minus) prefix
- [ ] All methods have `+` (plus) prefix
- [ ] All data types lowercase (varchar, bigint, datetime)
- [ ] PK and FK marked with `{PK}` and `{FK}`
- [ ] Unique constraints marked with `{unique}`

### Relationships ✓
- [ ] 20 relationship lines drawn
- [ ] Each line has label (kata kerja Bahasa Inggris)
- [ ] Each line has multiplicity on both ends
- [ ] Multiplicity format: `1`, `0..*`, `1..*` (bukan hanya `*`)
- [ ] Arrow direction correct

### Styling ✓
- [ ] Color scheme applied (Blue, Orange, Yellow, Green, Grey)
- [ ] Kegiatan highlighted in Orange
- [ ] Layout hierarchical and readable
- [ ] No overlapping lines
- [ ] Notes added for key entities

### Technical ✓
- [ ] All FK reference correct PK
- [ ] Enum types noted
- [ ] No typos in attributes/methods
- [ ] Consistent spacing and alignment

---

## 📤 Export Diagram

### For Document (PNG):
1. File → Export as → PNG
2. Settings:
   - Resolution: 300 DPI (for print quality)
   - Transparent Background: No
   - Border Width: 10px
3. Save as: `Class-Diagram-SIPEKMA.png`

### For Print (PDF):
1. File → Export as → PDF
2. Settings:
   - Size: A3 Landscape (for better readability)
   - Fit to Page: Yes
3. Save as: `Class-Diagram-SIPEKMA.pdf`

### For Further Editing (XML):
1. File → Save as
2. Format: `.drawio` or `.xml`
3. Save as: `Class-Diagram-SIPEKMA.drawio`

---

## 🎨 Advanced Tips

### 1. Auto-Align Classes
```
1. Select all class boxes
2. Right-click → Align → Distribute Horizontally
3. Right-click → Align → Distribute Vertically
```

### 2. Consistent Class Box Size
```
1. Select first class box
2. Note size in right panel (e.g., 200x300)
3. Select other boxes
4. Set to same width/height
```

### 3. Clean Line Routing
```
1. Right-click on line
2. Edit Style → Orthogonal
3. Adjust waypoints manually
```

### 4. Group Related Classes
```
1. Select User + Role
2. Right-click → Group
3. Draw container around them
4. Label: "User Management"
```

### 5. Add Legend
```
Create a text box with:
─────────────────────
LEGEND
─────────────────────
PK  = Primary Key
FK  = Foreign Key
1   = Exactly One
0..*  = Zero or Many
1..*  = One or Many
-   = Private
+   = Public
─────────────────────
```

---

## 🔧 Troubleshooting

### Issue: Tidak bisa tambah 3 section di class box
**Solution:** 
- Gunakan shape **Class** dari UML library (bukan Generic Class)
- Double-click untuk edit, tekan Tab untuk pindah ke section berikutnya

### Issue: Multiplicity tidak muncul di line
**Solution:**
- Klik pada line
- Di panel kanan, cari "Source/Target Label"
- Masukkan multiplicity manual

### Issue: Layout berantakan
**Solution:**
- Select all (Ctrl+A)
- Arrange → Layout → Hierarchical
- Atau gunakan Automatic Layout

### Issue: Warna tidak konsisten
**Solution:**
- Buat 1 class dengan warna yang benar
- Copy class tersebut untuk entity lain di group yang sama
- Ganti isi text saja

---

## 📚 Reference Files

File yang Anda perlukan:
1. ✅ `04-class-diagram-STANDARD.txt` - Definisi lengkap format text
2. ✅ `sipekma-classes-drawio.csv` - Entity definitions
3. ✅ `sipekma-relationships-drawio.csv` - Relationship definitions
4. ✅ `DRAWIO-GUIDE.md` - Panduan ini

---

## 🎯 Expected Final Result

Diagram Anda harus:
- ✅ Memiliki 8 UML class boxes dengan 3 sections
- ✅ Semua atribut dengan `-` (private)
- ✅ Semua method dengan `+` (public)
- ✅ 20 relationship lines dengan label dan kardinalitas
- ✅ Tipe data lowercase (varchar, bigint, datetime)
- ✅ Kardinalitas spesifik (`1`, `0..*`, `1..*`)
- ✅ Color-coded by functional group
- ✅ Clean hierarchical layout
- ✅ Kegiatan highlighted (orange)
- ✅ Notes pada entity penting
- ✅ Professional appearance untuk skripsi

---

## ⏱️ Time Estimate

- **Import/Setup**: 5 minutes
- **Create 8 Classes**: 20 minutes
- **Add 20 Relationships**: 15 minutes
- **Styling & Layout**: 10 minutes
- **Validation & Export**: 5 minutes

**Total**: ~55 minutes untuk diagram berkualitas tinggi

---

## 📞 Support

Jika ada kesulitan:
1. Check `04-class-diagram-STANDARD.txt` untuk referensi lengkap
2. Gunakan CSV files sebagai checklist
3. Follow layout guide untuk positioning
4. Validasi dengan checklist di atas

---

**Good Luck!** 🚀

**Generated:** May 19, 2026  
**For:** SIPEKMA Class Diagram - Draw.io  
**Compliance:** ✅ Standar Skripsi UML
