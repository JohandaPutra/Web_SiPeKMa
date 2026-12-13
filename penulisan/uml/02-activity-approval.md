# Activity Diagram - Workflow Approval SIPEKMA

## 📋 Deskripsi

Activity Diagram ini menggambarkan alur lengkap **workflow approval bertingkat** untuk usulan kegiatan, dari Hima submit hingga final approval oleh Wadek III atau rejection.

---

## 🎯 Tujuan Diagram

Menjelaskan:
1. ✅ Alur approval 3 tingkat (Pembina → Kaprodi → Wadek III)
2. ✅ Decision points di setiap level approval
3. ✅ Alternate flows (Approve, Revisi, Tolak)
4. ✅ Status transitions kegiatan
5. ✅ Peran setiap aktor dalam workflow

---

## 👥 Swimlanes (Aktor)

Diagram menggunakan **4 swimlanes** untuk memisahkan aktivitas setiap aktor:

### 1. **Hima** (Himpunan Mahasiswa)
- Membuat usulan
- Submit untuk approval
- Edit usulan jika diminta revisi
- Re-submit setelah revisi

### 2. **Pembina Hima**
- Review usulan (approval level 1)
- Approve / Revisi / Tolak

### 3. **Kaprodi** (Kepala Program Studi)
- Review usulan (approval level 2)
- Approve / Revisi / Tolak
- Hanya bisa review jika Pembina sudah approve

### 4. **Wadek III** (Wakil Dekan III)
- Review usulan (approval level 3 - final)
- Approve / Revisi / Tolak
- Hanya bisa review jika Kaprodi sudah approve
- Approval Wadek → usulan pindah ke tahap berikutnya

---

## 📊 Flow Breakdown

### **Phase 1: Pembuatan Usulan (Hima)**

```
START
  ↓
Hima Buat Usulan
  ↓
Isi Form Usulan (Nama, Deskripsi, Tanggal, Tempat, Anggaran, dll)
  ↓
Simpan Draft
  ↓
[Decision] Data Lengkap & Valid?
  ├─ No → Edit Usulan (loop)
  └─ Yes → Submit untuk Persetujuan
```

**Status Changes**:
- Initial: `status = 'draft'`, `current_approver_role = NULL`
- After Submit: `status = 'dikirim'`, `current_approver_role = 'pembina_hima'`

**Business Rules**:
- Hima hanya bisa submit jika data sudah lengkap dan valid
- Validasi Laravel: required fields, valid dates, valid budget
- Setelah submit, Hima tidak bisa edit sampai di-revisi

---

### **Phase 2: Review Pembina Hima (Level 1)**

```
Pembina Review Usulan
  ↓
Cek Detail & Kelayakan
  ↓
[Decision] Keputusan Pembina?
  ├─ Approve ✅ → Lanjut ke Kaprodi
  ├─ Revisi ⚠️ → Kembali ke Hima
  └─ Tolak ❌ → END (Ditolak)
```

#### **Option A: Approve**
```
Pembina Click "Setujui"
  ↓
(Optional) Isi Komentar Approval
  ↓
Catat Approval History
  - approver_user_id: ID Pembina
  - approver_role: 'pembina_hima'
  - action: 'disetujui'
  - comment: (optional)
  - tahap: 'usulan'
  ↓
Update current_approver_role → 'kaprodi'
  ↓
Lanjut ke Kaprodi Review
```

**Status Changes**:
- `status = 'dikirim'` (tetap)
- `current_approver_role = 'kaprodi'`

#### **Option B: Revisi**
```
Pembina Click "Minta Revisi"
  ↓
Isi Alasan Revisi (WAJIB, min 10 karakter)
  ↓
Catat Approval History
  - action: 'revisi'
  - comment: Alasan revisi
  ↓
Update status → 'revisi'
Update current_approver_role → 'pembina_hima' (tetap)
  ↓
Notifikasi ke Hima
  ↓
[Swimlane: Hima]
Hima Edit Usulan Sesuai Catatan
  ↓
Hima Re-submit
  ↓
Update status → 'dikirim'
  ↓
Kembali ke Pembina Review (loop)
```

**Status Changes**:
- `status = 'revisi'`
- `current_approver_role = 'pembina_hima'` (tetap, akan kembali ke Pembina setelah re-submit)

**Business Rules**:
- Comment revisi WAJIB diisi (validation: required|min:10)
- Hima dapat edit usulan hanya saat status `revisi`
- Setelah re-submit, workflow kembali ke approver yang minta revisi

#### **Option C: Tolak**
```
Pembina Click "Tolak"
  ↓
Isi Alasan Penolakan (WAJIB)
  ↓
Catat Approval History
  - action: 'ditolak'
  - comment: Alasan penolakan
  ↓
Update status → 'ditolak' (FINAL STATE)
  ↓
Notifikasi ke Hima
  ↓
END (Workflow Berhenti)
```

**Status Changes**:
- `status = 'ditolak'` (final, tidak bisa diubah)

**Business Rules**:
- Penolakan adalah keputusan final
- Hima tidak bisa edit atau re-submit
- Usulan tidak bisa dilanjutkan ke tahap berikutnya

---

### **Phase 3: Review Kaprodi (Level 2)**

**Entry Condition**: Pembina sudah approve

```
Kaprodi Review Usulan
  ↓
Cek Detail & Alignment dengan Prodi
  ↓
[Decision] Keputusan Kaprodi?
  ├─ Approve ✅ → Lanjut ke Wadek III
  ├─ Revisi ⚠️ → Kembali ke Hima
  └─ Tolak ❌ → END (Ditolak)
```

**Flow sama seperti Pembina**, dengan perbedaan:

#### **If Approve**:
- `current_approver_role = 'wadek_iii'`

#### **If Revisi**:
- `status = 'revisi'`
- `current_approver_role = 'kaprodi'` (tetap)
- Setelah Hima re-submit → kembali ke Kaprodi (bukan Pembina)

#### **If Tolak**:
- `status = 'ditolak'` (final)

**Business Rules**:
- Kaprodi hanya bisa review jika Pembina sudah approve
- Jika Kaprodi minta revisi, Hima edit dan re-submit ke Kaprodi lagi (tidak perlu mulai dari Pembina)

---

### **Phase 4: Review Wadek III (Level 3 - Final)**

**Entry Condition**: Pembina & Kaprodi sudah approve

```
Wadek III Review Usulan
  ↓
Cek Detail & Alignment dengan Fakultas
  ↓
[Decision] Keputusan Wadek III?
  ├─ Approve ✅ → Pindah Tahap Berikutnya
  ├─ Revisi ⚠️ → Kembali ke Hima
  └─ Tolak ❌ → END (Ditolak)
```

#### **Option A: Approve** (Perbedaan penting!)
```
Wadek III Click "Setujui"
  ↓
Catat Approval History
  - approver_role: 'wadek_iii'
  - action: 'disetujui'
  ↓
Update current_approver_role → 'completed'
  ↓
🎯 PINDAH KE TAHAP BERIKUTNYA
  - Tahap 'usulan' → 'proposal'
  - Status → 'draft'
  - current_approver_role → NULL
  ↓
Notifikasi ke Hima
  ↓
[Swimlane: Hima]
Hima Upload Dokumen Proposal
  ↓
Hima Submit Proposal (ulang approval flow)
```

**Status Changes**:
- `status = 'dikirim'` → `'draft'` (untuk tahap baru)
- `tahap = 'usulan'` → `'proposal'`
- `current_approver_role = 'wadek_iii'` → `NULL`

**Business Rules**:
- Approval Wadek adalah final approval untuk tahap tersebut
- Setelah Wadek approve, kegiatan otomatis pindah ke tahap berikutnya:
  - Usulan → Proposal
  - Proposal → Pendanaan
  - Pendanaan → Laporan
  - Laporan → Status `disetujui` (selesai)
- Setiap tahap baru, Hima harus upload dokumen dan submit lagi untuk approval

#### **Option B: Revisi**
```
Wadek III Click "Minta Revisi"
  ↓
Isi Alasan Revisi (WAJIB)
  ↓
Update status → 'revisi'
Update current_approver_role → 'wadek_iii' (tetap)
  ↓
Hima Edit & Re-submit
  ↓
Kembali ke Wadek III Review
```

**Business Rules**:
- Jika Wadek minta revisi, workflow kembali ke Wadek (tidak perlu ulang dari Pembina/Kaprodi)
- Hima hanya perlu memperbaiki hal yang diminta oleh Wadek

#### **Option C: Tolak**
- Same as Pembina/Kaprodi: `status = 'ditolak'` (final)

---

## 🔄 Status Transitions Summary

### **Diagram Status State Machine**

```
DRAFT
  ↓ (Submit)
DIKIRIM
  ├─ (Approve) → Next Approver → DIKIRIM
  ├─ (Revisi) → REVISI → (Re-submit) → DIKIRIM
  └─ (Tolak) → DITOLAK (Final)

Special Case (Wadek Approve):
DIKIRIM (Wadek Approve)
  ↓
Pindah Tahap
  ↓
DRAFT (tahap baru)
```

### **Status Values**

| Status | Deskripsi | Editable by Hima | Next Action |
|--------|-----------|------------------|-------------|
| `draft` | Usulan baru / tahap baru setelah approved | ✅ Yes | Submit |
| `dikirim` | Submitted, menunggu approval | ❌ No | Wait for approver |
| `revisi` | Approver minta revisi | ✅ Yes | Edit & re-submit |
| `disetujui` | Final approval (tahap laporan) | ❌ No | Completed |
| `ditolak` | Rejected, tidak bisa dilanjutkan | ❌ No | None (final) |

### **Current Approver Role Values**

| Value | Meaning | Next If Approve |
|-------|---------|-----------------|
| `pembina_hima` | Menunggu Pembina review | `kaprodi` |
| `kaprodi` | Menunggu Kaprodi review | `wadek_iii` |
| `wadek_iii` | Menunggu Wadek review | `completed` |
| `completed` | Approval selesai | Pindah tahap |
| `NULL` | Belum di-submit / tahap baru | N/A |

---

## ⚠️ Decision Points

### **Decision 1: Data Lengkap & Valid?**
- **Input**: Form usulan kegiatan
- **Condition**: 
  - Semua required fields terisi
  - Tanggal valid (tanggal_akhir >= tanggal_mulai)
  - Total anggaran > 0
- **Yes**: Lanjut ke submit
- **No**: Hima harus edit/lengkapi data

### **Decision 2: Keputusan Pembina/Kaprodi/Wadek?**
- **Input**: Usulan kegiatan yang sudah di-submit
- **Options**:
  1. **Approve**: Usulan layak, lanjut ke approver berikutnya
  2. **Revisi**: Ada kekurangan, Hima perlu perbaiki
  3. **Tolak**: Usulan tidak layak, workflow berhenti

**Kriteria Approve**:
- Data lengkap dan akurat
- Kegiatan sesuai dengan visi/misi prodi/fakultas
- Anggaran realistis
- Jadwal kegiatan tidak bertabrakan
- Proposal lengkap (untuk tahap proposal)

**Kriteria Revisi**:
- Data kurang lengkap
- Anggaran perlu penyesuaian
- Jadwal perlu diubah
- Proposal kurang detail

**Kriteria Tolak**:
- Kegiatan melanggar peraturan kampus
- Anggaran terlalu besar dan tidak realistis
- Kegiatan tidak relevan dengan akademik
- Duplicate dengan kegiatan lain

---

## 🔁 Loops (Iterasi)

### **Loop 1: Edit Draft**
```
CREATE DRAFT → SAVE → [Data Valid?]
                         ↓ No
                       EDIT ──┘
                         ↓ Yes
                      SUBMIT
```

**Kondisi Exit**: Data lengkap & valid

### **Loop 2: Revisi → Re-submit → Review**
```
PEMBINA REVISI → HIMA EDIT → HIMA RE-SUBMIT → PEMBINA REVIEW
                                                      ↓
                                                 [Decision]
                                                      ├─ Approve: Exit loop
                                                      ├─ Revisi: Loop again
                                                      └─ Tolak: End
```

**Kondisi Exit**: 
- Approver approve (exit to next approver)
- Approver tolak (exit to end)

**Max Iterations**: Tidak ada limit (tapi prakteknya jarang lebih dari 2-3 revisi)

---

## 🎨 Color Coding (Mermaid)

| Color | Komponen | Meaning |
|-------|----------|---------|
| 🔵 Blue (`#e1f5ff`) | Start/End nodes | Entry & exit points |
| 🟠 Orange (`#fff3e0`) | Process activities | Normal activities |
| 🟣 Purple (`#f3e5f5`) | Decision diamonds | Decision points |
| 🟢 Green (`#e8f5e9`) | Approve actions | Positive outcome |
| 🔴 Red (`#ffebee`) | Reject actions | Negative outcome |
| 🟡 Yellow (`#fff9c4`) | Revisi actions | Alternate outcome |

---

## 📌 Key Points

1. **Sequential Approval**: Approval harus berurutan (Pembina → Kaprodi → Wadek). Tidak bisa skip level.

2. **Revisi Flexibility**: Jika approver minta revisi, Hima hanya perlu memperbaiki dan re-submit ke approver yang sama (tidak perlu mulai dari Pembina lagi).

3. **Final Approval Effect**: Approval Wadek III memiliki efek khusus → pindah ke tahap berikutnya (Usulan → Proposal → Pendanaan → Laporan).

4. **Status Persistence**: Status `ditolak` adalah final state. Tidak ada recovery dari status ini.

5. **Multi-Stage**: Diagram ini berlaku untuk semua 4 tahapan (Usulan, Proposal, Pendanaan, Laporan). Setiap tahap harus melalui approval 3 level yang sama.

---

## 🧪 Testing Scenarios

### **Scenario 1: Happy Path (Approve Semua)**
```
Hima Create → Submit → Pembina Approve → Kaprodi Approve → Wadek Approve → Pindah ke Proposal
```
**Expected**: 
- Status: `draft` → `dikirim` → `dikirim` → `dikirim` → `draft` (tahap proposal)
- Tahap: `usulan` → `proposal`

### **Scenario 2: Revisi di Level Kaprodi**
```
Hima Submit → Pembina Approve → Kaprodi Revisi → Hima Edit → Re-submit → Kaprodi Approve → Wadek Approve
```
**Expected**:
- Status: `dikirim` → `dikirim` → `revisi` → `dikirim` → `dikirim` → `draft` (tahap proposal)
- Total approval histories: 5 records (Pembina Approve, Kaprodi Revisi, Kaprodi Approve, Wadek Approve)

### **Scenario 3: Ditolak oleh Pembina**
```
Hima Submit → Pembina Tolak → END
```
**Expected**:
- Status: `dikirim` → `ditolak`
- Workflow berhenti, Hima tidak bisa lanjutkan

### **Scenario 4: Multiple Revisi**
```
Hima Submit → Pembina Revisi → Edit → Re-submit → Pembina Revisi → Edit → Re-submit → Pembina Approve → ...
```
**Expected**:
- Boleh revisi berkali-kali sampai Pembina approve atau tolak
- Setiap revisi tercatat di approval history

---

## 🔧 Implementation Notes

### **Controller Method**: `KegiatanController@approve()`
```php
public function approve(Request $request, Kegiatan $kegiatan)
{
    // Determine next approver
    $nextApprover = match($effectiveRole) {
        'pembina_hima' => 'kaprodi',
        'kaprodi' => 'wadek_iii',
        'wadek_iii' => 'completed',
    };
    
    // If completed, pindah tahap
    if ($nextApprover === 'completed') {
        $nextTahap = match($kegiatan->tahap) {
            'usulan' => 'proposal',
            'proposal' => 'pendanaan',
            'pendanaan' => 'laporan',
            'laporan' => 'laporan', // Stay
        };
        
        $kegiatan->update([
            'tahap' => $nextTahap,
            'status' => 'draft',
            'current_approver_role' => null,
        ]);
    } else {
        $kegiatan->update([
            'current_approver_role' => $nextApprover,
        ]);
    }
}
```

### **Controller Method**: `KegiatanController@revisi()`
```php
public function revisi(Request $request, Kegiatan $kegiatan)
{
    $request->validate([
        'comment' => 'required|min:10',
    ]);
    
    ApprovalHistory::create([
        'action' => 'revisi',
        'comment' => $request->comment,
        // ...
    ]);
    
    $kegiatan->update([
        'status' => 'revisi',
        // current_approver_role tetap sama
    ]);
}
```

---

## 📚 Referensi

- **Database**: Lihat `docs/DATABASE.md` untuk schema `kegiatans` dan `approval_histories`
- **Controller**: `app/Http/Controllers/KegiatanController.php`
- **Model**: `app/Models/Kegiatan.php`, `app/Models/ApprovalHistory.php`
- **Routes**: `routes/web.php` (approval routes)

---

**Dibuat**: April 2026  
**Versi**: 1.0  
**Status**: ✅ Final
