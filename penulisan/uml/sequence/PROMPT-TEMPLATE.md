# Prompt Template - Sequence Diagram Generator

**Purpose:** Template prompt untuk generate sequence diagram baru via AI  
**Usage:** Copy-paste prompt di bawah, ganti `[NAMA FITUR]` dengan fitur yang ingin dibuat  
**Last Updated:** May 21, 2026 (Revisi: Hybrid Language)

---

## 📝 Copy Prompt Ini:

```
@workspace /explain

Saya sedang menyusun Sequence Diagram untuk Bab 4 Skripsi. Tolong analisis kode project Laravel ini untuk fitur: [NAMA FITUR, contoh: Kelola Usulan Kegiatan / Validasi Dokumen].

Cari dan pelajari file-file terkait dalam workspace:
- Controller: [NAMA CONTROLLER, contoh: KegiatanController]
- Model: [NAMA MODEL, contoh: Kegiatan, KegiatanFile]
- View: [NAMA VIEW, contoh: form-usulan.blade.php]

Hasilkan kode Mermaid Sequence Diagram dengan arsitektur MVC murni menggunakan campuran bahasa Indonesia dan istilah teknis pemrograman Laravel.

Aturan Penulisan Label & Alur (Wajib Diikuti):
1. Partisipan Lifeline (Urut dari Kiri ke Kanan):
   - Actor: actor A as [NAMA AKTOR, contoh: HIMA / Pembina]
   - Boundary: participant V as View [NAMA HALAMAN]
   - Control: participant C as [NAMA CONTROLLER]
   - Entity: participant M as Model [NAMA MODEL]

2. Metode Panah (->>): Gunakan fungsi/sintaks asli Laravel yang ada di kode Controller (misal: validate(), Auth::user(), save(), create(), update(), where()).

3. Balasan Panah (-->>): Gunakan frasa teknis pendek (misal: kembalikan data, konfirmasi sukses).

4. Percabangan alt/else: Sederhanakan menggunakan kombinasi semi-bahasa Indonesia dan istilah teknis pemrograman. Contoh:
   - [Jika valid / sukses]: alt validasi sukses -> buat session -> redirect ke [Halaman]
   - [Jika tidak valid / gagal]: else validasi gagal -> kembalikan error -> redirect back dengan error

Keluarkan HANYA raw blok kode Mermaid tanpa teks penjelasan tambahan apapun.
```

---

## 🎯 Example Usage

### Contoh 1: Login
```
[NAMA FITUR] = Login
```
**Result:** Sequence diagram untuk proses login

### Contoh 2: Submit Usulan
```
[NAMA FITUR] = Submit Usulan Kegiatan oleh Hima
```
**Result:** Sequence diagram untuk submit usulan

### Contoh 3: Approval
```
[NAMA FITUR] = Approval Usulan oleh Kaprodi
```
**Result:** Sequence diagram untuk approval oleh Kaprodi

### Contoh 4: Upload File
```
[NAMA FITUR] = Upload File Proposal
```
**Result:** Sequence diagram untuk upload file

### Contoh 5: Export Data
```
[NAMA FITUR] = Export Data Kegiatan ke Excel
```
**Result:** Sequence diagram untuk export Excel

---

## 📋 Checklist Setelah Generate

Setelah AI generate diagram:

1. **Validasi Output**
   - [ ] Output langsung dimulai dengan `sequenceDiagram`
   - [ ] Tidak ada teks pengantar/penutup
   - [ ] Ada judul `title Sequence Diagram - ...`

2. **Validasi Struktur**
   - [ ] 4 partisipan berurutan (Actor → View → Controller → Model)
   - [ ] Nama Controller exact dengan class di project
   - [ ] Nama Model exact dengan class di project

3. **Validasi Akurasi**
   - [ ] Method names sesuai kode asli
   - [ ] Route sesuai `routes/web.php`
   - [ ] Flow logic sesuai controller method

4. **Validasi Syntax**
   - [ ] Arrow types benar (`->>` dan `-->>`)
   - [ ] Alt-else untuk error handling
   - [ ] `end` untuk setiap `alt`
   - [ ] Syntax valid di Mermaid preview

5. **Save Files**
   - [ ] Save ke `[nomor]-sequence-[nama].mmd`
   - [ ] Create documentation `[nomor]-sequence-[nama].md`
   - [ ] Update `README.md` jika perlu

---

## 🔧 Troubleshooting

### Problem: Output dengan teks tambahan
**Solution:** Remind AI dengan "Output HANYA raw Mermaid code"

### Problem: Method name tidak akurat
**Solution:** Minta AI untuk "Read controller file again dan pastikan method exact"

### Problem: Partisipan tidak berurutan
**Solution:** Fix manual atau regenerate dengan "Urutkan partisipan: Actor → View → Controller → Model"

### Problem: Alt-else terbalik
**Solution:** Fix manual: error case di `alt`, success di `else`

---

## 📚 Related Documents

- **Full Standards:** [`SEQUENCE-STANDARDS.md`](SEQUENCE-STANDARDS.md)
- **Quick Reference:** [`QUICK-REFERENCE.md`](QUICK-REFERENCE.md)
- **README:** [`README.md`](README.md)

---

**Version:** 1.0  
**Last Updated:** May 21, 2026
