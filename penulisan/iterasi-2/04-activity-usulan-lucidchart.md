# Activity Diagram - Kelola Usulan Kegiatan (Lucidchart Format)

## 📋 Overview

Activity Diagram untuk **Kelola Usulan Kegiatan (Tambah/Edit Usulan)** dalam format Lucidchart AI, sesuai dengan desain existing diagram.

**Cara Import ke Lucidchart**:
1. Buka Lucidchart → New Document → Blank Document
2. Klik "Import Data" → "Lucidchart AI"
3. Copy-paste text prompt di bawah (⚡ **Simplified Prompt recommended**)
4. Klik "Generate Diagram"

**Which Prompt to Use?**

| Prompt Type | Best For | Pros | Cons |
|-------------|----------|------|------|
| **⚡ Simplified** | Quick generation | Fast, matches existing diagram style | Need manual color refinement |
| **🤖 Detailed** | Complete specification | All nodes with exact text | May be complex for AI |
| **📝 Manual Guide** | Perfect match | Exact replica of existing diagram | Most time-consuming |

---

## ⚡ Simplified Prompt (Recommended - Matches Existing Style)

```
Create a vertical swimlane activity diagram with 2 lanes for usulan kegiatan management:

LAYOUT:
- 2 vertical columns side-by-side (NOT horizontal)
- Left: "HIMA" | Right: "Sistem"
- Flow: top to bottom
- Style: Clean, minimal, similar to standard UML

HIMA LANE (LEFT):
1. Start (oval, blue)
2. Memilih menu Usulan Kegiatan (rectangle, light blue)
3. Mengklik tombol Tambah atau Revisi Usulan (rectangle, light blue)
4. Melengkapi data usulan (rectangle, light blue)
5. Mengklik tombol Simpan (rectangle, light blue)
6. End (oval, blue)

SISTEM LANE (RIGHT):
1. Menyaring data (rectangle, light blue)
2. Menampilkan daftar usulan aktif (data Ditolak disembunyikan) (rectangle, light blue)
3. Menampilkan formulir draf usulan (rectangle, light blue)
4. Memvalidasi kelengkapan data usulan (rectangle, light blue)
5. Apakah data valid & lengkap? (diamond, pink/magenta)
   - Branch "Tidak" → Menampilkan pesan error
   - Branch "Ya" → Continue to save
6. Menampilkan pesan error (rectangle, light blue) → loops back to formulir
7. Menyimpan usulan ke database (rectangle, light blue)
8. Mengubah status usulan kegiatan (rectangle, light blue)
9. End (oval, blue)

CONNECTIONS:
- Horizontal arrows between HIMA and Sistem lanes
- Vertical arrows within each lane
- Error path: "Apakah valid?" (Tidak) → "Menampilkan pesan error" → back to "Menampilkan formulir"
- Success path: "Apakah valid?" (Ya) → "Menyimpan usulan" → "Mengubah status" → End

COLORS:
- Swimlane backgrounds: Light gray or white
- All rectangles: Light blue (#B3D9FF or similar)
- Decision diamond: Pink/Magenta (#FF69B4 or #FF1493)
- Start/End ovals: Blue (#1E90FF)
- Arrows: Black, simple lines

STYLE NOTES:
- Clean, minimal design
- All process boxes same color (light blue)
- Only 1 decision point (pink diamond)
- Simple black arrows
- Professional, clean layout
```

---

## 🤖 Lucidchart AI Prompt (Detailed - Exact Match)

```
Create a UML Activity Diagram with VERTICAL SWIMLANES matching this exact specification:

CRITICAL LAYOUT REQUIREMENTS:
- Orientation: VERTICAL swimlanes (2 columns side-by-side, NOT horizontal)
- Swimlane 1 (LEFT): "HIMA"
- Swimlane 2 (RIGHT): "Sistem"
- Flow direction: TOP to BOTTOM within each swimlane
- Clean, minimal style - no excessive decoration

SHAPE SPECIFICATIONS:
- Start/End: Rounded oval (pill shape)
- Process: Rectangle with slightly rounded corners
- Decision: Diamond shape (only ONE in this diagram)
- Arrows: Simple directed arrows, black color

SWIMLANE 1 (LEFT) - HIMA:
1. [Terminator] Start (blue oval, #1E90FF)
2. [Process] "Memilih menu Usulan Kegiatan" (light blue rectangle, #B3D9FF)
3. [Process] "Mengklik tombol Tambah atau Revisi Usulan" (light blue rectangle, #B3D9FF)
4. [Process] "Melengkapi data usulan" (light blue rectangle, #B3D9FF)
5. [Process] "Mengklik tombol Simpan" (light blue rectangle, #B3D9FF)
6. [Terminator] End (blue oval, #1E90FF)

SWIMLANE 2 (RIGHT) - Sistem:
1. [Process] "Menyaring data" (light blue rectangle, #B3D9FF)
2. [Process] "Menampilkan daftar usulan aktif (data Ditolak disembunyikan)" (light blue rectangle, #B3D9FF)
3. [Process] "Menampilkan formulir draf usulan" (light blue rectangle, #B3D9FF)
4. [Process] "Memvalidasi kelengkapan data usulan" (light blue rectangle, #B3D9FF)
5. [Decision] "Apakah data valid & lengkap?" (pink diamond, #FF69B4 or #FF1493)
   - Branch "Tidak" (down-left)
   - Branch "Ya" (down-right)
6. [Process] "Menampilkan pesan error" (light blue rectangle, #B3D9FF) - from "Tidak" branch
7. [Process] "Menyimpan usulan ke database" (light blue rectangle, #B3D9FF) - from "Ya" branch
8. [Process] "Mengubah status usulan kegiatan" (light blue rectangle, #B3D9FF)
9. [Terminator] End (blue oval, #1E90FF)

CROSS-SWIMLANE CONNECTIONS (horizontal arrows HIMA ↔ Sistem):
- Start (Hima) → Menyaring data (Sistem)
- Menyaring data (Sistem) → Memilih menu (Hima)
- Mengklik tombol Tambah (Hima) → Menampilkan formulir (Sistem)
- Melengkapi data (Hima) → Memvalidasi kelengkapan (Sistem)
- Mengklik tombol Simpan (Hima) → Memvalidasi kelengkapan (Sistem)
- Mengubah status (Sistem) → End (Hima)

WITHIN-SWIMLANE CONNECTIONS (vertical arrows):
HIMA:
- Start → Memilih menu
- Memilih menu → Mengklik tombol Tambah
- Mengklik tombol Tambah → Melengkapi data
- Melengkapi data → Mengklik tombol Simpan
- Mengklik tombol Simpan → End

Sistem:
- Menyaring data → Menampilkan daftar
- Menampilkan daftar → Menampilkan formulir
- Menampilkan formulir → Memvalidasi kelengkapan
- Memvalidasi kelengkapan → Apakah valid?
- Apakah valid? → "Tidak" → Menampilkan pesan error
- Menampilkan pesan error → Menampilkan formulir (loop back)
- Apakah valid? → "Ya" → Menyimpan usulan
- Menyimpan usulan → Mengubah status
- Mengubah status → End

COLOR SCHEME (Exact Match):
- HIMA swimlane background: White or very light gray (#F9F9F9)
- Sistem swimlane background: White or very light gray (#F9F9F9)
- All process rectangles: Light blue (#B3D9FF or #ADD8E6)
- Decision diamond: Pink/Magenta (#FF69B4 or #FF1493)
- Start/End ovals: Blue (#1E90FF or #4169E1)
- All borders: Medium blue (#4682B4)
- Arrows: Black (#000000)
- Text: Black (#000000)

LAYOUT SPECIFICATIONS:
- Position swimlanes SIDE-BY-SIDE (vertical columns)
- Each swimlane width: 280-320px
- Vertical spacing between nodes: 60-80px
- Horizontal spacing between swimlanes: 80-100px
- All nodes center-aligned within their swimlane
- Arrows: straight or minimal curves, avoid overlaps

STYLE REQUIREMENTS:
- Clean, professional appearance
- Consistent node sizes within each type
- Clear, readable text (10-11pt font)
- Minimal decoration - focus on clarity
- Single decision point only (pink diamond)
- All process boxes same color (no green/red highlights except diamond)
```

---

## 📝 Manual Creation Guide (Exact Replica)

**Untuk membuat diagram yang persis sama dengan referensi:**

### Step 1: Setup Vertical Swimlanes
1. Buka Lucidchart → Blank Document
2. Drag "Swimlane" shape dari left panel
3. **PENTING**: Pilih **"Vertical Cross-Functional"** (NOT horizontal)
4. Klik swimlane → Properties → Set to 2 lanes
5. Rename:
   - Lane 1 (LEFT): "HIMA"
   - Lane 2 (RIGHT): "Sistem"
6. Set background colors:
   - Both: White (#FFFFFF) atau very light gray (#F9F9F9)
   - NO colored backgrounds (berbeda dari proposal/laporan)

### Step 2: Add UML Shapes
**Dari Shape Library → UML:**
- **Terminator** (oval/pill): untuk Start dan End
- **Process** (rounded rectangle): untuk semua activities
- **Decision** (diamond): HANYA SATU untuk validation

### Step 3: Build HIMA Swimlane (LEFT column)

**Tambahkan dari atas ke bawah:**

1. **Terminator** (#1E90FF blue): "Start"
2. **Process** (#B3D9FF light blue): "Memilih menu Usulan Kegiatan"
3. **Process** (#B3D9FF light blue): "Mengklik tombol Tambah atau Revisi Usulan"
4. **Process** (#B3D9FF light blue): "Melengkapi data usulan"
5. **Process** (#B3D9FF light blue): "Mengklik tombol Simpan"
6. **Terminator** (#1E90FF blue): "End"

**Catatan:**
- Semua process boxes warna SAMA (light blue)
- TIDAK ada warna hijau/merah/kuning
- Border: medium blue (#4682B4), 2px

### Step 4: Build Sistem Swimlane (RIGHT column)

**Tambahkan dari atas ke bawah:**

1. **Process** (#B3D9FF): "Menyaring data"
2. **Process** (#B3D9FF): "Menampilkan daftar usulan aktif (data Ditolak disembunyikan)"
   - Text agak panjang, sesuaikan ukuran box
3. **Process** (#B3D9FF): "Menampilkan formulir draf usulan"
4. **Process** (#B3D9FF): "Memvalidasi kelengkapan data usulan"
5. **Decision** (#FF69B4 pink/magenta): "Apakah data valid & lengkap?"
   - Ini SATU-SATUNYA diamond dalam diagram
   - Warna pink/magenta yang mencolok
6. **Process** (#B3D9FF): "Menampilkan pesan error"
   - Positioned below-left dari diamond
7. **Process** (#B3D9FF): "Menyimpan usulan ke database"
   - Positioned below-right dari diamond
8. **Process** (#B3D9FF): "Mengubah status usulan kegiatan"
9. **Terminator** (#1E90FF blue): "End"

**Catatan:**
- Semua process boxes warna SAMA (light blue #B3D9FF)
- HANYA decision diamond yang berwarna berbeda (pink)
- Border semua: medium blue, 2px

### Step 5: Connect Shapes

**Koneksi VERTIKAL dalam HIMA (top to bottom):**
```
Start
  ↓
Memilih menu Usulan Kegiatan
  ↓ (keluar ke Sistem, kembali dari Sistem)
Mengklik tombol Tambah atau Revisi Usulan
  ↓ (keluar ke Sistem)
Melengkapi data usulan
  ↓
Mengklik tombol Simpan
  ↓ (keluar ke Sistem, kembali dari Sistem)
End
```

**Koneksi VERTIKAL dalam Sistem (top to bottom):**
```
Menyaring data
  ↓
Menampilkan daftar usulan aktif
  ↓
Menampilkan formulir draf usulan ←─────┐ (loop dari error)
  ↓                                     │
Memvalidasi kelengkapan data usulan    │
  ↓                                     │
Apakah data valid & lengkap?           │
  ├─ Tidak ──→ Menampilkan pesan error ┘
  └─ Ya ────→ Menyimpan usulan ke database
              ↓
              Mengubah status usulan kegiatan
              ↓
              End
```

**Koneksi HORIZONTAL (cross-swimlane):**
```
Start (Hima) ────────────────────→ Menyaring data (Sistem)

Menyaring data (Sistem) ─────────→ Memilih menu (Hima)

Mengklik tombol Tambah (Hima) ───→ Menampilkan formulir (Sistem)

Mengklik tombol Simpan (Hima) ───→ Memvalidasi kelengkapan (Sistem)

Mengubah status (Sistem) ────────→ End (Hima)
```

### Step 6: Apply Exact Colors

**Color Palette:**

| Element | Fill Color | Hex Code | Border Color | Border Width |
|---------|------------|----------|--------------|--------------|
| HIMA swimlane | White/Light gray | #FFFFFF or #F9F9F9 | Light gray | 1px |
| Sistem swimlane | White/Light gray | #FFFFFF or #F9F9F9 | Light gray | 1px |
| All Process boxes | Light blue | #B3D9FF or #ADD8E6 | Medium blue #4682B4 | 2px |
| Decision diamond | Pink/Magenta | #FF69B4 or #FF1493 | Magenta #C71585 | 2px |
| Start/End ovals | Blue | #1E90FF or #4169E1 | Dark blue #0047AB | 2px |
| All arrows | Black | #000000 | - | 1-2px |
| All text | Black | #000000 | - | - |

**Important:**
- NO green boxes (tidak ada success states)
- NO red boxes (tidak ada error states selain loop)
- NO yellow boxes (tidak ada warnings)
- SEMUA process boxes warna SAMA (light blue)
- HANYA decision diamond yang berwarna pink

### Step 7: Styling Details

**Text Formatting:**
- Font: Arial atau Helvetica
- Size: 10-11pt untuk node text
- Size: 9pt untuk arrow labels
- Weight: Regular (NOT bold, except swimlane titles)
- Alignment: Center dalam box

**Node Sizing:**
- Process boxes: 180-220px width, auto height
- Decision diamond: 150-180px width/height
- Terminators: 120-140px width, 40-50px height

**Spacing:**
- Vertical between nodes: 60-80px
- Horizontal between swimlanes: 80-100px
- Margin from swimlane border: 20-30px

**Arrows:**
- Type: Simple directed arrows (→)
- Style: Straight or minimal curves
- Color: Black (#000000)
- Width: 1-2px
- Labels: "Ya", "Tidak" untuk decision branches

### Step 8: Final Polish

**Alignment:**
- Center-align all nodes within their swimlane
- Align decision diamond slightly offset untuk branch clarity
- Make sure error loop path is clear

**Arrow Routing:**
- Horizontal arrows: straight across
- Vertical arrows: straight down
- Loop back: curved arrow dari error ke formulir
- NO arrow overlaps

**Validation Checklist:**
- [ ] 2 vertical swimlanes (HIMA left, Sistem right)
- [ ] 6 nodes in HIMA (Start, 4 processes, End)
- [ ] 9 nodes in Sistem (7 processes, 1 diamond, End)
- [ ] All processes light blue (#B3D9FF)
- [ ] Only decision is pink diamond
- [ ] Error loop exists (Tidak → error → back to form)
- [ ] All horizontal connections correct
- [ ] Clean, minimal style (no extra decorations)

---

## 📊 CSV Format (Alternative Import)

### File: activity-usulan-nodes.csv

```csv
Id,Name,Shape,Container,Color,BorderColor,BorderWidth
start_hima,Start,Terminator,HIMA,#1E90FF,#0047AB,2
menu,Memilih menu Usulan Kegiatan,Process,HIMA,#B3D9FF,#4682B4,2
klik_tambah,Mengklik tombol Tambah atau Revisi Usulan,Process,HIMA,#B3D9FF,#4682B4,2
lengkapi,Melengkapi data usulan,Process,HIMA,#B3D9FF,#4682B4,2
klik_simpan,Mengklik tombol Simpan,Process,HIMA,#B3D9FF,#4682B4,2
end_hima,End,Terminator,HIMA,#1E90FF,#0047AB,2
filter,Menyaring data,Process,Sistem,#B3D9FF,#4682B4,2
tampil_list,Menampilkan daftar usulan aktif (data Ditolak disembunyikan),Process,Sistem,#B3D9FF,#4682B4,2
tampil_form,Menampilkan formulir draf usulan,Process,Sistem,#B3D9FF,#4682B4,2
validasi,Memvalidasi kelengkapan data usulan,Process,Sistem,#B3D9FF,#4682B4,2
decision_valid,Apakah data valid & lengkap?,Decision,Sistem,#FF69B4,#C71585,2
error_msg,Menampilkan pesan error,Process,Sistem,#B3D9FF,#4682B4,2
save_db,Menyimpan usulan ke database,Process,Sistem,#B3D9FF,#4682B4,2
update_status,Mengubah status usulan kegiatan,Process,Sistem,#B3D9FF,#4682B4,2
end_sistem,End,Terminator,Sistem,#1E90FF,#0047AB,2
```

### File: activity-usulan-connections.csv

```csv
Source,Destination,Label,Color
start_hima,filter,,#000000
filter,menu,,#000000
menu,klik_tambah,,#000000
klik_tambah,tampil_form,,#000000
tampil_form,lengkapi,,#000000
lengkapi,klik_simpan,,#000000
klik_simpan,validasi,,#000000
filter,tampil_list,,#000000
tampil_list,tampil_form,,#000000
tampil_form,validasi,,#000000
validasi,decision_valid,,#000000
decision_valid,error_msg,Tidak,#000000
decision_valid,save_db,Ya,#000000
error_msg,tampil_form,,#000000
save_db,update_status,,#000000
update_status,end_hima,,#000000
end_hima,end_sistem,,#000000
```

---

## 🎨 Color Reference (Exact Match)

### Primary Colors:
```
Light Blue (Process boxes):  #B3D9FF or #ADD8E6
Pink/Magenta (Decision):     #FF69B4 or #FF1493
Blue (Start/End):            #1E90FF or #4169E1
Black (Arrows & Text):       #000000
```

### Border Colors:
```
Medium Blue (Process border): #4682B4
Magenta (Decision border):    #C71585
Dark Blue (Terminator border): #0047AB
```

### Background Colors:
```
Swimlane backgrounds: #FFFFFF (white) or #F9F9F9 (very light gray)
```

---

## 📐 Layout Specifications

**Swimlane Dimensions:**
```
┌─────────────────────────────────────────┐
│  HIMA (280px)   │   Sistem (300px)     │
├─────────────────┼──────────────────────┤
│                 │                       │
│  User actions   │  System processes    │
│  6 nodes        │  9 nodes             │
│  Simple flow    │  1 decision point    │
│                 │  Error loop          │
└─────────────────┴──────────────────────┘
```

**Node Spacing:**
- Vertical: 60-80px between nodes
- Horizontal: 80-100px between swimlanes
- Margin: 20-30px from swimlane borders

**Font Specifications:**
- Swimlane titles: 14-16pt Bold
- Node text: 10-11pt Regular
- Arrow labels: 9pt Regular
- Font family: Arial, Helvetica, or similar sans-serif

---

## ✅ Import Steps

### Method 1: Lucidchart AI with Simplified Prompt ⭐ (RECOMMENDED)
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **"⚡ Simplified Prompt"** di atas
5. Paste ke AI prompt box
6. Click "Generate"
7. **Manual adjustment**: Apply exact colors (all boxes light blue, only diamond pink)
8. **Time**: 15-20 minutes total

### Method 2: Lucidchart AI with Detailed Prompt
1. Buka Lucidchart.com → Login
2. Create New → Blank Document
3. Click "Lucidchart AI" button (top right)
4. Copy prompt dari section **"🤖 Detailed Prompt"**
5. Paste ke AI prompt box
6. Click "Generate"
7. **Note**: More comprehensive, should match exactly
8. **Time**: 10-15 minutes (if AI works well)

### Method 3: CSV Import + Manual Styling
1. Buka Lucidchart.com → Login
2. Create New → Import Data → CSV
3. Upload `activity-usulan-nodes.csv`
4. Map columns: Id → Id, Name → Text, Shape → Shape, Container → Container
5. Upload `activity-usulan-connections.csv`
6. Map columns: Source → Source, Destination → Target, Label → Text
7. **Manually apply colors** from CSV Color columns
8. Adjust layout and spacing
9. **Time**: 25-30 minutes

### Method 4: Full Manual Creation (Perfect Match)
1. Follow **Manual Creation Guide** (Step 1-8 above)
2. Draw swimlanes: Vertical Cross-Functional
3. Add all shapes with exact colors
4. Connect with arrows
5. Apply exact styling
6. **Time**: 35-45 minutes
7. **Best for**: Exact replica of reference diagram

---

## 💡 Quick Tips for Exact Match

### Color Consistency:
- ✅ ALL process boxes: same light blue (#B3D9FF)
- ✅ ONLY decision diamond: pink/magenta (#FF69B4)
- ❌ NO green/red/yellow boxes
- ❌ NO colored swimlane backgrounds

### Layout:
- ✅ Vertical swimlanes (side-by-side columns)
- ✅ HIMA on left, Sistem on right
- ✅ Clean, minimal style
- ❌ NO horizontal layout

### Decision Point:
- ✅ Only ONE diamond (pink)
- ✅ "Tidak" branch goes to error message
- ✅ Error loops back to form
- ✅ "Ya" branch continues to save

### Error Handling:
- ✅ Loop: Tidak → Error → back to Form
- ✅ Arrow curves back clearly
- ❌ NO dead ends

### Time-Saving:
1. Start with Simplified Prompt (fastest generation)
2. Generate diagram
3. Apply color scheme manually (5 minutes)
4. Adjust spacing (5 minutes)
5. Done! Total: ~15-20 minutes

---

## 🔧 Post-Import Adjustments

**After generating from AI or CSV:**

1. **Color Check** (5 minutes):
   - [ ] All processes: #B3D9FF (light blue)
   - [ ] Decision diamond: #FF69B4 (pink)
   - [ ] Start/End: #1E90FF (blue)
   - [ ] Borders: medium blue (#4682B4)

2. **Layout Adjustment** (5 minutes):
   - [ ] Vertical alignment within lanes
   - [ ] 60-80px spacing between nodes
   - [ ] Error loop clearly visible

3. **Connection Check** (3 minutes):
   - [ ] All horizontal arrows correct
   - [ ] Error loop back to form
   - [ ] Decision branches labeled (Ya/Tidak)

4. **Style Polish** (2 minutes):
   - [ ] Text center-aligned
   - [ ] Font size consistent (10-11pt)
   - [ ] No overlapping arrows

**Total adjustment time**: ~15 minutes

---

## 🧪 Validation Checklist

**Sebelum export, pastikan:**

- [ ] Layout: 2 vertical swimlanes (HIMA left, Sistem right)
- [ ] HIMA: 6 nodes (Start, 4 processes, End)
- [ ] Sistem: 9 nodes (7 processes, 1 diamond, End)
- [ ] All process boxes: light blue (#B3D9FF)
- [ ] Only decision: pink diamond (#FF69B4)
- [ ] Start/End: blue ovals (#1E90FF)
- [ ] Error loop exists: Tidak → Error → Form
- [ ] Success path: Ya → Save → Update Status → End
- [ ] All cross-swimlane arrows correct
- [ ] No overlapping arrows
- [ ] Clean, professional appearance
- [ ] Text readable (10-11pt)
- [ ] Matches reference diagram style

---

## 📝 Comparison with Reference

**Similarities with existing diagram:**
- ✅ Vertical swimlanes (HIMA | Sistem)
- ✅ All process boxes same color (light blue)
- ✅ Only decision is pink diamond
- ✅ Clean, minimal style
- ✅ Simple black arrows
- ✅ Error loop back to form

**Differences from Proposal/Laporan diagrams:**
- ❌ NO file uploads (simpler flow)
- ❌ NO multiple decision points
- ❌ NO green/red success/error highlights
- ❌ NO colored swimlane backgrounds
- ✅ Single validation point only
- ✅ Simpler CRUD operation

---

## 🎓 Academic Value

**Untuk Skripsi BAB 3 (Analisis & Perancangan):**
- ✅ Menunjukkan flow CRUD usulan kegiatan
- ✅ Validation logic yang clear
- ✅ Error handling dengan loop
- ✅ User-system interaction pattern

**Untuk Dokumentasi:**
- ✅ Clean, professional diagram
- ✅ Easy to understand flow
- ✅ Consistent dengan diagram lain (swimlane vertical)
- ✅ Suitable untuk presentasi sidang

---

## 📁 Export Recommendations

**File naming:**
- Lucidchart: `Activity_Kelola_Usulan_Kegiatan_Iterasi2.lucidchart`
- PNG: `activity-usulan-kegiatan-iterasi2.png` (300 DPI)
- PDF: `activity-usulan-kegiatan-iterasi2.pdf` (vector)

**Export settings:**
- Format: PNG (for Word) or PDF (for print)
- Resolution: 300 DPI minimum
- Size: Fit to page or custom (A4 landscape)
- Background: Transparent or white

---

**Generated**: 5 Juni 2026  
**Format**: Lucidchart AI + CSV + Manual Guide  
**Compatibility**: Lucidchart v3.x+  
**Based on**: Reference diagram (Kelola Usulan Kegiatan)
