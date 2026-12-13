# Use Case Diagram - SIPEKMA (Lucidchart Guide - SUPER SIMPLE)

**Version**: Final Super Simple (9 Use Cases Only)  
**Last Updated**: 2026-05-06

---

## Method 1: AI Generation (Recommended)

### Step 1: Open Lucidchart AI
1. Login to [Lucidchart](https://lucid.app)
2. Create new document → Select "Blank"
3. Click "AI" button in toolbar
4. Select "Generate Diagram"

### Step 2: Copy & Paste This Prompt

```
=== PROMPT START ===

Create a use case diagram for SIPEKMA (Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa).

ACTORS (4):
1. Hima (Himpunan Mahasiswa) - Student Organization
2. Pembina Hima - Student Advisor & Level 1 Approver
3. Kaprodi - Head of Study Program & Level 2 Approver
4. Wadek III - Vice Dean III & Level 3 Approver & Administrator

MAIN USE CASES (9):
Authentication & Session:
- UC-00: Login (All actors)
- UC-08: Logout (All actors)

Main Features:
- UC-01: Dashboard (All actors)
- UC-02: Kelola Kegiatan (4 Tahap) (Hima only)
- UC-03: Submit Kegiatan (Hima only)

Approval Workflow:
- UC-04: Proses Approval (Pembina, Kaprodi, Wadek only)

Document Management:
- UC-05: Upload Dokumen (Hima only)

Reporting & History:
- UC-06: Riwayat Kegiatan (All actors - filtered by role)

Administration:
- UC-07: Manajemen Master Data & Pengguna (Wadek only)

ACTOR ASSOCIATIONS:
- Hima connects to: UC-00, UC-01, UC-02, UC-03, UC-05, UC-06, UC-08 (7 UC)
- Pembina connects to: UC-00, UC-01, UC-04, UC-06, UC-08 (5 UC)
- Kaprodi connects to: UC-00, UC-01, UC-04, UC-06, UC-08 (5 UC)
- Wadek connects to: UC-00, UC-01, UC-04, UC-06, UC-07, UC-08 (6 UC)

IMPORTANT:
- NO sub use cases
- NO include/extend relationships
- Keep it super simple
- Group use cases by packages (Authentication, Main Features, Approval, Document, Reporting, Administration)

COLOR SCHEME:
- Actors: Light Blue
- Main Use Cases: Light Orange

=== PROMPT END ===
```

### Step 3: Generate & Review
1. Click "Generate"
2. Review AI-generated diagram
3. Adjust layout if needed
4. Export as PNG (300 DPI for thesis)

---

## Method 2: CSV Import

### Step 1: Prepare CSV Files

**Save each CSV block below as separate files:**

#### actors.csv
```csv
Name,Type,Description
Hima,Actor,Himpunan Mahasiswa - Student Organization
Pembina Hima,Actor,Student Advisor & Level 1 Approver
Kaprodi,Actor,Head of Study Program & Level 2 Approver
Wadek III,Actor,Vice Dean III & Level 3 Approver & Administrator
```

#### use_cases.csv
```csv
ID,Name,Package,Description
UC-00,Login,Authentication & Session,User authentication
UC-01,Dashboard,Main Features,Main dashboard with summary
UC-02,Kelola Kegiatan (4 Tahap),Main Features,Manage activities across 4 stages
UC-03,Submit Kegiatan,Main Features,Submit for approval workflow
UC-04,Proses Approval,Approval Workflow,Process approval decision (Setujui/Revisi/Tolak)
UC-05,Upload Dokumen,Document Management,Upload supporting documents
UC-06,Riwayat Kegiatan,Reporting & History,View activity history (read-only)
UC-07,Manajemen Master Data & Pengguna,Administration,Manage master data & users
UC-08,Logout,Authentication & Session,End session
```

#### associations.csv
```csv
Actor,UseCase
Hima,UC-00
Hima,UC-01
Hima,UC-02
Hima,UC-03
Hima,UC-05
Hima,UC-06
Hima,UC-08
Pembina Hima,UC-00
Pembina Hima,UC-01
Pembina Hima,UC-04
Pembina Hima,UC-06
Pembina Hima,UC-08
Kaprodi,UC-00
Kaprodi,UC-01
Kaprodi,UC-04
Kaprodi,UC-06
Kaprodi,UC-08
Wadek III,UC-00
Wadek III,UC-01
Wadek III,UC-04
Wadek III,UC-06
Wadek III,UC-07
Wadek III,UC-08
```

### Step 2: Import to Lucidchart
1. Open Lucidchart
2. File → Import Data
3. Select "CSV files"
4. Upload actors.csv (create actors)
5. Upload use_cases.csv (create use cases)
6. Upload associations.csv (create connections)
7. Arrange layout
8. Apply colors & styles

---

## Method 3: Manual Drawing

### Step 1: Create Actors (4)
1. Drag "Actor" shape from left panel
2. Create 4 actors:
   - Hima (Himpunan Mahasiswa)
   - Pembina Hima (Approver L1)
   - Kaprodi (Approver L2)
   - Wadek III (Approver L3 & Admin)
3. Place on LEFT side

### Step 2: Create Use Cases (9)
1. Drag "Use Case" oval shape
2. Create 9 main use cases:
   - **Authentication**: UC-00 Login, UC-08 Logout
   - **Main Features**: UC-01 Dashboard, UC-02 Kelola Kegiatan, UC-03 Submit
   - **Approval**: UC-04 Proses Approval
   - **Document**: UC-05 Upload Dokumen
   - **Reporting**: UC-06 Riwayat Kegiatan
   - **Admin**: UC-07 Manajemen Master Data & Pengguna
3. Place on RIGHT side

### Step 3: Create Associations (23)
Connect actors to use cases:

**Hima (7 connections):**
- UC-00, UC-01, UC-02, UC-03, UC-05, UC-06, UC-08

**Pembina Hima (5 connections):**
- UC-00, UC-01, UC-04, UC-06, UC-08

**Kaprodi (5 connections):**
- UC-00, UC-01, UC-04, UC-06, UC-08

**Wadek III (6 connections):**
- UC-00, UC-01, UC-04, UC-06, UC-07, UC-08

### Step 4: Group by Packages (Optional)
Create 6 packages using rectangles:
1. Authentication & Session (UC-00, UC-08)
2. Main Features (UC-01, UC-02, UC-03)
3. Approval Workflow (UC-04)
4. Document Management (UC-05)
5. Reporting & History (UC-06)
6. Administration (UC-07)

### Step 5: Apply Styling
- **Actors**: Fill = Light Blue (#E1F5FF)
- **Use Cases**: Fill = Light Orange (#FFF3E0)
- **Associations**: Line = Dashed
- **Font**: Arial, size 11pt

### Step 6: Add Legend
Add text box with statistics:
```
Statistics:
• Actors: 4
• Use Cases: 9
• Associations: 23
• Coverage: 100% (17/17 requirements)
```

---

## Export Settings for Thesis

**For best quality in thesis document:**

1. **File Format**: PNG
2. **Resolution**: 300 DPI
3. **Size**: A4 Landscape (297mm x 210mm)
4. **Background**: White
5. **Compression**: None (maximum quality)

**Export Steps:**
1. File → Download
2. Select "PNG Image"
3. Choose "Custom DPI" → Enter 300
4. Click "Download"

---

## Verification Checklist

Before finalizing, verify:

- [ ] 4 actors present (Hima, Pembina, Kaprodi, Wadek)
- [ ] 9 main use cases present (UC-00 to UC-08, no UC-09)
- [ ] 0 sub use cases (super simple!)
- [ ] 23 actor associations total
- [ ] Hima has 7 connections
- [ ] Pembina has 5 connections
- [ ] Kaprodi has 5 connections
- [ ] Wadek has 6 connections
- [ ] All use cases grouped by packages (optional)
- [ ] Color scheme applied consistently
- [ ] Legend/statistics added
- [ ] Exported at 300 DPI for thesis

---

## Troubleshooting

**Q: AI generates sub use cases?**  
A: Edit prompt to emphasize "NO sub use cases, NO include/extend, super simple"

**Q: CSV import not working?**  
A: Check CSV format (no extra spaces, correct encoding UTF-8)

**Q: Diagram too cluttered?**  
A: Use packages to group related use cases, increase canvas size

**Q: Export quality low?**  
A: Ensure 300 DPI setting, use PNG format, disable compression

---

## Statistics

| Metric | Value |
|--------|-------|
| Actors | 4 |
| Main Use Cases | 9 |
| Sub Use Cases | 0 |
| **Total Use Cases** | **9** |
| Actor Associations | 23 |
| Total Elements | 32 |
| Packages | 6 (optional) |

---

**Document Version**: Super Simple (2026-05-06)  
**Status**: ✅ Ready for Lucidchart  
**Complexity**: Minimal (no sub UCs)
