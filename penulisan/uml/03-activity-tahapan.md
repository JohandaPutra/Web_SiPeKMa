# Activity Diagram - Siklus 4 Tahapan SIPEKMA

## 📋 Deskripsi

Activity Diagram ini menggambarkan **siklus lengkap 4 tahapan kegiatan** dalam SIPEKMA, dari tahap Usulan hingga tahap Laporan yang harus dilalui oleh setiap kegiatan mahasiswa.

---

## 🎯 Tujuan Diagram

Menjelaskan:
1. ✅ 4 Tahapan kegiatan (Usulan → Proposal → Pendanaan → Laporan)
2. ✅ Aktivitas yang harus dilakukan di setiap tahap
3. ✅ Kondisi transisi antar tahap
4. ✅ Requirement dokumen di setiap tahap
5. ✅ End states (Disetujui vs Ditolak)

---

## 📊 Overview 4 Tahapan

```
TAHAP 1: USULAN
   ↓ (Approved by Wadek III)
TAHAP 2: PROPOSAL
   ↓ (Approved by Wadek III)
TAHAP 3: PENDANAAN
   ↓ (Approved byWadek III)
TAHAP 4: LAPORAN
   ↓ (Approved by Wadek III)
SELESAI (Status: DISETUJUI)
```

**Timeline Estimasi**:
- Usulan: 1-2 minggu (approval)
- Proposal: 1-2 minggu (approval + persiapan dokumen)
- Pend anaan: 1-2 minggu (approval RAB)
- Laporan: 2-4 minggu (after event execution + approval)

**Total**: ~6-10 minggu untuk 1 kegiatan lengkap

---

## 📝 TAHAP 1: USULAN

### **Deskripsi**
Tahap awal di mana Hima (mahasiswa) mengusulkan ide kegiatan dengan detail data kegiatan.

### **Aktivitas**

```
1. Hima Buat Usulan Baru
   ↓
2. Hima Isi Data Usulan:
   - Nama Kegiatan
   - Deskripsi Kegiatan
   - Tanggal Mulai & Akhir
   - Tempat Kegiatan
   - Jenis Kegiatan (dropdown)
   - Jenis Pendanaan (dropdown)
   - Total Anggaran (estimate)
   ↓
3. Simpan Draft (dapat di-edit berkali-kali)
   ↓
4. Submit untuk Approval
   ↓
5. Approval Workflow (Pembina → Kaprodi → Wadek III)
   ↓
6. [Decision] Hasil Approval?
   ├─ Disetujui → Pindah ke Tahap PROPOSAL
   ├─ Revisi → Kembali ke step 2 (edit data)
   └─ Ditolak → END (workflow berhenti)
```

### **Input Data Required**

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `nama_kegiatan` | String (255) | ✅ Yes | Unique per prodi per tahun |
| `deskripsi_kegiatan` | Text | ✅ Yes | Min 50 karakter |
| `tanggal_mulai` | Date | ✅ Yes | >= Today |
| `tanggal_akhir` | Date | ✅ Yes | >= tanggal_mulai |
| `tempat_kegiatan` | String (255) | ✅ Yes | - |
| `jenis_kegiatan_id` | Foreign Key | ✅ Yes | Exists in `jenis_kegiatans` |
| `jenis_pendanaan_id` | Foreign Key | ✅ Yes | Exists in `jenis_pendanaans` |
| `total_anggaran` | Decimal | ✅ Yes | > 0 |

### **File Upload Required**
- ❌ **TIDAK** ada file yang perlu diupload di tahap Usulan
- Data form sudah cukup untuk approval

### **Status & Approver Changes**

| Event | Status Before | Status After | Current Approver Before | Current Approver After |
|-------|---------------|--------------|-------------------------|------------------------|
| Submit | `draft` | `dikirim` | `NULL` | `pembina_hima` |
| Pembina Approve | `dikirim` | `dikirim` | `pembina_hima` | `kaprodi` |
| Kaprodi Approve | `dikirim` | `dikirim` | `kaprodi` | `wadek_iii` |
| Wadek Approve | `dikirim` | `draft` | `wadek_iii` | `NULL` |
| **Tahap Change** | - | - | - | - |
| After Wadek Approve | Tahap: `usulan` | Tahap: `proposal` | - | - |

### **Business Rules**
- Hima hanya bisa submit jika semua data sudah lengkap dan valid
- Setelah submit, Hima tidak bisa edit sampai di-revisi
- Approval harus sequential: Pembina → Kaprodi → Wadek III
- Approval Wadek III → otomatis pindah ke tahap Proposal

---

## 📄 TAHAP 2: PROPOSAL

### **Deskripsi**
Tahap di mana Hima mengupload file proposal lengkap kegiatan (PDF/DOCX) untuk mendapatkan persetujuan detail kegiatan.

### **Entry Condition**
- Tahap Usulan sudah di-approve oleh Wadek III
- Kegiatan pindah ke tahap `proposal` dengan status `draft`

### **Aktivitas**

```
1. Hima Buka Halaman Proposal
   ↓
2. Hima Upload File Proposal (PDF/DOCX, max 10MB)
   ↓
3. Preview File (pastikan file benar)
   ↓
4. Submit untuk Approval
   ↓
5. Approval Workflow (Pembina → Kaprodi → Wadek III)
   ↓
6. [Decision] Hasil Approval?
   ├─ Disetujui → Pindah ke Tahap PENDANAAN
   ├─ Revisi → Kembali ke step 2 (upload ulang)
   └─ Ditolak → END
```

### **File Upload Required**

| File Type | Format | Max Size | Required | Description |
|-----------|--------|----------|----------|-------------|
| Proposal | PDF, DOCX | 10 MB | ✅ Yes | Proposal lengkap kegiatan |

**Isi Proposal (guideline)**:
- Latar belakang kegiatan
- Tujuan & manfaat
- Target peserta
- Rundown acara
- Susunan panitia
- Estimasi anggaran (summary)

### **Status & Approver Changes**

| Event | Status Before | Status After | Tahap | Current Approver After |
|-------|---------------|--------------|-------|------------------------|
| Upload File | `draft` | `draft` | `proposal` | `NULL` |
| Submit | `draft` | `dikirim` | `proposal` | `pembina_hima` |
| Wadek Approve | `dikirim` | `draft` | `proposal` → `pendanaan` | `NULL` |

### **Business Rules**
- Hima **WAJIB** upload file proposal sebelum bisa submit
- File proposal tidak bisa di-delete setelah submit (hanya bisa replace saat revisi)
- Approval workflow sama seperti tahap Usulan (3 level)
- Approval Wadek III → otomatis pindah ke tahap Pendanaan

---

## 💰 TAHAP 3: PENDANAAN (RAB)

### **Deskripsi**
Tahap di mana Hima mengupload RAB (Rencana Anggaran Biaya) untuk mendapatkan persetujuan anggaran dan pencairan dana.

### **Entry Condition**
- Tahap Proposal sudah di-approve oleh Wadek III
- Kegiatan pindah ke tahap `pendanaan` dengan status `draft`

### **Aktivitas**

```
1. Hima Buka Halaman Pendanaan
   ↓
2. Hima Download Template RAB (optional)
   ↓
3. Hima Isi RAB dengan detail anggaran
   ↓
4. Hima Upload File RAB (XLSX/PDF, max 10MB)
   ↓
5. Submit untuk Approval
   ↓
6. Approval Workflow (Pembina → Kaprodi → Wadek III)
   ↓
7. [Decision] Hasil Approval?
   ├─ Disetujui → Pindah ke Tahap LAPORAN + Dana Dicairkan
   ├─ Revisi → Kembali ke step 3 (edit & upload ulang RAB)
   └─ Ditolak → END
```

### **File Upload Required**

| File Type | Format | Max Size | Required | Description |
|-----------|--------|----------|----------|-------------|
| RAB | XLSX, PDF | 10 MB | ✅ Yes | Rencana Anggaran Biaya detail |

**Isi RAB (guideline)**:
- Daftar item pengeluaran
- Kuantitas & harga satuan
- Total per item
- Subtotal per kategori (konsumsi, ATK, sewa, dll)
- **Grand Total** (harus match dengan `total_anggaran` di Usulan)

**Contoh Struktur RAB**:
```
1. Konsumsi
   - Snack peserta (100 pax × Rp 10,000) = Rp 1,000,000
   - Makan siang panitia (20 pax × Rp 15,000) = Rp 300,000
   Subtotal: Rp 1,300,000

2. ATK & Perlengkapan
   - Spanduk (2 pcs × Rp 100,000) = Rp 200,000
   - Sertifikat (100 pcs × Rp 5,000) = Rp 500,000
   Subtotal: Rp 700,000

GRAND TOTAL: Rp 2,000,000
```

### **Status & Approver Changes**

| Event | Status Before | Status After | Tahap | Current Approver After |
|-------|---------------|--------------|-------|------------------------|
| Upload File | `draft` | `draft` | `pendanaan` | `NULL` |
| Submit | `draft` | `dikirim` | `pendanaan` | `pembina_hima` |
| Wadek Approve | `dikirim` | `draft` | `pendanaan` → `laporan` | `NULL` |

### **Business Rules**
- Hima **WAJIB** upload file RAB sebelum bisa submit
- Total anggaran di RAB harus sesuai dengan `total_anggaran` di Usulan
- Jika ada perbedaan signifikan (>10%), approver akan minta revisi
- Approval Wadek III → otomatis pindah ke tahap Laporan
- **Dana dicairkan** setelah Wadek approve RAB

---

## 📊 TAHAP 4: LAPORAN (LPJ)

### **Deskripsi**
Tahap terakhir di mana Hima mengupload LPJ (Laporan Pertanggungjawaban) setelah kegiatan dilaksanakan.

### **Entry Condition**
- Tahap Pendanaan sudah di-approve oleh Wadek III
- Kegiatan pindah ke tahap `laporan` dengan status `draft`
- **Kegiatan sudah dilaksanakan** (tanggal_akhir sudah lewat)

### **Aktivitas**

```
1. Kegiatan Dilaksanakan (Event Execution)
   ↓
2. Hima Buka Halaman Laporan
   ↓
3. Hima Upload LPJ (PDF, max 10MB)
   ↓
4. Hima Upload Dokumentasi (ZIP, foto/video)
   ↓
5. Submit untuk Approval
   ↓
6. Approval Workflow (Pembina → Kaprodi → Wadek III)
   ↓
7. [Decision] Hasil Approval?
   ├─ Disetujui → Kegiatan SELESAI (Status: DISETUJUI)
   ├─ Revisi → Kembali ke step 3 (upload ulang LPJ)
   └─ Ditolak → END
```

### **File Upload Required**

| File Type | Format | Max Size | Required | Description |
|-----------|--------|----------|----------|-------------|
| LPJ | PDF | 10 MB | ✅ Yes | Laporan Pertanggungjawaban lengkap |
| Dokumentasi | ZIP | 10 MB | ✅ Yes | Foto/video kegiatan |

**Isi LPJ (guideline)**:
- Laporan pelaksanaan kegiatan
- Jumlah peserta yang hadir
- Realisasi anggaran (vs RAB)
  - Jika lebih hemat: dana sisa dikembalikan
  - Jika over budget: penjelasan mengapa
- Dokumentasi foto kegiatan (min 10 foto)
- Evaluasi & kesimpulan
- Saran untuk kegiatan serupa di masa depan

**Format Realisasi Anggaran**:
```
Item                | RAB        | Realisasi  | Selisih
--------------------|------------|------------|----------
Konsumsi            | 1,300,000  | 1,250,000  | (50,000) ← Hemat
ATK & Perlengkapan  | 700,000    | 750,000    | 50,000   ← Over
--------------------|------------|------------|----------
TOTAL               | 2,000,000  | 2,000,000  | 0
```

### **Status & Approver Changes**

| Event | Status Before | Status After | Tahap | Current Approver After |
|-------|---------------|--------------|-------|------------------------|
| Upload File | `draft` | `draft` | `laporan` | `NULL` |
| Submit | `draft` | `dikirim` | `laporan` | `pembina_hima` |
| Wadek Approve | `dikirim` | `disetujui` | `laporan` (tetap) | `completed` |

**Catatan Penting**: 
- Approval Wadek III di tahap Laporan **TIDAK** pindah tahap
- Status berubah ke `disetujui` (final state)
- Kegiatan selesai dan tercatat sebagai kegiatan yang sukses

### **Business Rules**
- Hima hanya bisa submit LPJ setelah kegiatan dilaksanakan
- Jika kegiatan belum dilaksanakan (tanggal_akhir > today), sistem tidak izinkan submit
- Hima **WAJIB** upload LPJ dan dokumentasi
- Approval Wadek III → kegiatan selesai dengan status `disetujui`
- LPJ yang sudah di-approve tidak bisa diubah (final record)

---

## 🔄 Transitions Antar Tahap

### **Transition 1: Usulan → Proposal**

**Trigger**: Wadek III approve usulan

**Changes**:
```sql
UPDATE kegiatans SET
  tahap = 'proposal',
  status = 'draft',
  current_approver_role = NULL
WHERE id = ?;
```

**Notification**:
- Email/notif ke Hima: "Usulan Anda telah disetujui! Silakan upload file proposal."

---

### **Transition 2: Proposal → Pendanaan**

**Trigger**: Wadek III approve proposal

**Changes**:
```sql
UPDATE kegiatans SET
  tahap = 'pendanaan',
  status = 'draft',
  current_approver_role = NULL
WHERE id = ?;
```

**Notification**:
- Email/notif ke Hima: "Proposal Anda telah disetujui! Silakan upload RAB untuk pencairan dana."

---

### **Transition 3: Pendanaan → Laporan**

**Trigger**: Wadek III approve RAB

**Changes**:
```sql
UPDATE kegiatans SET
  tahap = 'laporan',
  status = 'draft',
  current_approver_role = NULL
WHERE id = ?;
```

**Actions**:
- Dana dicairkan ke rekening Hima/BEM
- Kegiatan boleh dilaksanakan

**Notification**:
- Email/notif ke Hima: "RAB telah disetujui! Dana akan segera dicairkan. Setelah kegiatan selesai, jangan lupa upload LPJ."

---

### **Transition 4: Laporan → Selesai**

**Trigger**: Wadek III approve LPJ

**Changes**:
```sql
UPDATE kegiatans SET
  status = 'disetujui',
  current_approver_role = 'completed'
WHERE id = ?;
```

**Notification**:
- Email/notif ke Hima: "Selamat! Kegiatan Anda telah selesai dan disetujui. Terima kasih atas partisipasinya."

---

## ⚠️ Decision Points di Setiap Tahap

Setiap tahap memiliki 3 kemungkinan outcome setelah approval workflow:

### **Option 1: ✅ Disetujui**
- **Aksi**: Pindah ke tahap berikutnya (atau selesai jika tahap Laporan)
- **Next Step**: Hima upload dokumen untuk tahap berikutnya

### **Option 2: ⚠️ Revisi**
- **Aksi**: Status → `revisi`, Hima dapat edit/upload ulang
- **Next Step**: Hima perbaiki sesuai catatan approver, lalu re-submit
- **Loop**: Kembali ke approval workflow (ke approver yang sama)

### **Option 3: ❌ Ditolak**
- **Aksi**: Status → `ditolak` (final state)
- **Next Step**: None, workflow berhenti
- **Consequence**: Kegiatan tidak bisa dilanjutkan

---

## 📈 Progress Tracking

**Hima dapat melacak progress kegiatan melalui kombinasi `tahap` dan `status`**:

| Tahap | Status | Progress | Meaning |
|-------|--------|----------|---------|
| `usulan` | `draft` | 0% | Baru dibuat, belum submit |
| `usulan` | `dikirim` | 10% | Submitted, menunggu approval |
| `usulan` | `revisi` | 5% | Diminta revisi |
| `proposal` | `draft` | 25% | Usulan approved, belum upload proposal |
| `proposal` | `dikirim` | 35% | Proposal submitted |
| `pendanaan` | `draft` | 50% | Proposal approved, belum upload RAB |
| `pendanaan` | `dikirim` | 60% | RAB submitted |
| `laporan` | `draft` | 75% | RAB approved, menunggu kegiatan dilaksanakan |
| `laporan` | `dikirim` | 85% | LPJ submitted |
| `laporan` | `disetujui` | 100% | ✅ Kegiatan selesai! |
| any | `ditolak` | 0% | ❌ Ditolak (tidak lanjut) |

**UI Progress Bar**:
```html
<div class="progress">
  <div class="progress-bar bg-success" style="width: {{ $progress }}%">
    {{ $progress }}%
  </div>
</div>
<small>{{ $tahap }} - {{ $status }}</small>
```

---

## 🎯 Key Differences Antar Tahap

| Aspek | Usulan | Proposal | Pendanaan | Laporan |
|-------|--------|----------|-----------|---------|
| **Input** | Form data | File PDF/DOCX | File XLSX/PDF | File PDF + ZIP |
| **File Required** | ❌ No | ✅ Yes | ✅ Yes | ✅ Yes |
| **Approval Levels** | 3 (P→K→W) | 3 (P→K→W) | 3 (P→K→W) | 3 (P→K→W) |
| **After Wadek Approve** | Pindah tahap | Pindah tahap | Pindah tahap | Selesai |
| **Can Edit After Submit** | ❌ No | ❌ No | ❌ No | ❌ No |
| **Can Edit During Revisi** | ✅ Yes | ✅ Yes (replace file) | ✅ Yes (replace file) | ✅ Yes (replace file) |
| **Unique Requirement** | - | Proposal lengkap | RAB detail | Kegiatan sudah dilaksanakan |

---

## 🔧 Implementation Notes

### **Controller Method**: `KegiatanController@approve()`

```php
// Saat Wadek III approve
if ($effectiveRole === 'wadek_iii' && $nextApprover === 'completed') {
    $currentTahap = $kegiatan->tahap;
    
    $nextTahap = match($currentTahap) {
        'usulan' => 'proposal',
        'proposal' => 'pendanaan',
        'pendanaan' => 'laporan',
        'laporan' => 'laporan', // Stay, status jadi 'disetujui'
    };
    
    if ($currentTahap === 'laporan') {
        // Tahap terakhir: set status disetujui
        $kegiatan->update([
            'status' => 'disetujui',
            'current_approver_role' => 'completed',
        ]);
    } else {
        // Pindah ke tahap berikutnya
        $kegiatan->update([
            'tahap' => $nextTahap,
            'status' => 'draft',
            'current_approver_role' => null,
        ]);
    }
}
```

### **File Upload Validation**

```php
$request->validate([
    'file_proposal' => 'required|file|mimes:pdf,docx|max:10240', // 10MB
    'file_rab' => 'required|file|mimes:xlsx,pdf|max:10240',
    'file_lpj' => 'required|file|mimes:pdf|max:10240',
    'file_dokumentasi' => 'required|file|mimes:zip|max:10240',
]);
```

---

## 📚 Referensi

- **Workflow Approval Detail**: Lihat `02-activity-approval.md`
- **Database Schema**: Lihat `docs/DATABASE.md`
- **Controller**: `app/Http/Controllers/KegiatanController.php`
- **Model**: `app/Models/Kegiatan.php`

---

**Dibuat**: April 2026  
**Versi**: 1.0  
**Status**: ✅ Final
