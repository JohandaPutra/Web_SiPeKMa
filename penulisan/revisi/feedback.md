# Feedback & Revisi - UML Diagram

**File ini untuk mencatat feedback dari dosen pembimbing dan tracking progress revisi.**

---

## 📋 Cara Menggunakan File Ini

### **Step 1: Catat Feedback**
Setelah bimbingan, tulis feedback dari dosen di bagian "Feedback Terbaru".

### **Step 2: Breakdown ke Task**
Pecah feedback menjadi task spesifik yang actionable.

### **Step 3: Update Status**
Mark feedback sebagai:
- ⏳ **In Progress** - Sedang dikerjakan
- ✅ **Done** - Sudah selesai
- 🔴 **Blocked** - Terhambat, butuh diskusi lanjutan

### **Step 4: Update Diagram**
Edit file diagram yang relevan sesuai feedback.

### **Step 5: Update Changelog**
Setelah selesai, update `CHANGELOG.md` dengan perubahan yang dilakukan.

---

## 🗓️ Feedback Terbaru

### **[Bimbingan #1] - [Tanggal Bimbingan]**

**Dari**: [Nama Dosen Pembimbing]  
**Tanggal**: YYYY-MM-DD

#### Feedback:
1. [ ] [Tulis feedback dosen di sini] 

#### Action Items:
- [ ] Task 1: [Deskripsi task spesifik]
- [ ] Task 2: [Deskripsi task spesifik]

#### Notes:
[Catatan tambahan atau konteks]

---

## 📝 Template Feedback Entry

**Copy template ini untuk bimbingan berikutnya:**

```markdown
### **[Bimbingan #X] - [DD-MM-YYYY]**

**Dari**: [Nama Dosen]  
**Tanggal**: YYYY-MM-DD

#### Feedback:
1. ⏳ Use Case Diagram kurang use case untuk ...
2. ✅ Activity Diagram sudah bagus, hanya perlu perjelas ...
3. 🔴 Sequence Diagram belum ada, perlu dibuat

#### Action Items:
- [x] Tambah Use Case "UC-XX: ..." di diagram
- [ ] Perjelas decision node di Activity Diagram
- [ ] Buat Sequence Diagram untuk flow ...

#### Notes:
Dosen menyarankan fokus pada approval workflow karena ini core dari sistem.
```

---

## 🎯 Checklist Diagram (untuk validasi)

Gunakan checklist ini sebelum bimbingan untuk memastikan semua diagram sudah lengkap:

### **Use Case Diagram**
- [x] Semua aktor sudah didefinisikan (5 aktor)
- [x] Use cases mencakup semua fitur utama (6-8 use cases)
- [x] Relationships jelas (include/extend jika ada)
- [ ] Deskripsi use case lengkap di file `.md`

### **Activity Diagram**
- [x] Workflow approval jelas (3 level approval)
- [x] Decision points terdefinisi dengan baik
- [x] Swimlanes untuk multi-actor clear
- [x] Loop/iteration dijelaskan

### **Class Diagram**
- [x] Semua entity utama ada (8 entities)
- [x] Relationships dengan cardinality benar
- [x] Attributes key ada (tidak perlu semua, yang penting saja)
- [x] Methods penting ada (helper methods, getters)

### **Sequence Diagram**
- [ ] Min 2 sequence diagram (submit + revisi)
- [ ] Actors & objects jelas
- [ ] Messages sequence benar
- [ ] Return values dijelaskan

### **ERD (Database Schema)**
- [x] Semua tables terdokumentasi
- [x] Foreign keys benar
- [x] Indexes untuk performance ada
- [x] Enum values terdokumentasi

---

## 💡 Tips Revisi

### **1. Klarifikasi Feedback**
Jika feedback tidak jelas, jangan ragu tanya dosen via WhatsApp/email sebelum revisi.

**Contoh**:
> "Pak, untuk feedback 'Use Case kurang lengkap', apakah yang dimaksud perlu ditambah use case baru atau detail existing use case perlu diperjelas?"

### **2. Prioritas Revisi**
Urutkan berdasarkan:
1. 🔴 **Critical** - Error fatal yang harus diperbaiki
2. 🟠 **Important** - Penting tapi tidak blocking
3. 🟡 **Nice to Have** - Improvement, bisa nanti

### **3. Testing Setelah Revisi**
Setelah edit diagram:
- [ ] Preview di Mermaid Live / PlantUML Online
- [ ] Export ke PNG/PDF untuk cek kualitas
- [ ] Baca dokumentasi `.md` untuk consistency

### **4. Backup Sebelum Revisi Besar**
Jika revisi major (ubah banyak diagram):
```powershell
# Backup folder uml
Copy-Item -Path "penulisan/uml" -Destination "penulisan/uml_backup_$(Get-Date -Format 'yyyyMMdd')" -Recurse
```

---

## 📞 Kontak Support

**Jika ada kendala teknis:**
1. Cek `penulisan/README.md` untuk troubleshooting tools
2. Google error message (biasanya issue Mermaid/PlantUML syntax)
3. Tanya AI assistant (GitHub Copilot / ChatGPT) untuk syntax help

**Jika butuh diskusi konten:**
1. Jadwalkan bimbingan tambahan
2. Email dosen dengan attach draft diagram (PNG)
3. Diskusi dengan teman sejawat untuk sanity check

---

## 🔄 Workflow Revisi Recommended

```
FEEDBACK MASUK
    ↓
KLARIFIKASI (jika perlu)
    ↓
UPDATE FILE INI (catat feedback)
    ↓
BREAKDOWN KE TASK
    ↓
KERJAKAN TASK (edit diagram)
    ↓
PREVIEW & TEST
    ↓
UPDATE CHANGELOG
    ↓
COMMIT & BACKUP
    ↓
SIAP BIMBINGAN LAGI!
```

---

**Created**: 2026-04-14  
**Last Updated**: 2026-04-14  
**Revisions**: 0 (baseline)
