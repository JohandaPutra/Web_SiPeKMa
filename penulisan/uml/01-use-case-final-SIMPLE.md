# Use Case Diagram - SIPEKMA (SUPER SIMPLE VERSION)

**Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa**

---

## 📊 Overview

| Metric | Value |
|--------|-------|
| **Total Actors** | 4 Primary Users |
| **Main Use Cases** | 9 |
| **Sub Use Cases** | 0 (NONE - Super Simple!) |
| **Total Use Cases** | 9 |
| **Actor Associations** | 23 |
| **Requirements Coverage** | 100% (17/17) |
| **Version** | Final - Super Simple (2026-05-06) |

**Design Philosophy**: Keep it simple! All validation, filter, approval logic explained in main UC description. No sub use cases needed for thesis clarity.

---

## 👥 Actors (4)

### 1. **Hima** (Himpunan Mahasiswa)
- **Role**: Student Organization
- **Responsibilities**: Create, manage, submit activities
- **Use Cases**: 7 (UC-00, UC-01, UC-02, UC-03, UC-05, UC-06, UC-08)

### 2. **Pembina Hima**
- **Role**: Student Advisor (Approver Level 1)
- **Responsibilities**: First-level approval
- **Use Cases**: 5 (UC-00, UC-01, UC-04, UC-06, UC-08)

### 3. **Kaprodi**
- **Role**: Head of Study Program (Approver Level 2)
- **Responsibilities**: Second-level approval
- **Use Cases**: 5 (UC-00, UC-01, UC-04, UC-06, UC-08)

### 4. **Wadek III**
- **Role**: Vice Dean III (Approver Level 3 & Administrator)
- **Responsibilities**: Final approval + system administration
- **Use Cases**: 6 (UC-00, UC-01, UC-04, UC-06, UC-07, UC-08)

---

## 🎯 Main Use Cases (9)

### **UC-00: Login** 🔑
- **Actors**: All (Hima, Pembina, Kaprodi, Wadek III)
- **Description**: User authentication to access system
- **Main Flow**:
  1. User opens SIPEKMA website
  2. User enters username & password
  3. System validates credentials
  4. System verifies user role & permissions
  5. System creates session & redirects to dashboard

---

### **UC-01: Dashboard** 📊
- **Actors**: All
- **Description**: Main dashboard showing activity summary, statistics, and notifications
- **Features**:
  - Activity statistics (by status)
  - Recent activities list
  - Notification alerts (if any)
  - Deadline warnings (if approaching)

---

### **UC-02: Kelola Kegiatan (4 Tahap)** 📝
- **Actors**: Hima (exclusively)
- **Description**: Manage activities across 4 lifecycle stages
- **4 Stages**:
  1. **Usulan**: Initial proposal submission
  2. **Proposal**: Detailed proposal with RAB
  3. **Pendanaan**: Funding confirmation
  4. **Laporan**: Final report (LPJ)
- **Actions**: Create, Read, Update, Delete activities
- **Validation**: Required fields, date ranges, file formats (handled in controller)

---

### **UC-03: Submit Kegiatan** 📤
- **Actors**: Hima (exclusively)
- **Description**: Submit activity for approval workflow
- **Logic**:
  - Validate data completeness
  - Update status to "dikirim"
  - Set current_approver_role to "pembina_hima"
  - Send notification to Pembina Hima

---

### **UC-04: Proses Approval** ✅
- **Actors**: Pembina Hima, Kaprodi, Wadek III (sequential)
- **Description**: Process approval decision
- **Sequential Approval**:
  1. Pembina Hima (Level 1) → Kaprodi (Level 2) → Wadek III (Level 3)
  2. Cannot skip levels
- **3 Decisions**:
  - **Setujui** (Approve): Move to next level or final approval
  - **Minta Revisi** (Request Revision): Return to Hima with notes, current_approver_role stays same
  - **Tolak** (Reject): Reject permanently with reason
- **Validation**: Check approver role matches current_approver_role

---

### **UC-05: Upload Dokumen** 📎
- **Actors**: Hima (exclusively)
- **Description**: Upload supporting documents
- **Document Types**:
  - Proposal (PDF/DOCX)
  - RAB (Excel/PDF)
  - LPJ (PDF/DOCX)
- **Validation**: File format, max size 5MB (handled in controller)

---

### **UC-06: Riwayat Kegiatan** 📚
- **Actors**: All (with different scope)
- **Description**: View activity history (read-only)
- **Scope by Role**:
  - **Hima**: Own activities only
  - **Pembina Hima**: Activities in supervised organizations
  - **Kaprodi**: Activities in their study program
  - **Wadek III**: All activities + Export capability
- **Features**: Filter by status, date, search, export (Wadek only)

---

### **UC-07: Manajemen Master Data & Pengguna** ⚙️
- **Actors**: Wadek III (exclusively - Administrator)
- **Description**: Manage master data and user accounts
- **Master Data Management**:
  - Program Studi (CRUD)
  - Jenis Kegiatan (CRUD)
  - Jenis Pendanaan (CRUD)
- **User Management**:
  - Create/Edit/Delete users
  - Assign roles
  - Reset passwords

---

### **UC-08: Logout** 🚪
- **Actors**: All
- **Description**: End user session and exit system
- **Logic**: Destroy session data & authentication token, redirect to login

---

## ✅ Actor Access Matrix

| Use Case | Hima | Pembina | Kaprodi | Wadek III |
|----------|:----:|:-------:|:-------:|:---------:|
| UC-00: Login | ✅ | ✅ | ✅ | ✅ |
| UC-01: Dashboard | ✅ | ✅ | ✅ | ✅ |
| UC-02: Kelola Kegiatan | ✅ | ❌ | ❌ | ❌ |
| UC-03: Submit Kegiatan | ✅ | ❌ | ❌ | ❌ |
| UC-04: Proses Approval | ❌ | ✅ | ✅ | ✅ |
| UC-05: Upload Dokumen | ✅ | ❌ | ❌ | ❌ |
| UC-06: Riwayat Kegiatan | ✅* | ✅** | ✅** | ✅*** |
| UC-07: Manajemen Master Data & Pengguna | ❌ | ❌ | ❌ | ✅ |
| UC-08: Logout | ✅ | ✅ | ✅ | ✅ |

**Legend:**
- ✅* Hima: Own activities
- ✅** Pembina/Kaprodi: Prodi scope
- ✅*** Wadek III: All + Export

---

## 📋 Requirements Coverage (17/17 = 100%)

| No | Kebutuhan Sistem | Use Case | Coverage |
|----|------------------|----------|----------|
| 1 | Autentikasi Akun | UC-00 | ✅ 100% |
| 2 | Halaman Dashboard | UC-01 | ✅ 100% |
| 3 | Kelola Usulan Kegiatan | UC-02 (Tahap 1) | ✅ 100% |
| 4 | Validasi Usulan | UC-04 (Level 1) | ✅ 100% |
| 5 | Kelola Proposal | UC-02 (Tahap 2) | ✅ 100% |
| 6 | Validasi Proposal | UC-04 (Level 2) | ✅ 100% |
| 7 | Kelola RAB | UC-02 (Tahap 3) | ✅ 100% |
| 8 | Validasi RAB | UC-04 (Level 3) | ✅ 100% |
| 9 | Kelola LPJ | UC-02 (Tahap 4) | ✅ 100% |
| 10 | Validasi LPJ | UC-04 (Final) | ✅ 100% |
| 11 | Otomatisasi Penolakan | UC-04 (Tolak) | ✅ 100% |
| 12 | Riwayat Kegiatan | UC-06 | ✅ 100% |
| 13 | Manajemen Prodi | UC-07 | ✅ 100% |
| 14 | Manajemen Pengguna | UC-07 | ✅ 100% |
| 15 | Manajemen Jenis Kegiatan | UC-07 | ✅ 100% |
| 16 | Manajemen Jenis Dana | UC-07 | ✅ 100% |
| 17 | Logoff User | UC-08 | ✅ 100% |

---

## 📊 Statistics

| Category | Count |
|----------|-------|
| Actors | 4 |
| Main Use Cases | 9 |
| Sub Use Cases | 0 |
| **Total Use Cases** | **9** |
| Actor Associations | 23 |
| Packages | 6 |
| Requirements Coverage | 100% (17/17) |

---

## 🎨 Color Scheme

**For diagram visualization:**

| Element | Color | Hex |
|---------|-------|-----|
| Hima | Light Blue | #E1F5FF |
| Pembina Hima | Light Green | #E8F5E9 |
| Kaprodi | Light Orange | #FFF3E0 |
| Wadek III | Light Pink | #FFCDD2 |
| Main Use Cases | Orange | #FFF3E0 |

---

## 📝 Important Notes

### **Why Super Simple?**
1. ✅ Easier to understand for thesis readers
2. ✅ Cleaner diagram visual
3. ✅ All validation/filter/approval logic explained in main UC description
4. ✅ No need for sub UCs that just add complexity
5. ✅ Still 100% coverage of all requirements

### **Where is the logic?**
- **Validation**: Explained in main UC description + implemented in controller
- **Filter**: Scope defined in UC-06 description
- **Approval decisions**: Explained in UC-04 description (Setujui, Revisi, Tolak)
- **Master data types**: Explained in UC-07 description (Prodi, Jenis Kegiatan, Jenis Pendanaan, Pengguna)

### **Sequential Approval**
- Must follow: Pembina Hima → Kaprodi → Wadek III
- Cannot skip levels
- If revision, current_approver_role stays at same level

---

## 🚀 For Thesis (BAB 3)

**What to include:**
1. Use case diagram (export from .puml as PNG 300 DPI)
2. Actor descriptions (section 👥 Actors)
3. Use case specifications (section 🎯 Main Use Cases)
4. Access matrix table (section ✅ Actor Access Matrix)
5. Requirements coverage table (section 📋 Requirements Coverage)

**Penjelasan untuk Dosen:**
"Diagram use case ini dibuat dengan pendekatan simple dan clean, tanpa sub use case yang tidak perlu. Semua logika validasi, filter, dan approval dijelaskan langsung di deskripsi use case utama untuk memudahkan pemahaman alur sistem."

---

## 📁 Related Files

- **Mermaid Diagram**: `01-use-case-final.mmd` (for web preview)
- **PlantUML Diagram**: `01-use-case-final.puml` (for PNG export)
- **This Documentation**: `01-use-case-final-SIMPLE.md` (complete reference)
- **Activity Diagrams**: `02-activity-approval.puml`, `03-activity-tahapan.puml`
- **Class Diagram**: `04-class-diagram.puml`
- **Sequence Diagrams**: `05-sequence-submit.puml`, `06-sequence-revisi.puml`
- **Database ERD**: `../erd/database-schema.dbml`

---

**Document Version**: Final - Super Simple (2026-05-06)  
**Total Use Cases**: 9 (Main Only)  
**Sub Use Cases**: 0 (None - Keep it simple!)  
**Status**: ✅ Ready for thesis submission
