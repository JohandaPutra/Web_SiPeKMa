# Use Case Diagram - SIPEKMA (Lucidchart AI Prompt)

## 🤖 Lucidchart AI Generation Prompt

Copy prompt di bawah ini dan paste ke **Lucidchart AI** untuk auto-generate diagram:

---

### **Prompt for Lucidchart AI:**

```
Create a UML Use Case Diagram for SIPEKMA (Student Activity Management System) with the following specifications:

ACTORS (4):
1. Hima (Himpunan Mahasiswa) - Student organization member, colored light blue
2. Pembina Hima - Level 1 Approver, colored light green
3. Kaprodi - Level 2 Approver, colored light yellow
4. Wadek III - Level 3 Approver and Administrator, colored light coral

SYSTEM BOUNDARY:
System name: "SIPEKMA System"

USE CASES organized in 6 packages:

PACKAGE 1: Authentication & Session (gray background)
- UC-00: Login (main use case, blue)
  - includes: Autentikasi Data
  - includes: Verifikasi Role
- UC-09: Logout (main use case, red)
  - includes: End Session

PACKAGE 2: Main Features (light gray background)
- UC-01: Dashboard (main use case, orange)
  - extended by: Notifikasi Kegiatan (optional)
  - extended by: Alert Deadline (optional)
- UC-02: Kelola Kegiatan - 4 Tahap (main use case, orange)
  - includes: Validasi Data
  - extended by: Detail Kegiatan (optional)
- UC-03: Submit Kegiatan (main use case, light blue)
  - includes: Validasi Kelengkapan
  - includes: Update Status

PACKAGE 3: Approval Workflow (light green background)
- UC-04: Proses Approval (main use case, green)
  - includes: Cek Approver Role
  - extended by: Setujui (optional - one of three)
  - extended by: Minta Revisi (optional - one of three)
  - extended by: Tolak (optional - one of three)

PACKAGE 4: Document Management (light purple background)
- UC-05: Upload Dokumen - Proposal, RAB, LPJ (main use case, purple)
  - includes: Validasi File

PACKAGE 5: Reporting & History (light cyan background)
- UC-06: Riwayat Kegiatan (main use case, cyan)
  - includes: Filter Data
  - extended by: Detail Kegiatan (optional)
  - extended by: Export Data - Wadek Only (optional)

PACKAGE 6: Master Data Management (light yellow background)
- UC-07: Manajemen Master Data (main use case, yellow)
  - extended by: Kelola Program Studi (optional)
  - extended by: Kelola Jenis Kegiatan (optional)
  - extended by: Kelola Jenis Pendanaan (optional)

PACKAGE 7: User Management (light pink background)
- UC-08: Manajemen Pengguna (main use case, pink)
  - includes: CRUD User
  - extended by: Reset Password (optional)

ACTOR TO USE CASE RELATIONSHIPS (solid lines):
- All 4 actors connect to: UC-00 (Login), UC-01 (Dashboard), UC-06 (Riwayat Kegiatan), UC-09 (Logout)
- Hima only connects to: UC-02 (Kelola Kegiatan), UC-03 (Submit Kegiatan), UC-05 (Upload Dokumen)
- Pembina, Kaprodi, Wadek III connect to: UC-04 (Proses Approval)
- Wadek III only connects to: UC-07 (Manajemen Master Data), UC-08 (Manajemen Pengguna)

RELATIONSHIP TYPES:
- Use dotted arrows with <<include>> stereotype for mandatory dependencies (10 total)
- Use dotted arrows with <<extend>> stereotype for optional features (12 total)
- Use solid arrows for actor-to-use-case associations

ADD NOTES:
- Note near UC-00: "Authentication - All users MUST login before accessing system. <<include>> relationships show mandatory dependencies that cannot be skipped."
- Note near UC-04: "Sequential Approval: 1. Pembina Hima (Level 1), 2. Kaprodi (Level 2), 3. Wadek III (Level 3). <<extend>> shows 3 possible decisions: Approve, Request Revision, Reject."
- Note near UC-02: "Kelola Kegiatan applies to 4 stages: Usulan, Proposal, Pendanaan, Laporan. <<include>> Validasi Data for all stages. <<extend>> Detail Kegiatan if user wants to see details."
- Summary note at bottom: "SIPEKMA - Complete Use Case Diagram. Total: 9 Main Use Cases + 22 Sub Use Cases = 31 Use Cases. Actors: 4 Primary Users. Coverage: 100% System Requirements. Include = Mandatory dependency (cannot be skipped). Extend = Optional/conditional (may or may not occur)."

Layout: Arrange actors on the left side, system boundary (rectangle) in the center with packages arranged vertically, make it visually clean with proper spacing.
```

---

## 📊 Alternative: Structured Data Format

Jika Lucidchart AI tidak tersedia, gunakan format terstruktur di bawah untuk manual creation:

### **Actors (Left Side):**
```
1. Hima (Himpunan Mahasiswa)
   - Shape: Actor stick figure
   - Color: Light Blue (#E1F5FF)
   - Position: Top-left

2. Pembina Hima (Approver Level 1)
   - Shape: Actor stick figure
   - Color: Light Green (#E8F5E9)
   - Position: Left, below Hima

3. Kaprodi (Approver Level 2)
   - Shape: Actor stick figure
   - Color: Light Yellow (#FFF3E0)
   - Position: Left, below Pembina

4. Wadek III (Approver Level 3)
   - Shape: Actor stick figure
   - Color: Light Coral (#FFCDD2)
   - Position: Bottom-left
```

### **Use Cases (Inside System Boundary):**

#### **Package 1: Authentication & Session**
```
UC-00: Login
  - Shape: Oval
  - Color: #E3F2FD (Light Blue)
  - Label: "UC-00\nLogin"
  - Sub use cases:
    * UC-00a: Autentikasi Data (<<include>>)
    * UC-00b: Verifikasi Role (<<include>>)

UC-09: Logout
  - Shape: Oval
  - Color: #FFEBEE (Light Red)
  - Label: "UC-09\nLogout"
  - Sub use cases:
    * UC-09a: End Session (<<include>>)
```

#### **Package 2: Main Features**
```
UC-01: Dashboard
  - Shape: Oval
  - Color: #FFF3E0 (Light Orange)
  - Label: "UC-01\nDashboard"
  - Sub use cases:
    * UC-01a: Notifikasi Kegiatan (<<extend>>)
    * UC-01b: Alert Deadline (<<extend>>)

UC-02: Kelola Kegiatan (4 Tahap)
  - Shape: Oval
  - Color: #FFE0B2 (Orange)
  - Label: "UC-02\nKelola Kegiatan\n(4 Tahap)"
  - Sub use cases:
    * UC-02a: Validasi Data (<<include>>)
    * UC-02b: Detail Kegiatan (<<extend>>)

UC-03: Submit Kegiatan
  - Shape: Oval
  - Color: #B3E5FC (Light Blue)
  - Label: "UC-03\nSubmit Kegiatan"
  - Sub use cases:
    * UC-03a: Validasi Kelengkapan (<<include>>)
    * UC-03b: Update Status (<<include>>)
```

#### **Package 3: Approval Workflow**
```
UC-04: Proses Approval
  - Shape: Oval
  - Color: #C8E6C9 (Light Green)
  - Label: "UC-04\nProses Approval"
  - Sub use cases:
    * UC-04a: Cek Approver Role (<<include>>)
    * UC-04b: Setujui (<<extend>>)
    * UC-04c: Minta Revisi (<<extend>>)
    * UC-04d: Tolak (<<extend>>)
```

#### **Package 4: Document Management**
```
UC-05: Upload Dokumen
  - Shape: Oval
  - Color: #E1BEE7 (Light Purple)
  - Label: "UC-05\nUpload Dokumen\n(Proposal, RAB, LPJ)"
  - Sub use cases:
    * UC-05a: Validasi File (<<include>>)
```

#### **Package 5: Reporting & History**
```
UC-06: Riwayat Kegiatan
  - Shape: Oval
  - Color: #B2DFDB (Light Cyan)
  - Label: "UC-06\nRiwayat Kegiatan"
  - Sub use cases:
    * UC-06a: Filter Data (<<include>>)
    * UC-06b: Detail Kegiatan (<<extend>>)
    * UC-06c: Export Data - Wadek Only (<<extend>>)
```

#### **Package 6: Master Data Management**
```
UC-07: Manajemen Master Data
  - Shape: Oval
  - Color: #FFF9C4 (Light Yellow)
  - Label: "UC-07\nManajemen\nMaster Data"
  - Sub use cases:
    * UC-07a: Kelola Program Studi (<<extend>>)
    * UC-07b: Kelola Jenis Kegiatan (<<extend>>)
    * UC-07c: Kelola Jenis Pendanaan (<<extend>>)
```

#### **Package 7: User Management**
```
UC-08: Manajemen Pengguna
  - Shape: Oval
  - Color: #F8BBD0 (Light Pink)
  - Label: "UC-08\nManajemen\nPengguna"
  - Sub use cases:
    * UC-08a: CRUD User (<<include>>)
    * UC-08b: Reset Password (<<extend>>)
```

---

## 🔗 Relationships Matrix

### **Actor Associations (Solid Lines):**

| Actor | Use Cases |
|-------|-----------|
| **Hima** | UC-00, UC-01, UC-02, UC-03, UC-05, UC-06, UC-09 |
| **Pembina Hima** | UC-00, UC-01, UC-04, UC-06, UC-09 |
| **Kaprodi** | UC-00, UC-01, UC-04, UC-06, UC-09 |
| **Wadek III** | UC-00, UC-01, UC-04, UC-06, UC-07, UC-08, UC-09 |

### **Include Relationships (Dotted Lines with <<include>>):**

| From | To | Type |
|------|-----|------|
| UC-00 (Login) | UC-00a (Autentikasi Data) | <<include>> |
| UC-00 (Login) | UC-00b (Verifikasi Role) | <<include>> |
| UC-02 (Kelola Kegiatan) | UC-02a (Validasi Data) | <<include>> |
| UC-03 (Submit) | UC-03a (Validasi Kelengkapan) | <<include>> |
| UC-03 (Submit) | UC-03b (Update Status) | <<include>> |
| UC-04 (Proses Approval) | UC-04a (Cek Approver Role) | <<include>> |
| UC-05 (Upload) | UC-05a (Validasi File) | <<include>> |
| UC-06 (Riwayat) | UC-06a (Filter Data) | <<include>> |
| UC-08 (Manajemen User) | UC-08a (CRUD User) | <<include>> |
| UC-09 (Logout) | UC-09a (End Session) | <<include>> |

**Total: 10 include relationships**

### **Extend Relationships (Dotted Lines with <<extend>>):**

| From | To | Type |
|------|-----|------|
| UC-01a (Notifikasi) | UC-01 (Dashboard) | <<extend>> |
| UC-01b (Alert Deadline) | UC-01 (Dashboard) | <<extend>> |
| UC-02b (Detail Kegiatan) | UC-02 (Kelola Kegiatan) | <<extend>> |
| UC-04b (Setujui) | UC-04 (Proses Approval) | <<extend>> |
| UC-04c (Minta Revisi) | UC-04 (Proses Approval) | <<extend>> |
| UC-04d (Tolak) | UC-04 (Proses Approval) | <<extend>> |
| UC-06b (Detail Kegiatan) | UC-06 (Riwayat) | <<extend>> |
| UC-06c (Export Data) | UC-06 (Riwayat) | <<extend>> |
| UC-07a (Kelola Prodi) | UC-07 (Master Data) | <<extend>> |
| UC-07b (Kelola Jenis Kegiatan) | UC-07 (Master Data) | <<extend>> |
| UC-07c (Kelola Jenis Pendanaan) | UC-07 (Master Data) | <<extend>> |
| UC-08b (Reset Password) | UC-08 (Manajemen User) | <<extend>> |

**Total: 12 extend relationships**

---

## 📝 Step-by-Step Manual Creation in Lucidchart

### **Step 1: Setup**
1. Login ke Lucidchart (https://lucid.app)
2. Create new document
3. Select template: **UML > Use Case Diagram**

### **Step 2: Add Actors**
1. Drag 4 "Actor" shapes dari shape library
2. Rename dan arrange di left side:
   - Hima (top)
   - Pembina Hima
   - Kaprodi
   - Wadek III (bottom)
3. Apply colors dengan style panel

### **Step 3: Create System Boundary**
1. Drag "Rectangle" shape untuk system boundary
2. Label: "SIPEKMA System"
3. Make it large enough untuk contain all use cases
4. Set line style: solid, color: black

### **Step 4: Add Packages**
1. Drag 7 "Container" shapes inside system boundary
2. Labels:
   - Authentication & Session
   - Main Features
   - Approval Workflow
   - Document Management
   - Reporting & History
   - Master Data Management
   - User Management
3. Apply different background colors per package

### **Step 5: Add Main Use Cases**
1. Drag 9 "Use Case" (oval) shapes
2. Place inside appropriate packages
3. Labels: UC-00 to UC-09
4. Apply colors per category

### **Step 6: Add Sub Use Cases**
1. Drag 22 small "Use Case" shapes untuk sub-functions
2. Place near their main use cases
3. Apply light gray color (#FAFAFA)

### **Step 7: Add Actor Associations**
1. Use **solid lines** untuk connections
2. Connect actors to their use cases (refer to matrix above)
3. Arrow direction: Actor → Use Case

### **Step 8: Add Include Relationships**
1. Use **dotted lines** dengan arrow
2. Add text label: "<<include>>"
3. Direction: Main Use Case → Included Use Case
4. 10 connections total

### **Step 9: Add Extend Relationships**
1. Use **dotted lines** dengan arrow
2. Add text label: "<<extend>>"
3. Direction: Extended Use Case → Base Use Case
4. 12 connections total

### **Step 10: Add Notes**
1. Drag "Note" shapes (rectangle dengan dog-ear corner)
2. Add 4 notes dengan content:
   - Authentication note (near UC-00)
   - Approval workflow note (near UC-04)
   - Kelola Kegiatan note (near UC-02)
   - Summary note (bottom)
3. Connect notes to related use cases dengan dotted lines

### **Step 11: Final Touches**
1. Adjust layout untuk clarity
2. Align shapes dengan grid
3. Distribute spacing evenly
4. Check all labels readable
5. Add title di top: "SIPEKMA - Use Case Diagram (Complete)"

### **Step 12: Export**
1. File > Download
2. Format: PNG (300 DPI untuk print)
3. Alternative: PDF untuk high-res vector

---

## 🎨 Color Scheme Reference

```
Actors:
- Hima: #E1F5FF (Light Blue)
- Pembina: #E8F5E9 (Light Green)
- Kaprodi: #FFF3E0 (Light Yellow)
- Wadek III: #FFCDD2 (Light Coral)

Packages:
- Authentication: #EFEFEF (Light Gray)
- Main Features: #F5F5F5 (Very Light Gray)
- Approval: #E8F5E9 (Light Green)
- Document: #F3E5F5 (Light Purple)
- Reporting: #E0F2F1 (Light Cyan)
- Master Data: #FFF8E1 (Light Yellow)
- User Management: #FCE4EC (Light Pink)

Main Use Cases:
- UC-00: #E3F2FD (Blue)
- UC-01: #FFF3E0 (Orange)
- UC-02: #FFE0B2 (Dark Orange)
- UC-03: #B3E5FC (Light Blue)
- UC-04: #C8E6C9 (Green)
- UC-05: #E1BEE7 (Purple)
- UC-06: #B2DFDB (Cyan)
- UC-07: #FFF9C4 (Yellow)
- UC-08: #F8BBD0 (Pink)
- UC-09: #FFEBEE (Red)

Sub Use Cases: #FAFAFA (White Gray)
```

---

## 🤖 Using Lucidchart AI (Beta Feature)

### **Access Lucidchart AI:**
1. Open Lucidchart document
2. Look for "Generate with AI" button di toolbar
3. Or press `/ai` untuk quick command

### **Paste the Main Prompt:**
Copy the complete prompt from section "Prompt for Lucidchart AI" di atas.

### **Refine Generated Diagram:**
After AI generates initial diagram:
1. Adjust layout manually jika perlu
2. Apply color scheme dari reference
3. Add missing details
4. Align shapes properly

### **Tips:**
- Break complex prompts into smaller chunks jika AI struggle
- Start dengan actors & main use cases dulu
- Add relationships step by step
- Use "Regenerate" jika hasil tidak sesuai

---

## 📊 Comparison: Lucidchart vs Other Tools

| Feature | Lucidchart | PlantUML | Draw.io |
|---------|:----------:|:--------:|:-------:|
| AI Generation | ✅ Beta | ❌ | ❌ |
| Manual Drag-Drop | ✅ | ❌ | ✅ |
| Text-based | ⚠️ Limited | ✅ | ❌ |
| Collaboration | ✅ | ❌ | ⚠️ Limited |
| Free Tier | ⚠️ Limited | ✅ | ✅ |
| Export Quality | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ |
| Learning Curve | Easy | Medium | Easy |

**Best For:**
- **Lucidchart**: Team collaboration, professional presentations
- **PlantUML**: Version control, quick iterations
- **Draw.io**: Free, offline, full control

---

**File**: `penulisan/uml/01-use-case-improved-lucidchart-ai.md`  
**Created**: 2026-05-04  
**Version**: 1.0  
**Purpose**: Lucidchart AI generation prompt + manual creation guide
