# Ultra-Minimal Sequence Diagrams

Versi **ultra-minimal** dari sequence diagrams SIPEKMA dengan fokus pada flow tanpa detail documentation.

## 📋 Filosofi Ultra-Minimal

### Prinsip "Flow over Documentation"

| Aspek | Standard Version | Ultra-Minimal Version |
|-------|------------------|----------------------|
| **Note Boxes** | 4-7 per diagram | 0-2 per diagram |
| **Business Logic Notes** | Detailed | Critical only |
| **Form Details** | Listed fields | Generic label |
| **Validation Details** | Full rules | Summary only |
| **SQL Syntax** | Table + columns | Table only |
| **File Size** | ~80-100 lines | ~40-60 lines |

### ✅ Apa yang DIPERTAHANKAN

1. **4-Lifeline Pattern** - Tetap Actor → Boundary → Control → Entity
2. **Exact Method Names** - `Auth::check()`, `validate()`, `storeAs()`, etc.
3. **Hybrid Language** - Technical terms + Indonesian responses
4. **Alt-Else Structure** - Semua branching logic lengkap
5. **Critical Business Logic** - Approval workflow, stage transitions

### ❌ Apa yang DIHILANGKAN

1. **Form Field Listing** - "input data user (name, email, ...)" → hapus
2. **Validation Rule Details** - "required|unique|min:8" → minimal/hapus
3. **SQL Column Details** - "INSERT users SET name, email..." → hapus
4. **Context Notes** - General explanations yang sudah obvious
5. **Storage Path Details** - "storage/app/public/..." → hapus

---

## 📊 Perbandingan File Statistics

| Diagram | Standard Lines | Minimal Lines | Reduction | Note Count |
|---------|---------------|---------------|-----------|------------|
| **04-Login** | 57 lines | **42 lines** | -26% | 2 → 0 |
| **05-Kelola Usulan** | 43 lines | **32 lines** | -26% | 3 → 0 |
| **06-Unggah Dokumen** | 76 lines | **50 lines** | -34% | 3 → 1 |
| **07-Validasi** | 81 lines | **58 lines** | -28% | 3 → 2 |
| **08-Master Data** | 97 lines | **78 lines** | -20% | 3 → 2 |

**Total Reduction:** ~28% average

---

## 🎯 Kapan Menggunakan Versi Mana?

### Standard Version (`../code/`) - Untuk:

✅ **Dokumentasi Skripsi/Thesis**  
✅ **Presentasi Detail** - Perlu explain implementation  
✅ **Code Review** - Tim perlu understand validation rules  
✅ **Development Documentation** - Developer reference  
✅ **Academic Submission** - Butuh detail lengkap

### Ultra-Minimal Version (`./minimal/`) - Untuk:

✅ **Presentasi Slide** - Focus pada flow, bukan detail  
✅ **Overview Diagram** - High-level architecture  
✅ **Poster/Banner** - Limited space  
✅ **Quick Reference** - Cepat understand process flow  
✅ **Sidang Proposal** - Explain logic tanpa detail teknis

---

## 📂 Isi Folder

```
minimal/
├── README.md (this file)
├── 04-sequence-login-minimal.mmd
├── 05-sequence-kelola-usulan-minimal.mmd
├── 06-sequence-unggah-dokumen-minimal.mmd
├── 07-sequence-validasi-kegiatan-minimal.mmd
└── 08-sequence-master-data-minimal.mmd
```

---

## 🔍 Contoh Perbedaan

### Note Boxes - Standard vs Minimal

**Standard Version (06-unggah-dokumen.mmd):**
```mermaid
Note over C: PDF, max 5MB
Note over MF: INSERT kegiatan_files: tahap, file_path, file_size
Note over H,S: File tersimpan di storage/app/public/proposals/
```

**Ultra-Minimal Version (06-unggah-dokumen-minimal.mmd):**
```mermaid
Note over C: PDF, max 5MB
# Hanya 1 Note yang benar-benar critical (validation constraint)
```

### SQL Details - Standard vs Minimal

**Standard Version (08-master-data.mmd):**
```mermaid
Note over M: INSERT users: name, email, password, role_id, prodi_id
Note over M: UPDATE users: name, email, password, role_id
Note over M: DELETE users WHERE id=?
```

**Ultra-Minimal Version (08-master-data-minimal.mmd):**
```mermaid
# Tidak ada Note untuk SQL - sudah clear dari arrow label
C->>M: User::create(data)
C->>M: user->update(data)
C->>M: user->delete()
```

### Business Logic - TETAP DIPERTAHANKAN

**Kedua versi tetap menyertakan Note untuk business logic critical:**

```mermaid
# Approval workflow chain
Note over C: pembina_hima→kaprodi→wadek_iii→completed

# Stage transition
Note over C: usulan→proposal→pendanaan→laporan
```

---

## 💡 Rekomendasi Penggunaan

### Untuk Skripsi/Thesis

**Bab 3 (Perancangan Sistem):**  
→ Gunakan **Standard Version** - Full detail  

**Bab 4 (Implementasi):**  
→ Gunakan **Standard Version** - Full detail

**Presentation Slide:**  
→ Gunakan **Ultra-Minimal Version** - Better readability

**Poster Ilmiah:**  
→ Gunakan **Ultra-Minimal Version** - Space efficient

### Untuk Dokumentasi Developer

**API Documentation:**  
→ Gunakan **Standard Version** - Need validation details

**Architecture Overview:**  
→ Gunakan **Ultra-Minimal Version** - Big picture

**Code Review:**  
→ Gunakan **Standard Version** - Need implementation details

---

## ⚙️ Cara Render Diagram

### Via Mermaid Live Editor

1. Buka https://mermaid.live/
2. Copy-paste isi file `.mmd`
3. Export sebagai PNG/SVG

### Via VS Code Extension

1. Install extension: **Markdown Preview Mermaid Support**
2. Buka file `.mmd`
3. Preview dengan `Ctrl+Shift+V`

### Via Command Line (mmdc)

```powershell
# Install mermaid-cli
npm install -g @mermaid-js/mermaid-cli

# Render diagram
mmdc -i 04-sequence-login-minimal.mmd -o output.png
```

---

## 📝 Notes

- Semua diagram **error-free** dan tested dengan Mermaid renderer
- Tetap mengikuti **UML standards** untuk sequence diagram
- Tetap mengikuti **4-lifeline pattern** (Actor-Boundary-Control-Entity)
- **Hybrid language approach** konsisten di kedua versi
- File minimal **NOT a replacement** - gunakan sesuai context

---

**Created:** May 21, 2026  
**Version:** 1.0  
**Related:** [../code/](../code/) - Standard version diagrams
