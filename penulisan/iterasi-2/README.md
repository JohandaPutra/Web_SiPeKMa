# Iterasi 2 - Refactoring Upload Workflow (Juni 2026)

## 📋 Overview Iterasi

**Periode**: 2 Juni 2026  
**Focus**: Simplifikasi dan konsistensi upload workflow untuk Proposal, RAB, dan Laporan  
**Status**: ✅ Completed

---

## 🎯 Objektif Iterasi 2

### Problem yang Diidentifikasi (Iterasi 1)

1. **❌ Inkonsistensi Struktur**:
   - Proposal memiliki halaman upload terpisah
   - Laporan memiliki halaman upload terpisah
   - Usulan tidak memiliki upload (hanya data form)
   - Tidak ada standar pola upload yang konsisten

2. **❌ User Experience Issue**:
   - User harus navigasi ke halaman berbeda untuk upload
   - Tidak bisa lihat preview data dan upload di satu tempat
   - Delete button muncul bahkan saat approval process
   - Confusing workflow: show → upload → show again

3. **❌ Logic Error**:
   - Action buttons muncul saat status 'dikirim' (seharusnya hide)
   - Delete buttons tidak conditional berdasarkan status
   - Tidak ada guard untuk mencegah action saat approval

### Solusi yang Diimplementasikan

1. **✅ Inline Upload Pattern**:
   - Merge halaman upload ke halaman show
   - Upload form terintegrasi langsung di halaman detail
   - Preview dan upload di satu halaman (better UX)

2. **✅ Conditional Action Buttons**:
   - Delete buttons hanya muncul saat status `draft`
   - Action buttons hanya muncul saat status `draft` atau `revisi`
   - Hide semua buttons saat status `dikirim`, `disetujui`, atau `ditolak`

3. **✅ Konsistensi Workflow**:
   - Proposal: Upload inline di show page
   - RAB: Upload inline di show page (merge dengan proposal)
   - Laporan: Upload inline di show page
   - Pattern yang sama untuk semua tahap

---

## 📊 Perubahan yang Mempengaruhi UML

### 1. Use Case Diagram
**Use Cases yang Berubah**:
- ❌ ~~Upload Proposal (halaman terpisah)~~ → ✅ Upload Proposal (inline)
- ❌ ~~Upload RAB (halaman terpisah)~~ → ✅ Upload RAB (inline, merged dengan Proposal)
- ❌ ~~Upload Laporan (halaman terpisah)~~ → ✅ Upload Laporan (inline)

**New Actor Constraints**:
- Hima dapat upload **HANYA** saat status `draft` atau `revisi`
- Hima dapat delete **HANYA** saat status `draft`
- Hima **TIDAK** dapat edit/delete saat status `dikirim`, `disetujui`, atau `ditolak`

### 2. Activity Diagram
**Activity yang Berubah**:
- **Submit Proposal**: Tidak lagi navigate ke halaman upload terpisah
- **Submit Laporan**: Tidak lagi navigate ke halaman upload terpisah
- **Edit RAB**: RAB upload merged dengan Proposal page

**New Decision Points**:
- Decision: "File sudah diupload?" menentukan label button (Simpan vs Simpan & Ajukan)
- Decision: "Status == draft?" menentukan visibility delete button
- Decision: "Status in [draft, revisi]?" menentukan visibility action card

### 3. Class Diagram
**Tidak ada perubahan struktur** - hanya perubahan UI layer:
- Model: Kegiatan, KegiatanFile, ApprovalHistory (tidak berubah)
- Relationship: Tetap sama (hasMany, belongsTo)
- Methods: Tidak ada perubahan pada model methods

### 4. Sequence Diagram
**Sequence yang Berubah**:
- **Upload Proposal + RAB**: Sekarang dalam 1 page lifecycle (tidak ada navigate)
- **Upload Laporan**: Sekarang dalam 1 page lifecycle (tidak ada navigate)

**New Message Flow**:
- User submit form → Controller check `submit_laporan` parameter
- If `submit_laporan=1` → validate file exists → update status
- Else → save changes only (no status update)

---

## 📁 File yang Berubah

### Deleted Files
```
❌ resources/views/kegiatan/proposal/upload.blade.php (backed up)
❌ resources/views/kegiatan/laporan/upload.blade.php (backed up)
```

### Modified Files
```
✅ resources/views/kegiatan/proposal/show.blade.php
   - Merge upload form inline
   - Conditional delete buttons (draft only)
   - Fix approval progress bar logic
   - Add modal confirmations

✅ resources/views/kegiatan/laporan/show.blade.php
   - Merge upload form inline
   - Conditional action buttons (draft/revisi only)
   - Fix logic error pada Aksi card
   - Add modal confirmations

✅ app/Http/Controllers/KegiatanController.php
   - Update storeLaporan() to handle inline upload
   - Handle submit_laporan parameter
   - Deprecate uploadLaporanForm() (redirect only)

✅ routes/web.php
   - Comment out kegiatan.laporan.upload route
```

---

## 📈 Metrics

### Consistency Fixes
- **7 inconsistencies** fixed di proposal page
- **1 critical logic error** fixed di laporan page

### Code Reduction
- **-2 view files** (merged into show pages)
- **-1 controller method** (deprecated uploadLaporanForm)
- **-1 route** (kegiatan.laporan.upload commented)

### UX Improvement
- **-2 page navigations** (upload inline di show)
- **+100% clarity** (buttons hanya muncul saat actionable)
- **+1 guard** (status check untuk semua actions)

---

## 🔄 Git Commits

```bash
# Feature branch
git checkout develop
git checkout -b feature/refactor-upload-workflow

# Commits
git commit -m "feat: merge proposal upload form ke show page"
git commit -m "feat: merge laporan upload form ke show page"
git commit -m "feat: conditional delete buttons (draft only)"
git commit -m "fix: logic error Aksi card laporan (hide saat dikirim)"
git commit -m "chore: deprecate upload routes dan controller methods"

# Merge ke develop
git checkout develop
git merge feature/refactor-upload-workflow
```

---

## 📚 Dokumentasi UML

Lihat file-file berikut untuk detail diagram:

1. **[01-use-case-changes.md](01-use-case-changes.md)** - Perubahan Use Case Diagram
2. **[02-activity-proposal.md](02-activity-proposal.md)** - Activity Diagram: Submit Proposal (New)
3. **[03-activity-laporan.md](03-activity-laporan.md)** - Activity Diagram: Submit Laporan (New)
4. **[04-sequence-proposal.md](04-sequence-proposal.md)** - Sequence Diagram: Upload Proposal & RAB (Updated)
5. **[05-sequence-laporan.md](05-sequence-laporan.md)** - Sequence Diagram: Upload Laporan (Updated)

---

## ✅ Testing Checklist

### Proposal Page
- [x] Upload form inline di show page
- [x] Delete button hanya muncul saat draft
- [x] Action card hanya muncul saat draft/revisi
- [x] Progress bar menunjukkan 0-10-33-66-100%
- [x] Modal konfirmasi untuk submit dan delete

### Laporan Page
- [x] Upload form inline di show page
- [x] Delete button hanya muncul saat draft
- [x] Action card hanya muncul saat draft/revisi (NOT dikirim)
- [x] Button label "Simpan & Ajukan" jika file sudah ada
- [x] Button label "Simpan Perubahan" jika file belum ada

### Status Transitions
- [x] Draft → Dikirim (after submit with file)
- [x] Dikirim → Action buttons HIDE
- [x] Revisi → Action buttons SHOW
- [x] Disetujui → All buttons HIDE
- [x] Ditolak → All buttons HIDE

---

## 🎓 Learning & Best Practices

### Pattern Established
```php
// Standard conditional edit pattern
$canEdit = auth()->user()->isHima() 
    && $kegiatan->user_id === auth()->id() 
    && in_array($kegiatan->status, ['draft', 'revisi']);

// Delete button (draft only)
@if($canEdit && $kegiatan->status === 'draft')
    <button class="btn btn-danger" onclick="deleteFile()">Hapus</button>
@endif

// Action card (draft/revisi only)
@if($canEdit && !$completed && !$rejected)
    <!-- Action buttons -->
@endif
```

### Lessons Learned
1. **Always validate status** sebelum show action buttons
2. **Inline forms better UX** daripada separate upload pages
3. **Consistent patterns** across similar features (proposal, laporan)
4. **Guard clauses** prevent user confusion dan invalid actions

---

**Next Iteration**: Consider merging Proposal dan RAB approval menjadi satu tahap (currently separate).
