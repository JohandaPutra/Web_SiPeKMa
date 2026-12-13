# 📊 SIPEKMA - Use Case Diagram (VISUAL SUMMARY)

**FINAL VERSION - 2026-05-06**

---

## 🎯 QUICK OVERVIEW

```
┌─────────────────────────────────────────────────────────────────┐
│ SIPEKMA - SISTEM INFORMASI PENGELOLAAN USULAN KEGIATAN MAHASISWA│
│                   USE CASE DIAGRAM (FINAL)                      │
└─────────────────────────────────────────────────────────────────┘

📊 Statistics:
   • 4 Actors (Hima, Pembina, Kaprodi, Wadek III)
   • 9 Main Use Cases (UC-00 to UC-08)
   • 21 Sub Use Cases (9 include + 12 extend)
   • 30 Total Use Cases
   • 23 Actor Associations
   • 44 Total Relationships
   • 100% Coverage (17/17 requirements)

🔄 Changes from Previous Version:
   ✅ UC-07 & UC-08 MERGED → UC-07 (Master Data & Pengguna)
   ✅ UC-09 (Logout) RENUMBERED → UC-08
   ❌ UC-07e (Reset Password) REMOVED
   📉 Total reduced: 32 → 30 use cases
```

---

## 👥 ACTORS & THEIR ACCESS

```
┌──────────────────────────────────────────────────────────────────┐
│                       ACTOR HIERARCHY                            │
└──────────────────────────────────────────────────────────────────┘

    👤 Hima                    🎯 UC-00, UC-01, UC-02, UC-03
    (Himpunan Mahasiswa)           UC-05, UC-06, UC-08
    ┃                          📌 7 Use Cases
    ┃                          🔧 Creator & Submitter
    ┃
    ▼
    👤 Pembina Hima            🎯 UC-00, UC-01, UC-04, UC-06, UC-08
    (Approver Level 1)         📌 5 Use Cases
    ┃                          ✅ First-level Approver
    ┃
    ▼
    👤 Kaprodi                 🎯 UC-00, UC-01, UC-04, UC-06, UC-08
    (Approver Level 2)         📌 5 Use Cases
    ┃                          ✅ Second-level Approver
    ┃
    ▼
    👤 Wadek III               🎯 UC-00, UC-01, UC-04, UC-06
    (Approver L3 & Admin)          UC-07, UC-08
                               📌 6 Use Cases
                               ✅ Final Approver + Administrator
```

---

## 📦 PACKAGE STRUCTURE (6 Packages)

```
┌─────────────────────────────────────────────────────────────────┐
│ 1️⃣  AUTHENTICATION & SESSION                                    │
├─────────────────────────────────────────────────────────────────┤
│   UC-00: Login                                                  │
│      ├─ <<include>> UC-00a: Autentikasi Data                   │
│      └─ <<include>> UC-00b: Verifikasi Role                    │
│                                                                  │
│   UC-08: Logout                                                 │
│      └─ <<include>> UC-08a: End Session                        │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 2️⃣  MAIN FEATURES                                               │
├─────────────────────────────────────────────────────────────────┤
│   UC-01: Dashboard                                              │
│      ├─ <<extend>> UC-01a: Notifikasi Kegiatan                 │
│      └─ <<extend>> UC-01b: Alert Deadline                      │
│                                                                  │
│   UC-02: Kelola Kegiatan (4 Tahap)                             │
│      ├─ <<include>> UC-02a: Validasi Data                      │
│      └─ <<extend>> UC-02b: Detail Kegiatan                     │
│                                                                  │
│   UC-03: Submit Kegiatan                                        │
│      ├─ <<include>> UC-03a: Validasi Kelengkapan               │
│      └─ <<include>> UC-03b: Update Status                      │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 3️⃣  APPROVAL WORKFLOW                                           │
├─────────────────────────────────────────────────────────────────┤
│   UC-04: Proses Approval                                        │
│      ├─ <<include>> UC-04a: Cek Approver Role                  │
│      ├─ <<extend>> UC-04b: Setujui                             │
│      ├─ <<extend>> UC-04c: Minta Revisi                        │
│      └─ <<extend>> UC-04d: Tolak                               │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 4️⃣  DOCUMENT MANAGEMENT                                         │
├─────────────────────────────────────────────────────────────────┤
│   UC-05: Upload Dokumen                                         │
│      └─ <<include>> UC-05a: Validasi File                      │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 5️⃣  REPORTING & HISTORY                                         │
├─────────────────────────────────────────────────────────────────┤
│   UC-06: Riwayat Kegiatan (READ-ONLY)                          │
│      ├─ <<include>> UC-06a: Filter Data                        │
│      ├─ <<extend>> UC-06b: Detail Kegiatan                     │
│      └─ <<extend>> UC-06c: Export Data (Wadek Only)            │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 6️⃣  ADMINISTRATION                                              │
├─────────────────────────────────────────────────────────────────┤
│   UC-07: Manajemen Master Data & Pengguna ⭐ MERGED             │
│      ├─ <<extend>> UC-07a: Kelola Program Studi                │
│      ├─ <<extend>> UC-07b: Kelola Jenis Kegiatan               │
│      ├─ <<extend>> UC-07c: Kelola Jenis Pendanaan              │
│      └─ <<extend>> UC-07d: Kelola Pengguna                     │
│                                                                  │
│   NOTE: Reset Password is manual action in UC-07d,              │
│         NOT a separate use case (removed per user request)      │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🗺️ VISUAL DIAGRAM LAYOUT

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                    SIPEKMA - USE CASE DIAGRAM                                   │
│                         (Simplified Layout View)                                │
└─────────────────────────────────────────────────────────────────────────────────┘


ACTORS (LEFT)          MAIN USE CASES (CENTER)          SUB USE CASES (RIGHT)
══════════════         ═══════════════════════          ══════════════════════

                       ┌─────────────────┐              ┌──────────────────┐
                       │   UC-00: Login  │◄─────include─┤  UC-00a: Autent. │
👤 Hima ───────────────┤                 │              └──────────────────┘
                       │                 │              ┌──────────────────┐
                       └─────────────────┘◄─────include─┤ UC-00b: Verif.  │
                                                         └──────────────────┘

                       ┌─────────────────┐              ┌──────────────────┐
                       │ UC-01: Dashboard│◄─────extend──┤ UC-01a: Notif.  │
👤 Pembina ────────────┤                 │              └──────────────────┘
Hima                   │                 │              ┌──────────────────┐
                       └─────────────────┘◄─────extend──┤ UC-01b: Alert   │
                                                         └──────────────────┘

                       ┌─────────────────┐              ┌──────────────────┐
                       │  UC-02: Kelola  │◄─────include─┤ UC-02a: Validasi│
👤 Kaprodi ────────────┤   Kegiatan      │              └──────────────────┘
                       │   (4 Tahap)     │              ┌──────────────────┐
                       └─────────────────┘◄─────extend──┤ UC-02b: Detail  │
                                                         └──────────────────┘

                       ┌─────────────────┐              ┌──────────────────┐
                       │  UC-03: Submit  │◄─────include─┤ UC-03a: Val.Kел │
👤 Wadek III ──────────┤   Kegiatan      │              └──────────────────┘
                       │                 │              ┌──────────────────┐
                       └─────────────────┘◄─────include─┤ UC-03b: Update  │
                                                         └──────────────────┘

                                                         ┌──────────────────┐
                       ┌─────────────────┐              │ UC-04a: Cek Role│
                       │  UC-04: Proses  │◄─────include─┤                 │
                       │   Approval      │              └──────────────────┘
                       │                 │              ┌──────────────────┐
                       └─────────────────┘◄─────extend──┤ UC-04b: Setujui │
                                    ▲                    └──────────────────┘
                                    │extend              ┌──────────────────┐
                                    └────────────────────┤ UC-04c: Revisi  │
                                    ▲                    └──────────────────┘
                                    │extend              ┌──────────────────┐
                                    └────────────────────┤ UC-04d: Tolak   │
                                                         └──────────────────┘

                       ┌─────────────────┐              ┌──────────────────┐
                       │  UC-05: Upload  │◄─────include─┤ UC-05a: Val.File│
                       │   Dokumen       │              └──────────────────┘
                       └─────────────────┘


                       ┌─────────────────┐              ┌──────────────────┐
                       │  UC-06: Riwayat │◄─────include─┤ UC-06a: Filter  │
                       │   Kegiatan      │              └──────────────────┘
                       │  (Read-Only)    │              ┌──────────────────┐
                       └─────────────────┘◄─────extend──┤ UC-06b: Detail  │
                                    ▲                    └──────────────────┘
                                    │extend              ┌──────────────────┐
                                    └────────────────────┤ UC-06c: Export  │
                                                         └──────────────────┘

                       ┌─────────────────┐              ┌──────────────────┐
                       │  UC-07: Master  │◄─────extend──┤ UC-07a: Prodi   │
                       │   Data &        │              └──────────────────┘
                       │   Pengguna      │              ┌──────────────────┐
                       │   (MERGED) ⭐    │◄─────extend──┤ UC-07b: Jenis K.│
                       └─────────────────┘              └──────────────────┘
                                    ▲                    ┌──────────────────┐
                                    │extend              │ UC-07c: Jenis P.│
                                    └────────────────────┤                 │
                                    ▲                    └──────────────────┘
                                    │extend              ┌──────────────────┐
                                    └────────────────────┤ UC-07d: Pengguna│
                                                         └──────────────────┘

                       ┌─────────────────┐              ┌──────────────────┐
                       │  UC-08: Logout  │◄─────include─┤ UC-08a: End Sess│
                       └─────────────────┘              └──────────────────┘


LEGEND:
───────  Actor Association (solid line)
◄─────   Include/Extend (dashed line with stereotype)
```

---

## 📊 ACCESS MATRIX (Who Can Do What)

```
┌────────────────────────────────────────────────────────────────┐
│                    ACTOR × USE CASE MATRIX                     │
├────────────────┬─────┬─────────┬─────────┬───────────┬────────┤
│ USE CASE       │HIMA │PEMBINA  │ KAPRODI │ WADEK III │ NOTES  │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-00: Login   │  ✅  │    ✅    │    ✅    │     ✅     │ All    │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-01: Dashbrd │  ✅  │    ✅    │    ✅    │     ✅     │ All    │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-02: Kelola  │  ✅  │    ❌    │    ❌    │     ❌     │ Hima   │
│   Kegiatan     │CRUD │         │         │           │ only   │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-03: Submit  │  ✅  │    ❌    │    ❌    │     ❌     │ Hima   │
│   Kegiatan     │     │         │         │           │ only   │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-04: Proses  │  ❌  │    ✅    │    ✅    │     ✅     │Approve │
│   Approval     │     │   L1    │   L2    │    L3     │ only   │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-05: Upload  │  ✅  │    ❌    │    ❌    │     ❌     │ Hima   │
│   Dokumen      │     │         │         │           │ only   │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-06: Riwayat │  ✅  │    ✅    │    ✅    │     ✅     │ All    │
│   Kegiatan     │ Own │  Prodi  │  Prodi  │  All+Exp  │ Filter │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-07: Master  │  ❌  │    ❌    │    ❌    │     ✅     │ Admin  │
│   Data & User  │     │         │         │           │ only   │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ UC-08: Logout  │  ✅  │    ✅    │    ✅    │     ✅     │ All    │
├────────────────┼─────┼─────────┼─────────┼───────────┼────────┤
│ TOTAL UC       │  7  │    5    │    5    │     6     │        │
└────────────────┴─────┴─────────┴─────────┴───────────┴────────┘

KEY:
  ✅ = Full Access
  ❌ = No Access
  Own = Own activities only
  Prodi = Activities in their program/supervised
  All = All activities
  Exp = Export capability
  L1/L2/L3 = Approval Level
```

---

## 🔗 RELATIONSHIP BREAKDOWN

```
┌─────────────────────────────────────────────────────────────────┐
│              INCLUDE RELATIONSHIPS (9 Mandatory)                │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  UC-00 (Login)           ──include──> UC-00a (Autentikasi)     │
│  UC-00 (Login)           ──include──> UC-00b (Verifikasi)      │
│  UC-02 (Kelola)          ──include──> UC-02a (Validasi)        │
│  UC-03 (Submit)          ──include──> UC-03a (Val. Kelengkapan)│
│  UC-03 (Submit)          ──include──> UC-03b (Update Status)   │
│  UC-04 (Approval)        ──include──> UC-04a (Cek Approver)    │
│  UC-05 (Upload)          ──include──> UC-05a (Val. File)       │
│  UC-06 (Riwayat)         ──include──> UC-06a (Filter Data)     │
│  UC-08 (Logout)          ──include──> UC-08a (End Session)     │
│                                                                  │
│  🔑 Include = Base UC CANNOT execute without included UC        │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│              EXTEND RELATIONSHIPS (12 Optional)                 │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  UC-01a (Notifikasi)     <──extend── UC-01 (Dashboard)         │
│  UC-01b (Alert)          <──extend── UC-01 (Dashboard)         │
│  UC-02b (Detail)         <──extend── UC-02 (Kelola)            │
│  UC-04b (Setujui)        <──extend── UC-04 (Approval)          │
│  UC-04c (Revisi)         <──extend── UC-04 (Approval)          │
│  UC-04d (Tolak)          <──extend── UC-04 (Approval)          │
│  UC-06b (Detail)         <──extend── UC-06 (Riwayat)           │
│  UC-06c (Export)         <──extend── UC-06 (Riwayat)           │
│  UC-07a (Prodi)          <──extend── UC-07 (Master Data)       │
│  UC-07b (Jenis Kegiatan) <──extend── UC-07 (Master Data)       │
│  UC-07c (Jenis Pendanaan)<──extend── UC-07 (Master Data)       │
│  UC-07d (Pengguna)       <──extend── UC-07 (Master Data)       │
│                                                                  │
│  ⚡ Extend = Base UC CAN execute without extended UC            │
│  (Extended UC adds optional/conditional behavior)               │
└─────────────────────────────────────────────────────────────────┘
```

---

## ✅ REQUIREMENTS COVERAGE (17/17 = 100%)

```
┌─────────────────────────────────────────────────────────────────┐
│         SYSTEM REQUIREMENTS vs USE CASE MAPPING                 │
├────┬──────────────────────────┬──────────────────┬──────────────┤
│ No │ Kebutuhan Sistem         │ Use Case Mapping │   Coverage   │
├────┼──────────────────────────┼──────────────────┼──────────────┤
│ 01 │ Autentikasi Akun         │ UC-00: Login     │ ✅ 100%      │
│ 02 │ Halaman Dashboard        │ UC-01: Dashboard │ ✅ 100%      │
│ 03 │ Kelola Usulan Kegiatan   │ UC-02 (Tahap 1)  │ ✅ 100%      │
│ 04 │ Validasi Usulan          │ UC-04 (Tahap 1)  │ ✅ 100%      │
│ 05 │ Kelola Proposal          │ UC-02 (Tahap 2)  │ ✅ 100%      │
│ 06 │ Validasi Proposal        │ UC-04 (Tahap 2)  │ ✅ 100%      │
│ 07 │ Kelola RAB (Pendanaan)   │ UC-02 (Tahap 3)  │ ✅ 100%      │
│ 08 │ Validasi RAB             │ UC-04 (Tahap 3)  │ ✅ 100%      │
│ 09 │ Kelola Laporan (LPJ)     │ UC-02 (Tahap 4)  │ ✅ 100%      │
│ 10 │ Validasi LPJ             │ UC-04 (Tahap 4)  │ ✅ 100%      │
│ 11 │ Otomatisasi Penolakan    │ UC-04d: Tolak    │ ✅ 100%      │
│ 12 │ Riwayat Kegiatan         │ UC-06: Riwayat   │ ✅ 100%      │
│ 13 │ Manajemen Program Studi  │ UC-07a           │ ✅ 100%      │
│ 14 │ Manajemen Pengguna       │ UC-07d           │ ✅ 100%      │
│ 15 │ Manajemen Jenis Kegiatan │ UC-07b           │ ✅ 100%      │
│ 16 │ Manajemen Jenis Dana     │ UC-07c           │ ✅ 100%      │
│ 17 │ Logoff User              │ UC-08: Logout    │ ✅ 100%      │
├────┴──────────────────────────┴──────────────────┴──────────────┤
│              TOTAL COVERAGE: 17/17 (100%) ✅                     │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📈 STATISTICS COMPARISON

```
┌─────────────────────────────────────────────────────────────────┐
│           VERSION COMPARISON (Previous → Final)                 │
├─────────────────────────────┬─────────────┬─────────────┬───────┤
│ Metric                      │  Previous   │    Final    │ Delta │
├─────────────────────────────┼─────────────┼─────────────┼───────┤
│ Main Use Cases              │      10     │      9      │  -1   │
│ Sub Use Cases (Include)     │      10     │      9      │  -1   │
│ Sub Use Cases (Extend)      │      12     │     12      │   0   │
│ Total Use Cases             │      32     │     30      │  -2   │
│ Actor Associations          │      24     │     23      │  -1   │
│ Include Relationships       │      10     │      9      │  -1   │
│ Extend Relationships        │      12     │     12      │   0   │
│ Total Relationships         │      46     │     44      │  -2   │
│ Actors                      │       4     │      4      │   0   │
│ Packages                    │       6     │      6      │   0   │
│ Requirements Coverage       │    100%     │    100%     │   0%  │
└─────────────────────────────┴─────────────┴─────────────┴───────┘

📝 Key Changes:
  • UC-07 (Master Data) + UC-08 (Pengguna) → Merged into UC-07
  • UC-09 (Logout) → Renumbered to UC-08
  • UC-07e (Reset Password) → Removed as separate UC
  • UC-08a (CRUD User) → Removed (merged into UC-07d description)
```

---

## 🎨 COLOR PALETTE

```
┌─────────────────────────────────────────────────────────────────┐
│                    DIAGRAM COLOR SCHEME                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ACTORS:                                                         │
│    🟦 Hima:           #E1F5FF (Light Blue)                       │
│    🟩 Pembina Hima:   #E8F5E9 (Light Green)                      │
│    🟧 Kaprodi:        #FFF3E0 (Light Orange)                     │
│    🟥 Wadek III:      #FFCDD2 (Light Pink)                       │
│                                                                  │
│  MAIN USE CASES:                                                 │
│    🟦 Authentication: #E3F2FD (Light Blue)                       │
│    🟧 Main Features:  #FFF3E0 (Light Orange)                     │
│    🟨 Kelola:         #FFE0B2 (Orange)                           │
│    🔵 Submit:         #B3E5FC (Light Blue)                       │
│    🟩 Approval:       #C8E6C9 (Light Green)                      │
│    🟪 Document:       #E1BEE7 (Light Purple)                     │
│    🔷 Reporting:      #B2DFDB (Light Cyan)                       │
│    🟨 Administration: #FFF9C4 (Light Yellow)                     │
│    🟥 Logout:         #FFEBEE (Light Red)                        │
│                                                                  │
│  SUB USE CASES:                                                  │
│    🟩 Include:        #C8E6C9 (Green - Mandatory)                │
│    🟥 Extend:         #FFCDD2 (Pink - Optional)                  │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📁 FILE DELIVERABLES

```
✅ Files Created (5 total):

📄 01-use-case-final.mmd
   ├─ Format: Mermaid diagram
   ├─ Size: ~150 lines
   ├─ View at: https://mermaid.live
   └─ Purpose: Live preview & web rendering

📄 01-use-case-final.puml
   ├─ Format: PlantUML diagram
   ├─ Size: ~350 lines
   ├─ View at: http://www.plantuml.com/plantuml/uml/
   └─ Purpose: Standard UML compliance, PNG export

📄 01-use-case-final.md
   ├─ Format: Markdown documentation
   ├─ Size: ~800 lines
   ├─ Content: Complete specifications, flows, coverage
   └─ Purpose: Thesis reference (BAB 3)

📄 01-use-case-final-lucidchart-ai.md
   ├─ Format: Lucidchart AI prompt + manual guide
   ├─ Size: ~700 lines
   ├─ Content: Copy-paste AI prompt, step-by-step manual
   └─ Purpose: Generate diagram in Lucidchart

📄 01-use-case-final-lucidchart-csv.md
   ├─ Format: CSV data for Lucidchart import
   ├─ Size: ~300 lines
   ├─ Content: 4 actors, 30 use cases, 44 relationships
   └─ Purpose: Data-driven diagram generation
```

---

## 🚀 NEXT STEPS

```
For Thesis (BAB 3):
  1. ✅ Use .md file as reference for writing
  2. ✅ Export .puml as PNG (300 DPI) for insertion
  3. ✅ Reference access matrix for role explanation
  4. ✅ Use coverage table to show completeness

For Development:
  1. ✅ Map each UC to Laravel controllers
  2. ✅ Validate against UC specifications
  3. ✅ Use relationships to understand flow

For Stakeholders:
  1. ✅ Present access matrix for clarity
  2. ✅ Show statistics for progress tracking
  3. ✅ Reference coverage for completion status
```

---

## ⚠️ IMPORTANT NOTES

```
❗ UC-06 (Riwayat Kegiatan) is READ-ONLY:
   • All actors can view (filtered by role)
   • NO UML relationship to UC-02 (Kelola) or UC-04 (Approval)
   • Edit/Approve buttons are UI navigation, NOT use case relationships

❗ Sequential Approval CANNOT skip levels:
   • Pembina Hima (L1) → Kaprodi (L2) → Wadek III (L3)
   • If revision, current_approver_role STAYS SAME

❗ Reset Password is NOT a separate UC:
   • Manual action within UC-07d (Kelola Pengguna)
   • Removed per user request (was UC-07e in previous version)

❗ Include vs Extend:
   • Include = MANDATORY (base UC cannot execute without it)
   • Extend = OPTIONAL (base UC can execute without it)
```

---

**Document**: Visual Summary  
**Version**: Final (2026-05-06)  
**Status**: ✅ Ready for Use  
**Coverage**: 100% (17/17 requirements)
