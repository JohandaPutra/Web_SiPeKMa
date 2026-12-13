# Sequence Diagrams - SIPEKMA

## 📁 Folder Structure

```
sequence/
├── README.md                           # This file
├── SEQUENCE-STANDARDS.md              # ⭐ Aturan wajib (MUST READ)
├── QUICK-REFERENCE.md                 # 📋 Cheat sheet
├── PROMPT-TEMPLATE.md                 # 📝 Copy-paste prompt untuk AI
├── code/                              # Mermaid code & documentation
│   ├── 04-sequence-login.mmd         # Login - Mermaid
│   ├── 04-sequence-login.md          # Login - Documentation
│   ├── 05-sequence-kelola-usulan.mmd # Kelola Usulan - Mermaid
│   ├── 06-sequence-unggah-dokumen.mmd# Upload Dokumen - Mermaid
│   ├── 07-sequence-validasi-kegiatan.mmd # Validasi - Mermaid
│   └── 08-sequence-master-data.mmd   # Master Data CRUD - Mermaid
└── lucid-ai/                          # Lucidchart AI prompts
    ├── 05-kelola-usulan-prompt.md
    ├── 06-unggah-dokumen-prompt.md
    ├── 07-validasi-kegiatan-prompt.md
    └── 08-master-data-prompt.md
```

## 📋 Daftar Sequence Diagrams

### 04. Login Process
**File:** `04-sequence-login.mmd` | `04-sequence-login.md`

**Deskripsi:** Alur proses autentikasi user dari membuka halaman login hingga berhasil masuk ke dashboard.

**Partisipan:**
- 👤 User (Actor)
- 🌐 Halaman Login (Boundary)
- 🎯 LoginController (Control)
- 📦 Model User (Entity)
- 🗄️ Database (Entity)

**Key Scenarios:**
1. Buka halaman login (GET /login)
2. Submit credentials (POST /login)
3. Validasi input (email, password)
4. Autentikasi dengan database
5. Verify password hash
6. Load relasi role
7. Buat session
8. Redirect ke dashboard

**Error Handling:**
- Email tidak terdaftar
- Password salah
- Validasi format email gagal
- Field kosong

---

### 05. Kelola Usulan Kegiatan ⭐ NEW
**File:** `05-sequence-kelola-usulan.mmd` | `05-sequence-kelola-usulan.md`  
**Lucid AI:** `lucid-ai/05-kelola-usulan-prompt.md`

**Deskripsi:** Proses insert data transaksi awal ke tabel kegiatans (create usulan baru oleh Mahasiswa HIMA).

**Partisipan:**
- Mahasiswa HIMA (Actor)
- View Form Usulan Kegiatan (Boundary)
- KegiatanController (Control)
- Model Kegiatan (Entity)

**Key Scenarios:**
1. Authorization check (hanya Hima)
2. Load master data (jenis kegiatan, jenis pendanaan)
3. Tampilkan form create
4. Validasi input form
5. Insert ke database dengan status 'draft'
6. Redirect dengan success message

**Business Rules:**
- Hanya Mahasiswa HIMA yang bisa create
- Status awal: 'draft', tahap: 'usulan'
- Tanggal akhir >= tanggal mulai
- user_id dan prodi_id auto dari Auth

---

### 06. Unggah Dokumen (Proposal/RAB/LPJ) ⭐ NEW
**File:** `06-sequence-unggah-dokumen.mmd` | `06-sequence-unggah-dokumen.md`  
**Lucid AI:** `lucid-ai/06-unggah-dokumen-prompt.md`

**Deskripsi:** Manajemen file fisik (PDF) dan penyimpanan path ke tabel kegiatan_files.

**Partisipan:**
- Mahasiswa HIMA (Actor)
- View Form Upload Proposal (Boundary)
- KegiatanController (Control)
- Model Kegiatan, Model KegiatanFile (Entity)
- Storage (Entity)

**Key Scenarios:**
1. Authorization check (owner only)
2. Validasi file (PDF, max 5MB)
3. Generate filename unique
4. Store file ke storage/app/public/proposals/
5. Delete old file jika status 'revisi'
6. Insert record ke kegiatan_files table

**File Requirements:**
- Format: PDF only
- Size: Max 5MB
- Naming: {kegiatan_id}_proposal_{timestamp}.pdf
- Path: storage/app/public/proposals/

---

### 07. Validasi Kegiatan ⭐ NEW
**File:** `07-sequence-validasi-kegiatan.mmd` | `07-sequence-validasi-kegiatan.md`  
**Lucid AI:** `lucid-ai/07-validasi-kegiatan-prompt.md`

**Deskripsi:** Logika persetujuan/penolakan oleh validator, pembaruan status, dan pencatatan ke approval_histories.

**Partisipan:**
- Approver (Pembina/Kaprodi/Wadek) (Actor)
- View Detail Kegiatan (Boundary)
- KegiatanController (Control)
- Model Kegiatan, Model ApprovalHistory (Entity)

**Key Scenarios:**
1. Authorization check (current_approver_role)
2. Prodi access check (kecuali Wadek & Admin)
3. Determine effective role (Admin bypass)
4. Insert approval history record
5. Determine next approver (3-level workflow)
6. Update status & stage transition (4-stage lifecycle)

**Approval Workflow (3-Level):**
- Level 1: Pembina HIMA
- Level 2: Kaprodi
- Level 3: Wadek III → Completed

**Stage Lifecycle (4-Stage):**
- Usulan → Proposal → Pendanaan → Laporan

---

### 08. Manajemen Master Data (CRUD User) ⭐ NEW
**File:** `08-sequence-master-data.mmd` | `08-sequence-master-data.md`  
**Lucid AI:** `lucid-ai/08-master-data-prompt.md`

**Deskripsi:** Proses standar CRUD untuk master data (contoh: User). Mewakili operasi Create, Read, Update, Delete.

**Partisipan:**
- Admin (Actor)
- View Form User (Boundary)
- UsersController (Control)
- Model User (Entity)

**Key Scenarios:**

**CREATE:**
1. Load master data (roles, prodis)
2. Validasi input (unique username, email)
3. Hash password dengan bcrypt
4. Insert ke database

**UPDATE:**
1. Load existing user data
2. Validasi (unique ignore current)
3. Optional password update (hash jika diisi)
4. Update record

**DELETE:**
1. Check self-delete prevention
2. Delete record dari database

**Validation Rules:**
- Username & Email: Unique
- Password: Min 8 chars, confirmed
- Role & Prodi: Must exist (foreign key)
- Cannot delete own account

---

## 🎨 Format & Standards

### ⭐ SEQUENCE STANDARDS (WAJIB BACA)

**📐 Complete Standards:** [`SEQUENCE-STANDARDS.md`](SEQUENCE-STANDARDS.md)

File ini berisi **aturan ketat** pembuatan sequence diagram untuk Bab 4 Skripsi:
- ✅ Prompt template untuk AI
- ✅ Aturan partisipan (4 lifeline wajib)
- ✅ Method naming (harus exact dengan kode)
- ✅ Arrow types rules
- ✅ Alt-else patterns
- ✅ Output format (raw Mermaid only)
- ✅ Pre-submit checklist

**WAJIB dibaca sebelum membuat sequence diagram baru!**

---

### Mermaid Syntax
Semua diagram menggunakan Mermaid syntax untuk kompatibilitas dengan:
- ✅ Lucidchart (Import PlantUML/Mermaid)
- ✅ Draw.io (Insert → Advanced → Mermaid)
- ✅ GitHub/GitLab markdown rendering
- ✅ VS Code extensions (Mermaid Preview)

### Naming Convention
```
[nomor]-sequence-[nama-proses].mmd    # Kode Mermaid murni
[nomor]-sequence-[nama-proses].md     # Dokumentasi lengkap
```

**Nomor:**
- 01-03: Reserved untuk diagram lain (use case, activity)
- 04+: Sequence diagrams

### UML Standards (Ringkasan)

> **📖 Lihat [`SEQUENCE-STANDARDS.md`](SEQUENCE-STANDARDS.md) untuk detail lengkap**

Setiap sequence diagram WAJIB memiliki:

1. **Judul Diagram:**
   ```mermaid
   title Sequence Diagram - [Nama Proses]
   ```

2. **4 Jenis Partisipan (Berurutan):**
   - `actor A as [Nama Aktor]` - Actor/User
   - `participant V as View [Nama Halaman]` - Boundary/UI
   - `participant C as [NamaController]` - Control/Logic
   - `participant M as Model [NamaModel]` - Entity/Data

3. **Arrow Types:**
   - `->>` (solid) - Synchronous call/request
   - `-->>` (dashed) - Asynchronous response/return

4. **Control Structures:**
   - `alt` ... `else` ... `end` - Conditional (error HARUS di alt)
   - `Note over` - Annotations

5. **Method Names:**
   - HARUS exact dengan kode asli (Laravel framework atau custom)
   - Contoh: `validate()`, `Auth::attempt()`, `where()->first()`

---

## 🚀 Cara Menggunakan

### 1. Preview di VS Code
Install extension: **Mermaid Preview** atau **Markdown Preview Mermaid Support**

```bash
# Buka file .mmd atau .md
# Tekan Ctrl+Shift+V (Preview)
```

### 2. Import ke Lucidchart
1. Buka Lucidchart
2. Import → PlantUML/Mermaid
3. Copy-paste isi file `.mmd`
4. Auto-generate diagram

### 3. Import ke Draw.io
1. Buka Draw.io
2. Arrange → Insert → Advanced → Mermaid
3. Paste kode dari file `.mmd`
4. Klik "Insert"
5. Edit layout jika diperlukan

### 4. Render di GitHub
GitHub otomatis render Mermaid dalam markdown:

````markdown
```mermaid
sequenceDiagram
    actor U as User
    participant V as View
    ...
```
````

### 5. Export ke PNG/SVG/PDF
**Via Mermaid CLI:**
```bash
npm install -g @mermaid-js/mermaid-cli

mmdc -i 04-sequence-login.mmd -o 04-sequence-login.png
mmdc -i 04-sequence-login.mmd -o 04-sequence-login.svg
mmdc -i 04-sequence-login.mmd -o 04-sequence-login.pdf
```

**Via Draw.io:**
1. Import Mermaid code
2. File → Export as → PNG/SVG/PDF

**Via Lucidchart:**
1. Import diagram
2. File → Download → Format pilihan

---

## 📖 Dokumentasi File .md

Setiap diagram memiliki file `.md` dengan dokumentasi lengkap:

### Struktur Dokumentasi
1. **Deskripsi** - Overview diagram
2. **Tujuan Diagram** - Goals & objectives
3. **Scenario Utama** - Main flows
4. **Business Rules** - Aturan bisnis
5. **Database Queries** - SQL queries yang dijalankan
6. **Security Features** - Fitur keamanan
7. **Testing Scenarios** - Test cases
8. **Implementation Notes** - Catatan implementasi
9. **References** - Referensi & related diagrams

### Contoh Section
```markdown
## 📊 Scenario Utama

### Scenario 1: Happy Path
**Flow:** User → View → Controller → Model → Database

**Key Actions:**
1. Step 1
2. Step 2
3. ...

**Database Changes:**
```sql
UPDATE table SET ...
```
```

---

## 🔗 Related Documents

### Essential Reading
- **📐 Sequence Standards (WAJIB):** [`SEQUENCE-STANDARDS.md`](SEQUENCE-STANDARDS.md)
- **📋 Quick Reference:** [`QUICK-REFERENCE.md`](QUICK-REFERENCE.md) - Cheat sheet
- **� Prompt Template:** [`PROMPT-TEMPLATE.md`](PROMPT-TEMPLATE.md) - Copy-paste untuk AI
- **�📚 Main UML Index:** [`../INDEX.md`](../INDEX.md)

### Project Root
- `penulisan/uml/INDEX.md` - Index semua UML diagrams
- `penulisan/uml/01-use-case-final.md` - Use Case Diagram
- `penulisan/uml/02-activity-approval.md` - Activity Diagram (Approval)
- `penulisan/uml/03-activity-tahapan.md` - Activity Diagram (Tahapan)
- `penulisan/uml/class/` - Class Diagrams

### Documentation
- `docs/ARCHITECTURE.md` - Arsitektur sistem
- `docs/DATABASE.md` - Database schema
- `docs/API-ROUTES.md` - API routes documentation

---

## ✅ Quality Checklist

Sebelum commit diagram baru, pastikan:

### Kode Mermaid (.mmd)
- [ ] Syntax valid (no errors di preview)
- [ ] Partisipan jelas (Actor, Boundary, Control, Entity)
- [ ] Arrow direction benar (request vs response)
- [ ] Alt-else untuk error handling
- [ ] Notes untuk logika kompleks
- [ ] Emoji icons untuk readability (opsional)

### Dokumentasi (.md)
- [ ] Deskripsi lengkap
- [ ] Scenario utama terdokumentasi
- [ ] Business rules dijelaskan
- [ ] Database queries tercantum
- [ ] Testing scenarios ada
- [ ] Implementation notes update
- [ ] Version & date tercantum

### Compliance
- [ ] Sesuai panduan skripsi (4 partisipan type)
- [ ] Mencerminkan kode asli di project
- [ ] Method names akurat
- [ ] Database queries sesuai migration
- [ ] Error handling complete

---

## 📌 Sequence Diagrams Roadmap

### ✅ Completed (5 of 5 Core Diagrams)
- [x] 04. Login Process
- [x] 05. Kelola Usulan Kegiatan
- [x] 06. Unggah Dokumen (Proposal/RAB/LPJ)
- [x] 07. Validasi Kegiatan (Approval Workflow)
- [x] 08. Manajemen Master Data (CRUD)

### 📋 Additional Diagrams (Optional)
- [ ] 09. Submit Usulan untuk Approval
- [ ] 10. Request Revisi oleh Approver
- [ ] 11. Export Data (Excel, PDF)
- [ ] 12. Dashboard Analytics (Load Widgets)
- [ ] 13. Logout Process

**Status:** ✅ **CORE DIAGRAMS COMPLETE** (5/5)  
**Coverage:** Login, CRUD, File Upload, Approval, Master Data

---

## 🛠️ Tools & Resources

### Diagram Tools
- **Lucidchart:** https://lucid.app/
- **Draw.io:** https://app.diagrams.net/
- **Mermaid Live Editor:** https://mermaid.live/

### Documentation
- **Mermaid Docs:** https://mermaid.js.org/
- **UML 2.5 Spec:** https://www.omg.org/spec/UML/2.5/
- **Laravel Docs:** https://laravel.com/docs/11.x

### VS Code Extensions
- Mermaid Preview
- Markdown Preview Mermaid Support
- PlantUML

---

**Maintainer:** SIPEKMA Development Team  
**Last Updated:** May 21, 2026  
**Version:** 1.0
