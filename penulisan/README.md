# 📚 Folder Penulisan Skripsi - SIPEKMA

**Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa**

Folder ini berisi semua diagram UML dan dokumentasi untuk penulisan skripsi.

---

## 📁 Struktur Folder

```
penulisan/
├── README.md                      # File ini (panduan utama)
├── uml/                           # Diagram UML (Use Case, Activity, Class, Sequence)
│   ├── 01-use-case-diagram.*     # Use Case Diagram
│   ├── 02-activity-approval.*    # Activity Diagram - Workflow Approval
│   ├── 03-activity-tahapan.*     # Activity Diagram - Siklus 4 Tahapan
│   ├── 04-class-diagram.*        # Class Diagram - Entity Relationships
│   ├── 05-sequence-submit.*      # Sequence Diagram - Submit & Approve
│   └── 06-sequence-revisi.*      # Sequence Diagram - Request Revisi
├── erd/                           # Entity Relationship Diagram
│   ├── database-schema.dbml      # Format untuk dbdiagram.io
│   ├── database-schema.mmd       # Format Mermaid
│   └── database-schema.md        # Penjelasan database
├── revisi/                        # Ruang untuk tracking revisi
│   ├── CHANGELOG.md              # Log perubahan diagram
│   └── feedback.md               # Catatan feedback & revisi
└── export/                        # Hasil export (PNG, PDF, SVG)
    └── README.md                 # Panduan export
```

---

## 🛠️ Tools Pihak Ketiga yang Didukung

### 1. **Mermaid Live Editor** (Recommended)
- **URL**: https://mermaid.live
- **File**: `*.mmd` (semua file Mermaid)
- **Cara**: Copy-paste konten file `.mmd` ke editor
- **Export**: PNG, SVG, PDF
- **Keunggulan**: ✅ Simple, fast, no registration needed

### 2. **PlantUML Online**
- **URL**: http://www.plantuml.com/plantuml/uml/
- **File**: `*.puml` (semua file PlantUML)
- **Cara**: Copy-paste konten file `.puml`
- **Export**: PNG, SVG
- **Keunggulan**: ✅ Standard UML notation

### 3. **Draw.io (diagrams.net)**
- **URL**: https://app.diagrams.net
- **File**: Import dari Mermaid/PlantUML atau edit manual
- **Export**: PNG, PDF, SVG, XML
- **Keunggulan**: ✅ Professional editing, banyak template

### 4. **Lucidchart** (Professional Collaboration) ⭐ NEW
- **URL**: https://lucid.app
- **File**: `uml/01-use-case-improved-lucidchart-ai.md` (AI prompt)
- **File**: `uml/01-use-case-improved-lucidchart-csv.md` (CSV import)
- **Cara**: 
  - **AI Generation**: Copy prompt dari file `-lucidchart-ai.md`, paste ke Lucidchart AI (beta feature)
  - **CSV Import**: Copy data dari file `-lucidchart-csv.md`, import via File > Import Data
  - **Manual**: Follow step-by-step guide di documentation
- **Export**: PNG, PDF, SVG (high-res 300 DPI)
- **Keunggulan**: ✅ AI-powered diagram generation, real-time collaboration, professional templates
- **Free Tier**: 3 editable documents (cukup untuk skripsi)
- **Student Discount**: Tersedia dengan email kampus

### 5. **dbdiagram.io** (Untuk ERD)
- **URL**: https://dbdiagram.io
- **File**: `erd/database-schema.dbml`
- **Cara**: Copy-paste konten DBML atau import file
- **Export**: PNG, PDF, SQL script
- **Keunggulan**: ✅ Khusus database schema, auto-layout

### 6. **VS Code Extensions** (Local)
- **Mermaid Preview**: `bierner.markdown-mermaid`
- **PlantUML**: `jebbs.plantuml`
- **Draw.io Integration**: `hediet.vscode-drawio`

---

## 📊 Daftar Diagram yang Tersedia

### ✅ 1. Use Case Diagram
**File**: `uml/01-use-case-diagram.*`

**Deskripsi**: Menggambarkan interaksi 5 aktor (Administrator, Wadek III, Kaprodi, Pembina, Hima) dengan 6 use case utama sistem.

**Aktor**:
- 👤 Administrator (Super Admin + Admin)
- 👤 Wadek III (Wakil Dekan III)
- 👤 Kaprodi (Kepala Program Studi)
- 👤 Pembina Hima (Pembina Himpunan Mahasiswa)
- 👤 Hima (Himpunan Mahasiswa)

**Use Cases**:
1. Mengelola Kegiatan (CRUD)
2. Submit Kegiatan untuk Approval
3. Approve/Reject/Revisi Kegiatan
4. Upload Dokumen (Proposal, RAB, LPJ)
5. Melihat Riwayat Kegiatan
6. Export Data Kegiatan

---

### ✅ 1.1. Use Case Diagram Improved (Complete with Include/Extend) ⭐ NEW
**File**: `uml/01-use-case-improved.*`

**Deskripsi**: Use Case Diagram yang disempurnakan dengan **31 use cases** (9 main + 22 sub) yang mencakup **100% kebutuhan sistem** dan menggunakan **UML best practices** dengan include/extend relationships.

**Aktor** (4 primary users):
- 👤 Hima (Himpunan Mahasiswa) - Student organization
- 👤 Pembina Hima - Level 1 Approver
- 👤 Kaprodi - Level 2 Approver  
- 👤 Wadek III - Level 3 Approver & Administrator

**Main Use Cases** (9):
1. **UC-00**: Login (with authentication & role verification)
2. **UC-01**: Dashboard (with notifications & alerts)
3. **UC-02**: Kelola Kegiatan - 4 Tahap (with validation & details)
4. **UC-03**: Submit Kegiatan (with completeness check)
5. **UC-04**: Proses Approval (with approve/revise/reject options)
6. **UC-05**: Upload Dokumen (with file validation)
7. **UC-06**: Riwayat Kegiatan (with filtering & export)
8. **UC-07**: Manajemen Master Data (Prodi, Jenis Kegiatan, Jenis Pendanaan)
9. **UC-09**: Logout (with session cleanup)

**UML Relationships**:
- **10 Include relationships** (<<include>>): Mandatory dependencies yang tidak bisa di-skip
- **12 Extend relationships** (<<extend>>): Optional/conditional features

**Available Formats**:
- `.mmd` - Mermaid version (quick preview di Mermaid Live)
- `.puml` - PlantUML version (standard UML notation)
- `.md` - Complete documentation dengan penjelasan detail setiap use case
- `-comparison.md` - Gap analysis vs previous version
- `-lucidchart-ai.md` - Natural language prompt untuk Lucidchart AI
- `-lucidchart-csv.md` - CSV data untuk Lucidchart import

**Coverage**: ✅ **100% system requirements** (17/17 kebutuhan terpenuhi)

---

### ✅ 2. Activity Diagram - Workflow Approval
**File**: `uml/02-activity-approval.*`

**Deskripsi**: Menggambarkan alur approval bertingkat dari Hima submit hingga Wadek III approve.

**Flow**:
1. Hima submit usulan (status: `draft` → `dikirim`)
2. Pembina Hima review (approve/revisi/tolak)
3. Kaprodi review (approve/revisi/tolak)
4. Wadek III review (approve/revisi/tolak)
5. Jika approved semua → pindah ke tahap berikutnya

**Decision Points**:
- Approve → Lanjut ke approver berikutnya
- Revisi → Kembali ke Hima untuk perbaikan
- Tolak → Workflow selesai (ditolak)

---

### ✅ 3. Activity Diagram - Siklus 4 Tahapan
**File**: `uml/03-activity-tahapan.*`

**Deskripsi**: Menggambarkan siklus 4 tahapan kegiatan dari Usulan hingga Laporan.

**Tahapan**:
1. **Usulan** → Isi detail kegiatan
2. **Proposal** → Upload proposal & dokumen pendukung
3. **Pendanaan** → Upload RAB & dokumen keuangan
4. **Laporan** → Upload LPJ & dokumentasi

**Transisi**: Setiap tahap harus approved oleh Pembina → Kaprodi → Wadek III sebelum pindah ke tahap berikutnya.

---

### ✅ 4. Class Diagram
**File**: `uml/04-class-diagram.*`

**Deskripsi**: Menggambarkan struktur class/entity dan relationship dalam sistem.

**Entities**:
- **User** (id, name, email, role_id, prodi_id)
- **Role** (id, name, display_name)
- **Prodi** (id, kode, nama_prodi)
- **Kegiatan** (id, user_id, prodi_id, nama_kegiatan, status, tahap, current_approver_role)
- **ApprovalHistory** (id, kegiatan_id, approver_user_id, approver_role, action, comment)
- **KegiatanFile** (id, kegiatan_id, tahap, file_path, uploaded_at)
- **JenisKegiatan** (id, nama_jenis)
- **JenisPendanaan** (id, nama_jenis)

**Relationships**:
- User 1-to-many Kegiatan
- Kegiatan 1-to-many ApprovalHistory
- Kegiatan 1-to-many KegiatanFile
- User belongs-to Role
- User belongs-to Prodi
- Kegiatan belongs-to JenisKegiatan, JenisPendanaan, Prodi

---

### ✅ 5. Sequence Diagram - Submit & Approve (Happy Path)
**File**: `uml/05-sequence-submit.*`

**Deskripsi**: Menggambarkan interaksi antar object saat Hima submit dan berhasil di-approve.

**Actors/Objects**:
- Hima (Actor)
- KegiatanController
- Kegiatan (Model)
- ApprovalHistory (Model)
- Database

**Flow**:
1. Hima click "Submit"
2. Controller validasi status (harus draft/revisi)
3. Update status → `dikirim`, current_approver → `pembina_hima`
4. Save to database
5. Return success message

6. Pembina click "Approve"
7. Controller validasi approver
8. Create ApprovalHistory record
9. Update current_approver → `kaprodi`
10. Save & notify next approver

---

### ✅ 6. Sequence Diagram - Request Revisi & Resubmit
**File**: `uml/06-sequence-revisi.*`

**Deskripsi**: Menggambarkan alternate flow saat approver minta revisi.

**Flow**:
1. Kaprodi click "Minta Revisi"
2. Controller validasi comment (wajib ada alasan)
3. Create ApprovalHistory dengan action `revisi`
4. Update status → `revisi` (current_approver tetap)
5. Notify Hima

6. Hima edit kegiatan
7. Hima click "Submit Ulang"
8. Controller validasi perubahan
9. Update status → `dikirim`
10. Kembali ke Kaprodi untuk review ulang

---

### ✅ 7. Entity Relationship Diagram (ERD)
**File**: `erd/database-schema.dbml`

**Deskripsi**: Diagram database schema untuk dbdiagram.io dengan semua table, column, dan foreign keys.

**Tables**: 16 tables (lihat `docs/DATABASE.md` untuk detail lengkap)

---

## 🚀 Cara Menggunakan

### **Option 1: Menggunakan Mermaid Live Editor** (Tercepat)

1. Buka https://mermaid.live
2. Buka file `*.mmd` di VS Code (contoh: `uml/01-use-case-diagram.mmd`)
3. Copy semua konten
4. Paste ke Mermaid Live Editor
5. Diagram akan ter-render otomatis
6. Download sebagai PNG/SVG untuk laporan

**Video Tutorial**: https://mermaid.js.org/ecosystem/tutorials.html

---

### **Option 2: Menggunakan PlantUML Online**

1. Buka http://www.plantuml.com/plantuml/uml/
2. Buka file `*.puml` di VS Code
3. Copy semua konten
4. Paste ke PlantUML editor
5. Download image

---

### **Option 3: Menggunakan dbdiagram.io** (Khusus ERD)

1. Buka https://dbdiagram.io/d
2. Click "Import" → "From DBML"
3. Copy konten dari `erd/database-schema.dbml`
4. Paste & import
5. Auto-layout akan ter-generate
6. Export as PNG/PDF

**Screenshot**:
```
[Import] → [From DBML] → [Paste Code] → [Import] → [Export]
```

---

### **Option 4: Menggunakan Lucidchart** ⭐ NEW (Professional & AI-Powered)

**Method A: AI Generation (Fastest)**

1. Buka https://lucid.app (login atau daftar gratis)
2. Create new document → Select "Blank"
3. Look for "Generate with AI" button atau ketik `/ai`
4. Buka file `uml/01-use-case-improved-lucidchart-ai.md`
5. Copy **complete prompt** dari section "Prompt for Lucidchart AI"
6. Paste ke Lucidchart AI input box
7. Click "Generate" → AI akan auto-create diagram
8. Refine manual jika perlu (adjust colors, layout)
9. Export: File → Download → PNG (300 DPI)

**Method B: CSV Import (Data-Driven)**

1. Buka https://lucid.app
2. Create new document
3. Buka file `uml/01-use-case-improved-lucidchart-csv.md`
4. Copy section "ACTORS CSV" (lines 8-11)
5. Di Lucidchart: File → Import Data → Paste Data
6. Map columns: Name → Shape Label, Color → Fill Color
7. Click "Import" → Actors ter-create otomatis
8. Repeat untuk "USE CASES CSV" dan "RELATIONSHIPS CSV"
9. Adjust layout dengan auto-arrange: Arrange → Auto Layout

**Method C: Manual Creation (Full Control)**

1. Follow step-by-step guide di file `-lucidchart-ai.md`
2. Section "Step-by-Step Manual Creation in Lucidchart"
3. 12 steps lengkap dengan detail

**Keunggulan Lucidchart**:
- ✅ AI-powered generation (hemat waktu 80%)
- ✅ Real-time collaboration (bisa dikerjakan bareng)
- ✅ Professional templates & styling
- ✅ High-res export (300 DPI, perfect untuk print)
- ✅ Student discount tersedia

**Free Tier**: 3 editable documents (cukup untuk semua diagram skripsi)

---

### **Option 5: Menggunakan VS Code** (Recommended untuk editing)

1. Install extension:
   - `Markdown Preview Mermaid Support` (bierner.markdown-mermaid)
   - `PlantUML` (jebbs.plantuml)

2. Buka file `*.mmd` atau `*.puml`

3. Tekan `Ctrl+Shift+V` untuk preview (Mermaid)
   atau `Alt+D` untuk preview (PlantUML)

4. Edit langsung di VS Code, preview live update

---

### **Option 6: Export ke Draw.io untuk Manual Editing**

1. Buka https://app.diagrams.net
2. Import dari Mermaid:
   - Arrange → Insert → Advanced → Mermaid
   - Paste kode Mermaid
   - Click "Insert"

3. Edit secara visual (drag & drop, styling, dll)

4. Export as PNG/PDF untuk laporan

---

## 📝 Cara Melakukan Revisi

### **Step 1: Baca Feedback**

Buka file `revisi/feedback.md` untuk melihat catatan feedback dari dosen pembimbing.

### **Step 2: Edit Diagram**

1. Buka file diagram yang perlu direvisi (contoh: `uml/01-use-case-diagram.mmd`)
2. Edit kode Mermaid/PlantUML sesuai feedback
3. Preview untuk memastikan perubahan benar

### **Step 3: Update Changelog**

Tambahkan entry di `revisi/CHANGELOG.md`:

```markdown
## [Revisi 2] - 2026-04-15

### Changed
- Use Case Diagram: Tambah use case "Mengelola Notifikasi"
- Activity Diagram: Perbaiki sequence approval workflow

### Feedback dari Dosen
- "Tambahkan use case untuk notifikasi" ✅ Done
- "Perjelas decision node di activity diagram" ✅ Done
```

### **Step 4: Export Ulang**

Export diagram yang sudah direvisi ke format PNG/PDF untuk diserahkan.

---

## 📤 Export untuk Laporan Skripsi

### **Format yang Direkomendasikan**

| Diagram | Format | Resolution | Tools |
|---------|--------|------------|-------|
| Use Case | PNG/SVG | 1920x1080 | Mermaid Live / PlantUML / **Lucidchart** |
| Use Case (Improved) | PNG (300 DPI) | 2400x1600 | **Lucidchart AI** (recommended) / PlantUML |
| Activity | PNG/SVG | 1920x1440 | Mermaid Live |
| Class | PNG/SVG | 2400x1600 | PlantUML (lebih rapi untuk class) |
| Sequence | PNG/SVG | 1920x1200 | PlantUML |
| ERD | PNG/PDF | 2400x1600 | dbdiagram.io |

### **Settings Export** (Recommended)

**Mermaid Live**:
- Format: SVG (scalable, tetap tajam di zoom)
- Theme: Default / Forest (untuk warna profesional)

**PlantUML**:
- Format: PNG (300 DPI untuk print quality)
- Skin: BlueModern / Sketchy

**Lucidchart** ⭐:
- Format: PNG (300 DPI) atau PDF (vector)
- Quality: High / Print Quality
- Transparent Background: OFF (untuk skripsi lebih baik white background)
- Include: All pages / Current page only
- Tips: Gunakan "Fit to Page" sebelum export untuk optimal framing

**dbdiagram.io**:
- Layout: Auto-arrange (centang semua tables)
- Export: PDF (vector, perfect untuk print)

---

## 🎨 Customization & Styling

### **Ubah Tema Mermaid**

Edit di bagian header file `.mmd`:

```mermaid
%%{init: {'theme':'forest'}}%%
```

**Available themes**: `default`, `forest`, `dark`, `neutral`, `base`

### **Ubah Warna PlantUML**

Tambahkan di bagian header file `.puml`:

```plantuml
!theme bluegray
skinparam backgroundColor #FEFEFE
```

---

## ❓ FAQ

### **Q: File mana yang harus saya gunakan untuk laporan?**
**A**: Gunakan file `.mmd` (Mermaid) atau `.puml` (PlantUML). Mermaid lebih simple, PlantUML lebih formal untuk UML standard.

### **Q: Bagaimana jika diagram terlalu besar?**
**A**: 
1. Split diagram menjadi beberapa bagian (contoh: Use Case per role)
2. Export dengan resolution lebih tinggi
3. Gunakan SVG format (bisa di-zoom tanpa blur)

### **Q: Apakah bisa edit di Microsoft Visio?**
**A**: Ya, export sebagai SVG dari Mermaid/PlantUML, lalu import ke Visio untuk editing lanjutan.

### **Q: Diagram tidak sesuai dengan sistem yang sudah jalan?**
**A**: Laporkan di `revisi/feedback.md`, saya akan update sesuai implementasi terbaru.

---

## 📞 Bantuan & Support

**Jika ada pertanyaan atau butuh revisi:**

1. Tulis di `revisi/feedback.md` dengan format:
   ```markdown
   ## [Request] - Tanggal
   
   **Diagram**: Use Case Diagram
   **Issue**: Aktor X tidak ada use case Y
   **Expected**: Tambahkan use case Y untuk aktor X
   ```

2. Atau langsung edit file diagram (Mermaid/PlantUML adalah text-based, mudah diedit)

---

## 📚 Referensi

- Mermaid Documentation: https://mermaid.js.org/
- PlantUML Guide: https://plantuml.com/guide
- dbdiagram.io Docs: https://dbdiagram.io/docs
- UML Best Practices: https://www.visual-paradigm.com/guide/uml-unified-modeling-language/

---

**Good luck dengan penulisan skripsi! 🎓**
