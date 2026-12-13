# Activity Diagram - Submit Proposal (Lucidchart Format)

## 📋 Overview

Activity Diagram untuk **Submit Proposal dengan Inline Upload** dalam format Lucidchart AI.

**Cara Import ke Lucidchart**:
1. Buka Lucidchart → New Document → Blank Document
2. Klik "Import Data" → "Lucidchart AI"
3. Copy-paste text prompt di bawah (⚡ **Simplified Prompt recommended**)
4. Klik "Generate Diagram"

**Which Prompt to Use?**

| Prompt Type | Best For | Pros | Cons |
|-------------|----------|------|------|
| **⚡ Simplified** | Quick generation | Fast, less errors, easier to generate | Less detail, need manual refinement |
| **🤖 Detailed** | Comprehensive docs | Complete specification, all nodes listed | May be too complex for AI, longer prompt |
| **📝 Manual Guide** | Full control | Perfect result, custom styling | Time-consuming, manual work |
| **📊 CSV Import** | Precise structure | Exact node placement, reliable | Need manual color application |

---

## 💡 Quick Tips for Best Results

### If Lucidchart AI Generates Horizontal Layout:
1. **Try Simplified Prompt first** - lebih mudah diproses
2. Explicitly state: "2 vertical columns side-by-side"
3. Add: "NOT horizontal rows"
4. Regenerate 2-3 kali jika perlu

### If Shapes Are Wrong:
1. Check Shape Library is set to "UML"
2. Specify: "[Terminator]", "[Process]", "[Decision]" in prompt
3. Use Manual Guide to correct specific shapes

### For Clean Layout:
1. Start with Simplified Prompt
2. Generate diagram
3. Manually adjust:
   - Align nodes vertically
   - Set spacing to 60-80px
   - Apply colors from color scheme table
   - Route arrows to avoid overlaps

### Time Estimate:
- **Simplified Prompt + Manual Adjust**: 15-20 minutes
- **Detailed Prompt (if works)**: 10 minutes + minor tweaks
- **Full Manual Creation**: 30-45 minutes
- **CSV Import + Styling**: 25-30 minutes

---

## ⚡ Simplified Prompt (Recommended - Easier to Generate)

```
    Create a vertical swimlane activity diagram with 2 lanes:

    LAYOUT:
    - 2 vertical columns side-by-side (NOT horizontal)
    - Left: "HIMA" | Right: "SISTEM"
    - Flow: top to bottom

    HIMA LANE:
    1. Start (oval, green)
    2. Wait for form (rectangle)
    3. Upload proposal PDF (rectangle)
    4. Upload RAB file (rectangle)
    5. Click button? (diamond: Simpan/Submit)
    6. View notification (rectangle)
    7. End (oval, red)

    SISTEM LANE:
    1. Check status: draft/revisi? (diamond)
    2. Check owner? (diamond)
    3. Show form or read-only (rectangles)
    4. Validate proposal file (diamond: Valid/Invalid)
    5. Save proposal (rectangle, green)
    6. Validate RAB file (diamond)
    7. Save RAB (rectangle, green)
    8. Check files complete? (diamond)
    9. Show button (rectangle)
    10. Process action? (diamond: Save/Submit)
    11. Update status to 'dikirim' (rectangle, green)
    12. Send response (rectangle)

    CONNECTIONS:
    - Horizontal arrows between lanes
    - Vertical arrows within each lane
    - Error paths return to retry points

    COLORS:
    - HIMA background: light blue (#E3F2FD)
    - SISTEM background: light orange (#FFF3E0)
    - Start: green, End: red
    - Decisions: yellow
    - Errors: red
    - Success: green
```

---

## 🤖 Lucidchart AI Prompt (VERTICAL Layout - Detailed)

```
Create a UML Activity Diagram with VERTICAL SWIMLANES (columns side-by-side, NOT horizontal rows) for a proposal submission workflow.

IMPORTANT LAYOUT REQUIREMENTS:
- Orientation: VERTICAL swimlanes (2 columns positioned LEFT and RIGHT, NOT top and bottom)
- Swimlane 1 (LEFT column): "HIMA (Mahasiswa)"
- Swimlane 2 (RIGHT column): "SISTEM (Laravel)"
- Flow direction: TOP to BOTTOM within each swimlane
- Connections: Horizontal arrows between the two vertical columns

SHAPE REQUIREMENTS (Use standard UML shapes):
- Start/End: Oval/Terminator shape (rounded pill)
- Activities/Process: Rectangle with rounded corners
- Decisions: Diamond shape
- Arrows: Directed arrows with labels

SWIMLANE 1 (LEFT) - HIMA (Mahasiswa):
1. [Terminator] Start: "Buka Halaman Proposal Detail"
2. [Process] "Tunggu Form Ditampilkan"
3. [Process] "Upload File Proposal PDF"
4. [Process] "Tunggu Validasi Proposal"
5. [Process] "Upload File RAB Excel/PDF"
6. [Process] "Tunggu Validasi RAB"
7. [Decision] "Click Button?" → branches to "Simpan" and "Submit"
8. [Process] "Tunggu Save Response" (from Simpan branch)
9. [Process] "Tunggu Submit Response" (from Submit branch)
10. [Process] "Lihat Toast Notification" (merge point)
11. [Terminator] End

SWIMLANE 2 (RIGHT) - SISTEM (Laravel):
1. [Decision] "Cek Status: draft/revisi?" → branches "Yes" and "No"
2. [Decision] "Cek Owner: User = Pemilik?" (from Yes)
3. [Process] "Tampilkan Read-Only View" (from No paths)
4. [Process] "Tampilkan Form Upload Inline" (from Owner Yes)
5. [Decision] "Validasi File Proposal: PDF, 10MB?" → "Valid" and "Invalid"
6. [Process] "Error: File harus PDF max 10MB" (from Invalid)
7. [Process] "Simpan ke storage/proposals/" (from Valid)
8. [Process] "Create Record KegiatanFile tahap='proposal'"
9. [Decision] "Validasi File RAB: PDF/Excel, 5MB?" → "Valid" and "Invalid"
10. [Process] "Error: File harus PDF/Excel max 5MB" (from Invalid)
11. [Process] "Simpan ke storage/rab/" (from Valid)
12. [Process] "Create Record KegiatanFile tahap='pendanaan'"
13. [Decision] "Cek Kelengkapan: Proposal + RAB Uploaded?" → "Complete" and "Incomplete"
14. [Process] "Show Button: 'Simpan Perubahan'" (from Incomplete)
15. [Process] "Show Button: 'Simpan & Ajukan Proposal'" (from Complete)
16. [Decision] "Process Action?" → "Save" and "Submit"
17. [Process] "Save Changes Only" (from Save)
18. [Process] "Response: Data berhasil disimpan"
19. [Decision] "Validasi: Both Files Exist?" (from Submit)
20. [Process] "Error: Upload kedua file terlebih dahulu" (from No)
21. [Process] "UPDATE: status = 'dikirim'" (from Yes)
22. [Process] "SET: current_approver_role = 'pembina_hima'"
23. [Process] "Response: Proposal berhasil diajukan"

CROSS-SWIMLANE CONNECTIONS (horizontal arrows LEFT ↔ RIGHT):
- Start (Hima) → Cek Status (Sistem)
- Tampilkan Form (Sistem) → Tunggu Form (Hima)
- Upload Proposal (Hima) → Validasi Proposal (Sistem)
- Error Proposal (Sistem) → Lihat Toast (Hima)
- Create Record Proposal (Sistem) → Tunggu Validasi Proposal (Hima)
- Upload RAB (Hima) → Validasi RAB (Sistem)
- Error RAB (Sistem) → Lihat Toast (Hima)
- Create Record RAB (Sistem) → Tunggu Validasi RAB (Hima)
- Show Button (Sistem) → Click Button (Hima)
- Click Button (Hima) → Process Action (Sistem)
- Response messages (Sistem) → Lihat Toast (Hima)

COLOR SCHEME:
- Hima swimlane background: Light Blue (#E3F2FD)
- Sistem swimlane background: Light Orange (#FFF3E0)
- Start node: Green fill (#E8F5E9)
- End node: Red fill (#FFEBEE)
- Decision diamonds: Yellow fill (#FFF9C4)
- Error processes: Red fill (#FFCDD2)
- Success processes: Green fill (#C8E6C9)
- Read-only process: Gray fill (#F5F5F5)
- Normal processes: White fill (#FFFFFF)

LAYOUT INSTRUCTIONS:
- Position swimlanes SIDE-BY-SIDE (vertical columns)
- Each swimlane width: 300-350px
- Vertical spacing between nodes: 60-80px
- Align nodes within each swimlane for clean visual flow
- Route arrows to avoid overlaps
```

---

## 📝 Alternative: Manual Creation Guide (If AI Fails)

**Jika Lucidchart AI menghasilkan horizontal atau bentuk salah, gunakan panduan manual ini:**

### Step 1: Setup Swimlanes
1. Buka Lucidchart → Blank Document
2. Drag "Swimlane" shape dari left panel
3. **PENTING**: Pilih **"Vertical Cross-Functional"** (NOT horizontal)
4. Klik swimlane → Properties → Set to 2 lanes
5. Rename:
   - Lane 1 (LEFT): "HIMA (Mahasiswa)"
   - Lane 2 (RIGHT): "SISTEM (Laravel)"
6. Set background colors:
   - Hima: #E3F2FD (light blue)
   - Sistem: #FFF3E0 (light orange)

### Step 2: Add Shapes (Standard UML)
**Dari Shape Library → UML:**
- **Terminator** (oval): untuk Start dan End
- **Process** (rounded rectangle): untuk activities
- **Decision** (diamond): untuk branching points

### Step 3: Build Hima Swimlane (LEFT column)
Dalam kolom HIMA, tambahkan dari atas ke bawah:

1. **Terminator** (green): "Start: Buka Halaman Proposal Detail"
2. **Process** (white): "Tunggu Form Ditampilkan"
3. **Process** (white): "Upload File Proposal PDF"
4. **Process** (white): "Tunggu Validasi Proposal"
5. **Process** (white): "Upload File RAB Excel/PDF"
6. **Process** (white): "Tunggu Validasi RAB"
7. **Decision** (yellow): "Click Button?"
   - Label kiri: "Simpan"
   - Label kanan: "Submit"
8. **Process** (white): "Tunggu Save Response"
9. **Process** (white): "Tunggu Submit Response"
10. **Process** (white): "Lihat Toast Notification"
11. **Terminator** (red): "End"

### Step 4: Build Sistem Swimlane (RIGHT column)
Dalam kolom SISTEM, tambahkan dari atas ke bawah:

1. **Decision** (yellow): "Cek Status: draft/revisi?"
2. **Decision** (yellow): "Cek Owner: User = Pemilik?"
3. **Process** (gray): "Tampilkan Read-Only View"
4. **Process** (white): "Tampilkan Form Upload Inline"
5. **Decision** (yellow): "Validasi File Proposal: PDF, 10MB?"
6. **Process** (red): "Error: File harus PDF max 10MB"
7. **Process** (white): "Simpan ke storage/proposals/"
8. **Process** (white): "Create Record KegiatanFile proposal"
9. **Decision** (yellow): "Validasi File RAB: PDF/Excel, 5MB?"
10. **Process** (red): "Error: File harus PDF/Excel max 5MB"
11. **Process** (white): "Simpan ke storage/rab/"
12. **Process** (white): "Create Record KegiatanFile pendanaan"
13. **Decision** (yellow): "Cek Kelengkapan: Both Uploaded?"
14. **Process** (white): "Show Button: Simpan Perubahan"
15. **Process** (green): "Show Button: Simpan & Ajukan"
16. **Decision** (yellow): "Process Action?"
17. **Process** (white): "Save Changes Only"
18. **Process** (white): "Response: Data berhasil disimpan"
19. **Decision** (yellow): "Validasi: Both Files Exist?"
20. **Process** (red): "Error: Upload kedua file dulu"
21. **Process** (green): "UPDATE: status = dikirim"
22. **Process** (green): "SET: current_approver_role"
23. **Process** (green): "Response: Proposal berhasil diajukan"

### Step 5: Connect Shapes
**Koneksi dalam Hima (vertical):**
- Start → Tunggu Form → Upload Proposal → Tunggu Validasi → Upload RAB → Tunggu Validasi → Click Button
- Click Button → "Simpan" → Tunggu Save → (merge to) Lihat Toast
- Click Button → "Submit" → Tunggu Submit → (merge to) Lihat Toast
- Lihat Toast → End

**Koneksi dalam Sistem (vertical):**
- Cek Status → Yes → Cek Owner
- Cek Status → No → Tampilkan Read-Only
- Cek Owner → Yes → Tampilkan Form
- Cek Owner → No → Tampilkan Read-Only
- Tampilkan Form → Validasi Proposal → Valid → Simpan → Create Record
- Validasi Proposal → Invalid → Error Proposal
- (similar pattern untuk RAB)
- Create Record RAB → Cek Kelengkapan
- Cek Kelengkapan → Complete → Show Submit Button
- Cek Kelengkapan → Incomplete → Show Save Button
- (both buttons merge) → Process Action
- Process Action → Save → Save Changes → Response Save
- Process Action → Submit → Validasi Complete → Yes → Update Status → Set Approver → Response Submit
- Validasi Complete → No → Error Incomplete

**Koneksi antar swimlane (horizontal arrows):**
- Start (Hima) **→** Cek Status (Sistem)
- Tampilkan Form (Sistem) **→** Tunggu Form (Hima)
- Upload Proposal (Hima) **→** Validasi Proposal (Sistem)
- Error Proposal (Sistem) **→** Lihat Toast (Hima)
- Create Record Proposal (Sistem) **→** Tunggu Validasi (Hima)
- Upload RAB (Hima) **→** Validasi RAB (Sistem)
- Error RAB (Sistem) **→** Lihat Toast (Hima)
- Create Record RAB (Sistem) **→** Tunggu Validasi (Hima)
- Show Button (Sistem) **→** Click Button (Hima)
- Click Button (Hima) **→** Process Action (Sistem)
- Response messages (Sistem) **→** Lihat Toast (Hima)

### Step 6: Apply Colors
**Node fills:**
- Start: #E8F5E9 (green)
- End: #FFEBEE (red)
- Decisions: #FFF9C4 (yellow)
- Errors: #FFCDD2 (red)
- Success: #C8E6C9 (green)
- Read-only: #F5F5F5 (gray)
- Normal: #FFFFFF (white)

**Borders:**
- All nodes: 2px solid border
- Color matches fill (darker shade)

### Step 7: Final Adjustments
- Align nodes vertically within each swimlane
- Adjust spacing: 60-80px between nodes
- Make sure swimlanes are VERTICAL (columns side-by-side)
- Route arrows to avoid overlaps
- Add text labels to decision branches
- Font: 10pt for node text, 9pt for labels

---

## 📝 Detailed Workflow Description (Reference)

**STRUCTURE:**
- Swimlane 1 (Left): "HIMA (Mahasiswa)" - User actions
- Swimlane 2 (Right): "SISTEM (Laravel)" - System processes

FLOW:
1. User starts by opening proposal detail page
2. System checks if status is draft or revisi
3. If yes, system checks if user is the owner
4. If yes, system shows upload form
5. User uploads proposal PDF file
6. System validates file (must be PDF, max 10MB)
7. If invalid, show error and user retries
8. If valid, system saves to storage and creates database record
9. User uploads RAB Excel/PDF file
10. System validates file (must be PDF or Excel, max 5MB)
11. If invalid, show error and user retries
12. If valid, system saves to storage and creates database record
13. System checks if both files uploaded
14. If incomplete, show "Save Changes" button
15. If complete, show "Save & Submit Proposal" button
16. User clicks button
17. If save: system saves changes only
18. If submit: system validates both files exist, then updates status to "dikirim" and sets approver
19. System sends success response
20. User sees toast notification
21. End

DECISION POINTS:
- Status check (draft/revisi?)
- Owner check (user = owner?)
- Proposal file validation (PDF, 10MB?)
- RAB file validation (PDF/Excel, 5MB?)
- Files completeness check (both uploaded?)
- User button choice (save or submit?)
- Submit validation (both files exist?)

ERROR HANDLING:
- Show read-only view if status not draft/revisi
- Show read-only view if user not owner
- Show error message if file validation fails
- Show error message if submit without complete files

Use standard UML activity diagram shapes with appropriate colors.
```

---

## 📊 CSV Format (Alternative Import Method)

Jika Lucidchart AI tidak bekerja, gunakan CSV import:

### File: activity-proposal-nodes.csv

```csv
Id,Name,Shape,Container
start,Start: Buka Halaman Proposal Detail,Terminator,Hima
wait_form,Tunggu Form Ditampilkan,Process,Hima
upload_proposal,Upload File Proposal PDF,Process,Hima
wait_val_p,Tunggu Validasi Proposal,Process,Hima
upload_rab,Upload File RAB Excel/PDF,Process,Hima
wait_val_r,Tunggu Validasi RAB,Process,Hima
click_btn,Click Button?,Decision,Hima
wait_save,Tunggu Save Response,Process,Hima
wait_submit,Tunggu Submit Response,Process,Hima
view_toast,Lihat Toast Notification,Process,Hima
end,End,Terminator,Hima
check_status,Cek Status: draft/revisi?,Decision,Sistem
check_owner,Cek Owner: User = Pemilik?,Decision,Sistem
show_readonly,Tampilkan Read-Only View,Process,Sistem
show_form,Tampilkan Form Upload Inline,Process,Sistem
val_proposal,Validasi File Proposal: PDF 10MB?,Decision,Sistem
err_proposal,Error: File harus PDF max 10MB,Process,Sistem
save_proposal,Simpan ke storage/proposals/,Process,Sistem
create_p,Create Record KegiatanFile proposal,Process,Sistem
val_rab,Validasi File RAB: PDF/Excel 5MB?,Decision,Sistem
err_rab,Error: File harus PDF/Excel max 5MB,Process,Sistem
save_rab,Simpan ke storage/rab/,Process,Sistem
create_r,Create Record KegiatanFile pendanaan,Process,Sistem
check_files,Cek Kelengkapan: Both Uploaded?,Decision,Sistem
show_save,Show Button: Simpan Perubahan,Process,Sistem
show_submit,Show Button: Simpan & Ajukan,Process,Sistem
process_action,Process Action?,Decision,Sistem
save_changes,Save Changes Only,Process,Sistem
send_save,Response: Data berhasil disimpan,Process,Sistem
val_complete,Validasi: Both Files Exist?,Decision,Sistem
err_incomplete,Error: Upload kedua file dulu,Process,Sistem
update_status,UPDATE: status = dikirim,Process,Sistem
set_approver,SET: current_approver_role,Process,Sistem
send_submit,Response: Proposal berhasil diajukan,Process,Sistem
```

### File: activity-proposal-connections.csv

```csv
Source,Destination,Label
start,check_status,
check_status,check_owner,Yes
check_status,show_readonly,No
check_owner,show_form,Yes
check_owner,show_readonly,No
show_readonly,end,
show_form,wait_form,
wait_form,upload_proposal,
upload_proposal,val_proposal,
val_proposal,err_proposal,Invalid
val_proposal,save_proposal,Valid
err_proposal,view_toast,
view_toast,upload_proposal,
save_proposal,create_p,
create_p,wait_val_p,
wait_val_p,upload_rab,
upload_rab,val_rab,
val_rab,err_rab,Invalid
val_rab,save_rab,Valid
err_rab,view_toast,
save_rab,create_r,
create_r,wait_val_r,
wait_val_r,check_files,
check_files,show_save,Incomplete
check_files,show_submit,Complete
show_save,click_btn,
show_submit,click_btn,
click_btn,wait_save,Simpan
click_btn,wait_submit,Submit
wait_save,process_action,
wait_submit,process_action,
process_action,save_changes,Save
process_action,val_complete,Submit
save_changes,send_save,
send_save,view_toast,
val_complete,err_incomplete,No
val_complete,update_status,Yes
err_incomplete,show_form,
update_status,set_approver,
set_approver,send_submit,
send_submit,view_toast,
view_toast,end,
```

---

## 🎨 Color Scheme untuk Lucidchart

### Swimlane Colors:
- **Hima (Mahasiswa)**: `#E3F2FD` (Light Blue)
- **Sistem (Laravel)**: `#FFF3E0` (Light Orange)

### Node Colors:
| Node Type | Color | Hex Code |
|-----------|-------|----------|
| Start/End | Green/Red | `#E8F5E9` / `#FFEBEE` |
| Process (Normal) | White | `#FFFFFF` |
| Decision | Yellow | `#FFF9C4` |
| Error | Red | `#FFCDD2` |
| Success | Green | `#C8E6C9` |
| Read-Only | Gray | `#F5F5F5` |

---

## 📐 Layout Recommendations

### Swimlane Width:
- Hima: 300px
- Sistem: 350px

### Node Spacing:
- Vertical: 80px between nodes
- Horizontal: 100px between swimlanes

### Font Sizes:
- Swimlane Title: 16pt Bold
- Node Text: 10pt Regular
- Edge Labels: 9pt Regular

---

## ✅ Import Steps

### Method 1: Lucidchart AI with Simplified Prompt ⭐ (RECOMMENDED)
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **"⚡ Simplified Prompt"** di atas
5. Paste ke AI prompt box
6. Click "Generate"
7. **Keuntungan**: Lebih mudah di-generate, less complex, faster result

### Method 2: Lucidchart AI with Detailed Prompt
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **"Lucidchart AI Prompt (VERTICAL Layout - Detailed)"**
5. Paste ke AI prompt box
6. Click "Generate"
7. **Note**: More comprehensive tapi mungkin perlu lebih banyak adjustment

### Method 3: CSV Import
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **Lucidchart AI Prompt** di atas
5. Paste ke AI prompt box
6. Click "Generate"
7. Review dan adjust manual jika perlu

### Method 2: CSV Import
1. Buka Lucidchart.com → Login
2. Create New → Import Data → CSV
3. Upload `activity-proposal-nodes.csv`
4. Map columns: Id → Id, Name → Text, Shape → Shape, Container → Container
5. Upload `activity-proposal-connections.csv`
6. Map columns: Source → Source, Destination → Target, Label → Text
7. Apply swimlane layout
8. Apply colors manually

### Method 4: Manual Draw (Full Control)
1. Gunakan **Manual Creation Guide** (section sebelumnya)
2. Draw swimlanes secara manual (Vertical Cross-Functional)
3. Add shapes sesuai flow
4. Connect dengan arrows
5. Apply styling sesuai color scheme
6. **Best for**: Maximum control, custom adjustments

---

## 🔧 Post-Import Adjustments

Setelah import, lakukan penyesuaian berikut:

1. **Align nodes** dalam swimlane
2. **Adjust spacing** antara nodes (80px vertical)
3. **Apply colors** sesuai tabel di atas
4. **Add icons** untuk visual clarity:
   - 📁 untuk upload activities
   - ✅ untuk validation
   - ❌ untuk errors
   - 💾 untuk save/update
5. **Format text**: Bold untuk labels penting
6. **Adjust arrow routing** untuk menghindari overlap

---

## 📝 Notes

- Lucidchart AI masih dalam beta, hasil mungkin perlu adjustment manual
- Untuk hasil terbaik, gunakan Lucidchart AI prompt yang detailed
- CSV import lebih reliable tapi memerlukan manual styling
- Simpan diagram dengan nama: `Activity_Submit_Proposal_Iterasi2.lucidchart`

---

**Generated**: 3 Juni 2026  
**Format**: Lucidchart AI + CSV  
**Compatibility**: Lucidchart v3.x+
