# 📊 USE CASE DIAGRAM - QUICK SUMMARY (SUPER SIMPLE)

**SIPEKMA** - Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa

---

## 🎯 STATISTICS AT A GLANCE

```
┌─────────────────────────────────────────────┐
│         SIPEKMA USE CASE DIAGRAM            │
│              SUPER SIMPLE VERSION            │
├─────────────────────────────────────────────┤
│  Actors                    : 4               │
│  Main Use Cases            : 9               │
│  Sub Use Cases             : 0               │
│  ─────────────────────────────────────────  │
│  TOTAL USE CASES           : 9               │
│  ─────────────────────────────────────────  │
│  Actor Associations        : 23              │
│  Requirements Coverage     : 100% (17/17)    │
└─────────────────────────────────────────────┘
```

---

## 👥 ACTORS & ACCESS

```
┌──────────────┬─────────┬───────────────────────────────────┐
│    ACTOR     │   UC    │          DESCRIPTION              │
├──────────────┼─────────┼───────────────────────────────────┤
│ Hima         │    7    │ Student Org (Create/Submit)       │
│ Pembina Hima │    5    │ Advisor (Approve L1)              │
│ Kaprodi      │    5    │ Head of Prodi (Approve L2)        │
│ Wadek III    │    6    │ Vice Dean (Approve L3 + Admin)    │
└──────────────┴─────────┴───────────────────────────────────┘
```

---

## 🎯 USE CASES (9)

```
┌────────┬─────────────────────────────┬──────────────────────┐
│   ID   │         USE CASE            │       ACTORS         │
├────────┼─────────────────────────────┼──────────────────────┤
│ UC-00  │ Login                       │ All (4)              │
│ UC-01  │ Dashboard                   │ All (4)              │
│ UC-02  │ Kelola Kegiatan (4 Tahap)   │ Hima                 │
│ UC-03  │ Submit Kegiatan             │ Hima                 │
│ UC-04  │ Proses Approval             │ Pembina,Kaprodi,Wadek│
│ UC-05  │ Upload Dokumen              │ Hima                 │
│ UC-06  │ Riwayat Kegiatan            │ All (4)              │
│ UC-07  │ Manajemen Master Data       │ Wadek III            │
│ UC-08  │ Logout                      │ All (4)              │
└────────┴─────────────────────────────┴──────────────────────┘
```

---

## 📦 PACKAGES

```
╔═══════════════════════════════════════════════════════════╗
║  PACKAGE 1: Authentication & Session                      ║
╠═══════════════════════════════════════════════════════════╣
║  • UC-00: Login                                           ║
║  • UC-08: Logout                                          ║
╚═══════════════════════════════════════════════════════════╝

╔═══════════════════════════════════════════════════════════╗
║  PACKAGE 2: Main Features                                 ║
╠═══════════════════════════════════════════════════════════╣
║  • UC-01: Dashboard                                       ║
║  • UC-02: Kelola Kegiatan (4 Tahap)                       ║
║  • UC-03: Submit Kegiatan                                 ║
╚═══════════════════════════════════════════════════════════╝

╔═══════════════════════════════════════════════════════════╗
║  PACKAGE 3: Approval Workflow                             ║
╠═══════════════════════════════════════════════════════════╣
║  • UC-04: Proses Approval                                 ║
║        (3 decisions: Setujui, Minta Revisi, Tolak)        ║
╚═══════════════════════════════════════════════════════════╝

╔═══════════════════════════════════════════════════════════╗
║  PACKAGE 4: Document Management                           ║
╠═══════════════════════════════════════════════════════════╣
║  • UC-05: Upload Dokumen                                  ║
╚═══════════════════════════════════════════════════════════╝

╔═══════════════════════════════════════════════════════════╗
║  PACKAGE 5: Reporting & History                           ║
╠═══════════════════════════════════════════════════════════╣
║  • UC-06: Riwayat Kegiatan                                ║
║        (Filtered by role: Hima=own, Wadek=all)            ║
╚═══════════════════════════════════════════════════════════╝

╔═══════════════════════════════════════════════════════════╗
║  PACKAGE 6: Administration                                ║
╠═══════════════════════════════════════════════════════════╣
║  • UC-07: Manajemen Master Data & Pengguna                ║
║        (Prodi, Jenis Kegiatan, Jenis Pendanaan, Users)    ║
╚═══════════════════════════════════════════════════════════╝
```

---

## 🔄 ACTOR ASSOCIATIONS (23)

```
          ┌─────────────────────────────────────┐
          │                                     │
          │        9 USE CASES (MAIN ONLY)      │
          │                                     │
          └─────────────────────────────────────┘
                    │
    ┌───────────────┼───────────────┬───────────────┐
    │               │               │               │
┌───▼────┐    ┌────▼────┐    ┌─────▼───┐    ┌─────▼─────┐
│  Hima  │    │ Pembina │    │ Kaprodi │    │ Wadek III │
│  (7)   │    │   (5)   │    │   (5)   │    │    (6)    │
└────────┘    └─────────┘    └─────────┘    └───────────┘
  
TOTAL CONNECTIONS: 23
```

**Breakdown:**
- **Hima (7 UC)**: Login, Dashboard, Kelola, Submit, Upload, Riwayat, Logout
- **Pembina (5 UC)**: Login, Dashboard, Approval, Riwayat, Logout
- **Kaprodi (5 UC)**: Login, Dashboard, Approval, Riwayat, Logout
- **Wadek (6 UC)**: Login, Dashboard, Approval, Riwayat, Admin, Logout

---

## ✅ ACCESS MATRIX

```
╔═══════════╦═════╦══════════╦══════════╦═══════════╗
║  USE CASE ║ Hima║ Pembina  ║ Kaprodi  ║  Wadek    ║
╠═══════════╬═════╬══════════╬══════════╬═══════════╣
║ UC-00     ║  ✅  ║    ✅     ║    ✅     ║     ✅     ║
║ UC-01     ║  ✅  ║    ✅     ║    ✅     ║     ✅     ║
║ UC-02     ║  ✅  ║    ❌     ║    ❌     ║     ❌     ║
║ UC-03     ║  ✅  ║    ❌     ║    ❌     ║     ❌     ║
║ UC-04     ║  ❌  ║    ✅     ║    ✅     ║     ✅     ║
║ UC-05     ║  ✅  ║    ❌     ║    ❌     ║     ❌     ║
║ UC-06     ║ ✅*  ║   ✅**    ║   ✅**    ║    ✅***   ║
║ UC-07     ║  ❌  ║    ❌     ║    ❌     ║     ✅     ║
║ UC-08     ║  ✅  ║    ✅     ║    ✅     ║     ✅     ║
╚═══════════╩═════╩══════════╩══════════╩═══════════╝

*   Hima: Own activities only
**  Pembina/Kaprodi: Prodi scope
*** Wadek: All activities + Export
```

---

## 📋 REQUIREMENTS COVERAGE (100%)

```
┌────┬─────────────────────────────┬────────────┬─────────┐
│ No │      Kebutuhan Sistem       │  Use Case  │ Coverage│
├────┼─────────────────────────────┼────────────┼─────────┤
│ 1  │ Autentikasi Akun            │   UC-00    │   ✅     │
│ 2  │ Halaman Dashboard           │   UC-01    │   ✅     │
│ 3  │ Kelola Usulan               │ UC-02 (T1) │   ✅     │
│ 4  │ Validasi Usulan             │ UC-04 (L1) │   ✅     │
│ 5  │ Kelola Proposal             │ UC-02 (T2) │   ✅     │
│ 6  │ Validasi Proposal           │ UC-04 (L2) │   ✅     │
│ 7  │ Kelola RAB                  │ UC-02 (T3) │   ✅     │
│ 8  │ Validasi RAB                │ UC-04 (L3) │   ✅     │
│ 9  │ Kelola LPJ                  │ UC-02 (T4) │   ✅     │
│ 10 │ Validasi LPJ                │ UC-04 (F)  │   ✅     │
│ 11 │ Otomatisasi Penolakan       │   UC-04    │   ✅     │
│ 12 │ Riwayat Kegiatan            │   UC-06    │   ✅     │
│ 13 │ Manajemen Prodi             │   UC-07    │   ✅     │
│ 14 │ Manajemen Pengguna          │   UC-07    │   ✅     │
│ 15 │ Manajemen Jenis Kegiatan    │   UC-07    │   ✅     │
│ 16 │ Manajemen Jenis Dana        │   UC-07    │   ✅     │
│ 17 │ Logoff User                 │   UC-08    │   ✅     │
└────┴─────────────────────────────┴────────────┴─────────┘

COVERAGE: 17/17 = 100% ✅
```

---

## 🎨 VISUAL HIERARCHY

```
┌─────────────────────────────────────────────────────────┐
│                                                         │
│  LEVEL 1: AUTHENTICATION (Entry/Exit)                  │
│  ├─ UC-00: Login                                       │
│  └─ UC-08: Logout                                      │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  LEVEL 2: INFORMATION (Dashboard)                      │
│  └─ UC-01: Dashboard                                   │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  LEVEL 3: CORE WORKFLOWS                               │
│  ├─ UC-02: Kelola Kegiatan (Hima)                      │
│  ├─ UC-03: Submit Kegiatan (Hima)                      │
│  ├─ UC-04: Proses Approval (Approvers)                 │
│  └─ UC-05: Upload Dokumen (Hima)                       │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  LEVEL 4: REPORTING & ADMIN                            │
│  ├─ UC-06: Riwayat Kegiatan (All)                      │
│  └─ UC-07: Manajemen Master Data (Wadek)               │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## 🚀 KEY FEATURES

### 🔑 **Sequential Approval Workflow**
```
Hima Submit → Pembina (L1) → Kaprodi (L2) → Wadek III (L3) → Approved
                    ↓              ↓              ↓
                  Revisi        Revisi        Revisi
                    ↓              ↓              ↓
               Back to Hima   Back to Hima   Back to Hima
```

### 📊 **4-Stage Activity Lifecycle**
```
Stage 1: USULAN   → Submit for approval
Stage 2: PROPOSAL → Detail planning + RAB
Stage 3: PENDANAAN → Funding confirmation
Stage 4: LAPORAN  → Final report (LPJ)
```

### 🎯 **Role-Based Access**
```
Hima         : Create, Edit, Submit, Upload
Pembina Hima : Approve Level 1
Kaprodi      : Approve Level 2
Wadek III    : Approve Level 3 + Administration
```

---

## 📁 FILE REFERENCE

| File | Purpose | Format |
|------|---------|--------|
| `01-use-case-final.mmd` | Live preview | Mermaid |
| `01-use-case-final.puml` | Thesis export | PlantUML |
| `01-use-case-final-SIMPLE.md` | Full documentation | Markdown |
| `01-use-case-final-LUCIDCHART-SIMPLE.md` | Lucidchart guide | Markdown |
| `01-use-case-final-SUMMARY-SIMPLE.md` | This file | Markdown |

---

## ⚡ WHY SUPER SIMPLE?

```
┌─────────────────────────────────────────────────────────┐
│  ✅ ADVANTAGES OF SUPER SIMPLE VERSION:                 │
├─────────────────────────────────────────────────────────┤
│  1. Easier to understand for thesis readers             │
│  2. Cleaner visual (no cluttered sub UCs)               │
│  3. Focus on USER GOALS, not implementation details     │
│  4. All logic explained in main UC descriptions         │
│  5. Still 100% coverage of all requirements             │
│  6. Professional & academic-friendly                    │
│  7. Faster to draw in any UML tool                      │
└─────────────────────────────────────────────────────────┘
```

**Where is the detail?**
- Validation logic → In controller + main UC description
- Approval decisions → Explained in UC-04 description
- Master data types → Explained in UC-07 description
- Filter logic → Explained in UC-06 description

---

## 🎓 FOR THESIS (BAB 3)

### **What to Include:**
1. ✅ Use case diagram (PNG 300 DPI from .puml)
2. ✅ Actor descriptions table
3. ✅ Use case specifications (9 main UC)
4. ✅ Access matrix table
5. ✅ Requirements coverage table (100%)
6. ✅ Sequential approval workflow explanation

### **Penjelasan untuk Dosen:**
> "Diagram use case ini dirancang dengan pendekatan **simple dan clean** untuk memudahkan pemahaman alur sistem. Tanpa sub use case yang tidak perlu, fokus diagram ada pada **tujuan pengguna (user goals)** yang merupakan esensi dari use case diagram menurut Cockburn (2001). Semua detail logika validasi, filter, dan approval dijelaskan di **spesifikasi use case** dan **implementasi sistem**, bukan di diagram."

---

## 📊 VERSION COMPARISON

```
┌──────────┬──────────┬──────────┬───────────┐
│ Version  │ Main UC  │  Sub UC  │  Total UC │
├──────────┼──────────┼──────────┼───────────┤
│ v1       │    8     │    0     │     8     │
│ v2       │   10     │   22     │    32     │
│ v3       │    9     │   21     │    30     │
│ v4 FINAL │    9     │    0     │     9     │ ✅
└──────────┴──────────┴──────────┴───────────┘

EVOLUTION: Complex → SUPER SIMPLE
```

---

## ✅ CHECKLIST

Before thesis submission:

- [x] Use case diagram created (.mmd, .puml)
- [x] All 9 main use cases defined
- [x] 0 sub use cases (super simple!)
- [x] 4 actors with correct access
- [x] 23 actor associations verified
- [x] 100% requirements coverage (17/17)
- [x] Documentation complete
- [x] Lucidchart guide ready
- [ ] Export PNG at 300 DPI
- [ ] Insert in thesis BAB 3
- [ ] Add descriptions & specifications
- [ ] Review with advisor

---

**Document**: Super Simple Summary  
**Version**: Final (2026-05-06)  
**Total Use Cases**: 9 (Main Only)  
**Sub Use Cases**: 0 (None!)  
**Status**: ✅ Ready for Thesis  
**Complexity Level**: ⭐ Minimal (Perfect for BAB 3!)
