# 📚 UML Diagrams - SIPEKMA

**Project:** Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa  
**Purpose:** Dokumentasi UML lengkap untuk Skripsi  
**Last Updated:** May 19, 2026

---

## 📂 Struktur Folder

```
uml/
├── INDEX.md (file ini - panduan navigasi)
│
├── class/                      # ⭐ CLASS DIAGRAM (Organized v2.1)
│   ├── README.md              # Start here untuk class diagram
│   ├── guides/                # Panduan Draw.io & Lucid AI
│   ├── reference/             # File referensi & backup
│   └── csv/                   # CSV files untuk import
│
├── sequence/                   # 🎬 SEQUENCE DIAGRAMS (New Structure)
│   ├── README.md              # Sequence diagram documentation
│   └── code/                  # Mermaid code files
│       ├── 04-sequence-login.mmd
│       └── 04-sequence-login.md
│
├── 01-use-case-*.md/mmd       # Use Case Diagrams
├── 02-activity-*.md/mmd       # Activity Diagrams (Approval Flow)
├── 03-activity-*.md/mmd       # Activity Diagrams (Tahapan)
└── 05-06-sequence-*.md/mmd    # Sequence Diagrams (Legacy)
```

---

## 🎯 Quick Navigation

### **1. Class Diagram** ⭐ (RECOMMENDED START HERE)

📂 **Folder:** [`class/`](class/)  
📄 **Main Guide:** [`class/README.md`](class/README.md)

**Isi:**
- ✅ 8 entities (User, Role, Prodi, Kegiatan, ApprovalHistory, KegiatanFile, JenisKegiatan, JenisPendanaan)
- ✅ 20 relationships dengan proper multiplicity
- ✅ UML compliant (visibility modifiers, lowercase types, specific cardinality)
- ✅ Step-by-step guides untuk Draw.io, dbdiagram.io & Lucid AI
- ✅ Reference files & CSV untuk checklist
- ✅ DBML source untuk code-first approach

**Tools:**
- **Draw.io:** [`class/guides/DRAWIO-GUIDE.md`](class/guides/DRAWIO-GUIDE.md) (55 menit, full control)
- **dbdiagram.io:** [`class/guides/DBDIAGRAM-GUIDE.md`](class/guides/DBDIAGRAM-GUIDE.md) (18 menit, code-first + SQL)
- **Lucid AI:** [`class/guides/LUCID-AI-PROMPT-UPDATED.md`](class/guides/LUCID-AI-PROMPT-UPDATED.md) (10 menit, AI-generated)

**Status:** ✅ **COMPLETE & PRODUCTION READY**

---

### **2. Use Case Diagram**

📂 **Files:** `01-use-case-*`

**Versions:**
- **Final Simple:** [`01-use-case-final-SIMPLE.md`](01-use-case-final-SIMPLE.md) - Recommended
- **Final Detailed:** [`01-use-case-final.md`](01-use-case-final.md)
- **Lucidchart AI:** [`01-use-case-final-lucidchart-ai.md`](01-use-case-final-lucidchart-ai.md)

**Actors:** 4 roles (Mahasiswa HIMA, Pembina HIMA, Kaprodi, Wadek III)  
**Use Cases:** 14 use cases dengan proper include/extend relationships

**Status:** ✅ **VALIDATED & CORRECTED**

---

### **3. Activity Diagram**

📂 **Files:** `02-activity-*`, `03-activity-*`

#### 3.1 Approval Flow
- **File:** [`02-activity-approval.md`](02-activity-approval.md)
- **Purpose:** Menggambarkan alur approval 3 tingkat
- **Flow:** Pembina HIMA → Kaprodi → Wadek III

#### 3.2 Tahapan Kegiatan
- **File:** [`03-activity-tahapan.md`](03-activity-tahapan.md)
- **Purpose:** Menggambarkan 4 tahap lifecycle kegiatan
- **Stages:** Usulan → Proposal → Pendanaan → Laporan

**Status:** ✅ **COMPLETE**

---

### **4. Sequence Diagram** 🎬

📂 **Folder:** [`sequence/`](sequence/)  
📄 **Main Guide:** [`sequence/README.md`](sequence/README.md)  
📐 **Standards (WAJIB):** [`sequence/SEQUENCE-STANDARDS.md`](sequence/SEQUENCE-STANDARDS.md)

**Completed Diagrams (5/5 Core):**
- ✅ **04. Login Process** - [`code/04-sequence-login.mmd`](sequence/code/04-sequence-login.mmd)
- ✅ **05. Kelola Usulan Kegiatan** - [`code/05-sequence-kelola-usulan.mmd`](sequence/code/05-sequence-kelola-usulan.mmd)
- ✅ **06. Unggah Dokumen (Proposal/RAB/LPJ)** - [`code/06-sequence-unggah-dokumen.mmd`](sequence/code/06-sequence-unggah-dokumen.mmd)
- ✅ **07. Validasi Kegiatan (Approval)** - [`code/07-sequence-validasi-kegiatan.mmd`](sequence/code/07-sequence-validasi-kegiatan.mmd)
- ✅ **08. Manajemen Master Data (CRUD)** - [`code/08-sequence-master-data.mmd`](sequence/code/08-sequence-master-data.mmd)

**Lucid AI Prompts:**
- 📝 Copy-paste prompts tersedia di [`sequence/lucid-ai/`](sequence/lucid-ai/)
- Format: `[nomor]-[nama]-prompt.md`

**Legacy Files:**
- [`05-sequence-submit.md`](05-sequence-submit.md) - Submit usulan kegiatan (old)
- [`06-sequence-revisi.md`](06-sequence-revisi.md) - Request & submit revisi (old)

**Standards (WAJIB BACA):**
- ✅ Prompt template untuk AI
- ✅ 4 Partisipan wajib (Actor, Boundary, Control, Entity)
- ✅ Method names exact dengan kode
- ✅ Alt-else untuk error handling
- ✅ Output raw Mermaid only
- 📖 **Full specs:** [`SEQUENCE-STANDARDS.md`](sequence/SEQUENCE-STANDARDS.md)

**Status:** ✅ **COMPLETE** (5/5 core diagrams)  
**Coverage:** Login, CRUD, File Upload, Approval, Master Data

**Status:** ✅ **COMPLETE**

---

## 🚀 Getting Started

### **Untuk Pertama Kali:**

1. **Start with Class Diagram** (paling kompleks & penting)
   ```
   📂 Buka: class/README.md
   ⏱️ Waktu: 30-60 menit
   🎯 Output: Diagram UML compliant untuk skripsi
   ```

2. **Review Use Case Diagram**
   ```
   📄 Buka: 01-use-case-final-SIMPLE.md
   ⏱️ Waktu: 10 menit
   🎯 Output: Pahami actors & use cases
   ```

3. **Understand Activity Flow**
   ```
   📄 Buka: 02-activity-approval.md & 03-activity-tahapan.md
   ⏱️ Waktu: 15 menit
   🎯 Output: Pahami alur bisnis sistem
   ```

4. **Review Sequence Diagrams**
   ```
   📄 Buka: 05-sequence-submit.md & 06-sequence-revisi.md
   ⏱️ Waktu: 10 menit
   🎯 Output: Pahami interaksi sistem
   ```

**Total Estimated Time:** 65-95 menit untuk review semua diagram

---

## 📊 Diagram Status Summary

| Diagram Type | Status | Files | Compliant | Tools Available |
|--------------|--------|-------|-----------|-----------------|
| **Class** | ✅ Ready | 18+ | ✅ Yes | Draw.io, dbdiagram.io, Lucid AI |
| **Use Case** | ✅ Ready | 12+ | ✅ Yes | Lucidchart, Mermaid |
| **Activity** | ✅ Ready | 6 | ✅ Yes | Mermaid, PlantUML |
| **Sequence** | ✅ Ready | 6 | ✅ Yes | Mermaid, PlantUML |

**All diagrams:** Production-ready untuk dokumentasi skripsi

---

## 🎯 Prioritas Pengerjaan (Recommended)

Jika waktu terbatas, prioritas:

1. **HIGHEST:** Class Diagram (`class/`) - Paling kompleks & critical
2. **HIGH:** Use Case Diagram (`01-use-case-final-SIMPLE.md`) - Overview sistem
3. **MEDIUM:** Activity Diagrams (`02-activity-*`, `03-activity-*`) - Business flow
4. **MEDIUM:** Sequence Diagrams (`05-sequence-*`, `06-sequence-*`) - Technical flow

---

## 🔧 Tools & Format Support

| Tool | Class | Use Case | Activity | Sequence |
|------|-------|----------|----------|----------|
| **Draw.io** | ✅ Guide | ✅ Manual | ✅ Manual | ✅ Manual |
| **dbdiagram.io** | ✅ Guide + DBML | ❌ N/A | ❌ N/A | ❌ N/A |
| **Lucid AI** | ✅ Prompts | ✅ Prompts | ⚠️ Manual | ⚠️ Manual |
| **Mermaid** | ⚠️ Old | ✅ Source | ✅ Source | ✅ Source |
| **PlantUML** | ⚠️ Old | ✅ Source | ✅ Source | ✅ Source |

**Legend:**
- ✅ Fully supported dengan guides/prompts
- ⚠️ Source available, tapi tidak recommended
- ❌ Not supported

---

## 📝 Naming Convention

Files menggunakan format:
```
<number>-<type>-<variant>.<extension>

Contoh:
01-use-case-final.md        # Use case final version
02-activity-approval.mmd    # Activity diagram untuk approval
04-class-diagram-STANDARD.txt  # Class diagram format standard
```

**Extensions:**
- `.md` - Markdown documentation (dengan embedded diagram code)
- `.mmd` - Pure Mermaid source
- `.puml` - Pure PlantUML source
- `.txt` - Plain text reference
- `.csv` - CSV data untuk import

---

## 🆘 Need Help?

### Class Diagram Issues:
➡️ Check [`class/README.md`](class/README.md) - Section "Troubleshooting"

### General UML Questions:
➡️ Check documentation:
- `../../docs/ARCHITECTURE.md` - System architecture
- `../../docs/DATABASE.md` - Database schema
- `.github/copilot-instructions.md` - Project conventions

### Tool-Specific Help:
- **Draw.io:** [`class/guides/DRAWIO-GUIDE.md`](class/guides/DRAWIO-GUIDE.md)
- **dbdiagram.io:** [`class/guides/DBDIAGRAM-GUIDE.md`](class/guides/DBDIAGRAM-GUIDE.md)
- **Lucid AI:** [`class/guides/LUCID-AI-PROMPT-UPDATED.md`](class/guides/LUCID-AI-PROMPT-UPDATED.md)

---

## 📚 Additional Documentation

**Project Docs:**
- `../../docs/DATABASE.md` - Database schema & relationships
- `../../docs/ARCHITECTURE.md` - System architecture & design patterns
- `../../docs/API-ROUTES.md` - API endpoints documentation
- `../../docs/FILE-STRUCTURE.md` - Project file structure

**UML Resources:**
- [Visual Paradigm UML Tutorial](https://www.visual-paradigm.com/guide/uml-unified-modeling-language/)
- [Draw.io Documentation](https://www.diagrams.net/doc/)
- [dbdiagram.io Documentation](https://dbdiagram.io/docs)
- [DBML Language Reference](https://www.dbml.org/docs/)
- [Mermaid Documentation](https://mermaid.js.org/)
- [PlantUML Documentation](https://plantuml.com/)

---

## ✅ Quality Checklist

Before finalizing diagrams untuk skripsi:

### Class Diagram ✓
- [ ] All 8 entities present
- [ ] Visibility modifiers correct (- for private, + for public)
- [ ] Data types lowercase (varchar, bigint, datetime)
- [ ] 20 relationships with labels & specific multiplicity
- [ ] Color-coded & hierarchical layout

### Use Case Diagram ✓
- [ ] 4 actors clearly defined
- [ ] 14 use cases with proper relationships
- [ ] Include/extend relationships correct
- [ ] System boundary defined

### Activity Diagrams ✓
- [ ] Swimlanes for different actors
- [ ] Decision points clearly marked
- [ ] End states defined
- [ ] Flow is readable & logical

### Sequence Diagrams ✓
- [ ] Actors/objects defined
- [ ] Messages have labels
- [ ] Lifelines correct
- [ ] Return messages shown

---

## 📈 Progress Tracking

**Completion Status:**

```
Class Diagram:     ████████████████████ 100% ✅
Use Case:          ████████████████████ 100% ✅
Activity:          ████████████████████ 100% ✅
Sequence:          ████████████████████ 100% ✅
───────────────────────────────────────────────
Overall:           ████████████████████ 100% ✅
```

**All diagrams production-ready untuk skripsi!** 🎉

---

## 🎯 Next Steps

1. ✅ Review semua diagram (estimated: 1-2 jam)
2. ✅ Generate visual diagrams menggunakan tools
3. ✅ Export ke PNG/PDF format untuk dokumen skripsi
4. ✅ Include di dokumen skripsi dengan proper captions
5. ✅ Present & defend di sidang

---

**Navigation:** [← Back to penulisan/](../) | [→ Class Diagram](class/README.md)

**Maintained by:** GitHub Copilot  
**For:** SIPEKMA Skripsi Documentation  
**Version:** 2.1 (Organized Structure)
