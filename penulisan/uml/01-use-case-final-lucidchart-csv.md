# Use Case Diagram - SIPEKMA (CSV Import Format)
# FINAL VERSION - For Lucidchart data-driven shapes import
# Import Instructions: File > Import Data > CSV

## ========================================
## ACTORS CSV
## ========================================
# Import this section first to create actors

Name,Type,Color,Position_X,Position_Y,Description
Hima,Actor,#E1F5FF,100,150,Himpunan Mahasiswa - Student Organization
Pembina Hima,Actor,#E8F5E9,100,350,Approver Level 1 - Student Advisor
Kaprodi,Actor,#FFF3E0,100,550,Approver Level 2 - Head of Program
Wadek III,Actor,#FFCDD2,100,750,Approver Level 3 - Vice Dean & Administrator

## ========================================
## USE CASES CSV (MAIN)
## ========================================
# Import second to create main use cases

ID,Name,Package,Color,Description,Position_X,Position_Y
UC-00,Login,Authentication & Session,#E3F2FD,User authentication to access system,400,100
UC-01,Dashboard,Main Features,#FFF3E0,Main dashboard showing activity summary,400,250
UC-02,Kelola Kegiatan (4 Tahap),Main Features,#FFE0B2,Manage activities across 4 stages,400,380
UC-03,Submit Kegiatan,Main Features,#B3E5FC,Submit activity for approval workflow,400,510
UC-04,Proses Approval,Approval Workflow,#C8E6C9,Process approval decision (Approve/Revise/Reject),700,350
UC-05,Upload Dokumen,Document Management,#E1BEE7,Upload supporting documents (Proposal/RAB/LPJ),400,640
UC-06,Riwayat Kegiatan,Reporting & History,#B2DFDB,View activity history and export data,700,550
UC-07,Manajemen Master Data & Pengguna,Administration,#FFF9C4,Manage master data and user accounts,700,150
UC-08,Logout,Authentication & Session,#FFEBEE,End user session and exit system,400,850

## ========================================
## SUB USE CASES CSV (INCLUDE/EXTEND)
## ========================================
# Import third to create sub use cases

ID,Name,Type,Parent_ID,Color,Position_X,Position_Y
UC-00a,Autentikasi Data,include,UC-00,#C8E6C9,600,80
UC-00b,Verifikasi Role,include,UC-00,#C8E6C9,600,120
UC-01a,Notifikasi Kegiatan,extend,UC-01,#FFCDD2,600,230
UC-01b,Alert Deadline,extend,UC-01,#FFCDD2,600,270
UC-02a,Validasi Data,include,UC-02,#C8E6C9,600,360
UC-02b,Detail Kegiatan,extend,UC-02,#FFCDD2,600,400
UC-03a,Validasi Kelengkapan,include,UC-03,#C8E6C9,600,490
UC-03b,Update Status,include,UC-03,#C8E6C9,600,530
UC-04a,Cek Approver Role,include,UC-04,#C8E6C9,900,310
UC-04b,Setujui,extend,UC-04,#FFCDD2,900,350
UC-04c,Minta Revisi,extend,UC-04,#FFCDD2,900,390
UC-04d,Tolak,extend,UC-04,#FFCDD2,900,430
UC-05a,Validasi File,include,UC-05,#C8E6C9,600,640
UC-06a,Filter Data,include,UC-06,#C8E6C9,900,530
UC-06b,Detail Kegiatan,extend,UC-06,#FFCDD2,900,570
UC-06c,Export Data (Wadek Only),extend,UC-06,#FFCDD2,900,610
UC-07a,Kelola Program Studi,extend,UC-07,#FFCDD2,900,130
UC-07b,Kelola Jenis Kegiatan,extend,UC-07,#FFCDD2,900,170
UC-07c,Kelola Jenis Pendanaan,extend,UC-07,#FFCDD2,900,210
UC-07d,Kelola Pengguna,extend,UC-07,#FFCDD2,900,250
UC-08a,End Session,include,UC-08,#C8E6C9,600,850

## ========================================
## RELATIONSHIPS CSV (ACTOR ASSOCIATIONS)
## ========================================
# Import fourth to create actor-to-usecase connections

From,To,Type,Style,Label
Hima,UC-00,association,solid,
Hima,UC-01,association,solid,
Hima,UC-02,association,solid,
Hima,UC-03,association,solid,
Hima,UC-05,association,solid,
Hima,UC-06,association,solid,
Hima,UC-08,association,solid,
Pembina Hima,UC-00,association,solid,
Pembina Hima,UC-01,association,solid,
Pembina Hima,UC-04,association,solid,
Pembina Hima,UC-06,association,solid,
Pembina Hima,UC-08,association,solid,
Kaprodi,UC-00,association,solid,
Kaprodi,UC-01,association,solid,
Kaprodi,UC-04,association,solid,
Kaprodi,UC-06,association,solid,
Kaprodi,UC-08,association,solid,
Wadek III,UC-00,association,solid,
Wadek III,UC-01,association,solid,
Wadek III,UC-04,association,solid,
Wadek III,UC-06,association,solid,
Wadek III,UC-07,association,solid,
Wadek III,UC-08,association,solid,

## ========================================
## INCLUDE RELATIONSHIPS CSV
## ========================================
# Import fifth to create <<include>> dependencies

From,To,Type,Style,Label
UC-00,UC-00a,include,dotted,<<include>>
UC-00,UC-00b,include,dotted,<<include>>
UC-02,UC-02a,include,dotted,<<include>>
UC-03,UC-03a,include,dotted,<<include>>
UC-03,UC-03b,include,dotted,<<include>>
UC-04,UC-04a,include,dotted,<<include>>
UC-05,UC-05a,include,dotted,<<include>>
UC-06,UC-06a,include,dotted,<<include>>
UC-08,UC-08a,include,dotted,<<include>>

## ========================================
## EXTEND RELATIONSHIPS CSV
## ========================================
# Import sixth to create <<extend>> relationships

From,To,Type,Style,Label
UC-01a,UC-01,extend,dotted,<<extend>>
UC-01b,UC-01,extend,dotted,<<extend>>
UC-02b,UC-02,extend,dotted,<<extend>>
UC-04b,UC-04,extend,dotted,<<extend>>
UC-04c,UC-04,extend,dotted,<<extend>>
UC-04d,UC-04,extend,dotted,<<extend>>
UC-06b,UC-06,extend,dotted,<<extend>>
UC-06c,UC-06,extend,dotted,<<extend>>
UC-07a,UC-07,extend,dotted,<<extend>>
UC-07b,UC-07,extend,dotted,<<extend>>
UC-07c,UC-07,extend,dotted,<<extend>>
UC-07d,UC-07,extend,dotted,<<extend>>

## ========================================
## IMPORT INSTRUCTIONS
## ========================================

### Method 1: Manual CSV Import (Recommended)

1. **Prepare Lucidchart:**
   - Login to https://lucid.app
   - Create new blank document
   - Select "UML" template category

2. **Import Actors:**
   - Copy lines 8-11 (Actor data)
   - File > Import Data > Paste Data
   - Map columns: Name → Shape Label, Color → Fill Color
   - Click "Import"

3. **Import Main Use Cases:**
   - Copy lines 18-26 (Main use cases)
   - File > Import Data > Paste Data
   - Select "Use Case" shape
   - Map columns appropriately
   - Click "Import"

4. **Import Sub Use Cases:**
   - Copy lines 33-53 (Sub use cases)
   - Repeat import process
   - Use smaller oval shape

5. **Import Relationships:**
   - Copy sections 60-82, 89-97, 104-115
   - Import each relationship type separately
   - Lucidchart will auto-connect shapes based on IDs

### Method 2: Export as Clean CSV Files

Create separate CSV files for easier import:

**File 1: actors.csv**
```csv
Name,Type,Color,Description
Hima,Actor,#E1F5FF,Himpunan Mahasiswa
Pembina Hima,Actor,#E8F5E9,Approver Level 1
Kaprodi,Actor,#FFF3E0,Approver Level 2
Wadek III,Actor,#FFCDD2,Approver Level 3
```

**File 2: main_usecases.csv**
```csv
ID,Name,Package,Color,Description
UC-00,Login,Authentication,#E3F2FD,User authentication
UC-01,Dashboard,Main Features,#FFF3E0,Main dashboard
UC-02,Kelola Kegiatan,Main Features,#FFE0B2,Manage activities
UC-03,Submit Kegiatan,Main Features,#B3E5FC,Submit for approval
UC-04,Proses Approval,Approval,#C8E6C9,Process approval
UC-05,Upload Dokumen,Document,#E1BEE7,Upload documents
UC-06,Riwayat Kegiatan,Reporting,#B2DFDB,View history
UC-07,Manajemen Master Data & Pengguna,Administration,#FFF9C4,Manage master data and users
UC-08,Logout,Authentication,#FFEBEE,End session
```

**File 3: sub_usecases.csv**
```csv
ID,Name,Type,Parent_ID,Color
UC-00a,Autentikasi Data,include,UC-00,#C8E6C9
UC-00b,Verifikasi Role,include,UC-00,#C8E6C9
UC-01a,Notifikasi Kegiatan,extend,UC-01,#FFCDD2
UC-01b,Alert Deadline,extend,UC-01,#FFCDD2
UC-02a,Validasi Data,include,UC-02,#C8E6C9
UC-02b,Detail Kegiatan,extend,UC-02,#FFCDD2
UC-03a,Validasi Kelengkapan,include,UC-03,#C8E6C9
UC-03b,Update Status,include,UC-03,#C8E6C9
UC-04a,Cek Approver Role,include,UC-04,#C8E6C9
UC-04b,Setujui,extend,UC-04,#FFCDD2
UC-04c,Minta Revisi,extend,UC-04,#FFCDD2
UC-04d,Tolak,extend,UC-04,#FFCDD2
UC-05a,Validasi File,include,UC-05,#C8E6C9
UC-06a,Filter Data,include,UC-06,#C8E6C9
UC-06b,Detail Kegiatan,extend,UC-06,#FFCDD2
UC-06c,Export Data (Wadek Only),extend,UC-06,#FFCDD2
UC-07a,Kelola Program Studi,extend,UC-07,#FFCDD2
UC-07b,Kelola Jenis Kegiatan,extend,UC-07,#FFCDD2
UC-07c,Kelola Jenis Pendanaan,extend,UC-07,#FFCDD2
UC-07d,Kelola Pengguna,extend,UC-07,#FFCDD2
UC-08a,End Session,include,UC-08,#C8E6C9
```

**File 4: relationships.csv**
```csv
From,To,Type,Label
UC-00,UC-00a,include,<<include>>
UC-00,UC-00b,include,<<include>>
UC-01a,UC-01,extend,<<extend>>
UC-01b,UC-01,extend,<<extend>>
UC-02,UC-02a,include,<<include>>
UC-02b,UC-02,extend,<<extend>>
UC-03,UC-03a,include,<<include>>
UC-03,UC-03b,include,<<include>>
UC-04,UC-04a,include,<<include>>
UC-04b,UC-04,extend,<<extend>>
UC-04c,UC-04,extend,<<extend>>
UC-04d,UC-04,extend,<<extend>>
UC-05,UC-05a,include,<<include>>
UC-06,UC-06a,include,<<include>>
UC-06b,UC-06,extend,<<extend>>
UC-06c,UC-06,extend,<<extend>>
UC-07a,UC-07,extend,<<extend>>
UC-07b,UC-07,extend,<<extend>>
UC-07c,UC-07,extend,<<extend>>
UC-07d,UC-07,extend,<<extend>>
UC-08,UC-08a,include,<<include>>
```

### Method 3: Using Lucidchart API (Advanced)

If you have Lucidchart API access:

```javascript
// Pseudo-code for API import
const actors = [
  { name: "Hima", type: "actor", color: "#E1F5FF" },
  { name: "Pembina Hima", type: "actor", color: "#E8F5E9" },
  { name: "Kaprodi", type: "actor", color: "#FFF3E0" },
  { name: "Wadek III", type: "actor", color: "#FFCDD2" }
];

const useCases = [
  { id: "UC-00", name: "Login", color: "#E3F2FD" },
  { id: "UC-01", name: "Dashboard", color: "#FFF3E0" },
  { id: "UC-02", name: "Kelola Kegiatan (4 Tahap)", color: "#FFE0B2" },
  { id: "UC-03", name: "Submit Kegiatan", color: "#B3E5FC" },
  { id: "UC-04", name: "Proses Approval", color: "#C8E6C9" },
  { id: "UC-05", name: "Upload Dokumen", color: "#E1BEE7" },
  { id: "UC-06", name: "Riwayat Kegiatan", color: "#B2DFDB" },
  { id: "UC-07", name: "Manajemen Master Data & Pengguna", color: "#FFF9C4" },
  { id: "UC-08", name: "Logout", color: "#FFEBEE" }
];

// Create shapes via API
actors.forEach(actor => lucidchart.createShape(actor));
useCases.forEach(uc => lucidchart.createUseCase(uc));

// Create relationships
lucidchart.createRelationship("UC-00", "UC-00a", "include");
lucidchart.createRelationship("UC-01a", "UC-01", "extend");
// ... more relationships
```

## ========================================
## TROUBLESHOOTING
## ========================================

### Issue: CSV Import Not Working
**Solution:**
- Ensure CSV has proper headers
- Check for special characters in data
- Use UTF-8 encoding
- Remove any extra line breaks

### Issue: Colors Not Applying
**Solution:**
- Use hex color format (#RRGGBB)
- Apply colors manually after import
- Use Lucidchart's color picker to match

### Issue: Relationships Not Connecting
**Solution:**
- Ensure IDs match exactly between CSVs
- Import shapes before relationships
- Use manual connection if auto-connect fails

### Issue: Layout Looks Messy
**Solution:**
- Use Lucidchart's auto-layout: Arrange > Auto Layout
- Manually adjust positions using grid snap
- Group related shapes into containers

## ========================================
## STATISTICS
## ========================================

Total Elements:
- Actors: 4
- Main Use Cases: 9 (UC-00 to UC-08)
- Sub Use Cases: 21 (9 include + 12 extend)
- Total Use Cases: 30
- Actor Associations: 23
- Include Relationships: 9
- Extend Relationships: 12
- Total Relationships: 44

Total Shapes: 34 (4 actors + 30 use cases)
Total Connections: 44
Grand Total Elements: 78

## ========================================
## NOTES
## ========================================

Add these notes manually in Lucidchart after import:

**Note 1 (near UC-00):**
"Authentication - All users MUST login before accessing system.
<<include>> relationships show mandatory dependencies that cannot be skipped."

**Note 2 (near UC-04):**
"Sequential Approval:
1. Pembina Hima (Level 1)
2. Kaprodi (Level 2)
3. Wadek III (Level 3)

<<extend>> shows 3 possible decisions:
- Setujui (Approve)
- Minta Revisi (Request Revision)
- Tolak (Reject)"

**Note 3 (near UC-02):**
"Kelola Kegiatan applies to 4 stages:
- Usulan
- Proposal
- Pendanaan
- Laporan

<<include>> Validasi Data for all stages.
<<extend>> Detail Kegiatan if user wants to see details."

**Note 4 (near UC-06):**
"UC-06 is READ-ONLY for all actors.
Data is filtered by role:
- Hima: Own activities only
- Pembina/Kaprodi: Activities in their Prodi
- Wadek III: All activities + Export capability

No UML relationship to UC-02 (Kelola) or UC-04 (Approval).
Edit/Approve buttons are navigation links, not use case relationships."

**Note 5 (near UC-07):**
"UC-07 merged UC-07 (Master Data) + UC-08 (User Management).
All administration functions by Wadek III only.

UC-07d (Kelola Pengguna) includes:
- CRUD user accounts
- Reset password (manual action, not separate UC)"

**Note 6 (bottom summary):**
"SIPEKMA - Complete Use Case Diagram (FINAL)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total: 9 Main Use Cases + 21 Sub Use Cases = 30 Use Cases
Actors: 4 Primary Users
Coverage: 100% System Requirements (17/17)

Include = Mandatory dependency (cannot be skipped)
Extend = Optional/conditional (may or may not occur)

Version: Final (2026-05-06)
Changes from previous:
- Merged UC-07 (Master Data) + UC-08 (Pengguna)
- Removed Reset Password as separate UC
- Total UC reduced from 32 to 30"

---

**File**: CSV format data for Lucidchart import (FINAL)  
**Created**: 2026-05-06  
**Version**: Final (no Reset Password UC)  
**Format**: Multi-section CSV with import instructions  
**Purpose**: Data-driven diagram generation
