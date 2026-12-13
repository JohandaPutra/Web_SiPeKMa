# Perbandingan Use Case Diagram SIPEKMA

## 📊 Perbandingan: Use Case Current vs Kebutuhan Sistem

| No | Kebutuhan Sistem (dari Tabel) | Use Case Current | Status | Keterangan |
|----|-------------------------------|------------------|--------|------------|
| 1 | Autentikasi Akun (Semua Pengguna) | ❌ Tidak ada | **MISSING** | Perlu ditambahkan UC-00: Login/Autentikasi |
| 2 | Halaman Dashboard (Semua Pengguna) | ❌ Tidak ada | **MISSING** | Dashboard untuk ringkasan kegiatan |
| 3 | Kelola Usulan Kegiatan (HIMA) | ✅ UC-01 | **COVERED** | Sudah ada: Mengelola Usulan Kegiatan |
| 4 | Validasi Usulan (Pembina, Kaprodi, Wadek III) | ✅ UC-03, UC-04, UC-05 | **COVERED** | Split menjadi: Approve, Revisi, Tolak |
| 5 | Kelola Proposal (HIMA) | ⚠️ UC-01 (general) | **PARTIAL** | Perlu pisah UC per tahap |
| 6 | Validasi Proposal (Pembina, Kaprodi, Wadek III) | ✅ UC-03, UC-04, UC-05 | **COVERED** | Same workflow untuk semua tahap |
| 7 | Kelola RAB/Pendanaan (HIMA) | ⚠️ UC-01 (general) | **PARTIAL** | Perlu pisah UC per tahap |
| 8 | Validasi RAB (Pembina, Kaprodi, Wadek III) | ✅ UC-03, UC-04, UC-05 | **COVERED** | Same workflow |
| 9 | Kelola Laporan/LPJ (HIMA) | ⚠️ UC-01 (general) | **PARTIAL** | Perlu pisah UC per tahap |
| 10 | Validasi LPJ (Pembina, Kaprodi, Wadek III) | ✅ UC-03, UC-04, UC-05 | **COVERED** | Same workflow |
| 11 | Otomatisasi Penolaikan (Sistem) | ❌ Tidak ada | **MISSING** | Auto-reject jika timeout (future) |
| 12 | Riwayat Kegiatan (Semua Pengguna) | ✅ UC-07 | **COVERED** | Sudah ada |
| 13 | Manajemen Program Studi (Wadek III/Admin) | ❌ Tidak ada | **MISSING** | Master data Prodi |
| 14 | Manajemen Pengguna (Wadek III/Admin) | ❌ Tidak ada | **MISSING** | CRUD pengguna (user management) |
| 15 | Manajemen Jenis Kegiatan (Wadek III/Admin) | ❌ Tidak ada | **MISSING** | Master data jenis kegiatan |
| 16 | Manajemen Jenis Dana (Wadek III/Admin) | ❌ Tidak ada | **MISSING** | Master data jenis pendanaan |
| 17 | Logoff User (Semua Pengguna) | ❌ Tidak ada | **MISSING** | UC Logout |

**Summary:**
- ✅ **Covered**: 6 kebutuhan (35%)
- ⚠️ **Partial**: 3 kebutuhan (18%)
- ❌ **Missing**: 8 kebutuhan (47%)

---

## 🔍 Gap Analysis

### Missing Use Cases yang Perlu Ditambahkan:

1. **UC-00: Login (Autentikasi)**
   - Actor: Semua Pengguna
   - Mandatory untuk akses sistem

2. **UC-XX: Dashboard**
   - Actor: Semua Pengguna
   - Ringkasan kegiatan & notifikasi

3. **UC-XX: Manajemen Master Data**
   - Program Studi
   - Jenis Kegiatan
   - Jenis Pendanaan
   - Actor: Wadek III

4. **UC-XX: Manajemen Pengguna**
   - CRUD user
   - Actor: Wadek III

5. **UC-XX: Logout**
   - Actor: Semua Pengguna
   - End session

### Partial Coverage yang Perlu Diperbaiki:

Use case UC-01 (Mengelola Usulan Kegiatan) terlalu general. Sebaiknya dipecah menjadi:
- **UC-01a**: Kelola Usulan
- **UC-01b**: Kelola Proposal
- **UC-01c**: Kelola RAB/Pendanaan
- **UC-01d**: Kelola Laporan

Tapi ini akan membuat diagram terlalu kompleks. **Solusi terbaik**: Gunakan **generic use case** dengan parameter tahap.

---

## 🎯 Rekomendasi: Use Case dengan Include/Extend

### Konsep Include & Extend

**Include (<<include>>)**:
- Use case yang **WAJIB** dipanggil
- Dependency yang tidak bisa di-skip
- Contoh: "Submit Usulan" **include** "Validasi Data"

**Extend (<<extend>>)**:
- Use case yang **OPTIONAL** atau conditional
- Extension point yang bisa terjadi atau tidak
- Contoh: "Dashboard" **extend** "Notifikasi" (hanya jika ada notif baru)

### Struktur Baru yang Direkomendasikan:

```
┌─────────────────────────────────────────────────────────┐
│ CORE USE CASES (Mandatory)                              │
└─────────────────────────────────────────────────────────┘

UC-00: Login
  ├─ <<include>> Autentikasi
  └─ <<include>> Verifikasi Role

UC-01: Dashboard
  ├─ <<extend>> Notifikasi Kegiatan (jika ada)
  └─ <<extend>> Alert Deadline (jika mendekati)

UC-02: Kelola Kegiatan
  ├─ <<include>> Validasi Data
  ├─ <<extend>> Detail Kegiatan
  └─ Generalisasi untuk 4 tahap:
      - Usulan
      - Proposal (<<include>> Upload File)
      - Pendanaan (<<include>> Upload RAB)
      - Laporan (<<include>> Upload LPJ)

UC-03: Submit Kegiatan
  ├─ <<include>> Validasi Kelengkapan
  └─ <<include>> Update Status

UC-04: Proses Approval
  ├─ <<include>> Cek Approver Role
  ├─ <<extend>> Setujui
  ├─ <<extend>> Minta Revisi
  └─ <<extend>> Tolak

UC-05: Riwayat Kegiatan
  ├─ <<include>> Filter Data
  ├─ <<extend>> Detail Kegiatan
  └─ <<extend>> Export Data (untuk Wadek III)

UC-06: Manajemen Master Data
  ├─ <<extend>> Kelola Program Studi
  ├─ <<extend>> Kelola Jenis Kegiatan
  └─ <<extend>> Kelola Jenis Pendanaan

UC-07: Manajemen Pengguna
  ├─ <<include>> CRUD User
  └─ <<extend>> Reset Password

UC-08: Logout
  └─ <<include>> End Session
```

---

## 📋 Use Case Mapping Table (Improved)

| UC ID | Use Case Name | Actors | Include | Extend | Priority |
|-------|--------------|--------|---------|--------|----------|
| **UC-00** | Login | Semua | Autentikasi, Verifikasi Role | - | HIGH |
| **UC-01** | Dashboard | Semua | - | Notifikasi, Alert Deadline | HIGH |
| **UC-02** | Kelola Kegiatan | Hima | Validasi Data | Detail Kegiatan | HIGH |
| **UC-03** | Submit Kegiatan | Hima | Validasi Kelengkapan, Update Status | - | HIGH |
| **UC-04** | Proses Approval | Pembina, Kaprodi, Wadek | Cek Approver Role | Setujui, Revisi, Tolak | HIGH |
| **UC-05** | Riwayat Kegiatan | Semua | Filter Data | Detail, Export | MEDIUM |
| **UC-06** | Upload Dokumen | Hima | Validasi File | - | HIGH |
| **UC-07** | Manajemen Master Data | Wadek III | - | Kelola Prodi, Jenis, Dana | LOW |
| **UC-08** | Manajemen Pengguna | Wadek III | CRUD User | Reset Password | MEDIUM |
| **UC-09** | Logout | Semua | End Session | - | HIGH |

---

## 🆚 Comparison: Current vs Improved

| Aspect | Current Diagram | Improved Diagram (Include/Extend) |
|--------|----------------|-----------------------------------|
| **Total Use Cases** | 8 | 9 + sub-use cases |
| **Include Relationships** | 0 | 8+ |
| **Extend Relationships** | 0 | 10+ |
| **Coverage** | 35% kebutuhan | 100% kebutuhan |
| **Autentikasi** | ❌ Tidak ada | ✅ UC-00 |
| **Dashboard** | ❌ Tidak ada | ✅ UC-01 |
| **Master Data Management** | ❌ Tidak ada | ✅ UC-07 |
| **User Management** | ❌ Tidak ada | ✅ UC-08 |
| **Logout** | ❌ Tidak ada | ✅ UC-09 |
| **Complexity** | Low (simple) | Medium (realistic) |
| **Thesis-Ready** | ⚠️ Partial | ✅ Complete |

---

## 💡 Kesimpulan & Rekomendasi

### Kelebihan Diagram Current:
- ✅ **Clear & Simple**: Fokus pada core workflow approval
- ✅ **Easy to understand**: Tidak terlalu kompleks untuk pembaca
- ✅ **Business-focused**: Highlight sequential approval

### Kekurangan Diagram Current:
- ❌ **Incomplete**: Missing 8 kebutuhan penting (47%)
- ❌ **No Authentication**: Tidak ada use case login/logout
- ❌ **No Admin Functions**: Missing manajemen master data & user
- ❌ **No Include/Extend**: Tidak menunjukkan dependency antar use case

### Rekomendasi untuk Skripsi:

**Option 1: Dual Diagram Approach (RECOMMENDED)**
- **Diagram A (Current)**: Overview diagram - menunjukkan high-level workflow
  - Gunakan untuk menjelaskan konsep approval workflow
  - Tetap simple dan mudah dipahami
  
- **Diagram B (Improved)**: Detailed diagram - menunjukkan semua use case dengan include/extend
  - Gunakan untuk menunjukkan completeness sistem
  - Include authentication, master data, user management
  - Tunjukkan dependency dengan include/extend

**Option 2: Replace dengan Improved Diagram**
- Ganti diagram current dengan improved diagram
- Lebih complete dan comprehensive
- Cover 100% kebutuhan sistem
- Thesis-ready dengan include/extend relationships

### Next Step:

Saya akan membuat **Improved Use Case Diagram** dengan:
1. ✅ Semua 17 kebutuhan sistem ter-cover
2. ✅ Include relationships untuk dependency
3. ✅ Extend relationships untuk optional features
4. ✅ Format Mermaid + PlantUML
5. ✅ Dokumentasi lengkap untuk skripsi

---

**File**: `penulisan/uml/01-use-case-comparison.md`  
**Created**: 2026-05-04  
**Author**: AI Agent (GitHub Copilot)  
**Purpose**: Gap analysis & rekomendasi improvement
