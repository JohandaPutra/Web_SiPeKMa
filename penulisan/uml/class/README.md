# 📚 Class Diagram SIPEKMA - Complete Package

**Version:** 2.1 - Organized Folder Structure  
**Last Updated:** May 19, 2026

---

## ⚠️ PENTING: Apa yang Berubah?

### ✅ v2.1 Updates (May 19, 2026):

**Folder Reorganization:**
- ✅ Semua file diorganisir ke dalam subfolder yang jelas
- ✅ `guides/` - Panduan step-by-step (Draw.io, Lucid AI)
- ✅ `reference/` - File referensi & backup
- ✅ `csv/` - File CSV untuk import/checklist
- ✅ Path references updated di semua dokumentasi

### ✅ v2.0 Perbaikan (UML Compliant):

| Issue | Sebelum (v1.0) | Sesudah (v2.0) | Status |
|-------|----------------|----------------|--------|
| **Visibility Modifier** | Tidak ada | `-` untuk atribut, `+` untuk method | ✅ FIXED |
| **Tipe Data** | Uppercase (String, Bigint) | Lowercase (varchar, bigint, datetime) | ✅ FIXED |
| **Kardinalitas** | Hanya `*` | Spesifik `1`, `0..*`, `1..*` | ✅ FIXED |
| **Label Relasi** | Kadang kosong | Semua punya kata kerja (English) | ✅ FIXED |
| **Methods** | Tidak ada | Ditambahkan untuk semua class | ✅ ADDED |

---

## 📦 File Package Contents

**Struktur Folder Baru (v2.1):**
```
class/
├── README.md (file ini)
├── guides/          # Panduan step-by-step
├── reference/       # File referensi & backup
└── csv/             # File CSV untuk import/checklist
```

### 🎯 Start Here (Pilih Berdasarkan Tool):

| Tool | File Utama | Lokasi | Deskripsi |
|------|-----------|--------|-----------|
| **Draw.io** | [DRAWIO-GUIDE.md](guides/DRAWIO-GUIDE.md) | `guides/` | Panduan lengkap step-by-step ⭐ |
| **dbdiagram.io** | [DBDIAGRAM-GUIDE.md](guides/DBDIAGRAM-GUIDE.md) | `guides/` | Code-first DB diagram (15 min) ⭐ |
| **Lucid AI** | [LUCID-AI-PROMPT-UPDATED.md](guides/LUCID-AI-PROMPT-UPDATED.md) | `guides/` | 3 versi prompt untuk AI ⭐ |
| **Reference** | [04-class-diagram-STANDARD.txt](reference/04-class-diagram-STANDARD.txt) | `reference/` | Format text lengkap |

### 📊 Supporting Files:

| File | Lokasi | Purpose | Use Case |
|------|--------|---------|----------|
| [sipekma-classes-drawio.csv](csv/sipekma-classes-drawio.csv) | `csv/` | Entity definitions (UML Class) | Import/checklist |
| [sipekma-relationships-drawio.csv](csv/sipekma-relationships-drawio.csv) | `csv/` | Relationship definitions (UML) | Import/checklist |
| [sipekma-database-schema-drawio.csv](csv/sipekma-database-schema-drawio.csv) ⭐ | `csv/` | Database schema (ER Diagram) | Import for DB schema |
| [sipekma-relationships-database.csv](csv/sipekma-relationships-database.csv) ⭐ | `csv/` | FK relationships (ER) | Import for DB connections |
| [sipekma-dbdiagram.dbml](reference/sipekma-dbdiagram.dbml) | `reference/` | DBML source for dbdiagram.io | Import DBML |
| [04-class-diagram.mmd](reference/04-class-diagram.mmd) | `reference/` | Mermaid source (old) | Backup only |
| [LUCID-QUICK-REF.md](guides/LUCID-QUICK-REF.md) | `guides/` | Quick reference card | Print & use |

---

## 🚀 Quick Start Guide

### **Scenario 1: Menggunakan Draw.io** (Manual, Recommended for Skripsi)

```
1. Buka DRAWIO-GUIDE.md
2. Ikuti Step 1-5:
   - Setup Draw.io
   - Buat 8 class entities
   - Tambah 20 relationships
   - Apply styling
   - Export diagram
3. Estimasi waktu: 55 menit
4. Output: PNG/PDF ready untuk skripsi
```

**Kelebihan:**
- ✅ Full control atas layout
- ✅ Gratis, no login required
- ✅ Export high-quality PNG/PDF
- ✅ Sesuai standar UML skripsi

---

### **Scenario 2: Menggunakan Lucid AI** (Auto-generate, Faster)

```
1. Buka LUCID-AI-PROMPT-UPDATED.md
2. Copy salah satu prompt:
   - Version 1: Complete & Detailed (recommended)
   - Version 2: Concise (quick preview)
   - Version 3: Step-by-step (incremental)
3. Paste ke Lucid AI
4. Review & adjust layout
5. Export
```

**Kelebihan:**
- ✅ Auto-generate cepat (5-10 menit)
- ✅ Professional appearance
- ✅ Easy collaboration

**Kekurangan:**
- ❌ Perlu account Lucid (free trial ok)
- ❌ AI might make mistakes (perlu review)

---

### **Scenario 3: Menggunakan dbdiagram.io** (Code-first, Fast & Precise)

```
1. Buka DBDIAGRAM-GUIDE.md
2. Go to dbdiagram.io
3. Copy-paste sipekma-dbdiagram.dbml
4. Auto-generate diagram
5. Adjust layout & colors
6. Export PNG/PDF/SQL
```

**Kelebihan:**
- ✅ Code-first approach (15-20 menit)
- ✅ Export SQL DDL otomatis
- ✅ Gratis dengan 10 diagrams
- ✅ Precise & consistent
- ✅ Real-time preview

**Kekurangan:**
- ❌ Fokus database (no methods)
- ❌ Online-only (tidak offline)
- ❌ Limited layout customization

**Best For:**
- Database schema + ER diagram
- Generate SQL migrations
- Code-oriented developers

---

### **Scenario 4: Database Schema / ER Diagram** (Draw.io, Simplified) ⭐ NEW

```
1. Buka Draw.io (diagrams.net)
2. Import csv/sipekma-database-schema-drawio.csv
3. Import csv/sipekma-relationships-database.csv
4. Layout tables (manual arrange)
5. Highlight PK/FK dengan colors
6. Export PNG/PDF
```

**Kelebihan:**
- ✅ Fokus database structure (NO methods clutter)
- ✅ Show constraints (PK, FK, UNIQUE, NOT NULL, INDEX)
- ✅ Simplified view - attributes only
- ✅ FK names sebagai relationship labels
- ✅ Lebih clean untuk dokumentasi database

**Kekurangan:**
- ❌ NO methods (bukan full UML class)
- ❌ NO cardinality display (fokus FK only)
- ❌ Manual layout required

**Best For:**
- Database documentation
- ER Diagram untuk DBA/Developer
- Fokus pada relasi tabel dan constraints
- Complement untuk full UML class diagram

**File yang Digunakan:**
- `csv/sipekma-database-schema-drawio.csv` - 8 tables dengan attributes + constraints
- `csv/sipekma-relationships-database.csv` - 10 FK relationships

**Waktu:** ~25-30 menit (lebih cepat dari full UML karena NO methods)

---

## 📋 Diagram Specifications (v2.0)

### Entities: 8 Classes

| Class | Attributes | Methods | Color | Priority |
|-------|------------|---------|-------|----------|
| **User** | 9 | 7 | Blue | Core |
| **Role** | 5 | 3 | Blue | Support |
| **Prodi** | 5 | 3 | Grey | Support |
| **Kegiatan** ⭐ | 16 | 6 | Orange | **MAIN** |
| **ApprovalHistory** | 10 | 4 | Yellow | Core |
| **KegiatanFile** | 11 | 5 | Grey | Support |
| **JenisKegiatan** | 4 | 4 | Green | Master |
| **JenisPendanaan** | 4 | 4 | Green | Master |

**Total:** 64 attributes + 36 methods = 100 elements

### Relationships: 20 Connections

| Type | Count | Format |
|------|-------|--------|
| One-to-One (1:1) | 2 | User → Role, User → Prodi |
| One-to-Many (1:0..*) | 13 | User → Kegiatan, dll. |
| Many-to-One (0..*:1) | 5 | Kegiatan → User, dll. |

**All relationships have:**
- ✅ English verb labels
- ✅ Specific multiplicity (1, 0..*, 1..*)
- ✅ Clear direction

---

## ✅ Compliance Checklist (Standar Skripsi)

Diagram Anda WAJIB memenuhi:

### Format ✓
- [ ] Visibility modifier: `-` untuk atribut (private)
- [ ] Visibility modifier: `+` untuk method (public)
- [ ] Tipe data lowercase: `varchar`, `bigint`, `datetime`, `text`
- [ ] BUKAN uppercase: ~~String~~, ~~Bigint~~, ~~Timestamp~~

### Structure ✓
- [ ] Setiap class punya 3 section: Name | Attributes | Methods
- [ ] Attributes di tengah dengan prefix `-`
- [ ] Methods di bawah dengan prefix `+`
- [ ] PK, FK, unique constraints ditandai

### Relationships ✓
- [ ] 20 relationships complete
- [ ] Setiap line punya label (kata kerja English)
- [ ] Multiplicity spesifik: `1`, `0..*`, `1..*` (BUKAN hanya `*`)
- [ ] Arrow direction correct

### Styling ✓
- [ ] Color-coded: Blue, Orange, Yellow, Green, Grey
- [ ] Kegiatan highlighted (Orange)
- [ ] Layout hierarchical
- [ ] Notes added untuk entity penting

---

## 🎯 Step-by-Step Workflow

### Phase 1: Preparation (5 minutes)
```
1. Baca README.md ini (file yang sedang Anda baca)
2. Pilih tool (Draw.io atau Lucid AI)
3. Download/print reference files:
   - reference/04-class-diagram-STANDARD.txt (reference)
   - csv/sipekma-classes-drawio.csv (checklist)
   - csv/sipekma-relationships-drawio.csv (checklist)
```

### Phase 2: Creation (30-55 minutes)
```
Draw.io:
1. Follow guides/DRAWIO-GUIDE.md step-by-step
2. Create 8 classes with attributes + methods
3. Add 20 relationships with labels
4. Apply colors & layout
5. Add notes

Lucid AI:
1. Open guides/LUCID-AI-PROMPT-UPDATED.md
2. Copy Version 1 prompt
3. Paste to Lucid AI
4. Review generated diagram
5. Fix any mistakes (check dengan Compliance Checklist)
```

### Phase 3: Validation (10 minutes)
```
1. Gunakan Compliance Checklist di atas
2. Check semua visibility modifier (-/+)
3. Verify tipe data lowercase
4. Confirm multiplicity spesifik (1, 0..*, 1..*)
5. Ensure semua relationships labeled
```

### Phase 4: Export (5 minutes)
```
1. Export PNG (300 DPI untuk print)
2. Export PDF (A3 landscape)
3. Save XML/drawio (untuk future editing)
4. Backup files
```

---

## 📖 Detailed File Descriptions

### 1. **guides/DRAWIO-GUIDE.md** ⭐
- **Size:** Full guide (~5000 words)
- **Content:** Step-by-step manual creation
- **For:** Draw.io users (manual control)
- **Time:** 55 minutes
- **Output:** High-quality diagram ready untuk skripsi

### 2. **guides/DBDIAGRAM-GUIDE.md** ⭐
- **Size:** Complete guide (~4000 words)
- **Content:** Code-first dengan DBML syntax
- **For:** dbdiagram.io users (code-oriented)
- **Time:** 15-20 minutes
- **Output:** DB diagram + SQL DDL

### 3. **guides/LUCID-AI-PROMPT-UPDATED.md** ⭐
- **Size:** 3 prompts + checklist
- **Content:** AI-ready prompts dengan formatting rules
- **For:** Lucid AI users (fast generation)
- **Time:** 5-10 minutes + review
- **Output:** Auto-generated diagram (perlu minor adjustments)

### 4. **reference/04-class-diagram-STANDARD.txt**
- **Size:** Complete reference
- **Content:** All 8 classes dengan attributes + methods + relationships
- **For:** Reference saat membuat diagram manual
- **Format:** Plain text, easy to copy-paste

### 5. **reference/sipekma-dbdiagram.dbml**
- **Size:** DBML source (~15 KB)
- **Content:** Database schema dalam DBML format
- **For:** Import to dbdiagram.io
- **Bonus:** Auto-generate SQL DDL

### 6. **csv/sipekma-classes-drawio.csv**
- **Size:** 9 rows (8 classes + header)
- **Content:** Entity definitions with attributes, methods, notes
- **For:** Import to Draw.io atau sebagai checklist

### 7. **csv/sipekma-relationships-drawio.csv**
- **Size:** 21 rows (20 relationships + header)
- **Content:** Relationship definitions dengan multiplicity & labels
- **For:** Import to Draw.io atau sebagai checklist (UML Class Diagram)

### 8. **csv/sipekma-database-schema-drawio.csv** ⭐ NEW
- **Size:** 9 rows (8 tables + header)
- **Content:** Database schema fokus (PK/FK/UNIQUE/NOT NULL/INDEX markers, NO methods, NO timestamps)
- **For:** Import to Draw.io untuk **ER Diagram / Database Schema**
- **Purpose:** Simplified view - attributes only dengan constraints

### 9. **csv/sipekma-relationships-database.csv** ⭐ NEW
- **Size:** 11 rows (10 relationships + header)
- **Content:** Database relationships dengan FK names (NO cardinality display)
- **For:** Import to Draw.io untuk **ER Diagram connections**
- **Purpose:** Fokus pada relasi database (Many-to-One dengan FK names)

### 10. **guides/LUCID-QUICK-REF.md**
- **Size:** Quick reference card
- **Content:** Summary of entities, relationships, and formatting rules
- **For:** Quick lookup during diagram creation

### 11. **reference/04-class-diagram.mmd**
- **Size:** Mermaid source (deprecated)
- **Content:** Old Mermaid version (v1.0)
- **For:** Backup/historical reference only

---

## 🎨 Expected Final Output

Diagram Anda akan terlihat seperti:

```
┌─────────────────────────────────────────┐
│           📊 CLASS DIAGRAM              │
│         SIPEKMA - Version 2.0            │
│  Compliant dengan Standar UML Skripsi   │
└─────────────────────────────────────────┘

        ┌────────┐      ┌────────┐
        │  Role  │      │ Prodi  │
        │  [Blue]│      │ [Grey] │
        └───┬────┘      └───┬────┘
            │              │
            └─────┬────────┘
                  │
            ┌─────▼─────┐
            │   User    │
            │  [Blue]   │
            └─────┬─────┘
                  │
    ┌─────────────┼─────────────┐
    │             │             │
┌───▼────────┐    │    ┌────────▼───┐
│JenisKegiatan│   │    │JenisPendanaan│
│  [Green]   │   │    │   [Green]   │
└───┬────────┘    │    └────────┬───┘
    │       ┌─────▼──────┐      │
    └───────►  Kegiatan  ◄──────┘
            │  [ORANGE]  │
            │   ⭐CORE   │
            └─────┬──────┘
                  │
        ┌─────────┴──────────┐
        │                    │
┌───────▼──────┐    ┌────────▼─────┐
│ApprovalHistory│    │ KegiatanFile │
│   [Yellow]   │    │    [Grey]    │
└──────────────┘    └──────────────┘

✅ 8 Classes with 3 sections each
✅ 64 Attributes (all with -)
✅ 36 Methods (all with +)
✅ 20 Relationships (all labeled)
✅ Specific multiplicity (1, 0..*, 1..*)
✅ Color-coded by function
```

---

## ⏱️ Time Estimates

| Method | Preparation | Creation | Validation | Export | Total |
|--------|-------------|----------|------------|--------|-------|
| **Draw.io Manual** | 5 min | 40 min | 10 min | 5 min | **60 min** |
| **dbdiagram.io Code** | 2 min | 10 min | 3 min | 3 min | **18 min** |
| **Lucid AI Auto** | 5 min | 10 min | 10 min | 5 min | **30 min** |

**Recommendation:** 
- Untuk kualitas terbaik & full control: **Draw.io**
- Untuk cepat & code-first: **dbdiagram.io** (dapat SQL DDL bonus!)
- Untuk prototype dengan AI: **Lucid AI** → review → adjust

---

## 🔧 Troubleshooting

### Issue: Diagram tidak sesuai standar skripsi
**Solution:** Gunakan Compliance Checklist di atas, perbaiki satu-satu

### Issue: CSV tidak bisa di-import ke Draw.io
**Solution:** Draw.io tidak support direct CSV import untuk UML, gunakan CSV sebagai checklist manual

### Issue: Lucid AI generate dengan format salah
**Solution:** 
1. Check prompt Version 1 (paling detail)
2. Review generated diagram
3. Fix mistakes sesuai "Common AI Mistakes" di LUCID-AI-PROMPT-UPDATED.md

### Issue: Terlalu banyak relationships, diagram berantakan
**Solution:**
1. Gunakan hierarchical layout
2. Group related classes
3. Use waypoints untuk routing lines
4. Reference layout guide di DRAWIO-GUIDE.md

---

## 📚 Additional Resources

### Internal Docs:
- `../../docs/DATABASE.md` - Database documentation
- `../../docs/ARCHITECTURE.md` - System architecture
- `../../docs/API-ROUTES.md` - API documentation

### External Resources:
- [UML Class Diagram Tutorial](https://www.visual-paradigm.com/guide/uml-unified-modeling-language/uml-class-diagram-tutorial/)
- [Draw.io Documentation](https://www.diagrams.net/doc/)
- [Lucid Tutorial](https://lucid.co/tutorials)

---

## 📝 Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0.0 | May 18, 2026 | Initial release (Mermaid-based) |
| 2.0.0 | May 19, 2026 | Major update: Compliant dengan standar skripsi UML |
| **2.1.0** | **May 19, 2026** | **Folder reorganization for better navigation** |

**v2.1.0 Changes:**
- ✅ Reorganized into structured folders (guides/, reference/, csv/)
- ✅ Updated all file path references
- ✅ Improved file discoverability
- ✅ Better separation of concerns

**v2.0.0 Changes:**
- ✅ Added visibility modifiers (-, +)
- ✅ Changed data types to lowercase
- ✅ Added methods section for all classes
- ✅ Fixed multiplicity to specific format (1, 0..*, 1..*)
- ✅ Added English verb labels on all relationships
- ✅ Created Draw.io guide (manual creation)
- ✅ Updated Lucid AI prompts with strict formatting rules
- ✅ Added compliance checklist
- ✅ Created CSV files for import/checklist

---

## ✅ Final Checklist Before Submission

- [ ] Diagram dibuat dengan Draw.io atau Lucid
- [ ] Semua 8 classes present dengan 3 sections
- [ ] Visibility modifiers correct (- untuk atribut, + untuk method)
- [ ] Tipe data lowercase (varchar, bigint, datetime)
- [ ] 20 relationships complete dengan labels
- [ ] Multiplicity spesifik (1, 0..*, 1..*)
- [ ] Color scheme applied
- [ ] Kegiatan highlighted (orange)
- [ ] Layout hierarchical dan readable
- [ ] Notes added untuk entity penting
- [ ] Exported PNG (300 DPI) ready untuk dokumen
- [ ] Exported PDF (A3) ready untuk print
- [ ] Backup XML/drawio file saved

---

## 🎯 Recommended Workflow

```
START
  │
  ├─> Baca README.md (file ini)
  │
  ├─> Pilih Tool:
  │   ├─> Draw.io → Follow guides/DRAWIO-GUIDE.md
  │   └─> Lucid AI → Use guides/LUCID-AI-PROMPT-UPDATED.md
  │
  ├─> Buat Diagram (30-60 menit)
  │
  ├─> Validate dengan Compliance Checklist
  │
  ├─> Fix issues jika ada
  │
  ├─> Export PNG + PDF
  │
  └─> DONE ✅
```

---

**Good Luck dengan pembuatan Class Diagram Anda!** 🚀

**Package:** SIPEKMA Class Diagram v2.1  
**Maintained by:** GitHub Copilot  
**For:** Skripsi Documentation - UML Compliant
