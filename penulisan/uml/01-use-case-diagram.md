# Use Case Diagram - SIPEKMA

## 📋 Deskripsi

Use Case Diagram ini menggambarkan interaksi antara **4 aktor utama** dengan **8 use case** dalam Sistem Informasi Pengelolaan Usulan Kegiatan Mahasiswa (SIPEKMA).

Diagram ini fokus pada **workflow approval bertingkat** dengan 3 level approver (Pembina Hima → Kaprodi → Wadek III) yang bersifat **sequential** dan **tidak dapat di-skip**.

---

## 👥 Aktor (Primary Users)

### 1. **Hima (Himpunan Mahasiswa)** 👤

- **Role**: Pengusul kegiatan
- **Tugas Utama**: Membuat, mengelola, dan mengajukan usulan kegiatan mahasiswa
- **Level**: User biasa (mahasiswa organisasi)
- **Akses**:
  - ✅ Mengelola usulan kegiatan (CRUD)
  - ✅ Submit usulan untuk approval
  - ✅ Upload dokumen pendukung (Proposal, RAB, Laporan)
  - ✅ Melihat riwayat kegiatan sendiri
  - ❌ **TIDAK bisa** approve/reject kegiatan sendiri
  - ❌ **TIDAK bisa** approve/reject kegiatan Hima lain
  - ❌ **TIDAK bisa** export data

**Business Rule**: Hima hanya dapat mengelola (edit/delete) usulan yang masih berstatus `draft` atau `revisi`. Setelah submit, edit tidak dapat dilakukan kecuali diminta revisi oleh approver.

---

### 2. **Pembina Hima (Pembina Himpunan Mahasiswa)** 👤

- **Role**: Approver Level 1 (First-line approval)
- **Tugas Utama**: Review dan approve usulan dari Hima di prodi yang dibina
- **Level**: Dosen pembina organisasi mahasiswa per prodi
- **Akses**:
  - ✅ Menyetujui usulan (approve level 1)
  - ✅ Meminta revisi usulan dengan komentar
  - ✅ Menolak usulan dengan alasan
  - ✅ Melihat riwayat kegiatan prodi yang dibina
  - ❌ **TIDAK bisa** create/edit usulan
  - ❌ **TIDAK bisa** approve jika bukan approver yang sesuai
  - ❌ **TIDAK bisa** export data

**Business Rule**: Pembina hanya dapat approve usulan dengan `current_approver_role = 'pembina_hima'` dan dari prodi yang sesuai. Setelah approve, usulan lanjut ke Kaprodi.

---

### 3. **Kaprodi (Kepala Program Studi)** 👤

- **Role**: Approver Level 2 (Second-line approval)
- **Tugas Utama**: Review dan approve usulan yang sudah disetujui Pembina Hima
- **Level**: Pejabat struktural tingkat program studi
- **Akses**:
  - ✅ Menyetujui usulan (approve level 2)
  - ✅ Meminta revisi usulan dengan komentar
  - ✅ Menolak usulan dengan alasan
  - ✅ Melihat riwayat kegiatan prodi sendiri
  - ❌ **TIDAK bisa** approve jika Pembina belum approve
  - ❌ **TIDAK bisa** skip ke level 3 (harus sequential)
  - ❌ **TIDAK bisa** export data

**Business Rule**: Kaprodi hanya dapat approve usulan dengan `current_approver_role = 'kaprodi'` setelah Pembina Hima approve. Setelah approve, usulan lanjut ke Wadek III.

---

### 4. **Wadek III (Wakil Dekan Bidang Kemahasiswaan)** 👤

- **Role**: Approver Level 3 (Final approval)
- **Tugas Utama**: Final approval sebelum kegiatan berlanjut ke tahap berikutnya
- **Level**: Pejabat struktural tingkat fakultas
- **Akses**:
  - ✅ Menyetujui usulan (approve level 3 - **FINAL**)
  - ✅ Meminta revisi usulan dengan komentar
  - ✅ Menolak usulan dengan alasan
  - ✅ Melihat riwayat **semua** kegiatan (multi-prodi)
  - ✅ Export data kegiatan (Excel, CSV, PDF) untuk reporting
  - ❌ **TIDAK bisa** approve jika Kaprodi belum approve
  - ❌ **TIDAK bisa** create/edit usulan

**Business Rule**: 
- Wadek III hanya dapat approve usulan dengan `current_approver_role = 'wadek_iii'` setelah Kaprodi approve
- **Approve Wadek III = Pindah Tahap**: Setelah approve, sistem otomatis pindah tahap (usulan → proposal)
- Wadek III memiliki visibility ke semua prodi (multi-prodi view) untuk monitoring

---

## 🎯 Approval Hierarchy

```
┌─────────────────────────────────────────────────────┐
│         3-LEVEL SEQUENTIAL APPROVAL                 │
└─────────────────────────────────────────────────────┘

1️⃣ Pembina Hima (Level 1)
   ↓ approve
   
2️⃣ Kaprodi (Level 2)
   ↓ approve
   
3️⃣ Wadek III (Level 3 - FINAL)
   ↓ approve
   
✅ PINDAH TAHAP (usulan → proposal)
```

**Karakteristik**:
- ✅ **Sequential**: Harus berurutan, tidak bisa skip level
- ✅ **Role-based**: Hanya approver yang sesuai yang bisa approve
- ✅ **Traceable**: Setiap approval dicatat di `approval_histories`
- ✅ **Revisi-friendly**: Approver bisa minta revisi, kembali ke Hima

---

## 🎯 Use Cases

### **UC-01: Mengelola Usulan Kegiatan (CRUD)** 📝

**Deskripsi**: Hima dapat membuat, melihat detail, mengubah, dan menghapus usulan kegiatan yang masih berstatus draft atau revisi.

**Aktor**: Hima (primary)

**Precondition**:
- User sudah login sebagai Hima
- Untuk **edit/delete**: kegiatan harus berstatus `draft` atau `revisi`
- Untuk **create**: tidak ada precondition khusus

**Main Flow**:
1. Hima mengakses halaman "Usulan Kegiatan"
2. Hima click "Buat Usulan Baru"
3. Sistem menampilkan form input usulan
4. Hima mengisi data:
   - Nama kegiatan
   - Deskripsi kegiatan
   - Jenis kegiatan (pilihan dari master data)
   - Tempat kegiatan
   - Tanggal mulai & tanggal akhir
   - Jenis pendanaan
   - Total anggaran
5. Hima click "Simpan Draft"
6. Sistem validasi input
7. Sistem simpan data dengan status `draft`
8. Sistem tampilkan pesan sukses

**Alternate Flow**:
- **3a**: Hima click "Edit" pada usulan draft
  - Sistem load data yang sudah ada
  - Hima ubah data
  - Hima click "Update"
  - Sistem update data
  
- **3b**: Hima click "Hapus" pada usulan draft
  - Sistem konfirmasi penghapusan
  - Hima konfirmasi
  - Sistem hapus data

**Postcondition**:
- Usulan tersimpan di database dengan status `draft`
- Usulan belum masuk ke workflow approval

---

### **UC-02: Submit Usulan untuk Persetujuan** 📤

**Deskripsi**: Hima mengajukan usulan yang sudah lengkap untuk diproses approval oleh Pembina Hima (level 1).

**Aktor**: Hima (primary)

**Precondition**:
- Usulan kegiatan sudah dibuat (UC-01)
- Status kegiatan: `draft` atau `revisi`
- Data usulan sudah lengkap dan valid

**Main Flow**:
1. Hima buka detail usulan kegiatan
2. Sistem cek kelengkapan data
3. Hima click "Submit untuk Persetujuan"
4. Sistem update status → `dikirim`
5. Sistem update `current_approver_role` → `pembina_hima`
6. Sistem create approval history record
7. Sistem kirim notifikasi ke Pembina Hima (future feature)
8. Sistem redirect ke halaman detail dengan pesan sukses

**Alternate Flow**:
- **2a**: Data belum lengkap
  - Sistem tampilkan error message
  - Hima harus melengkapi data terlebih dahulu

- **Re-submit setelah revisi**:
  - Status kegiatan: `revisi`
  - Hima edit kegiatan sesuai catatan revisi
  - Hima click "Submit Ulang"
  - Sistem update status → `dikirim`
  - `current_approver_role` tetap sama (ke approver yang minta revisi)

**Postcondition**:
- Status kegiatan: `dikirim`
- Kegiatan masuk ke queue approval Pembina Hima
- Hima tidak bisa edit lagi sampai di-revisi atau ditolak

---

### **UC-03: Menyetujui Usulan** ✅

**Deskripsi**: Approver (Pembina/Kaprodi/Wadek) menyetujui usulan kegiatan untuk lanjut ke approval berikutnya atau pindah tahap.

**Aktor**: Pembina Hima, Kaprodi, Wadek III

**Precondition**:
- Kegiatan sudah di-submit (status: `dikirim`)
- User adalah approver yang sesuai dengan `current_approver_role`
- Untuk Kaprodi: Pembina Hima sudah approve
- Untuk Wadek III: Kaprodi sudah approve

**Main Flow**:
1. Approver buka halaman usulan yang menunggu approval
2. Approver pilih kegiatan untuk direview
3. Sistem tampilkan detail kegiatan & history approval
4. Approver review data kegiatan
5. Approver click "Setujui"
6. Approver (optional) mengisi komentar approval
7. Sistem create approval history record
8. Sistem update `current_approver_role`:
   - Pembina approve → `current_approver_role` = `kaprodi`
   - Kaprodi approve → `current_approver_role` = `wadek_iii`
   - Wadek approve → `current_approver_role` = `completed`
9. **Jika Wadek approve**:
   - Sistem update tahap kegiatan:
     - Usulan approved → tahap `proposal`
     - Proposal approved → tahap `pendanaan`
     - Pendanaan approved → tahap `laporan`
     - Laporan approved → status final `disetujui`
   - Sistem reset status → `draft` (untuk tahap baru)
10. Sistem tampilkan pesan sukses

**Alternate Flow**:
- **4a**: Approver bukan `current_approver_role` yang sesuai
  - Sistem tampilkan error "Belum waktunya Anda approve"
  - Access denied

**Postcondition**:
- Approval history tercatat di database
- Jika belum selesai: kegiatan lanjut ke approver berikutnya
- Jika approval Wadek: kegiatan pindah ke tahap berikutnya

---

### **UC-04: Meminta Revisi Usulan** 🔄

**Deskripsi**: Approver meminta Hima untuk memperbaiki usulan kegiatan sebelum di-approve.

**Aktor**: Pembina Hima, Kaprodi, Wadek III

**Precondition**:
- Kegiatan sudah di-submit (status: `dikirim`)
- User adalah approver yang sesuai
- Approver menemukan kekurangan/kesalahan dalam usulan

**Main Flow**:
1. Approver buka detail kegiatan
2. Approver review & temukan kekurangan
3. Approver click "Minta Revisi"
4. Sistem tampilkan form komentar revisi
5. Approver **wajib** mengisi alasan revisi
6. Approver click "Submit Revisi"
7. Sistem validasi komentar (minimal 10 karakter)
8. Sistem create approval history dengan action `revisi`
9. Sistem update status kegiatan → `revisi`
10. `current_approver_role` tetap sama (akan kembali ke approver yang sama)
11. Sistem kirim notifikasi ke Hima
12. Sistem tampilkan pesan sukses

**Alternate Flow**:
- **5a**: Komentar kosong atau terlalu pendek
  - Sistem tampilkan error "Alasan revisi wajib diisi"
  - Approver harus isi komentar

**Postcondition**:
- Status kegiatan: `revisi`
- Hima dapat edit kegiatan
- Setelah Hima re-submit, akan kembali ke approver yang sama

**Perbedaan dengan Tolak**:
- **Revisi**: Masih bisa diperbaiki, workflow lanjut
- **Tolak**: Final rejection, workflow berhenti

---

### **UC-05: Menolak Usulan** ❌

**Deskripsi**: Approver menolak usulan kegiatan secara permanen karena melanggar kebijakan atau tidak layak.

**Aktor**: Pembina Hima, Kaprodi, Wadek III

**Precondition**:
- Kegiatan sudah di-submit (status: `dikirim`)
- User adalah approver yang sesuai
- Kegiatan melanggar kebijakan/tidak layak didanai

**Main Flow**:
1. Approver buka detail kegiatan
2. Approver review & putuskan untuk tolak
3. Approver click "Tolak"
4. Sistem tampilkan konfirmasi penolakan
5. Approver **wajib** mengisi alasan penolakan
6. Approver click "Konfirmasi Tolak"
7. Sistem validasi komentar
8. Sistem create approval history dengan action `ditolak`
9. Sistem update status kegiatan → `ditolak` (final state)
10. Sistem kirim notifikasi ke Hima
11. Sistem tampilkan pesan sukses

**Alternate Flow**:
- **5a**: Komentar kosong
  - Sistem tampilkan error
  - Approver harus isi alasan

**Postcondition**:
- Status kegiatan: `ditolak` (final, tidak bisa dilanjutkan)
- Hima tidak bisa edit atau re-submit
- Workflow approval berhenti

**Use Case untuk Penolakan**:
- Kegiatan tidak sesuai visi fakultas
- Anggaran terlalu besar dan tidak realistis
- Kegiatan melanggar peraturan kampus

---

### **UC-06: Upload Dokumen Kegiatan** 📎

**Deskripsi**: Hima mengupload dokumen pendukung untuk setiap tahapan kegiatan (Proposal, RAB, Laporan).

**Aktor**: Hima (primary)

**Precondition**:
- Kegiatan sudah dibuat (UC-01)
- Kegiatan berada di tahap yang sesuai:
  - Tahap `usulan`: tidak perlu upload (data form sudah cukup)
  - Tahap `proposal`: upload file proposal (PDF/DOCX)
  - Tahap `pendanaan`: upload RAB (Excel/PDF)
  - Tahap `laporan`: upload LPJ & dokumentasi (PDF/ZIP)

**Main Flow**:
1. Hima buka halaman kegiatan di tahap tertentu
2. Sistem tampilkan form upload
3. Hima click "Upload File"
4. Sistem tampilkan file picker
5. Hima pilih file dari komputer
6. Sistem validasi file:
   - Format: PDF, DOCX, XLSX, ZIP
   - Ukuran: Maksimal 10MB
7. Hima click "Submit Upload"
8. Sistem upload file ke storage
9. Sistem simpan metadata file ke database
10. Sistem tampilkan preview file yang sudah diupload
11. Sistem tampilkan pesan sukses

**Alternate Flow**:
- **6a**: Format file tidak didukung
  - Sistem tampilkan error "Format file harus PDF/DOCX/XLSX/ZIP"
  
- **6b**: Ukuran file melebihi limit
  - Sistem tampilkan error "Ukuran file maksimal 10MB"

- **Replace file**:
  - Hima click "Hapus File"
  - Sistem konfirmasi penghapusan
  - Sistem hapus file lama
  - Hima upload file baru

**Postcondition**:
- File tersimpan di `storage/app/uploads/`
- Metadata file tersimpan di tabel `kegiatan_files`
- File dapat didownload oleh approver

**Mapping Tahap → Dokumen**:
- `proposal` → File proposal kegiatan (PDF/DOCX)
- `pendanaan` → RAB (Rencana Anggaran Biaya) (XLSX/PDF)
- `laporan` → LPJ (Laporan Pertanggungjawaban) (PDF) + Dokumentasi (ZIP)

---

### **UC-07: Melihat Riwayat Kegiatan** 📊

**Deskripsi**: Semua aktor dapat melihat riwayat kegiatan sesuai dengan hak akses masing-masing.

**Aktor**: Hima, Pembina Hima, Kaprodi, Wadek III

**Precondition**:
- User sudah login

**Main Flow**:
1. User mengakses halaman "Riwayat Kegiatan"
2. Sistem load data kegiatan sesuai hak akses:
   - **Hima**: Hanya kegiatan yang dibuat sendiri
   - **Pembina Hima**: Kegiatan dari prodi yang dibina
   - **Kaprodi**: Kegiatan dari prodi yang dipimpin
   - **Wadek III**: Semua kegiatan dari semua prodi
3. Sistem tampilkan tabel dengan kolom:
   - Nama Kegiatan
   - Tahap (Usulan/Proposal/Pendanaan/Laporan)
   - Status (Draft/Dikirim/Disetujui/Revisi/Ditolak)
   - Tanggal Submit
   - Current Approver
   - Aksi (View Detail)
4. User dapat filter berdasarkan:
   - Tahap
   - Status
   - Tanggal
   - Prodi (untuk Wadek III multi-prodi view)
5. User click "Detail" pada kegiatan tertentu
6. Sistem tampilkan:
   - Detail kegiatan (semua field)
   - Approval history (timeline)
   - File yang diupload
   - Komentar approver

**Alternate Flow**:
- **4a**: User gunakan fitur search
  - User ketik nama kegiatan
  - Sistem filter data real-time

- **4b**: User gunakan pagination
  - Sistem tampilkan 10 records per page
  - User navigasi antar halaman

**Postcondition**:
- User dapat melihat status terkini kegiatan
- User dapat melacak approval history

**Use Case untuk Review**:
- Hima cek progress approval usulannya
- Pembina/Kaprodi/Wadek review kegiatan yang sudah di-approve sebelumnya
- Wadek III monitoring semua kegiatan untuk reporting

---

### **UC-08: Export Data Kegiatan** 📥

**Deskripsi**: Wadek III dapat export data kegiatan ke Excel/CSV/PDF untuk laporan ke pimpinan.

**Aktor**: Wadek III (primary)

**Precondition**:
- User sudah login sebagai Wadek III
- Ada data kegiatan yang bisa di-export

**Main Flow**:
1. User buka halaman "Riwayat Kegiatan"
2. User (optional) filter data terlebih dahulu:
   - Pilih tahap
   - Pilih status
   - Pilih range tanggal
   - Pilih prodi (multi-prodi view)
3. User click tombol "Export"
4. Sistem tampilkan pilihan format:
   - Excel (.xlsx)
   - CSV (.csv)
   - PDF (.pdf)
5. User pilih format
6. Sistem generate file export dengan kolom:
   - Nama Kegiatan
   - Prodi
   - Pengusul (Hima)
   - Tanggal Mulai/Akhir
   - Tempat
   - Jenis Kegiatan
   - Jenis Pendanaan
   - Total Anggaran
   - Tahap
   - Status
   - Tanggal Submit
   - Tanggal Approved (jika sudah)
7. Sistem download file ke browser
8. Sistem tampilkan pesan sukses

**Alternate Flow**:
- **3a**: User export semua data tanpa filter
  - Sistem export semua data yang sesuai hak akses

- **Format Excel**:
  - Includes formatting (header bold, freeze pane, auto-width)
  
- **Format CSV**:
  - Plain text, comma-separated, UTF-8 encoding

**Postcondition**:
- File ter-download di komputer user
- Data dapat digunakan untuk analisis eksternal (Excel pivot, reporting)

**Use Case untuk Export**:
- Laporan bulanan kegiatan mahasiswa ke Dekan
- Analisis anggaran kegiatan per prodi
- Dokumentasi untuk audit kegiatan

---

## 🔗 Relationships

### **Include Relationships** (tidak ditampilkan di diagram untuk simplicity)
- UC-03, UC-04, UC-05 **include** UC-07 (melihat detail kegiatan)
- UC-02 **include** UC-01 (kegiatan harus dibuat dulu sebelum di-submit)

### **Extend Relationships**
- UC-08 **extend** UC-07 (export adalah fitur tambahan dari melihat riwayat)

### **Generalization** (tidak digunakan di sistem ini)
- Tidak ada inheritance antar aktor (masing-masing punya akses yang distinct)

---

## 📊 Access Matrix

| Use Case | Hima | Pembina | Kaprodi | Wadek III |
|----------|:----:|:-------:|:-------:|:---------:|
| UC-01: Mengelola Usulan Kegiatan | ✅ | ❌ | ❌ | ❌ |
| UC-02: Submit Usulan | ✅ | ❌ | ❌ | ❌ |
| UC-03: Menyetujui Usulan | ❌ | ✅ | ✅ | ✅ |
| UC-04: Meminta Revisi | ❌ | ✅ | ✅ | ✅ |
| UC-05: Menolak Usulan | ❌ | ✅ | ✅ | ✅ |
| UC-06: Upload Dokumen | ✅ | ❌ | ❌ | ❌ |
| UC-07: Melihat Riwayat | ✅* | ✅** | ✅** | ✅*** |
| UC-08: Export Data | ❌ | ❌ | ❌ | ✅ |

**Keterangan Scope Akses UC-07**:
- ✅* **Hima**: Hanya kegiatan sendiri
- ✅** **Pembina/Kaprodi**: Hanya kegiatan prodi yang dibina/dipimpin
- ✅*** **Wadek III**: Semua kegiatan dari semua prodi (multi-prodi view)

---

## 🎯 Business Rules

### 1. **Approval Sequence Rule** (Sequential Approval)
   - Approval harus bertingkat: Pembina → Kaprodi → Wadek III
   - **TIDAK BOLEH skip level**
   - Contoh: Kaprodi tidak bisa approve jika Pembina belum approve
   - Alasan: Memastikan validasi bertingkat sesuai hierarki organisasi

### 2. **Status Transition Rule** (State Machine)
   - `draft` → `dikirim` (via UC-02: Submit)
   - `dikirim` → `revisi` (via UC-04: Minta Revisi)
   - `dikirim` → `ditolak` (via UC-05: Tolak - final state)
   - `revisi` → `dikirim` (via UC-02: Re-submit)
   - `dikirim` → tahap berikutnya (via UC-03: Approve Wadek III)

### 3. **Edit Permission Rule**
   - Hima hanya bisa edit saat status `draft` atau `revisi`
   - Setelah di-submit (`dikirim`), tidak bisa edit sampai di-revisi

### 4. **Delete Permission Rule**
   - Hima hanya bisa delete saat status `draft`
   - Setelah di-submit, tidak bisa delete (data historis untuk audit)

### 5. **File Upload Rule** (Per Tahap)
   - Tahap `usulan`: tidak wajib upload file (data form cukup)
   - Tahap `proposal`: **wajib** upload file proposal sebelum submit
   - Tahap `pendanaan`: **wajib** upload RAB sebelum submit
   - Tahap `laporan`: **wajib** upload LPJ + dokumentasi sebelum submit

### 6. **Approval Comment Rule**
   - Comment **optional** untuk approval (UC-03)
   - Comment **WAJIB** untuk revisi (UC-04) - minimal 10 karakter
   - Comment **WAJIB** untuk tolak (UC-05) - minimal 10 karakter

### 7. **Approval Authorization Rule**
   - Approver hanya bisa approve jika `current_approver_role` sesuai dengan role user
   - Contoh: Kaprodi tidak bisa approve jika `current_approver_role = 'pembina_hima'`
   - Exception: Tidak ada (sequential approval strict)

---

## 📝 Important Notes

### 1. **Multi-Stage Workflow**
Sistem menggunakan **4 tahapan** (Usulan → Proposal → Pendanaan → Laporan), di mana setiap tahap harus melalui approval 3 level sebelum pindah ke tahap berikutnya.

### 2. **Audit Trail & Transparency**
Semua approval/revisi/tolak tercatat di `approval_histories` dengan:
- Timestamp
- Approver user ID dan role
- Action (disetujui/revisi/ditolak)
- Comment (jika ada)
- Tahap saat approval dilakukan

### 3. **Prodi-Based Access Control**
- **Pembina & Kaprodi**: Hanya bisa akses kegiatan di prodi mereka
- **Wadek III**: Bisa akses lintas prodi (multi-prodi view) untuk monitoring fakultas

### 4. **Data Integrity**
- Tidak ada soft delete untuk usulan yang sudah di-submit (untuk audit)
- Approval history tidak bisa dihapus atau diedit (immutable)
- File upload disimpan dengan unique filename untuk prevent conflict

### 5. **Future Enhancements** (tidak termasuk di diagram ini)
- ✉️ Notifikasi email/SMS saat status berubah
- 📊 Dashboard analytics untuk Wadek III
- 📅 Calendar view kegiatan timeline
- ⏰ Reminder deadline approval (SLA)
- 📱 Approval via mobile app

---

## 🔧 Tools untuk Melihat Diagram

Gunakan salah satu tool berikut:

### 1. **Mermaid Live** (Recommended)
- URL: https://mermaid.live
- Cara: Copy-paste isi file `01-use-case-diagram.mmd`
- Export: PNG, SVG untuk laporan skripsi

### 2. **PlantUML Online**
- URL: http://www.plantuml.com/plantuml/uml/
- Cara: Copy-paste isi file `01-use-case-diagram.puml`
- Export: PNG, SVG, EPS (high-res)

### 3. **VS Code Extensions**
- **Mermaid**: Install `bierner.markdown-mermaid`
- **PlantUML**: Install `jebbs.plantuml`
- View: Right-click → "Open Preview"

---

## 📚 Referensi untuk Laporan Skripsi

**BAB 3: Analisis dan Perancangan Sistem**

**Sub-bab 3.X: Use Case Diagram**

Use Case Diagram SIPEKMA menggambarkan interaksi antara 4 aktor utama dengan 8 use case dalam sistem. Sistem menerapkan **sequential approval workflow** dengan 3 level approver yang tidak dapat di-skip.

**Aktor:**
1. Hima (Mahasiswa) - Pengusul kegiatan
2. Pembina Hima - Approver Level 1
3. Kaprodi - Approver Level 2
4. Wadek III - Approver Level 3 (Final)

**Use Cases:**
- UC-01: Mengelola Usulan Kegiatan (CRUD)
- UC-02: Submit Usulan untuk Persetujuan
- UC-03: Menyetujui Usulan
- UC-04: Meminta Revisi Usulan
- UC-05: Menolak Usulan
- UC-06: Upload Dokumen Kegiatan
- UC-07: Melihat Riwayat Kegiatan
- UC-08: Export Data Kegiatan

[Sisipkan gambar diagram di sini - export dari Mermaid Live atau PlantUML]

---

**File**: `penulisan/uml/01-use-case-diagram.md`  
**Created**: 2026-02-02  
**Last Updated**: 2026-05-04 (Revised - removed Administrator actor)  
**Version**: 2.0  
**Author**: AI Agent (GitHub Copilot)  
**Status**: ✅ Final (siap untuk laporan skripsi)
