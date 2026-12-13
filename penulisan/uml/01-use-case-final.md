# Use Case Diagram - SIPEKMA (FINAL VERSION)

**Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa**

---

## 📊 Overview

| Metric | Value |
|--------|-------|
| **Total Actors** | 4 Primary Users |
| **Main Use Cases** | 9 |
| **Sub Use Cases** | 21 (9 include + 12 extend) |
| **Total Use Cases** | 30 |
| **Actor Associations** | 23 |
| **Total Relationships** | 44 |
| **Requirements Coverage** | 100% (17/17) |
| **Version** | Final (2026-05-06) |

---

## 👥 Actors (4)

### 1. **Hima** (Himpunan Mahasiswa)
- **Role**: Student Organization
- **Responsibilities**: Create, manage, submit activities
- **Access Level**: Basic user + CRUD for own activities
- **Use Cases**: 7 (UC-00, UC-01, UC-02, UC-03, UC-05, UC-06, UC-08)

### 2. **Pembina Hima**
- **Role**: Student Advisor (Approver Level 1)
- **Responsibilities**: First-level approval for activities in their supervised organizations
- **Access Level**: Approver + Read-only view
- **Use Cases**: 5 (UC-00, UC-01, UC-04, UC-06, UC-08)

### 3. **Kaprodi**
- **Role**: Head of Study Program (Approver Level 2)
- **Responsibilities**: Second-level approval for activities in their program
- **Access Level**: Approver + Read-only view
- **Use Cases**: 5 (UC-00, UC-01, UC-04, UC-06, UC-08)

### 4. **Wadek III**
- **Role**: Vice Dean III (Approver Level 3 & Administrator)
- **Responsibilities**: Final approval + system administration + master data management
- **Access Level**: Full access (Approver + Administrator)
- **Use Cases**: 6 (UC-00, UC-01, UC-04, UC-06, UC-07, UC-08)

---

## 📦 Packages (6 Functional Groups)

### Package 1: Authentication & Session
- UC-00: Login
- UC-08: Logout

### Package 2: Main Features
- UC-01: Dashboard
- UC-02: Kelola Kegiatan (4 Tahap)
- UC-03: Submit Kegiatan

### Package 3: Approval Workflow
- UC-04: Proses Approval

### Package 4: Document Management
- UC-05: Upload Dokumen

### Package 5: Reporting & History
- UC-06: Riwayat Kegiatan

### Package 6: Administration
- UC-07: Manajemen Master Data & Pengguna

---

## 🎯 Main Use Cases (9)

### **UC-00: Login** 🔑
- **Package**: Authentication & Session
- **Actors**: All (Hima, Pembina, Kaprodi, Wadek III)
- **Description**: User authentication to access system
- **Precondition**: User has registered account
- **Postcondition**: User session created, redirected to dashboard
- **Main Flow**:
  1. User opens SIPEKMA website
  2. System displays login form
  3. User enters username & password
  4. System validates credentials (UC-00a)
  5. System verifies user role (UC-00b)
  6. System creates session & redirects to dashboard
- **Include**:
  - **UC-00a: Autentikasi Data** (MANDATORY) - Validate username & password against database
  - **UC-00b: Verifikasi Role** (MANDATORY) - Check user role for permission assignment
- **Alternate Flow**:
  - 4a. Invalid credentials → Show error, return to step 3
  - 5a. Inactive account → Show error, deny access

---

### **UC-01: Dashboard** 📊
- **Package**: Main Features
- **Actors**: All (Hima, Pembina, Kaprodi, Wadek III)
- **Description**: Main dashboard showing activity summary
- **Precondition**: User logged in
- **Postcondition**: Dashboard displayed with role-based data
- **Main Flow**:
  1. System displays dashboard
  2. System shows activity statistics
  3. System shows recent activities list
  4. User views dashboard data
- **Extend**:
  - **UC-01a: Notifikasi Kegiatan** (OPTIONAL) - If unread notifications exist, show notification badge
  - **UC-01b: Alert Deadline** (OPTIONAL) - If activities approaching deadline, show alert

---

### **UC-02: Kelola Kegiatan (4 Tahap)** 📝
- **Package**: Main Features
- **Actors**: Hima (exclusively)
- **Description**: Manage activities across 4 stages (Usulan, Proposal, Pendanaan, Laporan)
- **Precondition**: User logged in as Hima
- **Postcondition**: Activity data created/updated
- **4 Stages**:
  1. **Usulan**: Initial proposal submission
  2. **Proposal**: Detailed proposal with RAB (budget plan)
  3. **Pendanaan**: Funding confirmation & disbursement
  4. **Laporan**: Final report (LPJ - Laporan Pertanggungjawaban)
- **Main Flow**:
  1. Hima clicks "Kelola Kegiatan" menu
  2. System displays activity list (grouped by stage)
  3. Hima selects action (Create/Edit/Delete)
  4. System displays form
  5. Hima fills form
  6. System validates data (UC-02a)
  7. Hima clicks "Simpan"
  8. System saves data to database
- **Include**:
  - **UC-02a: Validasi Data** (MANDATORY) - Validate required fields, date ranges, file formats
- **Extend**:
  - **UC-02b: Detail Kegiatan** (OPTIONAL) - If Hima clicks "Detail" button, show read-only detail view
- **Note**: This UC is for CRUD operations. To submit for approval, use UC-03.

---

### **UC-03: Submit Kegiatan** 📤
- **Package**: Main Features
- **Actors**: Hima (exclusively)
- **Description**: Submit activity for approval workflow
- **Precondition**: Activity data complete and saved
- **Postcondition**: Activity status changed to "dikirim", approval workflow triggered
- **Main Flow**:
  1. Hima opens activity detail
  2. Hima clicks "Submit" button
  3. System validates data completeness (UC-03a)
  4. System updates status & approver (UC-03b)
  5. System shows success message
  6. System sends notification to Pembina Hima
- **Include**:
  - **UC-03a: Validasi Kelengkapan** (MANDATORY) - Check all required fields filled, documents uploaded
  - **UC-03b: Update Status** (MANDATORY) - Update status to "dikirim", set current_approver_role to "pembina_hima"
- **Alternate Flow**:
  - 3a. Data incomplete → Show error, return to step 2

---

### **UC-04: Proses Approval** ✅
- **Package**: Approval Workflow
- **Actors**: Pembina Hima, Kaprodi, Wadek III (sequential)
- **Description**: Process approval decision (Approve/Revise/Reject)
- **Precondition**: Activity submitted, user is current approver
- **Postcondition**: Approval decision recorded, activity status updated
- **Sequential Approval Flow**:
  1. **Pembina Hima** (Level 1) → If approved → next to Kaprodi
  2. **Kaprodi** (Level 2) → If approved → next to Wadek III
  3. **Wadek III** (Level 3) → If approved → Final approval
- **Main Flow**:
  1. Approver opens notification/dashboard
  2. Approver clicks activity to review
  3. System displays activity detail
  4. System checks approver role (UC-04a)
  5. Approver makes decision (Approve/Revise/Reject)
  6. System executes decision action
  7. System records approval history
  8. System sends notification to Hima
- **Include**:
  - **UC-04a: Cek Approver Role** (MANDATORY) - Validate current approver matches user role
- **Extend**:
  - **UC-04b: Setujui** (OPTIONAL) - If approver chooses "Setujui"
    - Update status to "disetujui" (if final) or move to next approver
    - Record approval with timestamp
  - **UC-04c: Minta Revisi** (OPTIONAL) - If approver chooses "Revisi"
    - Update status to "revisi"
    - **current_approver_role TETAP SAMA** (stays at current level)
    - Record revision notes
  - **UC-04d: Tolak** (OPTIONAL) - If approver chooses "Tolak"
    - Update status to "ditolak"
    - Record rejection reason
    - Workflow ends (cannot resubmit same activity)
- **Alternate Flow**:
  - 4a. User is not current approver → Show error, deny access
  - 6a. Hima revises & resubmits → Approval continues from **same level** (current_approver_role unchanged)

---

### **UC-05: Upload Dokumen** 📎
- **Package**: Document Management
- **Actors**: Hima (exclusively)
- **Description**: Upload supporting documents (Proposal, RAB, LPJ)
- **Precondition**: Activity created
- **Postcondition**: Documents uploaded and linked to activity
- **Supported Documents**:
  - **Proposal**: Activity proposal document
  - **RAB** (Rencana Anggaran Biaya): Budget plan
  - **LPJ** (Laporan Pertanggungjawaban): Final report
- **Main Flow**:
  1. Hima opens activity detail
  2. Hima clicks "Upload Dokumen"
  3. System displays upload form
  4. Hima selects file & document type
  5. System validates file (UC-05a)
  6. Hima clicks "Upload"
  7. System saves file to storage
  8. System records file metadata to database
- **Include**:
  - **UC-05a: Validasi File** (MANDATORY) - Validate file format (PDF/DOCX/XLSX), max size (5MB)
- **Alternate Flow**:
  - 5a. Invalid file → Show error, return to step 4

---

### **UC-06: Riwayat Kegiatan** 📚
- **Package**: Reporting & History
- **Actors**: All (Hima, Pembina, Kaprodi, Wadek III) - READ-ONLY
- **Description**: View activity history and export data
- **Precondition**: User logged in
- **Postcondition**: Activity history displayed (filtered by role)
- **Scope Access**:
  - **Hima**: Own activities only
  - **Pembina Hima**: Activities in supervised organizations (filtered by prodi)
  - **Kaprodi**: Activities in their study program (filtered by prodi)
  - **Wadek III**: All activities from all study programs
- **Main Flow**:
  1. User clicks "Riwayat Kegiatan" menu
  2. System filters data by user role (UC-06a)
  3. System displays activity history table
  4. User views data
- **Include**:
  - **UC-06a: Filter Data** (MANDATORY) - Filter activities based on user role & permissions
- **Extend**:
  - **UC-06b: Detail Kegiatan** (OPTIONAL) - If user clicks "Detail" button, show read-only detail view
  - **UC-06c: Export Data** (OPTIONAL) - If Wadek III clicks "Export", generate Excel/PDF report
- **IMPORTANT NOTES**:
  - ✅ UC-06 is **READ-ONLY** view (no edit/approval capability)
  - ✅ **NO UML RELATIONSHIP** to UC-02 (Kelola) or UC-04 (Approval)
  - ✅ "Edit" or "Approve" buttons in UI are **navigation links**, NOT UML relationships
  - ✅ Users access UC-02/UC-04 via **separate menu entries**, not through UC-06

---

### **UC-07: Manajemen Master Data & Pengguna** ⚙️👥
- **Package**: Administration
- **Actors**: Wadek III (exclusively)
- **Description**: Manage master data (Prodi, Jenis Kegiatan, Jenis Pendanaan) and user accounts
- **Precondition**: User logged in as Wadek III
- **Postcondition**: Master data or user data updated
- **Main Flow**:
  1. Wadek III clicks "Manajemen" menu
  2. System displays admin menu (4 options)
  3. Wadek III selects option
  4. System displays CRUD interface
  5. Wadek III performs action (Create/Edit/Delete)
  6. System validates & saves data
- **Extend**:
  - **UC-07a: Kelola Program Studi** (OPTIONAL) - If Wadek III selects "Program Studi" menu
    - Manage study programs (CRUD)
    - Fields: nama_prodi, kode_prodi, fakultas
  - **UC-07b: Kelola Jenis Kegiatan** (OPTIONAL) - If Wadek III selects "Jenis Kegiatan" menu
    - Manage activity types (CRUD)
    - Fields: nama_jenis, deskripsi
  - **UC-07c: Kelola Jenis Pendanaan** (OPTIONAL) - If Wadek III selects "Jenis Pendanaan" menu
    - Manage funding types (CRUD)
    - Fields: nama_pendanaan, sumber_dana
  - **UC-07d: Kelola Pengguna** (OPTIONAL) - If Wadek III selects "User Management" menu
    - Manage user accounts (CRUD)
    - Fields: name, email, role, prodi_id, status
    - Actions: Create new user, Edit user data, Delete user, Reset password (manual action, not separate UC)

---

### **UC-08: Logout** 🚪
- **Package**: Authentication & Session
- **Actors**: All (Hima, Pembina, Kaprodi, Wadek III)
- **Description**: End user session and exit system
- **Precondition**: User logged in
- **Postcondition**: Session destroyed, redirected to login page
- **Main Flow**:
  1. User clicks "Logout" button
  2. System destroys session (UC-08a)
  3. System redirects to login page
- **Include**:
  - **UC-08a: End Session** (MANDATORY) - Destroy session data & authentication token

---

## 🔗 Use Case Relationships

### **Include (<<include>>) - 9 Mandatory Dependencies**

| Main UC | Sub UC | Description |
|---------|--------|-------------|
| UC-00 | UC-00a: Autentikasi Data | Validate username & password |
| UC-00 | UC-00b: Verifikasi Role | Check user role & permissions |
| UC-02 | UC-02a: Validasi Data | Validate form input |
| UC-03 | UC-03a: Validasi Kelengkapan | Check data completeness |
| UC-03 | UC-03b: Update Status | Update status & current approver |
| UC-04 | UC-04a: Cek Approver Role | Validate approver authority |
| UC-05 | UC-05a: Validasi File | Validate file format & size |
| UC-06 | UC-06a: Filter Data | Filter data by role |
| UC-08 | UC-08a: End Session | Destroy session & token |

**Total Include Relationships: 9**

---

### **Extend (<<extend>>) - 12 Optional Features**

| Sub UC | Main UC | Condition | Description |
|--------|---------|-----------|-------------|
| UC-01a | UC-01 | If notifications exist | Show notification badge |
| UC-01b | UC-01 | If approaching deadline | Show alert banner |
| UC-02b | UC-02 | If user clicks "Detail" | Show read-only detail view |
| UC-04b | UC-04 | If approver chooses "Setujui" | Approve activity |
| UC-04c | UC-04 | If approver chooses "Revisi" | Request revision |
| UC-04d | UC-04 | If approver chooses "Tolak" | Reject activity |
| UC-06b | UC-06 | If user clicks "Detail" | Show read-only detail view |
| UC-06c | UC-06 | If Wadek III clicks "Export" | Generate Excel/PDF report |
| UC-07a | UC-07 | If Wadek III selects "Prodi" menu | Manage Program Studi |
| UC-07b | UC-07 | If Wadek III selects "Jenis Kegiatan" menu | Manage Jenis Kegiatan |
| UC-07c | UC-07 | If Wadek III selects "Jenis Pendanaan" menu | Manage Jenis Pendanaan |
| UC-07d | UC-07 | If Wadek III selects "User" menu | Manage User Accounts |

**Total Extend Relationships: 12**

---

## ✅ Actor Access Matrix

| Use Case | Hima | Pembina | Kaprodi | Wadek III | Notes |
|----------|:----:|:-------:|:-------:|:---------:|-------|
| UC-00: Login | ✅ | ✅ | ✅ | ✅ | All users |
| UC-01: Dashboard | ✅ | ✅ | ✅ | ✅ | All users (role-filtered data) |
| UC-02: Kelola Kegiatan | ✅ | ❌ | ❌ | ❌ | Hima only (CRUD) |
| UC-03: Submit Kegiatan | ✅ | ❌ | ❌ | ❌ | Hima only (trigger approval) |
| UC-04: Proses Approval | ❌ | ✅ | ✅ | ✅ | Approvers only (sequential) |
| UC-05: Upload Dokumen | ✅ | ❌ | ❌ | ❌ | Hima only (files) |
| UC-06: Riwayat Kegiatan | ✅* | ✅** | ✅** | ✅*** | All users (read-only, filtered) |
| UC-07: Manajemen Master Data & Pengguna | ❌ | ❌ | ❌ | ✅ | Wadek III only (admin) |
| UC-08: Logout | ✅ | ✅ | ✅ | ✅ | All users |

**Keterangan Scope Akses UC-06:**
- ✅* **Hima**: Hanya kegiatan sendiri
- ✅** **Pembina/Kaprodi**: Hanya kegiatan prodi yang dibina/dipimpin
- ✅*** **Wadek III**: Semua kegiatan dari semua prodi + Export capability

---

## 📋 Requirements Coverage (17/17 = 100%)

| No | Kebutuhan Sistem (Excel Table) | Use Case | Coverage |
|----|-------------------------------|----------|----------|
| 1 | Autentikasi Akun | UC-00: Login | ✅ 100% |
| 2 | Halaman Dashboard | UC-01: Dashboard | ✅ 100% |
| 3 | Kelola Usulan Kegiatan | UC-02 (Tahap 1: Usulan) | ✅ 100% |
| 4 | Validasi Usulan | UC-04 (Tahap 1 validation) | ✅ 100% |
| 5 | Kelola Proposal | UC-02 (Tahap 2: Proposal) | ✅ 100% |
| 6 | Validasi Proposal | UC-04 (Tahap 2 validation) | ✅ 100% |
| 7 | Kelola RAB (Pendanaan) | UC-02 (Tahap 3: Pendanaan) | ✅ 100% |
| 8 | Validasi RAB | UC-04 (Tahap 3 validation) | ✅ 100% |
| 9 | Kelola Laporan (LPJ) | UC-02 (Tahap 4: Laporan) | ✅ 100% |
| 10 | Validasi LPJ | UC-04 (Tahap 4 validation) | ✅ 100% |
| 11 | Otomatisasi Penolakan | UC-04d: Tolak | ✅ 100% |
| 12 | Riwayat Kegiatan | UC-06: Riwayat Kegiatan | ✅ 100% |
| 13 | Manajemen Program Studi | UC-07a: Kelola Program Studi | ✅ 100% |
| 14 | Manajemen Pengguna | UC-07d: Kelola Pengguna | ✅ 100% |
| 15 | Manajemen Jenis Kegiatan | UC-07b: Kelola Jenis Kegiatan | ✅ 100% |
| 16 | Manajemen Jenis Dana | UC-07c: Kelola Jenis Pendanaan | ✅ 100% |
| 17 | Logoff User | UC-08: Logout | ✅ 100% |

**Total Coverage: 17/17 Requirements (100%)** ✅

---

## 📊 Statistics Summary

| Category | Count | Details |
|----------|-------|---------|
| **Actors** | 4 | Hima, Pembina Hima, Kaprodi, Wadek III |
| **Main Use Cases** | 9 | UC-00 to UC-08 |
| **Sub Use Cases (Include)** | 9 | Mandatory dependencies |
| **Sub Use Cases (Extend)** | 12 | Optional/conditional features |
| **Total Use Cases** | 30 | 9 main + 21 sub |
| **Actor Associations** | 23 | Actor-to-UC connections |
| **Include Relationships** | 9 | Mandatory flows |
| **Extend Relationships** | 12 | Optional flows |
| **Total Relationships** | 44 | 23 associations + 9 include + 12 extend |
| **Total Elements** | 74 | 4 actors + 30 UC + 44 relationships |
| **Packages** | 6 | Functional grouping |
| **Requirements Coverage** | 100% | 17/17 requirements met |

---

## 🎨 Color Scheme (for diagram visualization)

| Element Type | Color | Usage |
|--------------|-------|-------|
| **Actors** | #E1F5FF (Light Blue) | All 4 actors |
| **Main Use Cases** | #FFF3E0 (Light Orange) | 9 main UC |
| **Include Sub UC** | #C8E6C9 (Light Green) | 9 mandatory dependencies |
| **Extend Sub UC** | #FFCDD2 (Light Red) | 12 optional features |
| **Authentication Package** | #E3F2FD | UC-00, UC-08 |
| **Main Features Package** | #FFF3E0 | UC-01, UC-02, UC-03 |
| **Approval Package** | #C8E6C9 | UC-04 |
| **Document Package** | #E1BEE7 | UC-05 |
| **Reporting Package** | #B2DFDB | UC-06 |
| **Administration Package** | #FFF9C4 | UC-07 |

---

## 📝 Important Notes

### **1. Include vs Extend**
- **<<include>>** = MANDATORY dependency (base UC CANNOT execute without included UC)
  - Example: UC-00 (Login) MUST include UC-00a (Autentikasi Data) - cannot login without authentication
- **<<extend>>** = OPTIONAL/CONDITIONAL feature (base UC CAN execute without extended UC)
  - Example: UC-01 (Dashboard) can show without UC-01a (Notifikasi) if no notifications exist

### **2. Sequential Approval Flow**
- Approval MUST follow sequence: **Pembina Hima → Kaprodi → Wadek III**
- Cannot skip levels
- If revision requested, **current_approver_role STAYS SAME** (approval continues from current level after resubmit)

### **3. UC-06 (Riwayat Kegiatan) is READ-ONLY**
- All actors can view history (filtered by role)
- UC-06 has **NO UML RELATIONSHIP** to UC-02 (Kelola) or UC-04 (Approval)
- "Edit" or "Approve" buttons in UI are implementation details (navigation links), NOT use case relationships
- Users access UC-02/UC-04 independently via separate menu entries

### **4. Reset Password**
- Reset password is manual action within UC-07d (Kelola Pengguna)
- NOT a separate use case (removed per user request)

### **5. 4 Lifecycle Stages**
- **Usulan**: Initial proposal submission
- **Proposal**: Detailed proposal with RAB
- **Pendanaan**: Funding confirmation
- **Laporan**: Final report (LPJ)
- All stages managed via UC-02 (Kelola Kegiatan)

---

## 🚀 How to Use This Document

### **For Thesis (BAB 3)**
1. Copy use case descriptions to your thesis
2. Include PlantUML diagram (.png export)
3. Reference statistics in your analysis
4. Use requirements coverage table to show completeness

### **For Development**
1. Use as reference for feature implementation
2. Map each UC to Laravel controllers/routes
3. Validate implemented features against UC specifications
4. Use relationship diagram for understanding system flow

### **For Stakeholders**
1. Show actor access matrix to clarify permissions
2. Use main use case list for feature overview
3. Reference requirements coverage for project completion status

---

## 📎 Related Diagrams

- **Activity Diagram - Approval Workflow**: [02-activity-approval.puml](02-activity-approval.puml)
- **Activity Diagram - Lifecycle**: [03-activity-tahapan.puml](03-activity-tahapan.puml)
- **Class Diagram**: [04-class-diagram.puml](04-class-diagram.puml)
- **Sequence Diagram - Submit & Approve**: [05-sequence-submit.puml](05-sequence-submit.puml)
- **Sequence Diagram - Revisi & Resubmit**: [06-sequence-revisi.puml](06-sequence-revisi.puml)
- **Database ERD**: [../erd/database-schema.dbml](../erd/database-schema.dbml)

---

**Document Version**: Final (2026-05-06)  
**Author**: AI Assistant (GitHub Copilot)  
**Project**: SIPEKMA - Skripsi Web Application  
**Status**: Ready for thesis submission ✅
