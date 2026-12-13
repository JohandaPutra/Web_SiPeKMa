# 🎯 PANDUAN DBDIAGRAM.IO - SIPEKMA Class Diagram

**Tool:** dbdiagram.io (Database Diagram Designer)  
**Version:** 2.1 - UML Compliant  
**Estimasi Waktu:** 15-20 menit  
**Last Updated:** May 19, 2026

---

## 📋 Table of Contents

1. [Pendahuluan](#pendahuluan)
2. [Persiapan & Setup](#persiapan--setup)
3. [Import DBML File](#import-dbml-file)
4. [Customize Layout](#customize-layout)
5. [Styling & Colors](#styling--colors)
6. [Export Diagram](#export-diagram)
7. [Troubleshooting](#troubleshooting)

---

## 📖 Pendahuluan

### Apa itu dbdiagram.io?

**dbdiagram.io** adalah tool online gratis untuk membuat database diagram dengan syntax **DBML (Database Markup Language)**. Tool ini:

- ✅ **Code-first approach** - Tulis schema sebagai code, auto-generate diagram
- ✅ **Real-time preview** - Instant visualization
- ✅ **Export ke SQL** - Generate DDL untuk MySQL, PostgreSQL, SQL Server
- ✅ **Export image** - PNG, PDF, SVG
- ✅ **Free tier cukup** - 10 diagrams gratis (cukup untuk skripsi)
- ✅ **Collaboration** - Share link untuk review

### Kapan Menggunakan dbdiagram.io?

**Gunakan dbdiagram.io jika:**
- ✅ Anda suka code-first approach
- ✅ Perlu database schema + ER diagram sekaligus
- ✅ Ingin generate SQL DDL otomatis
- ✅ Butuh hasil cepat (15-20 menit)
- ✅ Lebih nyaman dengan text editor daripada drag-drop

**Jangan gunakan jika:**
- ❌ Perlu full UML class diagram dengan methods (dbdiagram.io fokus database)
- ❌ Butuh control penuh atas layout (auto-layout terbatas customization)
- ❌ Perlu diagram offline (dbdiagram.io online-only)

### dbdiagram.io vs Draw.io vs Lucid AI

| Aspek | dbdiagram.io | Draw.io | Lucid AI |
|-------|--------------|---------|----------|
| **Approach** | Code-first | Drag-drop | AI-generated |
| **Time** | 15-20 min | 55 min | 10 min |
| **Control** | Medium | High | Low |
| **Learning Curve** | Low | Medium | Very Low |
| **UML Compliance** | Partial (DB focus) | Full | Full |
| **Free** | ✅ Yes | ✅ Yes | ❌ Trial only |
| **Offline** | ❌ No | ✅ Yes | ❌ No |
| **Export SQL** | ✅ Yes | ❌ No | ❌ No |

---

## 🚀 Persiapan & Setup

### Step 1: Buka dbdiagram.io

1. Buka browser (Chrome/Firefox recommended)
2. Go to: **https://dbdiagram.io/**
3. Klik **"Try it now"** atau **"Start for free"**

### Step 2: Create Account (Optional tapi Recommended)

**Gratis dengan:**
- ✅ 10 diagrams
- ✅ Export PNG/PDF/SVG
- ✅ Export SQL
- ✅ Public/private diagrams

**Sign up:**
1. Klik **"Sign Up"** di pojok kanan atas
2. Gunakan email atau Google account
3. Verify email (jika pakai email signup)

**Tanpa account:**
- ⚠️ Bisa langsung pakai, tapi diagram tidak tersimpan
- ⚠️ Harus export segera atau data hilang saat refresh

### Step 3: Siapkan File DBML

File sudah tersedia di:
```
class/reference/sipekma-dbdiagram.dbml
```

**Atau download dari repository:**
- Path: `penulisan/uml/class/reference/sipekma-dbdiagram.dbml`
- Size: ~15 KB
- Format: Plain text (.dbml)

---

## 📥 Import DBML File

### Option A: Copy-Paste DBML Code (Recommended)

**Langkah-langkah:**

1. **Buka file DBML**
   ```
   class/reference/sipekma-dbdiagram.dbml
   ```

2. **Copy semua isi file** (Ctrl+A, Ctrl+C)

3. **Di dbdiagram.io:**
   - Klik **"New Diagram"** atau buka project baru
   - Hapus code sample yang ada
   - Paste code DBML (Ctrl+V)
   - Diagram auto-generate di sebelah kanan

4. **Rename diagram:**
   - Klik nama "Untitled diagram" di atas
   - Ganti jadi: `SIPEKMA - Class Diagram v2.1`

**Waktu:** 2 menit

### Option B: Import File Directly

**Langkah-langkah:**

1. **Di dbdiagram.io:**
   - Klik **"Import"** button (ikon upload)
   - Pilih **"From file"**

2. **Browse & select:**
   - Navigate ke `class/reference/sipekma-dbdiagram.dbml`
   - Klik **"Open"**

3. **Auto-generate:**
   - Diagram langsung muncul
   - Rename diagram jika perlu

**Waktu:** 1 menit

---

## 🎨 Customize Layout

### Memahami Auto-Layout

dbdiagram.io menggunakan **auto-layout algorithm** yang mengelompokkan tabel berdasarkan:
- Relationship connections
- Table groups (jika didefinisikan di DBML)
- Dependency hierarchy

**Default layout biasanya sudah bagus**, tapi Anda bisa adjust manual.

### Adjust Table Position

**Cara drag-and-drop:**

1. **Klik & hold** pada table header
2. **Drag** ke posisi yang diinginkan
3. **Release** untuk place
4. **Connection lines** auto-adjust

**Recommended layout untuk SIPEKMA:**

```
┌─────────────────────────────────────────┐
│         Top: roles, prodis              │
└─────────────────────────────────────────┘
                  ↓
┌─────────────────────────────────────────┐
│         Center: users                    │
└─────────────────────────────────────────┘
         ↙              ↓              ↘
┌──────────┐    ┌──────────────┐    ┌──────────┐
│jenis_    │    │  kegiatans   │    │jenis_    │
│kegiatans │    │  [MAIN]      │    │pendanaans│
└──────────┘    └──────────────┘    └──────────┘
                  ↓            ↓
          ┌───────────┐  ┌──────────────┐
          │approval_  │  │kegiatan_files│
          │histories  │  └──────────────┘
          └───────────┘
```

### Use Table Groups

File DBML sudah include **TableGroup** definitions:

```dbml
TableGroup user_management {
  roles
  prodis
  users
}

TableGroup core_business {
  kegiatans  // Ini yang harus di-highlight
}
```

**Cara aktifkan groups:**
1. Klik **"Layout"** menu di toolbar
2. Enable **"Show table groups"**
3. Tables auto-group dengan border warna

---

## 🎨 Styling & Colors

### Color Scheme (Manual)

dbdiagram.io tidak auto-color tables, Anda perlu set manual via DBML:

**Tambahkan color di table definition:**

```dbml
Table roles [headercolor: #2196F3] {
  // Blue untuk User Management
}

Table kegiatans [headercolor: #FF9800] {
  // Orange untuk Core Entity (HIGHLIGHT)
}

Table approval_histories [headercolor: #FFC107] {
  // Yellow untuk Audit Trail
}

Table jenis_kegiatans [headercolor: #4CAF50] {
  // Green untuk Master Data
}

Table kegiatan_files [headercolor: #9E9E9E] {
  // Grey untuk Support
}
```

**SIPEKMA Color Mapping:**

| Entity | Color | Hex Code | Group |
|--------|-------|----------|-------|
| roles, users, prodis | Blue | #2196F3 | User Management |
| kegiatans | Orange | #FF9800 | Core (MAIN) |
| approval_histories | Yellow | #FFC107 | Audit Trail |
| jenis_kegiatans, jenis_pendanaans | Green | #4CAF50 | Master Data |
| kegiatan_files | Grey | #9E9E9E | Support |

**Apply colors:**

1. **Edit DBML code** di panel kiri
2. **Tambahkan `[headercolor: #HEXCODE]`** setelah table name
3. **Auto-update** di preview panel

### Highlight Main Entity (kegiatans)

Untuk meng-highlight `kegiatans` sebagai CORE entity:

```dbml
Table kegiatans [headercolor: #FF9800, note: '⭐ CORE ENTITY - MAIN'] {
  // ... columns ...
}
```

**Plus manual styling:**
1. Drag `kegiatans` table ke **center** diagram
2. **Zoom in** sedikit untuk buat lebih prominent
3. Semua relationship lines akan konverge ke table ini

---

## 📤 Export Diagram

### Export as Image (PNG/PDF/SVG)

**Step-by-step:**

1. **Klik "Export"** button di toolbar
2. **Pilih format:**
   - **PNG** - Untuk insert di Word/Google Docs (recommended)
   - **PDF** - Untuk print atau submission digital
   - **SVG** - Untuk editing lanjut di Illustrator/Inkscape

3. **Settings export:**
   - **Quality:** High (300 DPI for PNG)
   - **Size:** A3 landscape (untuk diagram kompleks)
   - **Background:** White (transparent optional)

4. **Klik "Download"**
   - File auto-download ke folder Downloads/
   - Rename: `SIPEKMA-Class-Diagram-v2.1.png`

**Recommended export settings:**

| Format | Use Case | Settings |
|--------|----------|----------|
| PNG | Dokumen skripsi Word/PDF | 300 DPI, A3, White BG |
| PDF | Print hardcopy | A3 landscape, High quality |
| SVG | Future editing | Vector, All elements |

### Export as SQL (Bonus!)

**Gratis SQL DDL generation:**

1. **Klik "Export to SQL"** di menu
2. **Pilih database engine:**
   - MySQL (recommended untuk SIPEKMA)
   - PostgreSQL
   - SQL Server
   - SQLite

3. **Download SQL file**
   - File berisi CREATE TABLE statements
   - Include constraints, indexes, foreign keys

4. **Gunakan untuk:**
   - Migration validation
   - Database setup
   - Documentation reference

**Contoh output MySQL:**

```sql
CREATE TABLE `roles` (
  `id` bigint PRIMARY KEY AUTO_INCREMENT,
  `name` varchar(100) UNIQUE NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT (now()),
  `updated_at` datetime DEFAULT (now())
);

CREATE TABLE `users` (
  `id` bigint PRIMARY KEY AUTO_INCREMENT,
  -- ... columns ...
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  FOREIGN KEY (`prodi_id`) REFERENCES `prodis` (`id`)
);

-- ... 8 tables total
```

### Share Link (Collaboration)

**Untuk review dengan advisor:**

1. **Klik "Share"** button
2. **Toggle "Public access"** ON
3. **Copy link**
   - Example: `https://dbdiagram.io/d/sipekma-abc123`
4. **Kirim ke advisor** via email/WhatsApp
5. **Advisor bisa view** (read-only) tanpa account

**Privacy options:**
- **Public** - Anyone with link can view
- **Private** - Only you can access (default)

---

## ✅ Quality Checklist

Before finalizing, verify:

### Structure ✓
- [ ] All 8 tables present (roles, prodis, users, kegiatans, approval_histories, kegiatan_files, jenis_kegiatans, jenis_pendanaans)
- [ ] All columns with correct data types
- [ ] Primary keys marked (PK)
- [ ] Foreign keys defined with references

### Relationships ✓
- [ ] 20 relationships visible dengan arrows
- [ ] Cardinality shown (1:1, 1:N, N:1)
- [ ] Relationship lines not overlapping (adjust layout jika perlu)
- [ ] Main entity (kegiatans) di center dengan banyak connections

### Styling ✓
- [ ] Colors applied sesuai scheme (optional tapi recommended)
- [ ] kegiatans highlighted (orange header)
- [ ] Table groups visible (optional)
- [ ] Layout hierarchical & readable

### Documentation ✓
- [ ] Table notes visible (hover untuk lihat)
- [ ] Relationship notes accessible
- [ ] Business rules documented di DBML comments

### Export ✓
- [ ] PNG exported (300 DPI, A3, white background)
- [ ] PDF exported (untuk print)
- [ ] SQL exported (untuk validation)
- [ ] Filename proper: `SIPEKMA-Class-Diagram-v2.1`

---

## 🔧 Troubleshooting

### Issue 1: Diagram tidak muncul setelah paste DBML

**Possible causes:**
- Syntax error di DBML code
- Browser cache issue

**Solutions:**
1. Check **"Errors"** panel di bawah editor
2. Fix syntax errors (usually missing comma or bracket)
3. Refresh page (Ctrl+R)
4. Paste code lagi

### Issue 2: Relationship lines overlapping

**Solution:**
1. Drag tables untuk spread out
2. Use **"Auto-arrange"** button di Layout menu
3. Manual adjust table positions
4. Zoom in untuk working space lebih luas

### Issue 3: Export image blur/low quality

**Solution:**
1. Set export quality ke **300 DPI minimum**
2. Export as **SVG** dulu, convert to PNG dengan Inkscape (lossless)
3. Increase canvas size di export settings

### Issue 4: Foreign key not showing

**Check DBML syntax:**

```dbml
// ❌ WRONG
user_id bigint [ref: users.id]

// ✅ CORRECT
user_id bigint [ref: > users.id]
// OR
Ref: kegiatans.user_id > users.id
```

### Issue 5: Cannot export SQL

**Free tier limitation check:**
- Export SQL available di free tier
- Pastikan sudah login (anonymous mode limited)
- Max 10 exports per day di free tier

### Issue 6: Diagram tidak tersimpan

**Solution:**
- **Must create account** untuk save diagram
- Anonymous mode = temporary only
- Setelah login, diagram auto-save setiap edit

---

## 📚 DBML Syntax Quick Reference

### Table Definition

```dbml
Table table_name [settings] {
  column_name data_type [settings, note: 'description']
  
  Note: 'Table description'
  indexes {
    column_name [settings]
  }
}
```

### Column Settings

```dbml
id bigint [pk, increment]                    // Primary key auto increment
name varchar(255) [not null, unique]         // Not null + unique constraint
email varchar(255) [default: 'unknown']      // Default value
created_at datetime [default: `now()`]       // Function default
role_id bigint [ref: > roles.id]             // Foreign key inline
```

### Relationship Syntax

```dbml
// Inline reference
column_name data_type [ref: > other_table.column]

// Explicit reference (recommended)
Ref: table1.column > table2.column  // Many-to-one
Ref: table1.column < table2.column  // One-to-many
Ref: table1.column - table2.column  // One-to-one
Ref: table1.column <> table2.column // Many-to-many
```

### Cardinality Symbols

| Symbol | Meaning | Example |
|--------|---------|---------|
| `>` | Many-to-one | `users.role_id > roles.id` (many users to one role) |
| `<` | One-to-many | `roles.id < users.role_id` (one role to many users) |
| `-` | One-to-one | `users.id - profiles.user_id` |
| `<>` | Many-to-many | `students.id <> courses.id` |

### Table Groups

```dbml
TableGroup group_name {
  table1
  table2
  
  note: 'Group description'
}
```

### Enums

```dbml
enum status_enum {
  draft
  submitted
  approved
  rejected
}

Table kegiatans {
  status status_enum [not null, default: 'draft']
}
```

---

## 🎯 Step-by-Step Workflow Summary

**Total time: 15-20 minutes**

### Phase 1: Setup (2 min)
```
1. Buka dbdiagram.io
2. Create account (optional tapi recommended)
3. Create new diagram
```

### Phase 2: Import (2 min)
```
1. Open sipekma-dbdiagram.dbml
2. Copy all content
3. Paste ke dbdiagram.io editor
4. Auto-generate diagram
```

### Phase 3: Customize (5-10 min)
```
1. Adjust table layout (drag-and-drop)
2. Apply colors (edit DBML headercolor)
3. Enable table groups
4. Highlight kegiatans (center + orange)
```

### Phase 4: Validate (2 min)
```
1. Check all 8 tables present
2. Verify 20 relationships
3. Ensure no overlapping lines
4. Review with Quality Checklist
```

### Phase 5: Export (3 min)
```
1. Export PNG (300 DPI, A3, white BG)
2. Export PDF (A3 landscape)
3. Export SQL (MySQL) - bonus
4. Rename files properly
```

### Phase 6: Done! ✅
```
Files ready:
- SIPEKMA-Class-Diagram-v2.1.png
- SIPEKMA-Class-Diagram-v2.1.pdf
- SIPEKMA-Class-Diagram-v2.1.sql
```

---

## 🆚 Comparison with Other Tools

### dbdiagram.io vs Draw.io

| Aspek | dbdiagram.io | Draw.io |
|-------|--------------|---------|
| **Approach** | Code-first | Visual drag-drop |
| **Speed** | ⚡ Fast (15 min) | 🐢 Slower (55 min) |
| **Precision** | 🎯 High (code-based) | 🎨 Manual positioning |
| **UML Features** | ❌ No methods | ✅ Full UML |
| **Export SQL** | ✅ Yes | ❌ No |
| **Learning** | 📚 Low (if know SQL) | 📚 Medium |
| **Best For** | DB schema + ER diagram | Full UML class diagram |

### When to Use Each?

**Use dbdiagram.io if:**
- ✅ Fokus pada database schema
- ✅ Perlu export SQL DDL
- ✅ Lebih nyaman dengan code
- ✅ Butuh hasil cepat (15-20 min)

**Use Draw.io if:**
- ✅ Perlu full UML with methods
- ✅ Butuh control penuh layout
- ✅ Offline requirement
- ✅ Custom styling & annotations

**Use Both?**
- ✅ dbdiagram.io untuk database documentation
- ✅ Draw.io untuk UML class diagram lengkap dengan methods

---

## 📖 Additional Resources

### Official Documentation
- [dbdiagram.io Docs](https://dbdiagram.io/docs)
- [DBML Language Documentation](https://www.dbml.org/docs/)
- [DBML CLI Tools](https://www.dbml.org/cli/)

### Video Tutorials
- [dbdiagram.io Quick Start (YouTube)](https://www.youtube.com/results?search_query=dbdiagram.io+tutorial)
- [DBML Syntax Tutorial](https://www.youtube.com/results?search_query=dbml+tutorial)

### Related Files
- `reference/sipekma-dbdiagram.dbml` - DBML source code
- `reference/04-class-diagram-STANDARD.txt` - Full UML reference
- `guides/DRAWIO-GUIDE.md` - Alternative with Draw.io
- `guides/LUCID-AI-PROMPT-UPDATED.md` - Alternative with Lucid AI

### Internal Docs
- `../../../../docs/DATABASE.md` - Database documentation
- `../../../../docs/ARCHITECTURE.md` - System architecture

---

## 🎓 Tips & Best Practices

### Tip 1: Use Comments Extensively

```dbml
// This is a comment
// Helps understand code later

Table users {
  // User identification
  id bigint [pk, increment]
  
  // Login credentials
  username varchar(255) [unique, not null]
  password varchar(255) [not null]
  
  /* Multi-line comment
     for complex explanations */
}
```

### Tip 2: Group Related Tables

```dbml
TableGroup user_management {
  roles
  users
  prodis
}
// Makes layout cleaner
```

### Tip 3: Use Meaningful Notes

```dbml
Table kegiatans {
  status enum('draft','submitted') [note: '''
    Status workflow:
    - draft: editable
    - submitted: waiting approval
  ''']
}
```

### Tip 4: Version Control DBML File

- Save `.dbml` file di Git repository
- Track changes over time
- Easy to diff & merge
- Collaborate dengan team

### Tip 5: Export SQL untuk Validation

- Compare dengan actual database schema
- Find discrepancies early
- Use sebagai migration guide

---

## ✅ Final Checklist

Before submission:

- [ ] All 8 tables complete dengan columns
- [ ] All 20 relationships defined
- [ ] Colors applied (Blue, Orange, Yellow, Green, Grey)
- [ ] kegiatans highlighted di center
- [ ] Layout hierarchical & readable
- [ ] No overlapping relationship lines
- [ ] PNG exported (300 DPI, A3, white background)
- [ ] PDF exported (A3 landscape)
- [ ] SQL exported (MySQL) untuk validation
- [ ] Files renamed properly
- [ ] Backup DBML file saved

---

**Selamat! Diagram Anda ready untuk skripsi!** 🎉

**Guide:** DBDIAGRAM-GUIDE.md  
**Tool:** dbdiagram.io  
**Version:** 2.1  
**For:** SIPEKMA Class Diagram Documentation
