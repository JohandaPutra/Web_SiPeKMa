# Activity Diagram - Submit Usulan untuk Laporan (Lucidchart Format)

## 📋 Overview

Activity Diagram untuk **Submit Usulan Kegiatan untuk menjadi Laporan** dalam format Lucidchart AI, sesuai dengan desain existing diagram (clean, minimal style).

**Cara Import ke Lucidchart**:
1. Buka Lucidchart → New Document → Blank Document
2. Klik "Import Data" → "Lucidchart AI"
3. Copy-paste text prompt di bawah (⚡ **Simplified Prompt recommended**)
4. Klik "Generate Diagram"

**Which Prompt to Use?**

| Prompt Type | Best For | Pros | Cons |
|-------------|----------|------|------|
| **⚡ Simplified** | Quick generation | Fast, matches existing style | Need manual color refinement |
| **🤖 Detailed** | Complete specification | All nodes with exact text | May be complex for AI |
| **📝 Manual Guide** | Perfect match | Exact replica | Most time-consuming |

---

## ⚡ Simplified Prompt (Recommended - Clean Style)

```
Create a vertical swimlane activity diagram with 2 lanes for submitting usulan as laporan:

LAYOUT:
- 2 vertical columns side-by-side (NOT horizontal)
- Left: "HIMA" | Right: "Sistem"
- Flow: top to bottom
- Style: Clean, minimal, similar to standard UML

HIMA LANE (LEFT):
1. Start (oval, blue)
2. Membuka halaman detail usulan (rectangle, light blue)
3. Mengklik tombol Ajukan sebagai Laporan (rectangle, light blue)
4. Menunggu proses submit (rectangle, light blue)
5. Melihat notifikasi hasil (rectangle, light blue)
6. End (oval, blue)

SISTEM LANE (RIGHT):
1. Menampilkan detail usulan (rectangle, light blue)
2. Memvalidasi tahap usulan (rectangle, light blue)
3. Apakah tahap = proposal? (diamond, pink/magenta)
   - Branch "Tidak" → Menampilkan error
   - Branch "Ya" → Continue validation
4. Menampilkan pesan error: Tahap harus proposal (rectangle, light blue)
5. Memvalidasi status usulan (rectangle, light blue)
6. Apakah status = disetujui? (diamond, pink/magenta)
   - Branch "Tidak" → Menampilkan error status
   - Branch "Ya" → Continue to submit
7. Menampilkan pesan error: Proposal harus disetujui dulu (rectangle, light blue)
8. Mengubah tahap usulan menjadi 'laporan' (rectangle, light blue)
9. Mengubah status menjadi 'draft' (rectangle, light blue)
10. Menyimpan perubahan ke database (rectangle, light blue)
11. Mengirim notifikasi sukses (rectangle, light blue)
12. End (oval, blue)

CONNECTIONS:
- Horizontal arrows between HIMA and Sistem lanes
- Vertical arrows within each lane
- Error paths return to display error
- Success path continues to tahap/status update

COLORS:
- Swimlane backgrounds: Light gray or white
- All rectangles: Light blue (#B3D9FF or similar)
- Decision diamonds: Pink/Magenta (#FF69B4 or #FF1493)
- Start/End ovals: Blue (#1E90FF)
- Arrows: Black, simple lines

STYLE NOTES:
- Clean, minimal design
- All process boxes same color (light blue)
- Only 2 decision points (pink diamonds)
- Simple black arrows
- Professional, clean layout
```

---

## 🤖 Lucidchart AI Prompt (Detailed - Exact Match)

```
Create a UML Activity Diagram with VERTICAL SWIMLANES for submitting usulan as laporan:

CRITICAL LAYOUT REQUIREMENTS:
- Orientation: VERTICAL swimlanes (2 columns side-by-side, NOT horizontal)
- Swimlane 1 (LEFT): "HIMA"
- Swimlane 2 (RIGHT): "Sistem"
- Flow direction: TOP to BOTTOM within each swimlane
- Clean, minimal style - no excessive decoration

SHAPE SPECIFICATIONS:
- Start/End: Rounded oval (pill shape)
- Process: Rectangle with slightly rounded corners
- Decision: Diamond shape (TWO in this diagram)
- Arrows: Simple directed arrows, black color

SWIMLANE 1 (LEFT) - HIMA:
1. [Terminator] Start (blue oval, #1E90FF)
2. [Process] "Membuka halaman detail usulan" (light blue, #B3D9FF)
3. [Process] "Mengklik tombol Ajukan sebagai Laporan" (light blue, #B3D9FF)
4. [Process] "Menunggu proses submit" (light blue, #B3D9FF)
5. [Process] "Melihat notifikasi hasil" (light blue, #B3D9FF)
6. [Terminator] End (blue oval, #1E90FF)

SWIMLANE 2 (RIGHT) - Sistem:
1. [Process] "Menampilkan detail usulan" (light blue, #B3D9FF)
2. [Process] "Memvalidasi tahap usulan" (light blue, #B3D9FF)
3. [Decision] "Apakah tahap = proposal?" (pink, #FF69B4)
   - Branch "Tidak" → Error
   - Branch "Ya" → Continue
4. [Process] "Menampilkan pesan error: Tahap harus proposal" (light blue, #B3D9FF)
5. [Process] "Memvalidasi status usulan" (light blue, #B3D9FF)
6. [Decision] "Apakah status = disetujui?" (pink, #FF69B4)
   - Branch "Tidak" → Error
   - Branch "Ya" → Continue
7. [Process] "Menampilkan pesan error: Proposal harus disetujui dulu" (light blue, #B3D9FF)
8. [Process] "Mengubah tahap usulan menjadi 'laporan'" (light blue, #B3D9FF)
9. [Process] "Mengubah status menjadi 'draft'" (light blue, #B3D9FF)
10. [Process] "Menyimpan perubahan ke database" (light blue, #B3D9FF)
11. [Process] "Mengirim notifikasi sukses" (light blue, #B3D9FF)
12. [Terminator] End (blue oval, #1E90FF)

CROSS-SWIMLANE CONNECTIONS:
- Start (Hima) → Menampilkan detail (Sistem)
- Mengklik tombol Ajukan (Hima) → Memvalidasi tahap (Sistem)
- Mengirim notifikasi sukses (Sistem) → Melihat notifikasi (Hima)
- Menampilkan error (Sistem) → Melihat notifikasi (Hima)

WITHIN-SWIMLANE CONNECTIONS:
HIMA:
- Start → Membuka halaman
- Membuka halaman → Mengklik tombol
- Mengklik tombol → Menunggu proses
- Menunggu proses → Melihat notifikasi
- Melihat notifikasi → End

Sistem:
- Menampilkan detail → Memvalidasi tahap
- Memvalidasi tahap → Apakah proposal?
- Apakah proposal? → Tidak → Error tahap
- Apakah proposal? → Ya → Memvalidasi status
- Error tahap → Mengirim notifikasi
- Memvalidasi status → Apakah disetujui?
- Apakah disetujui? → Tidak → Error status
- Apakah disetujui? → Ya → Mengubah tahap
- Error status → Mengirim notifikasi
- Mengubah tahap → Mengubah status
- Mengubah status → Menyimpan ke database
- Menyimpan ke database → Mengirim notifikasi sukses
- Mengirim notifikasi sukses → End

COLOR SCHEME:
- All process rectangles: Light blue (#B3D9FF)
- Decision diamonds: Pink/Magenta (#FF69B4)
- Start/End ovals: Blue (#1E90FF)
- All borders: Medium blue (#4682B4)
- Arrows: Black (#000000)
- Text: Black (#000000)
- Swimlane backgrounds: White (#FFFFFF)

LAYOUT SPECIFICATIONS:
- Position swimlanes SIDE-BY-SIDE (vertical columns)
- Each swimlane width: 280-320px
- Vertical spacing between nodes: 60-80px
- All nodes center-aligned within their swimlane
```

---

## 📊 CSV Format

### File: activity-submit-usulan-laporan-nodes.csv

```csv
Id,Name,Shape,Container,Color,BorderColor,BorderWidth
start,Start,Terminator,HIMA,#1E90FF,#0047AB,2
buka,Membuka halaman detail usulan,Process,HIMA,#B3D9FF,#4682B4,2
klik_ajukan,Mengklik tombol Ajukan sebagai Laporan,Process,HIMA,#B3D9FF,#4682B4,2
tunggu,Menunggu proses submit,Process,HIMA,#B3D9FF,#4682B4,2
lihat_notif,Melihat notifikasi hasil,Process,HIMA,#B3D9FF,#4682B4,2
end_hima,End,Terminator,HIMA,#1E90FF,#0047AB,2
tampil,Menampilkan detail usulan,Process,Sistem,#B3D9FF,#4682B4,2
val_tahap,Memvalidasi tahap usulan,Process,Sistem,#B3D9FF,#4682B4,2
dec_proposal,Apakah tahap = proposal?,Decision,Sistem,#FF69B4,#C71585,2
err_tahap,Menampilkan pesan error: Tahap harus proposal,Process,Sistem,#B3D9FF,#4682B4,2
val_status,Memvalidasi status usulan,Process,Sistem,#B3D9FF,#4682B4,2
dec_disetujui,Apakah status = disetujui?,Decision,Sistem,#FF69B4,#C71585,2
err_status,Menampilkan pesan error: Proposal harus disetujui dulu,Process,Sistem,#B3D9FF,#4682B4,2
update_tahap,Mengubah tahap usulan menjadi laporan,Process,Sistem,#B3D9FF,#4682B4,2
update_status,Mengubah status menjadi draft,Process,Sistem,#B3D9FF,#4682B4,2
save_db,Menyimpan perubahan ke database,Process,Sistem,#B3D9FF,#4682B4,2
send_notif,Mengirim notifikasi sukses,Process,Sistem,#B3D9FF,#4682B4,2
end_sistem,End,Terminator,Sistem,#1E90FF,#0047AB,2
```

### File: activity-submit-usulan-laporan-connections.csv

```csv
Source,Destination,Label,Color
start,tampil,,#000000
tampil,buka,,#000000
buka,klik_ajukan,,#000000
klik_ajukan,val_tahap,,#000000
val_tahap,dec_proposal,,#000000
dec_proposal,err_tahap,Tidak,#000000
dec_proposal,val_status,Ya,#000000
err_tahap,send_notif,,#000000
val_status,dec_disetujui,,#000000
dec_disetujui,err_status,Tidak,#000000
dec_disetujui,update_tahap,Ya,#000000
err_status,send_notif,,#000000
update_tahap,update_status,,#000000
update_status,save_db,,#000000
save_db,send_notif,,#000000
send_notif,lihat_notif,,#000000
klik_ajukan,tunggu,,#000000
tunggu,lihat_notif,,#000000
lihat_notif,end_hima,,#000000
end_hima,end_sistem,,#000000
```

---

## 🎨 Color Reference

**Primary Colors:**
- Light Blue (ALL process boxes): #B3D9FF
- Pink/Magenta (decision diamonds): #FF69B4
- Blue (Start/End): #1E90FF
- Black (Arrows & Text): #000000

**Key Point:** Semua process boxes warna SAMA (light blue), hanya decision diamonds yang pink.

---

## 📝 Key Differences

**Submit Usulan → Laporan:**
- ✅ Validasi tahap: harus proposal
- ✅ Validasi status: harus disetujui
- ✅ 2 decision points (tahap + status)
- ✅ Error handling untuk kedua validasi
- ✅ Tahap update: proposal → laporan
- ✅ Status reset: disetujui → draft (untuk laporan baru)
- ✅ Simple submit flow tanpa file upload

**Dibandingkan dengan Upload Laporan (file 03):**
- ❌ NO file upload (hanya submit transition)
- ❌ NO file validations
- ✅ Lebih sederhana (tahap transition only)
- ✅ Fokus pada workflow progression

**Dibandingkan dengan Submit Proposal (file 05):**
- ✅ Similar structure (2 validations)
- ✅ Different validation criteria (tahap vs status)
- ✅ Different state transitions

---

**Generated**: 5 Juni 2026  
**Format**: Lucidchart AI + CSV  
**Compatibility**: Lucidchart v3.x+  
**Context**: Submit usulan untuk tahap laporan
