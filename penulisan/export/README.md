# Export Guidelines - UML Diagram

**Panduan lengkap untuk export diagram ke format yang siap dimasukkan ke laporan skripsi.**

---

## 🎯 Format yang Direkomendasikan

### **Untuk Laporan Digital (PDF)**
- **Format**: SVG atau PNG (300 DPI)
- **Resolusi**: Minimal 1920x1080 (landscape), 1080x1440 (portrait)
- **Alasan**: Tetap tajam saat di-zoom di PDF reader

### **Untuk Laporan Print**
- **Format**: PNG atau PDF (vector)
- **Resolusi**: 300 DPI minimum
- **Color Mode**: RGB (untuk print berwarna) atau Grayscale (print B&W)

---

## 📊 Export per Diagram

### **1. Use Case Diagram**

**Recommended Settings**:
- **Format**: SVG (scalable) atau PNG (300 DPI)
- **Size**: 1920 x 1200 px
- **Theme**: Default atau Forest (Mermaid)

**Cara Export**:

#### **Option A: Mermaid Live Editor**
1. Buka https://mermaid.live
2. Paste konten `01-use-case-diagram.mmd`
3. Tunggu diagram ter-render
4. Click **"Download"** di toolbar
5. Pilih format: **SVG** (recommended) atau **PNG**

**Export PNG dengan high quality**:
- Klik "Download PNG"
- Browser akan download dengan resolution default
- Untuk resolution lebih tinggi: Use browser zoom (Ctrl + "+" beberapa kali) sebelum download

#### **Option B: PlantUML Online**
1. Buka http://www.plantuml.com/plantuml/uml/
2. Paste konten `01-use-case-diagram.puml`
3. Diagram ter-render otomatis
4. Click **"PNG"** atau **"SVG"** di toolbar
5. Save image

**Pro tip**: PlantUML menghasilkan UML yang lebih formal/standard, cocok untuk reviewer yang strict dengan notasi UML.

---

### **2. Activity Diagram - Workflow Approval**

**Recommended Settings**:
- **Format**: PNG (300 DPI) atau PDF
- **Size**: 1920 x 1440 px (portrait, karena diagram vertikal)
- **Theme**: Plain/Default (untuk clarity)

**Cara Export**:
- Sama seperti Use Case Diagram
- **Important**: Untuk Activity Diagram yang panjang, split menjadi 2 halaman jika perlu:
  - Page 1: Flow dari Hima submit sampai Kaprodi review
  - Page 2: Flow dari Kaprodi review sampai Wadek approve

**Alternative**: Export sebagai PDF vector (PlantUML) untuk print quality terbaik.

---

### **3. Activity Diagram - Siklus 4 Tahapan**

**Recommended Settings**:
- **Format**: PNG atau PDF (vector)
- **Size**: 2400 x 1600 px (landscape, karena 4 sub-diagrams horizontal)
- **Layout**: Ensure all 4 tahapan visible tanpa ter-crop

**Cara Export**:
- Sama seperti diagram lainnya
- **Catatan**: Diagram ini lebih lebar, pastikan tidak ter-crop saat export

---

### **4. Class Diagram**

**Recommended Settings**:
- **Format**: PDF (vector) - PlantUML recommended
- **Size**: 2400 x 1600 px
- **Font**: Ensure readable (min 10pt)

**Cara Export**:

#### **PlantUML (Recommended untuk Class Diagram)**
1. Buka http://www.plantuml.com/plantuml/uml/
2. Paste konten `04-class-diagram.puml`
3. Click **"PDF"**  
4. Save PDF vector (perfect quality, scalable)

**Kenapa PDF untuk Class Diagram?**
- Banyak text (attributes, methods)
- Relationships dengan arrows yang detail
- PDF vector tetap tajam di zoom apapun

---

### **5. Sequence Diagram**

**Recommended Settings**:
- **Format**: PNG (300 DPI) atau SVG
- **Size**: 1920 x 1200 px
- **Layout**: Portrait (sequence diagram biasanya vertikal)

**Cara Export**:
- PlantUML online → Export PNG/SVG
- Untuk sequence yang panjang, consider split per phase

---

### **6. ERD (Entity Relationship Diagram)**

**Recommended Settings**:
- **Format**: PDF (vector) atau PNG (high res)
- **Size**: 2400 x 1600 px (banyak tables)
- **Layout**: Auto-arrange untuk spacing optimal

**Cara Export dari dbdiagram.io**:

1. **Import DBML**:
   - Buka https://dbdiagram.io/d
   - Click "Import" → "From DBML"
   - Paste konten `database-schema.dbml`
   - Click "Import"

2. **Auto-Layout**:
   - Diagram akan ter-generate otomatis
   - Jika layout kurang rapi, click "Auto Arrange"
   - Drag tables untuk adjust posisi

3. **Export**:
   - Click icon "Export" (top-right)
   - Pilih format:
     - **PDF** (recommended untuk print)
     - **PNG** (for digital, pilih resolution: Large / 300 DPI)
     - **SQL Script** (bonus: untuk regenerate database)

**Pro tip**: dbdiagram.io menghasilkan ERD paling clean dan professional.

---

## 🖼️ Naming Convention File Export

**Format**: `[XX]_[nama-diagram]_[format]_[resolution].ext`

**Examples**:
```
01_use-case-diagram_svg.svg
01_use-case-diagram_png_1920x1200.png
02_activity-approval_pdf.pdf
03_activity-tahapan_png_2400x1600.png
04_class-diagram_pdf.pdf
05_sequence-submit_png_1920x1200.png
06_sequence-revisi_svg.svg
07_erd_dbdiagram_pdf.pdf
```

**Kenapa naming ini?**
- ✅ Sorted by number (urutan di laporan)
- ✅ Deskriptif (tahu isinya tanpa buka)
- ✅ Include format & resolution (untuk tracking quality)

---

## 📁 Folder Export Structure

```
penulisan/
└── export/
    ├── untuk-laporan-digital/    # PNG/SVG high res
    │   ├── 01_use-case-diagram_svg.svg
    │   ├── 02_activity-approval_png.png
    │   └── ...
    ├── untuk-laporan-print/      # PDF vector + PNG 300dpi
    │   ├── 01_use-case-diagram_pdf.pdf
    │   ├── 04_class-diagram_pdf.pdf
    │   └── ...
    └── backup/                   # Backup dengan timestamp
        └── export_20260414/
```

---

## ✅ Quality Checklist Before Export

Before export setiap diagram, check:

### **Visual Quality**
- [ ] Semua text readable (tidak terlalu kecil)
- [ ] Arrows/lines tidak overlap atau bertabrakan
- [ ] Colors consistent (jika pakai tema berwarna)
- [ ] Spacing antar element cukup (tidak cramped)

### **Content Completeness**
- [ ] Semua nodes/entities visible (tidak ter-crop)
- [ ] Labels lengkap (tidak ada yang hilang)
- [ ] Legend/notes visible (jika ada)

### **Technical**
- [ ] Format sesuai (SVG/PNG/PDF)
- [ ] Resolution cukup (min 1920px untuk digital, 300dpi untuk print)
- [ ] File size reasonable (<5MB per diagram)

### **Naming & Organization**
- [ ] Filename deskriptif dan terurut
- [ ] Saved di folder `export/` yang sesuai
- [ ] Backup tersimpan dengan timestamp

---

## 🎨 Theming & Styling

### **Mermaid Themes**

Edit di header file `.mmd`:

```mermaid
%%{init: {'theme':'base', 'themeVariables': { 'primaryColor':'#e1f5ff'}}}%%
```

**Available Themes**:
1. `default` - Clean, professional (recommended)
2. `forest` - Green accent, soft
3. `dark` - Dark background (not for print)
4. `neutral` - Grayscale (untuk print B&W)
5. `base` - Customizable (bisa set warna sendiri)

**Recommendation**: Gunakan `default` atau `forest` untuk laporan berwarna, `neutral` untuk print B&W.

---

### **PlantUML Skin Parameters**

Tambahkan di header file `.puml`:

```plantuml
!theme bluegray
skinparam backgroundColor #FEFEFE
skinparam shadowing false
skinparam defaultFontSize 11
```

**Popular Themes**:
- `plain` - Clean, no colors
- `bluegray` - Professional blue-gray
- `sketchy` - Hand-drawn style (casual, not for formal report)

**Recommendation**: `plain` atau `bluegray` untuk laporan formal.

---

## 🖨️ Print-Specific Settings

### **For Black & White Print**

**Mermaid**:
```mermaid
%%{init: {'theme':'neutral'}}%%
```

**PlantUML**:
```plantuml
skinparam monochrome true
```

### **For Color Print**

Ensure:
- High contrast (avoid pastel yang pudar)
- Readable colors (avoid yellow pada background putih)
- Test print 1 halaman dulu sebelum print semua

---

## 📋 Export Checklist Summary

Sebelum submit laporan, check:

- [ ] Semua 7 diagram sudah di-export
- [ ] Format sesuai (SVG digital, PDF print)
- [ ] Resolution cukup (min 1920px atau 300dpi)
- [ ] Naming consistent
- [ ] Quality checked (zoom in 200%, masih tajam?)
- [ ] Backup tersimpan
- [ ] File size reasonable (tidak terlalu besar)

---

## 🔧 Troubleshooting

### **Problem: Diagram terlalu kecil di laporan (text tidak readable)**

**Solution**:
1. Re-export dengan resolution lebih tinggi (2400px atau 4K)
2. Atau gunakan format vector (SVG/PDF) yang bisa di-zoom tanpa blur
3. Di Word/LaTeX: set image width 100% page width

### **Problem: Export PNG blur/pixelated**

**Solution**:
1. Gunakan SVG instead of PNG
2. Atau export PNG dengan resolution 2x (3840px)
3. Check DPI setting (harus 300 untuk print)

### **Problem: Diagram ter-crop saat export**

**Solution**:
1. Zoom out di browser before screenshot (if manual export)
2. Gunakan export function dari tool (jangan screenshot manual)
3. Check viewport size di Mermaid Live (adjust width/height)

### **Problem: Warna terlalu terang/pudar saat print**

**Solution**:
1. Gunakan tema dengan contrast lebih tinggi
2. Test print 1 halaman dulu
3. Consider B&W print dengan `monochrome` mode

---

## 📚 Tools Recommendation

| Tool | Best For | Format | Quality |
|------|----------|--------|---------|
| **Mermaid Live** | All diagrams | SVG, PNG | ⭐⭐⭐⭐⭐ |
| **PlantUML Online** | UML formal (Class, Sequence) | PNG, SVG, PDF | ⭐⭐⭐⭐⭐ |
| **dbdiagram.io** | ERD only | PNG, PDF, SQL | ⭐⭐⭐⭐⭐ |
| **Draw.io** | Manual edit/refinement | PNG, PDF, SVG | ⭐⭐⭐⭐ |
| **VS Code** | Preview & minor edit | (use extensions) | ⭐⭐⭐⭐ |

---

**Created**: 2026-04-14  
**Last Updated**: 2026-04-14  
**Version**: 1.0
