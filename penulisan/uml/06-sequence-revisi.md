# Sequence Diagram: Revisi & Resubmit

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alternate flow** dari proses approval usulan kegiatan, yaitu skenario ketika approver **meminta revisi** kepada Hima, dan bagaimana Hima melakukan **edit** dan **re-submit** usulan tersebut.

Diagram ini melengkapi happy path (`05-sequence-submit.mmd`) dengan menunjukkan:
- **Request Revisi**: Approver meminta perbaikan dengan memberikan komentar
- **Edit Usulan**: Hima memperbaiki usulan sesuai catatan revisi
- **Re-submit**: Hima submit ulang ke approver yang sama (tidak reset ke level 1)
- **Review Ulang**: Approver review hasil revisi dan approve/reject

## 🎯 Tujuan Diagram

1. **Menunjukkan Alternate Flow**: Skenario non-happy path yang sering terjadi
2. **Menggambarkan Revision Workflow**: Bagaimana sistem handle permintaan revisi
3. **Menjelaskan State Persistence**: Mengapa `current_approver_role` tidak berubah saat revisi
4. **Mendokumentasikan Comment Requirement**: Approver wajib isi alasan revisi

## 📊 4 Scenario Utama

### Scenario 1: Kaprodi Minta Revisi

**Context**: Usulan sudah disetujui Pembina, sekarang di Kaprodi untuk review.

**Flow:**
```
Kaprodi → Browser → Controller → ApprovalHistory & Kegiatan → Database
```

**Key Actions:**
1. Kaprodi buka detail usulan (status: `dikirim`, current_approver: `kaprodi`)
2. Kaprodi review usulan dan histories (timeline approval)
3. Kaprodi menemukan kekurangan:
   - Anggaran terlalu besar untuk jenis kegiatan ini
   - Detail rundown acara kurang lengkap
   - Jadwal perlu diperbaiki
4. Kaprodi click "Minta Revisi"
5. Browser tampilkan modal input komentar
6. Kaprodi **WAJIB isi alasan revisi** (minimal 10 karakter):
   ```
   "Anggaran terlalu besar untuk jenis kegiatan ini.
   Harap kurangi menjadi max Rp 5 juta.
   Detail rundown acara perlu diperjelas."
   ```
7. Kaprodi click "Submit Revisi"
8. Controller validasi:
   - Comment wajib diisi (not null)
   - Comment minimal 10 karakter
   - User adalah approver yang sesuai (role = kaprodi)
9. Create approval history:
   ```php
   ApprovalHistory::create([
     'kegiatan_id' => $id,
     'approver_user_id' => auth()->id(),
     'approver_role' => 'kaprodi',
     'action' => 'revisi', // Bukan 'disetujui'!
     'comment' => $request->comment,
     'tahap' => 'usulan',
     'approved_at' => now(),
   ]);
   ```
10. Update kegiatan status:
    - `status` = `'revisi'`
    - `current_approver_role` = `'kaprodi'` **(TETAP! Tidak berubah)**
11. Redirect dengan success message
12. (Future) Send notification ke Hima

**Database Changes:**
```sql
-- 1. Insert approval history dengan action 'revisi'
INSERT INTO approval_histories (
  kegiatan_id, approver_user_id, approver_role,
  action, comment, tahap, approved_at
) VALUES (?, ?, 'kaprodi', 'revisi', 'Anggaran terlalu...', 'usulan', NOW());

-- 2. Update status ke 'revisi', tapi current_approver_role TETAP
UPDATE kegiatans SET
  status = 'revisi'
  -- current_approver_role TIDAK BERUBAH (tetap 'kaprodi')
WHERE id = ?
```

**Business Rules:**
- ✅ Approver **WAJIB** isi komentar saat minta revisi (minimal 10 karakter)
- ✅ `current_approver_role` **TIDAK BERUBAH** saat revisi (agar re-submit kembali ke approver yang sama)
- ✅ Setiap revisi dicatat di `approval_histories` dengan action `'revisi'`
- ❌ User selain `current_approver_role` tidak bisa request revisi

**Kenapa `current_approver_role` Tidak Berubah?**

Jika current_approver di-reset ke NULL atau ke level sebelumnya, maka:
- ❌ Hima harus submit ulang dari awal (Pembina lagi)
- ❌ Approver yang minta revisi tidak tahu apakah sudah diperbaiki
- ❌ Inefficient workflow

Dengan **mempertahankan** `current_approver_role`:
- ✅ Re-submit langsung ke approver yang minta revisi
- ✅ Approver yang request bisa langsung verify fix
- ✅ Tidak perlu approval ulang dari level sebelumnya (Pembina sudah approve)

---

### Scenario 2: Hima Edit Setelah Revisi

**Context**: Hima mendapat notifikasi bahwa usulan diminta revisi oleh Kaprodi.

**Flow:**
```
Hima → Browser → Controller → Kegiatan → Database
```

**Key Actions:**
1. Hima buka halaman usulan (status: `revisi`)
2. Hima lihat approval timeline:
   - ✅ Pembina Hima approve
   - ⚠️ Kaprodi minta revisi: "Anggaran terlalu besar..."
3. Hima lihat detail catatan revisi dari Kaprodi
4. Hima click "Edit Usulan"
5. Browser tampilkan form edit dengan data existing
6. Hima ubah data sesuai catatan:
   - `total_anggaran`: Rp 8,000,000 → Rp 5,000,000 ✅
   - `deskripsi_kegiatan`: Tambah detail rundown lengkap ✅
   - Perbaiki jadwal sesuai saran ✅
7. Hima click "Update Usulan"
8. Controller validasi input (standar Laravel validation)
9. Update kegiatan dengan data baru:
   ```php
   $kegiatan->update($request->validated());
   ```
10. **Status TETAP `'revisi'`** (belum di-submit ulang)
11. Redirect ke halaman detail dengan success message

**Database Changes:**
```sql
-- Update data usulan (anggaran, deskripsi, dll)
-- Status TETAP 'revisi' (belum di-submit)
UPDATE kegiatans SET
  total_anggaran = 5000000,
  deskripsi_kegiatan = '...detail lengkap...',
  -- other fields yang diubah
  updated_at = NOW()
WHERE id = ?

-- Status dan current_approver_role TIDAK BERUBAH
-- status masih 'revisi'
-- current_approver_role masih 'kaprodi'
```

**Business Rules:**
- ✅ Hima bisa edit usulan dengan status `'revisi'`
- ✅ Setelah edit, status **TETAP `'revisi'`** (belum submit ulang)
- ✅ Hima harus **submit ulang** untuk mengembalikan ke approver
- ❌ Hima tidak bisa langsung approve sendiri setelah edit

---

### Scenario 3: Hima Re-submit Setelah Edit

**Context**: Setelah edit selesai, Hima perlu submit ulang untuk dikembalikan ke Kaprodi.

**Flow:**
```
Hima → Browser → Controller → Kegiatan → Database
```

**Key Actions:**
1. Hima sudah selesai edit usulan
2. Hima click "Submit Ulang"
3. Controller validasi re-submit:
   - Status harus `'revisi'` atau `'draft'`
   - User adalah Hima pemilik usulan
4. Update status:
   - `status` = `'revisi'` → `'dikirim'`
   - `current_approver_role` = **TETAP `'kaprodi'`** (tidak kembali ke Pembina!)
5. Redirect dengan success message
6. (Future) Send notification ke Kaprodi

**Database Changes:**
```sql
-- Update status kembali ke 'dikirim'
-- current_approver_role TETAP (kembali ke Kaprodi)
UPDATE kegiatans SET
  status = 'dikirim'
  -- current_approver_role TIDAK BERUBAH
WHERE id = ?
```

**Business Rules:**
- ✅ Re-submit LANGSUNG ke approver yang minta revisi (Kaprodi)
- ✅ **TIDAK** kembali ke Pembina (level 1)
- ✅ Validasi sama seperti submit pertama (cek status, cek ownership)
- ❌ Tidak bisa re-submit jika status bukan `'revisi'` atau `'draft'`

**Kenapa Tidak Kembali ke Pembina?**

Jika re-submit reset ke Pembina:
- ❌ Pembina sudah approve, tidak efisien review ulang
- ❌ Kaprodi yang minta revisi tidak bisa verify fix
- ❌ Approval workflow jadi redundant

Dengan **kembali langsung ke Kaprodi**:
- ✅ Approver yang request revisi bisa verify perbaikan
- ✅ Tidak perlu re-approve dari level sebelumnya
- ✅ Workflow lebih efficient

---

### Scenario 4: Kaprodi Review Ulang

**Context**: Kaprodi mendapat notifikasi bahwa Hima telah re-submit usulan yang diminta revisi.

**Flow:**
```
Kaprodi → Browser → Controller → Kegiatan & ApprovalHistory → Database
```

**Key Actions:**
1. Kaprodi buka list usulan pending (filter: `current_approver_role = 'kaprodi'`, `status = 'dikirim'`)
2. List menampilkan badge "Re-submit" untuk usulan yang di-revisi
3. Kaprodi click detail usulan yang di-re-submit
4. Browser tampilkan:
   - Data usulan (sudah updated)
   - Approval timeline lengkap:
     - ✅ Pembina Hima approve
     - ⚠️ Kaprodi minta revisi: "Anggaran terlalu..."
     - (Belum ada approve baru dari Kaprodi)
5. Kaprodi review perubahan:
   - ✅ Anggaran: Rp 8jt → Rp 5jt (sesuai request)
   - ✅ Rundown lengkap (sudah detail)
   - ✅ Deskripsi jelas
6. Kaprodi **puas dengan perbaikan**, click "Setujui"
7. Controller approve sama seperti approve biasa:
   - Create approval history (action: `'disetujui'`)
   - Update `current_approver_role` = `'wadek_iii'` (next level)
8. Redirect dengan success message
9. (Future) Send notification ke Hima

**Database Changes:**
```sql
-- 1. Insert approval history (approve setelah revisi fix)
INSERT INTO approval_histories (
  kegiatan_id, approver_user_id, approver_role,
  action, tahap, approved_at
) VALUES (?, ?, 'kaprodi', 'disetujui', 'usulan', NOW());

-- 2. Update ke approver berikutnya
UPDATE kegiatans SET
  current_approver_role = 'wadek_iii'
WHERE id = ?
```

**Approval Timeline Final:**
```
1. Pembina Hima approve (2026-02-01 10:00)
2. Kaprodi minta revisi (2026-02-01 11:00)
   Comment: "Anggaran terlalu besar..."
3. Kaprodi approve (2026-02-02 09:00) ✅
   (setelah Hima fix dan re-submit)
4. (Next: Wadek III review)
```

**Business Rules:**
- ✅ Approval setelah revisi **sama seperti approval biasa**
- ✅ Lanjut ke approver berikutnya (Wadek III)
- ✅ Timeline mencatat semua history (revisi + approve)
- ✅ Kaprodi bisa **minta revisi lagi** jika fix belum sesuai

**Alternative: Kaprodi Minta Revisi Lagi**

Jika Kaprodi belum puas dengan perbaikan:
- Kaprodi bisa click "Minta Revisi" lagi
- Isi comment baru dengan detail perbaikan yang diinginkan
- Hima akan terima revisi kedua, edit lagi, re-submit lagi
- Cycle bisa berulang sampai Kaprodi approve atau tolak

---

## 🔄 Revision Cycle Summary

```
┌─────────────────────────────────────────────────────────┐
│ REVISION WORKFLOW - Complete Cycle                      │
└─────────────────────────────────────────────────────────┘

1️⃣ Kaprodi Request Revisi
   action: 'revisi'
   status: dikirim → revisi
   current_approver_role: kaprodi (TETAP)
   ─────────────────────────────────────
   Notification: Hima ⬅ "Diminta revisi oleh Kaprodi"

2️⃣ Hima Edit Usulan
   Update data (anggaran, deskripsi, dll)
   status: revisi (TETAP)
   current_approver_role: kaprodi (TETAP)
   ─────────────────────────────────────
   Belum kembali ke Kaprodi (belum submit)

3️⃣ Hima Re-submit
   status: revisi → dikirim
   current_approver_role: kaprodi (TETAP)
   ─────────────────────────────────────
   Notification: Kaprodi ⬅ "Hima re-submit usulan"

4️⃣ Kaprodi Review Ulang
   Option A: Approve ✅
     action: 'disetujui'
     current_approver_role: kaprodi → wadek_iii
     Lanjut ke level berikutnya
   
   Option B: Minta Revisi Lagi ⚠️
     action: 'revisi' (kedua kalinya)
     Cycle kembali ke step 1
   
   Option C: Tolak ❌
     action: 'ditolak'
     Usulan selesai (tidak lanjut)

✅ Revision Cycle Selesai (jika approve)
➡️ Lanjut ke Wadek III
```

---

## 📊 Object Interactions

### Participants (Objects)

| Object | Type | Responsibility |
|--------|------|---------------|
| **Kaprodi** | Actor | Approver level 2 yang request revisi |
| **Hima** | Actor | Mahasiswa yang edit dan re-submit |
| **Browser** | UI Component | Interface untuk input komentar revisi |
| **KegiatanController** | Controller | Handle revisi request, validasi comment |
| **Kegiatan Model** | Model | Update status dan maintain `current_approver_role` |
| **ApprovalHistory Model** | Model | Record revisi dengan action `'revisi'` |
| **Database** | Data Layer | Persist approval history dan status changes |

### Key Differences vs Happy Path

| Aspect | Happy Path | Revision Flow |
|--------|-----------|---------------|
| **Action** | `'disetujui'` | `'revisi'` |
| **Comment** | Optional | **WAJIB** (min 10 chars) |
| **Status Change** | `dikirim` (tetap) | `dikirim` → `revisi` |
| **current_approver_role** | Berubah ke next level | **TETAP** (tidak berubah) |
| **Re-submit Target** | N/A | Ke approver yang sama |
| **Approval History** | 1 record (approve) | 2+ records (revisi, lalu approve) |

---

## 🛠️ Cara Menggunakan Diagram

### 1️⃣ View di VS Code

**Install Extension** (jika belum):
```
Mermaid Preview (bierner.markdown-mermaid)
```

**Cara View:**
1. Buka file `06-sequence-revisi.mmd`
2. Klik kanan → "Markdown: Open Preview to the Side"
3. Diagram akan muncul di panel sebelah

### 2️⃣ View di Mermaid Live

**Online Editor**: https://mermaid.live/

**Langkah:**
1. Buka https://mermaid.live/
2. Copy semua isi file `06-sequence-revisi.mmd`
3. Paste di editor sebelah kiri
4. Diagram otomatis render di kanan
5. Download sebagai PNG/SVG jika perlu

### 3️⃣ View di PlantUML Online

**Online Editor**: http://www.plantuml.com/plantuml/uml/

**Langkah:**
1. Buka http://www.plantuml.com/plantuml/uml/
2. Copy semua isi file `06-sequence-revisi.puml`
3. Paste di text area
4. Diagram otomatis render
5. Download PNG/SVG

**Alternatif - VS Code Extension**:
```
PlantUML (jebbs.plantuml)
```
- Buka `.puml` file
- Press `Alt+D` untuk preview

### 4️⃣ Export ke PNG/PDF/SVG

Lihat panduan lengkap di: `penulisan/export/README.md`

**Quick Export (Mermaid Live):**
1. Render diagram di https://mermaid.live/
2. Click "Actions" → "PNG"
3. Pilih quality: High (untuk thesis)
4. Download

**Quick Export (PlantUML):**
1. Render di VS Code dengan extension
2. Right-click → "Export Current Diagram"
3. Pilih format (PNG/SVG/PDF)

---

## 🔍 Key Features Diagram

### ✅ Fitur yang Ditunjukkan

1. **Request Revisi dengan Comment**
   - Approver WAJIB isi alasan revisi
   - Validation: minimal 10 karakter
   - Comment disimpan di approval_histories

2. **State Persistence (current_approver_role)**
   - `current_approver_role` **TIDAK BERUBAH** saat revisi
   - Re-submit kembali ke approver yang sama
   - Tidak reset ke level 1 (efficient workflow)

3. **Edit & Re-submit Workflow**
   - Hima edit usulan (status tetap `'revisi'`)
   - Hima submit ulang (status `'revisi'` → `'dikirim'`)
   - Kembali ke approver yang request revisi

4. **Review Ulang (Verify Fix)**
   - Approver lihat approval timeline (termasuk history revisi)
   - Approver compare perubahan data
   - Approver bisa approve atau minta revisi lagi

5. **Multiple Revision Cycle**
   - Bisa minta revisi berkali-kali sampai puas
   - Setiap revisi dicatat di approval_histories
   - Timeline lengkap untuk audit trail

### ❌ Fitur yang TIDAK Ditunjukkan

- Tolak usulan → Akan ada diagram terpisah (future)
- Notification detail (email/push) → Future feature
- File attachment saat revisi → Akan di tahap Proposal
- Deadline tracking → Future enhancement

---

## 🎓 Penjelasan untuk Laporan Skripsi

### Bagian yang Dikutip di Laporan

**BAB 3: Analisis dan Perancangan Sistem**

**3.X Sequence Diagram - Revisi & Resubmit**

Sequence diagram berikut melengkapi diagram Submit & Approve (`05-sequence-submit.md`) dengan menunjukkan **alternate flow** ketika approver meminta revisi terhadap usulan kegiatan.

**Scenario Revisi:**

Dalam proses approval, approver (Kaprodi/Wadek III) dapat meminta revisi jika menemukan kekurangan dalam usulan, seperti:
- Anggaran tidak sesuai dengan jenis kegiatan
- Detail rundown acara kurang lengkap
- Jadwal kegiatan perlu penyesuaian
- Dokumen pendukung kurang

**Karakteristik Workflow Revisi:**
1. **Comment Required**: Approver WAJIB mengisi alasan revisi (minimal 10 karakter)
2. **State Persistence**: `current_approver_role` tidak berubah saat revisi
3. **Direct Return**: Re-submit langsung kembali ke approver yang request revisi
4. **Iterative Process**: Revisi bisa berulang sampai approver puas

**Alur Proses:**

[Sisipkan gambar diagram di sini - export PNG dengan resolusi tinggi]

**Penjelasan Detail Alur:**

1. **Kaprodi Request Revisi**
   - Kaprodi review usulan dan menemukan kekurangan
   - Kaprodi click "Minta Revisi" dan isi komentar detail
   - Sistem validasi komentar (wajib diisi, min 10 karakter)
   - Sistem create approval history dengan action `'revisi'`
   - Sistem update status ke `'revisi'`, tapi `current_approver_role` **TETAP `'kaprodi'`**
   - Hima mendapat notifikasi revisi

2. **Hima Edit Usulan**
   - Hima buka usulan dan lihat catatan revisi dari Kaprodi
   - Hima edit data usulan sesuai catatan (anggaran, deskripsi, jadwal)
   - Sistem update data usulan, tapi status tetap `'revisi'`
   - Usulan belum kembali ke Kaprodi (belum di-submit ulang)

3. **Hima Re-submit**
   - Setelah edit selesai, Hima click "Submit Ulang"
   - Sistem update status ke `'dikirim'`
   - `current_approver_role` **TETAP `'kaprodi'`** (tidak kembali ke Pembina)
   - Usulan kembali ke Kaprodi untuk review ulang

4. **Kaprodi Review Ulang**
   - Kaprodi mendapat notifikasi re-submit
   - Kaprodi buka usulan dan lihat perubahan data
   - Kaprodi lihat approval timeline lengkap (termasuk history revisi)
   - Jika puas dengan perbaikan:
     - Kaprodi click "Setujui"
     - Sistem create approval history dengan action `'disetujui'`
     - Sistem update `current_approver_role` ke `'wadek_iii'` (next level)
   - Jika belum puas:
     - Kaprodi bisa minta revisi lagi (cycle berulang)

**Design Decision: Kenapa `current_approver_role` Tidak Berubah?**

Sistem mempertahankan `current_approver_role` saat revisi dengan alasan:

| Jika Reset ke NULL/Level 1 | Jika Tetap di Level yang Minta Revisi |
|----------------------------|----------------------------------------|
| ❌ Hima harus submit ulang dari awal | ✅ Re-submit langsung ke approver yang request |
| ❌ Pembina harus review ulang (redundant) | ✅ Approver yang request bisa verify fix langsung |
| ❌ Approver yang minta revisi tidak tahu kapan diperbaiki | ✅ Workflow lebih efficient |

**Approval Timeline Setelah Revisi:**

Contoh timeline approval dengan revisi:
```
1. 2026-02-01 10:00 - Pembina Hima approve ✅
2. 2026-02-01 11:00 - Kaprodi minta revisi ⚠️
   "Anggaran terlalu besar, kurangi menjadi max Rp 5jt"
3. 2026-02-02 09:00 - Kaprodi approve ✅
   (setelah Hima edit dan re-submit)
4. 2026-02-02 10:00 - Wadek III review... (pending)
```

Timeline ini menunjukkan **transparansi** proses approval dan memberikan **audit trail** yang jelas untuk setiap keputusan.

---

## 📝 Catatan Pengembangan

### Related Files

- **Controller**: `app/Http/Controllers/KegiatanController.php`
  - Method `revisi()` - Handle request revisi dari approver
  - Method `update()` - Handle edit usulan oleh Hima
  - Method `submit()` - Handle re-submit setelah revisi
  
- **Model**: `app/Models/Kegiatan.php`, `app/Models/ApprovalHistory.php`
  - Scope `scopeRevisi()` untuk filter usulan dengan status revisi
  - Accessor untuk display revisi count
  
- **Database**: `database/migrations/*_create_approval_histories_table.php`
  - Field `comment` untuk alasan revisi
  - Field `action` enum: `'revisi'`, `'disetujui'`, `'ditolak'`
  
- **View**: `resources/views/kegiatan/show.blade.php`
  - Modal input komentar revisi
  - Display catatan revisi dari approver
  - Button "Submit Ulang" untuk re-submit

### Validation Rules

**Request Revisi:**
```php
$request->validate([
    'comment' => 'required|string|min:10',
], [
    'comment.required' => 'Alasan revisi wajib diisi',
    'comment.min' => 'Alasan revisi minimal 10 karakter',
]);
```

**Re-submit:**
```php
// Validasi status
if (!in_array($kegiatan->status, ['draft', 'revisi'])) {
    return back()->with('error', 'Usulan tidak dapat disubmit');
}

// Validasi ownership
if ($kegiatan->user_id !== auth()->id()) {
    return back()->with('error', 'Anda tidak berhak submit usulan ini');
}
```

### Testing Checklist

Untuk menguji revision workflow:

- [ ] Login sebagai Kaprodi, buka usulan pending (status: dikirim)
- [ ] Click "Minta Revisi"
- [ ] Isi komentar < 10 karakter, pastikan validation error
- [ ] Isi komentar valid, submit revisi
- [ ] Pastikan status berubah ke 'revisi', current_approver_role tetap 'kaprodi'
- [ ] Pastikan create record di approval_histories (action: 'revisi')
- [ ] Login sebagai Hima, buka usulan (status: revisi)
- [ ] Lihat catatan revisi dari Kaprodi
- [ ] Edit data usulan (ubah anggaran, deskripsi)
- [ ] Pastikan status tetap 'revisi' setelah update
- [ ] Click "Submit Ulang", pastikan status berubah ke 'dikirim'
- [ ] **CRITICAL**: Pastikan current_approver_role tetap 'kaprodi' (tidak reset)
- [ ] Login sebagai Kaprodi, filter usulan pending
- [ ] Pastikan usulan yang di-re-submit ada di list (badge "Re-submit")
- [ ] Buka detail, lihat approval timeline (ada record revisi)
- [ ] Approve usulan, pastikan lanjut ke Wadek III
- [ ] Cek approval_histories: harus ada 2 record dari Kaprodi (1 revisi, 1 approve)

### Edge Cases

1. **Multiple Revisions**:
   - Approver bisa minta revisi berkali-kali
   - Setiap revisi dicatat terpisah di approval_histories
   - Timeline akan panjang jika banyak revisi

2. **Different Approver Request Revisi**:
   - Jika Pembina minta revisi, current_approver tetap 'pembina_hima'
   - Jika Wadek III minta revisi, current_approver tetap 'wadek_iii'
   - Logic sama untuk semua level approver

3. **Revisi Setelah Tahap Berpindah**:
   - Jika usulan sudah di tahap Proposal, tidak bisa kembali ke tahap Usulan
   - Revisi hanya untuk tahap yang sedang aktif

---

## 🔗 Diagram Terkait

- **Use Case Diagram**: `01-use-case-diagram.md` (UC-07: Meminta Revisi, UC-03: Mengedit Usulan)
- **Activity Diagram - Approval**: `02-activity-approval.md` (Decision node: Approve/Revisi/Tolak)
- **Sequence Diagram - Submit & Approve**: `05-sequence-submit.md` (Happy path untuk comparison)
- **Class Diagram**: `04-class-diagram.md` (ApprovalHistory dengan field action dan comment)
- **ERD**: `../erd/database-schema.dbml` (approval_histories table schema)

---

**File**: `penulisan/uml/06-sequence-revisi.md`  
**Created**: 2026-02-02  
**Last Updated**: 2026-02-02  
**Version**: 1.0  
**Author**: AI Agent (GitHub Copilot)
