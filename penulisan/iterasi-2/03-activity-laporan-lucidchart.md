# Activity Diagram - Submit Laporan (Lucidchart Format + Bug Fix)

## 📋 Overview

Activity Diagram untuk **Submit Laporan dengan Inline Upload** dalam format Lucidchart AI, termasuk dokumentasi **Bug Fix** pada Aksi Card visibility.

**Cara Import ke Lucidchart**:
1. Buka Lucidchart → New Document → Blank Document
2. Klik "Import Data" → "Lucidchart AI"
3. Copy-paste text prompt di bawah (⚡ **Simplified Prompt recommended**)
4. Klik "Generate Diagram"
5. **Important for Bug Fix**: Manually add RED borders and annotations

**Which Prompt to Use?**

| Prompt Type | Best For | Pros | Cons |
|-------------|----------|------|------|
| **⚡ Simplified** | Quick generation + manual bug fix | Fast, less errors, focused on main flow | Need to add bug fix highlights manually |
| **🤖 Detailed** | Complete bug documentation | Full context, bug fix explanation included | May be too complex for AI |
| **📝 Manual Guide** | Perfect bug visualization | Full control, precise bug markers | Most time-consuming |
| **📊 CSV Import** | Structured + bug colors | Exact structure, colors pre-defined | Still need manual annotation boxes |

---

## 💡 Quick Tips for Best Results (With Bug Fix)

### If Lucidchart AI Generates Horizontal Layout:
1. **Try Simplified Prompt first** - cleaner structure
2. Explicitly state: "2 vertical columns side-by-side"
3. Add: "NOT horizontal rows"
4. Regenerate 2-3 kali jika perlu

### If Shapes Are Wrong:
1. Check Shape Library is set to "UML"
2. Specify: "[Terminator]", "[Process]", "[Decision]" in prompt
3. Use Manual Guide to correct specific shapes

### For Bug Fix Visualization:
1. Generate with Simplified Prompt first
2. Manually add bug fix elements:
   - **3 nodes with RED 3px border**: Check $canEdit, Show Read-Only, UPDATE Status
   - **3 annotation text boxes**: Explanation for each bug fix point
   - **Legend**: Bug fix marker meanings
3. Use color coding: RED border = bug fix related

### For Clean Layout + Bug Markers:
1. Start with Simplified Prompt
2. Generate diagram
3. Apply bug fix highlights:
   - Select 3 critical nodes
   - Border: 3px solid #C62828 (red)
   - Add text annotations (white bg, red border)
4. Final adjustments:
   - Align nodes vertically
   - Set spacing to 60-80px
   - Apply all colors from scheme
   - Position annotations near relevant nodes

### Time Estimate:
- **Simplified Prompt + Bug Fix**: 20-25 minutes
- **Detailed Prompt (if works)**: 15 minutes + bug highlights
- **Full Manual Creation**: 40-50 minutes (includes bug markers)
- **CSV Import + Bug Styling**: 30-35 minutes

---

## ⚡ Simplified Prompt (Recommended - Easier to Generate)

```
Create a vertical swimlane activity diagram with 2 lanes for bug-fixed laporan workflow:

LAYOUT:
- 2 vertical columns side-by-side (NOT horizontal)
- Left: "HIMA" | Right: "SISTEM"
- Flow: top to bottom

HIMA LANE:
1. Start (oval, green)
2. Wait for form (rectangle)
3. Upload LPJ PDF (rectangle)
4. Click button? (diamond: Simpan/Submit)
5. View notification (rectangle)
6. End (oval, red)

SISTEM LANE:
1. Check tahap: laporan? (diamond)
2. Check status: draft/revisi? (diamond)
3. Check $canEdit? (diamond, RED BORDER) ⚠️ BUG FIX
4. Show form or read-only (rectangles)
   - If $canEdit FALSE: Read-only + Aksi HIDDEN (RED BORDER)
   - If $canEdit TRUE: Form + Aksi VISIBLE
5. Validate LPJ file (diamond: Valid/Invalid)
6. Save LPJ (rectangle, green)
7. Check file uploaded? (diamond)
8. Show button (rectangle)
9. Process action? (diamond: Save/Submit)
10. Update status to 'dikirim' (rectangle, green, RED BORDER) 🔄 BUG FIX TRIGGER
11. Set approver (rectangle, green)
12. Send response (rectangle)

BUG FIX MARKERS:
- Check $canEdit: RED 3px border
- Show read-only: RED 3px border (prevents Aksi card in approval)
- Update status: GREEN fill + RED 3px border (triggers $canEdit → FALSE)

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
- Bug fix nodes: RED BORDER 3px
```

---

## 🤖 Lucidchart AI Prompt (VERTICAL Layout + Bug Fix - Detailed)

```
Create a UML Activity Diagram with VERTICAL SWIMLANES (columns side-by-side, NOT horizontal rows) for a report (laporan) submission workflow with bug fix documentation.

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

SWIMLANE 1 - HIMA (Mahasiswa):
- Start: "Buka Halaman Laporan Detail"
- Activity: "Tunggu Form Ditampilkan"
- Activity: "Upload File LPJ PDF"
- Activity: "Tunggu Validasi LPJ"
- Decision: "Click Button?" with 2 paths: "Simpan" and "Submit"
- Activity: "Tunggu Save Response" (from Simpan path)
- Activity: "Tunggu Submit Response" (from Submit path)
- Activity: "Lihat Toast Notification" (both paths merge here)
- End

SWIMLANE 2 - SISTEM (Laravel):
- Decision: "Cek Tahap: laporan?" with paths "Yes" and "No"
- Activity: "Error: Tahap harus laporan" (from No)
- Decision: "Cek Status: draft/revisi?" (from Yes path)
- Decision: "Cek Owner: User = Pemilik?" (from Status Yes)
- Decision: "Check $canEdit: isHima && isOwner && status in [draft, revisi]" (CRITICAL - BUG FIX)
- Activity: "Tampilkan Read-Only View + BUG FIX: Aksi Card HIDDEN" (from $canEdit False)
- Activity: "Tampilkan Form Upload Inline + Aksi Card VISIBLE" (from $canEdit True)
- Decision: "Validasi File LPJ: PDF, 10MB?" with "Valid" and "Invalid"
- Activity: "Error: File harus PDF max 10MB" (from Invalid)
- Activity: "Simpan ke storage/laporan/" (from Valid)
- Activity: "Create Record KegiatanFile tahap='laporan'"
- Decision: "Cek File LPJ Uploaded?" with "File Exists" and "No File"
- Activity: "Show Button: 'Simpan Perubahan'" (from No File)
- Activity: "Show Button: 'Simpan & Ajukan Laporan'" (from File Exists)
- Decision: "Process Action?" with "Save" and "Submit"
- Activity: "Save Changes Only" (from Save)
- Activity: "Response: Data berhasil disimpan"
- Decision: "Validasi: File LPJ Exists?" (from Submit)
- Activity: "Error: Upload file LPJ terlebih dahulu" (from No)
- Activity: "UPDATE: status = 'dikirim' + BUG FIX TRIGGER: $canEdit → FALSE" (from Yes)
- Activity: "SET: current_approver_role = 'pembina_hima'"
- Activity: "Response: Laporan berhasil diajukan + Aksi Card → HIDDEN"

CONNECTIONS BETWEEN SWIMLANES:
- Start (Hima) → Cek Tahap (Sistem)
- Error Tahap (Sistem) → Lihat Toast (Hima) → End
- Tampilkan Form (Sistem) → Tunggu Form (Hima)
- Upload LPJ (Hima) → Validasi LPJ (Sistem)
- Error LPJ (Sistem) → Lihat Toast (Hima) → back to Upload LPJ
- Create Record (Sistem) → Tunggu Validasi (Hima)
- Cek File (Sistem) → Show Button (Sistem) → Click Button (Hima)
- Click Button (Hima) → Process Action (Sistem)
- Response messages (Sistem) → Lihat Toast (Hima)

BUG FIX DOCUMENTATION:
- Highlight "Check $canEdit" decision node with RED border
- Highlight "Tampilkan Read-Only View + BUG FIX" with RED fill
- Highlight "UPDATE status + BUG FIX TRIGGER" with GREEN fill and RED border
- Add annotation: "BEFORE FIX: Aksi card visible when status='dikirim' (WRONG)"
- Add annotation: "AFTER FIX: Aksi card hidden when status='dikirim' (CORRECT)"

STYLING:
- Use blue color for Hima swimlane (#E3F2FD)
- Use orange color for Sistem swimlane (#FFF3E0)
- Use green for start node (#E8F5E9)
- Use red for end node (#FFEBEE)
- Use yellow for decision nodes (#FFF9C4)
- Use red for error activities (#FFCDD2)
- Use green for success activities (#C8E6C9)
- Use gray for read-only (#F5F5F5)
- Use RED BORDER (3px) for bug fix related nodes
```

---

## 📝 Alternative: Detailed Lucidchart AI Prompt (With Bug Context)

```
I need an activity diagram with 2 vertical swimlanes showing a report (laporan) submission workflow with a documented bug fix.

BUG FIX CONTEXT:
Critical logic error: "Aksi" card was visible when status='dikirim' (approval process).
Root cause: Condition didn't check status value.
Fix applied: Added $canEdit check (status in ['draft', 'revisi']).

SWIMLANE 1 (LEFT) - HIMA (Mahasiswa):
1. [Terminator] Start: "Buka Halaman Laporan Detail"
2. [Process] "Tunggu Form Ditampilkan"
3. [Process] "Upload File LPJ PDF"
4. [Process] "Tunggu Validasi LPJ"
5. [Decision] "Click Button?" → branches to "Simpan" and "Submit"
6. [Process] "Tunggu Save Response" (from Simpan branch)
7. [Process] "Tunggu Submit Response" (from Submit branch)
8. [Process] "Lihat Toast Notification" (merge point)
9. [Terminator] End

SWIMLANE 2 (RIGHT) - SISTEM (Laravel):
1. [Decision] "Cek Tahap: laporan?" → "Yes" and "No"
2. [Process] "Error: Tahap harus laporan" (from No)
3. [Decision] "Cek Status: draft/revisi?" (from Yes)
4. [Decision] "Cek Owner: User = Pemilik?"
5. [Decision] "Check $canEdit: status in [draft, revisi]?" ⚠️ BUG FIX NODE (RED BORDER 3px)
6. [Process] "Tampilkan Read-Only View + BUG FIX: Aksi HIDDEN" ⚠️ (from $canEdit False, RED BORDER)
7. [Process] "Tampilkan Form Upload + Aksi VISIBLE" (from $canEdit True)
8. [Decision] "Validasi File LPJ: PDF, 10MB?" → "Valid" and "Invalid"
9. [Process] "Error: File harus PDF max 10MB" (from Invalid)
10. [Process] "Simpan ke storage/laporan/" (from Valid)
11. [Process] "Create Record KegiatanFile tahap='laporan'"
12. [Decision] "Cek File LPJ Uploaded?" → "File Exists" and "No File"
13. [Process] "Show Button: 'Simpan Perubahan'" (from No File)
14. [Process] "Show Button: 'Simpan & Ajukan Laporan'" (from File Exists)
15. [Decision] "Process Action?" → "Save" and "Submit"
16. [Process] "Save Changes Only" (from Save)
17. [Process] "Response: Data berhasil disimpan"
18. [Decision] "Validasi: File LPJ Exists?" (from Submit)
19. [Process] "Error: Upload file LPJ dulu" (from No)
20. [Process] "UPDATE: status=dikirim | BUG FIX TRIGGER" 🔄 (GREEN fill, RED BORDER 3px)
21. [Process] "SET: current_approver_role=pembina_hima"
22. [Process] "Response: Laporan diajukan | Aksi HIDDEN"

CROSS-SWIMLANE CONNECTIONS (horizontal arrows LEFT ↔ RIGHT):
- Start (Hima) → Cek Tahap (Sistem)
- Error Tahap (Sistem) → Lihat Toast (Hima)
- Tampilkan Form (Sistem) → Tunggu Form (Hima)
- Upload LPJ (Hima) → Validasi LPJ (Sistem)
- Error LPJ (Sistem) → Lihat Toast (Hima)
- Create Record (Sistem) → Tunggu Validasi (Hima)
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
- BUG FIX NODES: RED BORDER 3px width (Check $canEdit, Show Read-Only, UPDATE Status)

LAYOUT INSTRUCTIONS:
- Position swimlanes SIDE-BY-SIDE (vertical columns, NOT horizontal rows)
- Each swimlane width: 300-400px
- Vertical spacing between nodes: 60-80px
- Align nodes within each swimlane for clean visual flow
- Route arrows to avoid overlaps

BUG FIX VISUAL MARKERS:
- "Check $canEdit" decision: 3px RED BORDER + yellow fill
- "Show Read-Only View": 3px RED BORDER + gray fill
- "UPDATE status": 3px RED BORDER + green fill
```

FLOW:
1. User starts by opening laporan detail page
2. System checks if tahap is "laporan"
3. If no, show error and end
4. If yes, system checks if status is draft or revisi
5. System checks if user is the owner
6. **CRITICAL**: System checks $canEdit variable (isHima && isOwner && status in [draft, revisi])
7. If $canEdit is FALSE (e.g., status='dikirim'), show read-only view with Aksi card HIDDEN (BUG FIX)
8. If $canEdit is TRUE, show upload form with Aksi card VISIBLE
9. User uploads LPJ PDF file
10. System validates file (must be PDF, max 10MB)
11. If invalid, show error and user retries
12. If valid, system saves to storage and creates database record
13. System checks if file uploaded
14. If no file, show "Save Changes" button
15. If file exists, show "Save & Submit Laporan" button
16. User clicks button
17. If save: system saves changes only
18. If submit: system validates file exists, then updates status to "dikirim" (THIS TRIGGERS BUG FIX: $canEdit becomes FALSE)
19. System sets approver to 'pembina_hima'
20. System sends success response (Aksi card is now HIDDEN because status changed to 'dikirim')
21. User sees toast notification
22. End

CRITICAL DECISION POINTS (HIGHLIGHT THESE):
- Check $canEdit (isHima && isOwner && status in [draft, revisi]) - RED BORDER
- Status update to 'dikirim' (triggers $canEdit → FALSE) - GREEN FILL + RED BORDER

ANNOTATIONS TO ADD:
1. Near "Check $canEdit" node: "BUG FIX: This check prevents Aksi card from showing during approval"
2. Near "Tampilkan Read-Only": "BUG FIX APPLIED: Aksi Card HIDDEN when status='dikirim'"
3. Near "UPDATE status": "BUG FIX TRIGGER: After this, $canEdit = FALSE, so Aksi card will be hidden"

ERROR HANDLING:
- Show error if tahap not "laporan"
- Show read-only view if $canEdit is FALSE (status not draft/revisi)
- Show error message if file validation fails
- Show error message if submit without file

Use standard UML activity diagram shapes with bug fix highlights.
```

---

## � Manual Creation Guide (If AI Fails)

**Jika Lucidchart AI menghasilkan horizontal atau bentuk salah, gunakan panduan manual ini:**

### Step 1: Setup Vertical Swimlanes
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

### Step 2: Add Standard UML Shapes
**Dari Shape Library → UML:**
- **Terminator** (oval): untuk Start dan End
- **Process** (rounded rectangle): untuk activities
- **Decision** (diamond): untuk branching points

### Step 3: Build Hima Swimlane (LEFT column)
Dalam kolom HIMA, tambahkan dari atas ke bawah:

1. **Terminator** (green): "Start: Buka Halaman Laporan Detail"
2. **Process** (white): "Tunggu Form Ditampilkan"
3. **Process** (white): "Upload File LPJ PDF"
4. **Process** (white): "Tunggu Validasi LPJ"
5. **Decision** (yellow): "Click Button?"
   - Label kiri: "Simpan"
   - Label kanan: "Submit"
6. **Process** (white): "Tunggu Save Response"
7. **Process** (white): "Tunggu Submit Response"
8. **Process** (white): "Lihat Toast Notification"
9. **Terminator** (red): "End"

### Step 4: Build Sistem Swimlane (RIGHT column)
Dalam kolom SISTEM, tambahkan dari atas ke bawah:

1. **Decision** (yellow): "Cek Tahap: laporan?"
2. **Process** (red): "Error: Tahap harus laporan"
3. **Decision** (yellow): "Cek Status: draft/revisi?"
4. **Decision** (yellow): "Cek Owner: User = Pemilik?"
5. **Decision** (yellow, **RED BORDER 3px**): "Check $canEdit: status in [draft, revisi]?" ⚠️ BUG FIX
6. **Process** (gray, **RED BORDER 3px**): "Tampilkan Read-Only View | BUG FIX: Aksi HIDDEN" ⚠️
7. **Process** (white): "Tampilkan Form Upload + Aksi VISIBLE"
8. **Decision** (yellow): "Validasi File LPJ: PDF, 10MB?"
9. **Process** (red): "Error: File harus PDF max 10MB"
10. **Process** (white): "Simpan ke storage/laporan/"
11. **Process** (white): "Create Record KegiatanFile laporan"
12. **Decision** (yellow): "Cek File LPJ Uploaded?"
13. **Process** (white): "Show Button: Simpan Perubahan"
14. **Process** (green): "Show Button: Simpan & Ajukan Laporan"
15. **Decision** (yellow): "Process Action?"
16. **Process** (white): "Save Changes Only"
17. **Process** (white): "Response: Data berhasil disimpan"
18. **Decision** (yellow): "Validasi: File LPJ Exists?"
19. **Process** (red): "Error: Upload file LPJ dulu"
20. **Process** (green, **RED BORDER 3px**): "UPDATE: status=dikirim | BUG FIX TRIGGER" 🔄
21. **Process** (green): "SET: current_approver_role=pembina_hima"
22. **Process** (green): "Response: Laporan diajukan | Aksi HIDDEN"

### Step 5: Connect Shapes

**Koneksi dalam Hima (vertical):**
- Start → Tunggu Form → Upload LPJ → Tunggu Validasi → Click Button
- Click Button → "Simpan" → Tunggu Save → (merge to) Lihat Toast
- Click Button → "Submit" → Tunggu Submit → (merge to) Lihat Toast
- Lihat Toast → End

**Koneksi dalam Sistem (vertical):**
- Cek Tahap → No → Error Tahap
- Cek Tahap → Yes → Cek Status
- Cek Status → Yes → Cek Owner
- Cek Owner → Yes → Check $canEdit
- Check $canEdit → FALSE → Tampilkan Read-Only
- Check $canEdit → TRUE → Tampilkan Form
- Tampilkan Form → Validasi LPJ → Valid → Simpan → Create Record
- Validasi LPJ → Invalid → Error LPJ
- Create Record → Cek File
- Cek File → No File → Show Save Button
- Cek File → File Exists → Show Submit Button
- (both buttons merge) → Process Action
- Process Action → Save → Save Changes → Response Save
- Process Action → Submit → Validasi Complete → Yes → Update Status → Set Approver → Response Submit
- Validasi Complete → No → Error Incomplete

**Koneksi antar swimlane (horizontal arrows):**
- Start (Hima) **→** Cek Tahap (Sistem)
- Error Tahap (Sistem) **→** Lihat Toast (Hima)
- Tampilkan Form (Sistem) **→** Tunggu Form (Hima)
- Upload LPJ (Hima) **→** Validasi LPJ (Sistem)
- Error LPJ (Sistem) **→** Lihat Toast (Hima)
- Create Record (Sistem) **→** Tunggu Validasi (Hima)
- Show Button (Sistem) **→** Click Button (Hima)
- Click Button (Hima) **→** Process Action (Sistem)
- Response messages (Sistem) **→** Lihat Toast (Hima)

### Step 6: Apply Bug Fix Highlights

**3 nodes yang harus diberi RED BORDER (3px):**
1. **Check $canEdit** (Decision):
   - Border: 3px solid #C62828 (red)
   - Fill: #FFF9C4 (yellow)
   - Add ⚠️ icon

2. **Show Read-Only View** (Process):
   - Border: 3px solid #C62828 (red)
   - Fill: #F5F5F5 (gray)
   - Text: Include "BUG FIX: Aksi HIDDEN"

3. **UPDATE Status** (Process):
   - Border: 3px solid #C62828 (red)
   - Fill: #C8E6C9 (green)
   - Text: Include "BUG FIX TRIGGER"

### Step 7: Add Bug Fix Annotations

Tambahkan 3 text box (white background, red border, 9pt bold):

**Annotation 1**: Near "Check $canEdit"
```
⚠️ BUG FIX - CRITICAL CHECK
This prevents Aksi card from showing
when status='dikirim' (approval)
```

**Annotation 2**: Near "Show Read-Only"
```
✅ BUG FIX APPLIED
Aksi Card HIDDEN when:
- status = 'dikirim'
- status = 'disetujui'
- status = 'ditolak'
```

**Annotation 3**: Near "UPDATE Status"
```
🔄 BUG FIX TRIGGER
After this UPDATE:
status: draft → dikirim
$canEdit: TRUE → FALSE
Aksi visibility: VISIBLE → HIDDEN
```

### Step 8: Final Styling
- All nodes: 2px border (except bug fix nodes: 3px)
- Spacing: 60-80px vertical
- Font: 10pt node text, 9pt labels, 9pt bold annotations
- Make sure swimlanes are VERTICAL (side-by-side columns)
- Align nodes for clean flow
- Route arrows to avoid overlaps

---

## �📊 CSV Format (Alternative Import Method)

### File: activity-laporan-nodes.csv

```csv
Id,Name,Shape,Container,Color,BorderColor,BorderWidth
start,Start: Buka Halaman Laporan Detail,Terminator,Hima,#E8F5E9,#2E7D32,2
wait_form,Tunggu Form Ditampilkan,Process,Hima,#FFFFFF,#1565C0,1
upload_lpj,Upload File LPJ PDF,Process,Hima,#FFFFFF,#1565C0,1
wait_val,Tunggu Validasi LPJ,Process,Hima,#FFFFFF,#1565C0,1
click_btn,Click Button?,Decision,Hima,#B3E5FC,#0277BD,2
wait_save,Tunggu Save Response,Process,Hima,#FFFFFF,#1565C0,1
wait_submit,Tunggu Submit Response,Process,Hima,#FFFFFF,#1565C0,1
view_toast,Lihat Toast Notification,Process,Hima,#FFFFFF,#1565C0,1
end,End,Terminator,Hima,#FFEBEE,#C62828,2
check_tahap,Cek Tahap: laporan?,Decision,Sistem,#FFF9C4,#F57F17,2
err_tahap,Error: Tahap harus laporan,Process,Sistem,#FFCDD2,#C62828,2
check_status,Cek Status: draft/revisi?,Decision,Sistem,#FFF9C4,#F57F17,2
check_owner,Cek Owner: User = Pemilik?,Decision,Sistem,#FFF9C4,#F57F17,2
check_canedit,Check $canEdit: status in [draft revisi]?,Decision,Sistem,#FFF9C4,#C62828,3
show_readonly,Tampilkan Read-Only View | BUG FIX: Aksi HIDDEN,Process,Sistem,#F5F5F5,#C62828,3
show_form,Tampilkan Form Upload + Aksi VISIBLE,Process,Sistem,#E1F5FE,#0277BD,2
val_lpj,Validasi File LPJ: PDF 10MB?,Decision,Sistem,#FFF9C4,#F57F17,2
err_lpj,Error: File harus PDF max 10MB,Process,Sistem,#FFCDD2,#C62828,2
save_lpj,Simpan ke storage/laporan/,Process,Sistem,#FFFFFF,#E65100,1
create_rec,Create Record KegiatanFile laporan,Process,Sistem,#FFFFFF,#E65100,1
check_file,Cek File LPJ Uploaded?,Decision,Sistem,#FFF9C4,#F57F17,2
show_save,Show Button: Simpan Perubahan,Process,Sistem,#FFFFFF,#E65100,1
show_submit,Show Button: Simpan & Ajukan,Process,Sistem,#C8E6C9,#2E7D32,2
process_action,Process Action?,Decision,Sistem,#FFF9C4,#F57F17,2
save_changes,Save Changes Only,Process,Sistem,#FFFFFF,#E65100,1
send_save,Response: Data berhasil disimpan,Process,Sistem,#FFFFFF,#E65100,1
val_complete,Validasi: File LPJ Exists?,Decision,Sistem,#FFF9C4,#F57F17,2
err_incomplete,Error: Upload file LPJ dulu,Process,Sistem,#FFCDD2,#C62828,2
update_status,UPDATE: status=dikirim | BUG FIX TRIGGER,Process,Sistem,#C8E6C9,#C62828,3
set_approver,SET: current_approver_role=pembina_hima,Process,Sistem,#C8E6C9,#2E7D32,2
send_submit,Response: Laporan diajukan | Aksi HIDDEN,Process,Sistem,#C8E6C9,#C62828,3
```

### File: activity-laporan-connections.csv

```csv
Source,Destination,Label,Color
start,check_tahap,,#000000
check_tahap,err_tahap,No,#C62828
check_tahap,check_status,Yes,#2E7D32
err_tahap,view_toast,,#C62828
check_status,check_owner,Yes: draft/revisi,#2E7D32
check_status,check_canedit,No: dikirim/disetujui,#C62828
check_owner,check_canedit,Yes,#2E7D32
check_owner,show_readonly,No,#C62828
check_canedit,show_readonly,FALSE,#C62828
check_canedit,show_form,TRUE,#2E7D32
show_readonly,end,,#757575
show_form,wait_form,,#0277BD
wait_form,upload_lpj,,#1565C0
upload_lpj,val_lpj,,#1565C0
val_lpj,err_lpj,Invalid,#C62828
val_lpj,save_lpj,Valid,#2E7D32
err_lpj,view_toast,,#C62828
view_toast,upload_lpj,Retry,#F57F17
save_lpj,create_rec,,#E65100
create_rec,wait_val,,#E65100
wait_val,check_file,,#1565C0
check_file,show_save,No File,#F57F17
check_file,show_submit,File Exists,#2E7D32
show_save,click_btn,,#E65100
show_submit,click_btn,,#2E7D32
click_btn,wait_save,Simpan,#0277BD
click_btn,wait_submit,Submit,#2E7D32
wait_save,process_action,,#1565C0
wait_submit,process_action,,#1565C0
process_action,save_changes,Save,#0277BD
process_action,val_complete,Submit,#2E7D32
save_changes,send_save,,#E65100
send_save,view_toast,,#E65100
val_complete,err_incomplete,No,#C62828
val_complete,update_status,Yes,#2E7D32
err_incomplete,show_form,Retry,#C62828
update_status,set_approver,,#2E7D32
set_approver,send_submit,,#2E7D32
send_submit,view_toast,,#2E7D32
view_toast,end,,#1565C0
```

---

## 🐛 Bug Fix Annotations (Add Manually in Lucidchart)

### Annotation 1: Near "Check $canEdit" node
```
⚠️ BUG FIX - CRITICAL CHECK
============================
This decision point prevents the Aksi card from 
showing when status is 'dikirim' (approval process).

BEFORE FIX:
- Only checked !completed && !rejected
- Allowed 'dikirim' status (WRONG!)

AFTER FIX:
- Checks $canEdit (status in [draft, revisi])
- Blocks 'dikirim' status (CORRECT!)
```

### Annotation 2: Near "Show Read-Only View" node
```
✅ BUG FIX APPLIED
==================
Aksi Card HIDDEN when:
- status = 'dikirim' (approval)
- status = 'disetujui' (final)
- status = 'ditolak' (final)

User sees read-only view only.
No confusing action buttons!
```

### Annotation 3: Near "UPDATE status" node
```
🔄 BUG FIX TRIGGER
===================
After this UPDATE:
- status changes: draft → dikirim
- $canEdit becomes: TRUE → FALSE
- Aksi Card visibility: VISIBLE → HIDDEN

Next time page loads, Aksi card won't show!
```

---

## 🎨 Color Scheme untuk Lucidchart (With Bug Fix Highlights)

### Swimlane Colors:
- **Hima (Mahasiswa)**: `#E3F2FD` (Light Blue)
- **Sistem (Laravel)**: `#FFF3E0` (Light Orange)

### Node Colors:
| Node Type | Color | Hex Code | Border | Use Case |
|-----------|-------|----------|--------|----------|
| Start/End | Green/Red | `#E8F5E9` / `#FFEBEE` | 2px | Terminal nodes |
| Process (Normal) | White | `#FFFFFF` | 1px | Standard activities |
| Decision | Yellow | `#FFF9C4` | 2px | Branching points |
| Error | Red | `#FFCDD2` | 2px | Error states |
| Success | Green | `#C8E6C9` | 2px | Success operations |
| Read-Only | Gray | `#F5F5F5` | 1px | Read-only view |
| **Bug Fix Critical** | Yellow | `#FFF9C4` | **3px RED** | Check $canEdit |
| **Bug Fix Applied** | Gray | `#F5F5F5` | **3px RED** | Show Read-Only |
| **Bug Fix Trigger** | Green | `#C8E6C9` | **3px RED** | Update Status |

---

## 📐 Layout Recommendations

### Swimlane Width:
- Hima: 300px
- Sistem: 400px (wider to accommodate longer text)

### Node Spacing:
- Vertical: 80px between nodes
- Horizontal: 120px between swimlanes

### Font Sizes:
- Swimlane Title: 16pt Bold
- Node Text: 10pt Regular
- Bug Fix Annotations: 9pt Bold Red
- Edge Labels: 9pt Regular

### Special Styling for Bug Fix Nodes:
- Border: 3px solid `#C62828` (Red)
- Shadow: Drop shadow 4px 4px 8px rgba(198, 40, 40, 0.3)
- Font: Bold for node titles

---

## ✅ Import Steps

### Method 1: Lucidchart AI with Simplified Prompt ⭐ (RECOMMENDED)
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **"⚡ Simplified Prompt"** di atas
5. Paste ke AI prompt box
6. Click "Generate"
7. **Penting**: Manually add 3 bug fix annotations setelah generate
8. Apply RED 3px borders to bug fix nodes

### Method 2: Lucidchart AI with Detailed Prompt
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **"Lucidchart AI Prompt (VERTICAL Layout + Bug Fix - Detailed)"**
5. Paste ke AI prompt box
6. Click "Generate"
7. **Note**: More comprehensive dengan bug fix context

### Method 3: CSV Import (Recommended)
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari **"Detailed Lucidchart AI Prompt (With Bug Context)"**
5. Paste ke AI prompt box
6. Click "Generate"
7. **Manually add bug fix annotations** (3 text boxes)
8. **Adjust borders** for critical nodes (3px red)
9. Review dan adjust spacing

### Method 2: CSV Import + Manual Styling
1. Buka Lucidchart.com → Login
2. Create New → Import Data → CSV
3. Upload `activity-laporan-nodes.csv`
4. Map columns: Id → Id, Name → Text, Shape → Shape, Container → Container
5. Upload `activity-laporan-connections.csv`
6. Map columns: Source → Source, Destination → Target, Label → Text, Color → Color
7. Apply swimlane layout
8. **Manually apply colors from CSV columns**
9. **Add 3 bug fix annotation text boxes**
10. **Adjust critical node borders to 3px**

### Method 3: Manual Draw (Full Control)
1. Gunakan **Lucidchart AI Prompt** sebagai reference
2. Draw swimlanes secara manual (2 columns)
3. Add shapes sesuai flow dari CSV
4. Connect dengan arrows (colors dari CSV)
5. **Add bug fix highlights:**
   - Red 3px border for: check_canedit, show_readonly, update_status
   - Add 3 annotation text boxes
6. Apply all styling sesuai color scheme table

---

## 🔧 Post-Import Adjustments

Setelah import, lakukan penyesuaian berikut:

### 1. Alignment & Spacing
- Align nodes dalam swimlane (center-aligned)
- Adjust vertical spacing: 80px between nodes
- Adjust horizontal spacing: 120px between lanes

### 2. Bug Fix Highlights
- **Check $canEdit node**: 
  - Border: 3px solid red (`#C62828`)
  - Add drop shadow
  - Make title bold
  
- **Show Read-Only node**:
  - Border: 3px solid red
  - Add text annotation to the right
  
- **Update Status node**:
  - Border: 3px solid red
  - Fill: Light green (`#C8E6C9`)
  - Add text annotation below

### 3. Add Annotations
Place 3 text boxes (white background, red border) with bug fix documentation:
1. Top-right corner: "BUG FIX SUMMARY"
2. Near "Check $canEdit": Annotation 1
3. Near "Update Status": Annotation 3

### 4. Visual Enhancements
- Add icons:
  - 📁 untuk upload LPJ
  - ✅ untuk validation success
  - ❌ untuk errors
  - 🐛 untuk bug fix nodes
  - 💾 untuk save/update
- Format text: Bold untuk critical labels
- Adjust arrow routing untuk clarity

### 5. Legend (Add at Bottom)
```
┌─────────────────────────────────┐
│  LEGEND                         │
├─────────────────────────────────┤
│  ⬜ Normal Process              │
│  🟨 Decision Point              │
│  🟥 Error State                 │
│  🟩 Success State               │
│  ⬛ Read-Only View              │
│  🔴 BUG FIX RELATED (Red Border)│
└─────────────────────────────────┘
```

---

## 🧪 Validation Checklist

Setelah selesai membuat diagram, verifikasi:

- [ ] 2 swimlanes visible (Hima | Sistem)
- [ ] All nodes from CSV imported
- [ ] All connections from CSV imported
- [ ] Colors applied correctly
- [ ] **3 bug fix nodes have red 3px border**
- [ ] **3 annotation text boxes added**
- [ ] Start node green, End node red
- [ ] Decision nodes yellow
- [ ] Error nodes red fill
- [ ] Success nodes green fill
- [ ] Arrows properly routed (no overlap)
- [ ] Text readable (10pt minimum)
- [ ] Legend added at bottom
- [ ] Spacing consistent (80px vertical)

---

## 📝 Notes

### Bug Fix Documentation Strategy:
1. **Visual Highlight**: Red borders (3px) immediately draw attention
2. **Contextual Annotations**: Explain WHY it's a bug and HOW it's fixed
3. **Before/After Comparison**: Clear in annotations
4. **Traceability**: Each bug fix node is traceable to code change

### Best Practices:
- Keep annotations concise (max 5 lines)
- Use bold text for key terms ($canEdit, status, 'dikirim')
- Color-code annotations (red background for critical info)
- Position annotations near relevant nodes (don't crowd the diagram)

### File Naming:
- Lucidchart: `Activity_Submit_Laporan_BugFix_Iterasi2.lucidchart`
- Export PNG: `activity-laporan-bugfix-iterasi2.png`
- Export PDF: `activity-laporan-bugfix-iterasi2.pdf`

---

## 🎓 Academic Value

Diagram ini menunjukkan:
1. **Problem Identification**: Bug teridentifikasi dengan jelas
2. **Root Cause Analysis**: Kondisi logic yang salah
3. **Solution Implementation**: Check $canEdit yang tepat
4. **Impact Assessment**: Aksi card visibility controlled
5. **Testing Strategy**: Before/After comparison

Cocok untuk:
- Dokumentasi skripsi (BAB 4: Implementasi & Testing)
- Presentasi sidang (slide Bug Fix)
- Portfolio development (problem-solving skills)

---

**Generated**: 3 Juni 2026  
**Format**: Lucidchart AI + CSV + Bug Documentation  
**Compatibility**: Lucidchart v3.x+  
**Bug Fix**: Critical logic error documented dan visualized
