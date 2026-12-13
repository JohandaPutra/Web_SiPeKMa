# Use Case Diagram - SIPEKMA (Lucidchart AI Generation)

**FINAL VERSION - For Lucidchart AI Assistant**

---

## 🤖 METHOD A: AI PROMPT (Copy-Paste for Instant Generation)

Copy prompt di bawah dan paste ke **Lucidchart AI Assistant**:

---

### **PROMPT START** ⬇️

```
Create a comprehensive UML Use Case Diagram for SIPEKMA (Student Activity Management System) with the following specifications:

ACTORS (4):
1. Hima (Himpunan Mahasiswa) - Student Organization - Blue color (#E1F5FF)
2. Pembina Hima - Approver Level 1 - Green color (#E8F5E9)
3. Kaprodi - Approver Level 2 - Orange color (#FFF3E0)
4. Wadek III - Approver Level 3 & Administrator - Pink color (#FFCDD2)

MAIN USE CASES (9):
Place actors on the LEFT side. Use cases in the CENTER and RIGHT.

UC-00: Login (Authentication & Session package, Light Blue #E3F2FD)
- Include: UC-00a: Autentikasi Data, UC-00b: Verifikasi Role
- Accessed by: All actors

UC-01: Dashboard (Main Features package, Light Orange #FFF3E0)
- Extend: UC-01a: Notifikasi Kegiatan, UC-01b: Alert Deadline
- Accessed by: All actors

UC-02: Kelola Kegiatan (4 Tahap) (Main Features package, Orange #FFE0B2)
- Include: UC-02a: Validasi Data
- Extend: UC-02b: Detail Kegiatan
- Accessed by: Hima only

UC-03: Submit Kegiatan (Main Features package, Light Blue #B3E5FC)
- Include: UC-03a: Validasi Kelengkapan, UC-03b: Update Status
- Accessed by: Hima only

UC-04: Proses Approval (Approval Workflow package, Light Green #C8E6C9)
- Include: UC-04a: Cek Approver Role
- Extend: UC-04b: Setujui, UC-04c: Minta Revisi, UC-04d: Tolak
- Accessed by: Pembina Hima, Kaprodi, Wadek III

UC-05: Upload Dokumen (Document Management package, Light Purple #E1BEE7)
- Include: UC-05a: Validasi File
- Accessed by: Hima only

UC-06: Riwayat Kegiatan (Reporting & History package, Light Cyan #B2DFDB)
- Include: UC-06a: Filter Data
- Extend: UC-06b: Detail Kegiatan, UC-06c: Export Data (Wadek Only)
- Accessed by: All actors

UC-07: Manajemen Master Data & Pengguna (Administration package, Light Yellow #FFF9C4)
- Extend: UC-07a: Kelola Program Studi, UC-07b: Kelola Jenis Kegiatan, UC-07c: Kelola Jenis Pendanaan, UC-07d: Kelola Pengguna
- Accessed by: Wadek III only

UC-08: Logout (Authentication & Session package, Light Red #FFEBEE)
- Include: UC-08a: End Session
- Accessed by: All actors

RELATIONSHIPS:
- Use solid lines for actor associations
- Use dashed lines with <<include>> stereotype for mandatory dependencies
- Use dashed lines with <<extend>> stereotype for optional features
- Color sub use cases: Green (#C8E6C9) for include, Pink (#FFCDD2) for extend

LAYOUT GUIDANCE:
- Actors on the left (vertical alignment)
- Main use cases in the center
- Sub use cases (include/extend) on the right of their parent
- Group by packages with colored backgrounds
- Use UML oval shapes for all use cases
- Use stick figures for actors

STATISTICS TO DISPLAY:
Total: 9 Main UC + 21 Sub UC = 30 Use Cases
Actors: 4 | Include: 9 | Extend: 12 | Associations: 23

Please create a clean, well-organized UML Use Case Diagram with proper spacing and alignment.
```

### **PROMPT END** ⬆️

---

## 📝 METHOD B: MANUAL CREATION GUIDE (Step-by-Step)

### **Step 1: Create New Lucidchart Document**
1. Login to https://lucid.app
2. Click "Create New" → "Blank Document"
3. Select "UML" template category
4. Canvas size: A3 Landscape (recommended)

### **Step 2: Add Actors (4 Stick Figures)**

Position actors vertically on the LEFT side:

1. **Hima** (Y: 150px)
   - Shape: UML Actor (stick figure)
   - Label: "Hima\n(Himpunan Mahasiswa)"
   - Fill Color: #E1F5FF (Light Blue)
   - Border: #01579B

2. **Pembina Hima** (Y: 350px)
   - Shape: UML Actor
   - Label: "Pembina Hima\n(Approver L1)"
   - Fill Color: #E8F5E9 (Light Green)
   - Border: #2E7D32

3. **Kaprodi** (Y: 550px)
   - Shape: UML Actor
   - Label: "Kaprodi\n(Approver L2)"
   - Fill Color: #FFF3E0 (Light Orange)
   - Border: #E65100

4. **Wadek III** (Y: 750px)
   - Shape: UML Actor
   - Label: "Wadek III\n(Approver L3 & Admin)"
   - Fill Color: #FFCDD2 (Light Pink)
   - Border: #C62828

### **Step 3: Add Main Use Cases (9 Ovals)**

Position use cases in CENTER area:

| UC | Label | Position (X,Y) | Color | Package |
|----|-------|----------------|-------|---------|
| UC-00 | Login | (400, 100) | #E3F2FD | Auth |
| UC-01 | Dashboard | (400, 250) | #FFF3E0 | Main |
| UC-02 | Kelola Kegiatan (4 Tahap) | (400, 380) | #FFE0B2 | Main |
| UC-03 | Submit Kegiatan | (400, 510) | #B3E5FC | Main |
| UC-04 | Proses Approval | (700, 350) | #C8E6C9 | Approval |
| UC-05 | Upload Dokumen | (400, 640) | #E1BEE7 | Document |
| UC-06 | Riwayat Kegiatan | (700, 550) | #B2DFDB | Reporting |
| UC-07 | Manajemen Master Data & Pengguna | (700, 150) | #FFF9C4 | Admin |
| UC-08 | Logout | (400, 850) | #FFEBEE | Auth |

**Style for Main UC:**
- Shape: UML Use Case (oval)
- Font: Arial, 11pt, Bold
- Border: 2px solid
- Text alignment: Center

### **Step 4: Add Sub Use Cases (21 Small Ovals)**

**Include Sub UC (9) - Green color #C8E6C9:**

| ID | Label | Parent | Position (X,Y) |
|----|-------|--------|----------------|
| UC-00a | Autentikasi Data | UC-00 | (600, 80) |
| UC-00b | Verifikasi Role | UC-00 | (600, 120) |
| UC-02a | Validasi Data | UC-02 | (600, 360) |
| UC-03a | Validasi Kelengkapan | UC-03 | (600, 490) |
| UC-03b | Update Status | UC-03 | (600, 530) |
| UC-04a | Cek Approver Role | UC-04 | (900, 310) |
| UC-05a | Validasi File | UC-05 | (600, 640) |
| UC-06a | Filter Data | UC-06 | (900, 530) |
| UC-08a | End Session | UC-08 | (600, 850) |

**Extend Sub UC (12) - Pink color #FFCDD2:**

| ID | Label | Parent | Position (X,Y) |
|----|-------|--------|----------------|
| UC-01a | Notifikasi Kegiatan | UC-01 | (600, 230) |
| UC-01b | Alert Deadline | UC-01 | (600, 270) |
| UC-02b | Detail Kegiatan | UC-02 | (600, 400) |
| UC-04b | Setujui | UC-04 | (900, 350) |
| UC-04c | Minta Revisi | UC-04 | (900, 390) |
| UC-04d | Tolak | UC-04 | (900, 430) |
| UC-06b | Detail Kegiatan | UC-06 | (900, 570) |
| UC-06c | Export Data (Wadek Only) | UC-06 | (900, 610) |
| UC-07a | Kelola Program Studi | UC-07 | (900, 130) |
| UC-07b | Kelola Jenis Kegiatan | UC-07 | (900, 170) |
| UC-07c | Kelola Jenis Pendanaan | UC-07 | (900, 210) |
| UC-07d | Kelola Pengguna | UC-07 | (900, 250) |

**Style for Sub UC:**
- Shape: UML Use Case (smaller oval)
- Font: Arial, 9pt, Regular
- Border: 1px solid
- Size: 80% of main UC

### **Step 5: Connect Actors to Use Cases (23 Associations)**

Use **solid lines** (actor associations):

**Hima (7 connections):**
- Hima → UC-00, UC-01, UC-02, UC-03, UC-05, UC-06, UC-08

**Pembina Hima (5 connections):**
- Pembina → UC-00, UC-01, UC-04, UC-06, UC-08

**Kaprodi (5 connections):**
- Kaprodi → UC-00, UC-01, UC-04, UC-06, UC-08

**Wadek III (6 connections):**
- Wadek → UC-00, UC-01, UC-04, UC-06, UC-07, UC-08

**Line Style:**
- Type: Solid line
- Arrow: None (simple line)
- Color: #666666 (Dark Gray)
- Width: 1px

### **Step 6: Connect Include Relationships (9 Dependencies)**

Use **dashed lines with <<include>> stereotype**:

| From | To | Label |
|------|-----|-------|
| UC-00 | UC-00a | <<include>> |
| UC-00 | UC-00b | <<include>> |
| UC-02 | UC-02a | <<include>> |
| UC-03 | UC-03a | <<include>> |
| UC-03 | UC-03b | <<include>> |
| UC-04 | UC-04a | <<include>> |
| UC-05 | UC-05a | <<include>> |
| UC-06 | UC-06a | <<include>> |
| UC-08 | UC-08a | <<include>> |

**Line Style:**
- Type: Dashed line
- Arrow: Open arrow from main UC to sub UC
- Color: #2E7D32 (Dark Green)
- Width: 1px
- Label: <<include>> (centered on line)

### **Step 7: Connect Extend Relationships (12 Dependencies)**

Use **dashed lines with <<extend>> stereotype**:

| From (Sub) | To (Main) | Label |
|------------|-----------|-------|
| UC-01a | UC-01 | <<extend>> |
| UC-01b | UC-01 | <<extend>> |
| UC-02b | UC-02 | <<extend>> |
| UC-04b | UC-04 | <<extend>> |
| UC-04c | UC-04 | <<extend>> |
| UC-04d | UC-04 | <<extend>> |
| UC-06b | UC-06 | <<extend>> |
| UC-06c | UC-06 | <<extend>> |
| UC-07a | UC-07 | <<extend>> |
| UC-07b | UC-07 | <<extend>> |
| UC-07c | UC-07 | <<extend>> |
| UC-07d | UC-07 | <<extend>> |

**Line Style:**
- Type: Dashed line
- Arrow: Open arrow from sub UC to main UC (REVERSE direction)
- Color: #C62828 (Dark Red)
- Width: 1px
- Label: <<extend>> (centered on line)

### **Step 8: Add Package Containers (6 Boxes)**

Group related use cases with containers:

1. **Authentication & Session** (#EFEFEF)
   - Contains: UC-00, UC-08

2. **Main Features** (#F5F5F5)
   - Contains: UC-01, UC-02, UC-03

3. **Approval Workflow** (#E8F5E9)
   - Contains: UC-04

4. **Document Management** (#F3E5F5)
   - Contains: UC-05

5. **Reporting & History** (#E0F2F1)
   - Contains: UC-06

6. **Administration** (#FFF9C4)
   - Contains: UC-07

**Container Style:**
- Shape: Rectangle with rounded corners
- Border: Dashed line, 1px
- Fill: Transparent or very light color
- Label: Top-left corner, Bold, 12pt

### **Step 9: Add Notes/Annotations**

Add text boxes for important notes:

**Note 1 (near UC-00):**
```
Authentication - All users MUST login
<<include>> = Mandatory dependencies
```

**Note 2 (near UC-04):**
```
Sequential Approval:
1. Pembina Hima (Level 1)
2. Kaprodi (Level 2)
3. Wadek III (Level 3)

<<extend>> = 3 possible decisions
```

**Note 3 (near UC-02):**
```
Kelola Kegiatan applies to 4 stages:
• Usulan
• Proposal
• Pendanaan
• Laporan
```

**Note 4 (bottom summary):**
```
SIPEKMA - Use Case Diagram
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total: 9 Main UC + 21 Sub UC = 30 Use Cases
Actors: 4 | Include: 9 | Extend: 12
Coverage: 100% System Requirements

Include = Mandatory (cannot skip)
Extend = Optional (may or may not occur)
```

### **Step 10: Add Legend**

Create a legend box (bottom-right corner):

```
┌─────────────────────────────┐
│ LEGEND                      │
├─────────────────────────────┤
│ 🟦 Main Use Case            │
│ 🟩 <<include>> - Mandatory  │
│ 🟥 <<extend>> - Optional    │
│                             │
│ ──── Actor Association      │
│ ---- <<include>>            │
│ ---- <<extend>>             │
└─────────────────────────────┘
```

### **Step 11: Final Adjustments**

1. **Align shapes**: Use Lucidchart's alignment tools (Arrange > Align)
2. **Distribute evenly**: Arrange > Distribute Vertically/Horizontally
3. **Adjust spacing**: Maintain consistent gaps (50px recommended)
4. **Check overlaps**: Ensure no lines overlap actors or use cases
5. **Add title**: "SIPEKMA - Use Case Diagram" at top (24pt, Bold)

### **Step 12: Export & Save**

1. **Save as Lucidchart file**: File > Save (for future edits)
2. **Export as PNG**: File > Export > PNG (300 DPI for thesis)
3. **Export as PDF**: File > Export > PDF (vector format)
4. **Export as SVG**: File > Export > SVG (web usage)

---

## 🎨 COLOR REFERENCE GUIDE

Copy these hex codes for consistent coloring:

### **Actor Colors:**
```
Hima:           #E1F5FF (Light Blue)
Pembina Hima:   #E8F5E9 (Light Green)
Kaprodi:        #FFF3E0 (Light Orange)
Wadek III:      #FFCDD2 (Light Pink)
```

### **Use Case Colors:**
```
Authentication: #E3F2FD (Light Blue)
Main Features:  #FFF3E0 (Light Orange)
Kelola:         #FFE0B2 (Orange)
Submit:         #B3E5FC (Light Blue)
Approval:       #C8E6C9 (Light Green)
Document:       #E1BEE7 (Light Purple)
Reporting:      #B2DFDB (Light Cyan)
Administration: #FFF9C4 (Light Yellow)
Logout:         #FFEBEE (Light Red)
```

### **Sub Use Case Colors:**
```
Include:        #C8E6C9 (Green)
Extend:         #FFCDD2 (Pink)
```

---

## 📊 METHOD C: STRUCTURED DATA (for AI training)

If using custom AI or data-driven tools, use this structured format:

```json
{
  "diagram_type": "UML Use Case",
  "project": "SIPEKMA",
  "version": "Final (2026-05-06)",
  "actors": [
    {"id": "A1", "name": "Hima", "description": "Himpunan Mahasiswa", "color": "#E1F5FF"},
    {"id": "A2", "name": "Pembina Hima", "description": "Approver Level 1", "color": "#E8F5E9"},
    {"id": "A3", "name": "Kaprodi", "description": "Approver Level 2", "color": "#FFF3E0"},
    {"id": "A4", "name": "Wadek III", "description": "Approver Level 3 & Admin", "color": "#FFCDD2"}
  ],
  "use_cases": [
    {
      "id": "UC-00",
      "name": "Login",
      "type": "main",
      "package": "Authentication & Session",
      "color": "#E3F2FD",
      "actors": ["A1", "A2", "A3", "A4"],
      "includes": ["UC-00a", "UC-00b"],
      "extends": []
    },
    {
      "id": "UC-01",
      "name": "Dashboard",
      "type": "main",
      "package": "Main Features",
      "color": "#FFF3E0",
      "actors": ["A1", "A2", "A3", "A4"],
      "includes": [],
      "extends": ["UC-01a", "UC-01b"]
    },
    {
      "id": "UC-02",
      "name": "Kelola Kegiatan (4 Tahap)",
      "type": "main",
      "package": "Main Features",
      "color": "#FFE0B2",
      "actors": ["A1"],
      "includes": ["UC-02a"],
      "extends": ["UC-02b"]
    },
    {
      "id": "UC-03",
      "name": "Submit Kegiatan",
      "type": "main",
      "package": "Main Features",
      "color": "#B3E5FC",
      "actors": ["A1"],
      "includes": ["UC-03a", "UC-03b"],
      "extends": []
    },
    {
      "id": "UC-04",
      "name": "Proses Approval",
      "type": "main",
      "package": "Approval Workflow",
      "color": "#C8E6C9",
      "actors": ["A2", "A3", "A4"],
      "includes": ["UC-04a"],
      "extends": ["UC-04b", "UC-04c", "UC-04d"]
    },
    {
      "id": "UC-05",
      "name": "Upload Dokumen",
      "type": "main",
      "package": "Document Management",
      "color": "#E1BEE7",
      "actors": ["A1"],
      "includes": ["UC-05a"],
      "extends": []
    },
    {
      "id": "UC-06",
      "name": "Riwayat Kegiatan",
      "type": "main",
      "package": "Reporting & History",
      "color": "#B2DFDB",
      "actors": ["A1", "A2", "A3", "A4"],
      "includes": ["UC-06a"],
      "extends": ["UC-06b", "UC-06c"]
    },
    {
      "id": "UC-07",
      "name": "Manajemen Master Data & Pengguna",
      "type": "main",
      "package": "Administration",
      "color": "#FFF9C4",
      "actors": ["A4"],
      "includes": [],
      "extends": ["UC-07a", "UC-07b", "UC-07c", "UC-07d"]
    },
    {
      "id": "UC-08",
      "name": "Logout",
      "type": "main",
      "package": "Authentication & Session",
      "color": "#FFEBEE",
      "actors": ["A1", "A2", "A3", "A4"],
      "includes": ["UC-08a"],
      "extends": []
    }
  ],
  "sub_use_cases": {
    "include": [
      {"id": "UC-00a", "name": "Autentikasi Data", "parent": "UC-00"},
      {"id": "UC-00b", "name": "Verifikasi Role", "parent": "UC-00"},
      {"id": "UC-02a", "name": "Validasi Data", "parent": "UC-02"},
      {"id": "UC-03a", "name": "Validasi Kelengkapan", "parent": "UC-03"},
      {"id": "UC-03b", "name": "Update Status", "parent": "UC-03"},
      {"id": "UC-04a", "name": "Cek Approver Role", "parent": "UC-04"},
      {"id": "UC-05a", "name": "Validasi File", "parent": "UC-05"},
      {"id": "UC-06a", "name": "Filter Data", "parent": "UC-06"},
      {"id": "UC-08a", "name": "End Session", "parent": "UC-08"}
    ],
    "extend": [
      {"id": "UC-01a", "name": "Notifikasi Kegiatan", "parent": "UC-01"},
      {"id": "UC-01b", "name": "Alert Deadline", "parent": "UC-01"},
      {"id": "UC-02b", "name": "Detail Kegiatan", "parent": "UC-02"},
      {"id": "UC-04b", "name": "Setujui", "parent": "UC-04"},
      {"id": "UC-04c", "name": "Minta Revisi", "parent": "UC-04"},
      {"id": "UC-04d", "name": "Tolak", "parent": "UC-04"},
      {"id": "UC-06b", "name": "Detail Kegiatan", "parent": "UC-06"},
      {"id": "UC-06c", "name": "Export Data (Wadek Only)", "parent": "UC-06"},
      {"id": "UC-07a", "name": "Kelola Program Studi", "parent": "UC-07"},
      {"id": "UC-07b", "name": "Kelola Jenis Kegiatan", "parent": "UC-07"},
      {"id": "UC-07c", "name": "Kelola Jenis Pendanaan", "parent": "UC-07"},
      {"id": "UC-07d", "name": "Kelola Pengguna", "parent": "UC-07"}
    ]
  },
  "statistics": {
    "actors": 4,
    "main_use_cases": 9,
    "sub_use_cases": 21,
    "total_use_cases": 30,
    "include_relationships": 9,
    "extend_relationships": 12,
    "actor_associations": 23,
    "total_relationships": 44
  }
}
```

---

## ✅ QUALITY CHECKLIST

Before finalizing your Lucidchart diagram, verify:

### **Structure:**
- [ ] 4 actors positioned on the left
- [ ] 9 main use cases in center/right area
- [ ] 21 sub use cases positioned near parents
- [ ] 6 package containers group related UCs

### **Relationships:**
- [ ] 23 solid lines (actor associations)
- [ ] 9 dashed lines with <<include>> (green)
- [ ] 12 dashed lines with <<extend>> (pink)
- [ ] All arrows point in correct direction

### **Styling:**
- [ ] Colors match specification (actors & UCs)
- [ ] Include sub UCs are green (#C8E6C9)
- [ ] Extend sub UCs are pink (#FFCDD2)
- [ ] Text is readable (minimum 9pt font)
- [ ] No overlapping shapes or lines

### **Content:**
- [ ] All UC IDs correct (UC-00 to UC-08)
- [ ] All actor names spelled correctly
- [ ] Legend included
- [ ] Notes/annotations added
- [ ] Title displayed at top

### **Export:**
- [ ] Saved as .lucidchart file
- [ ] Exported as PNG (300 DPI)
- [ ] Exported as PDF (vector)
- [ ] File size reasonable (<5MB)

---

## 📚 RESOURCES

**Official Lucidchart Tutorials:**
- UML Use Case Diagrams: https://lucid.co/resources/tutorials/uml-use-case-diagram
- AI Assistant Guide: https://lucid.co/ai
- Import Data: https://lucid.co/resources/tutorials/import-data

**UML Standards:**
- OMG UML Specification: https://www.omg.org/spec/UML
- Include vs Extend: https://www.visual-paradigm.com/guide/uml-unified-modeling-language/use-case-include-vs-extend/

---

**File**: Lucidchart AI prompt and manual guide  
**Version**: Final (2026-05-06)  
**Format**: Natural language AI prompt + step-by-step manual  
**Purpose**: Generate use case diagram via AI or manual creation
