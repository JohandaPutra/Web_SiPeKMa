# Sequence Diagram: Upload Laporan (Iterasi 2 - Inline + Bug Fix)

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur upload laporan (LPJ)** dengan pola **inline upload** yang baru di Iterasi 2, termasuk **fix critical logic error** pada visibility Aksi card.

**Key Difference dari Iterasi 1**:
- ❌ Tidak ada navigation ke halaman /laporan/upload terpisah
- ✅ Upload form inline di halaman show
- ✅ Single page lifecycle (no redirects)
- ✅ **Fixed**: Aksi card hidden saat status 'dikirim' (critical bug fix)

---

## 🎯 Tujuan Diagram

1. **Menunjukkan Message Flow**: Urutan pemanggilan method antar objects
2. **Menggambarkan Inline Upload Pattern**: Upload tanpa navigate
3. **Mendokumentasikan Bug Fix**: Logic error pada Aksi card visibility
4. **Menjelaskan Conditional Submit**: Submit hanya jika file uploaded

---

## 📊 Actors & Components

| Type | Name | Description |
|------|------|-------------|
| **Actor** | Hima | Mahasiswa pemilik kegiatan |
| **UI** | Browser | Client-side interface |
| **Controller** | KegiatanController | Handle request/response laporan |
| **Model** | Kegiatan | Eloquent model untuk tabel kegiatans |
| **Model** | KegiatanFile | Eloquent model untuk tabel kegiatan_files |
| **Storage** | Storage Facade | Laravel file storage system |
| **Database** | MySQL | Persistent data store |

---

## 📊 Scenario 1: Page Load (With Bug Fix)

### Flow Overview
```
Hima → Browser → KegiatanController → Kegiatan → KegiatanFile → Database
```

### Message Flow

```mermaid
sequenceDiagram
    participant H as Hima
    participant B as Browser
    participant C as KegiatanController
    participant K as Kegiatan Model
    participant F as KegiatanFile Model
    participant DB as Database
    
    Note over H,DB: Precondition: Tahap = laporan
    
    H->>B: Navigate to /laporan/{id}
    B->>C: GET kegiatan.laporan.show
    
    %% Load Kegiatan Data
    C->>K: find($id)
    K->>DB: SELECT * FROM kegiatans<br/>WHERE id=? AND tahap='laporan'
    DB-->>K: Kegiatan data
    K-->>C: Kegiatan object
    
    %% Load Existing File
    C->>F: getFileByTahap('laporan')
    F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=?<br/>  AND tahap='laporan'<br/>ORDER BY created_at DESC LIMIT 1
    DB-->>F: LPJ file (or null)
    F-->>C: Existing file (if any)
    
    %% Calculate $canEdit
    C->>C: $canEdit = (isHima && isOwner<br/>&& status in [draft, revisi])
    
    Note over C: CRITICAL: Check status<br/>for Aksi card visibility
    
    alt Status = draft OR revisi
        C->>C: $canEdit = TRUE
        C-->>B: Render with upload form<br/>+ Aksi card VISIBLE ✅
        B-->>H: Display editable form<br/>Action buttons VISIBLE
    else Status = dikirim (approval process)
        C->>C: $canEdit = FALSE
        C-->>B: Render read-only<br/>+ Aksi card HIDDEN ✅
        B-->>H: Display read-only view<br/>Action buttons HIDDEN
        Note right of B: BUG FIX APPLIED:<br/>Before: Aksi visible ❌<br/>After: Aksi hidden ✅
    else Status = disetujui OR ditolak
        C->>C: $canEdit = FALSE
        C-->>B: Render read-only<br/>+ Aksi card HIDDEN
        B-->>H: Display final state<br/>No edit/delete allowed
    end
```

### Key Messages

| From | To | Message | Parameters | Return |
|------|----|---------|-----------| -------|
| Browser | Controller | `GET /laporan/{id}` | kegiatan_id | HTML Response |
| Controller | Kegiatan | `find($id)` | id | Kegiatan object |
| Controller | KegiatanFile | `getFileByTahap('laporan')` | tahap | File object or null |
| Controller | Controller | Calculate `$canEdit` | status, user | boolean |

### Database Queries

**Query 1: Load Kegiatan**
```sql
SELECT * FROM kegiatans 
WHERE id = 123 
  AND tahap = 'laporan';
```

**Query 2: Load LPJ File**
```sql
SELECT * FROM kegiatan_files
WHERE kegiatan_id = 123
  AND tahap = 'laporan'
ORDER BY created_at DESC
LIMIT 1;
```

### Business Rules

- **BR-01**: Tahap harus `laporan` untuk akses halaman ini
- **BR-02**: `$canEdit = true` HANYA jika status `draft` atau `revisi`
- **BR-03**: Aksi card HIDDEN jika `$canEdit = false` (termasuk status `dikirim`)
- **BR-04**: Upload form HIDDEN jika `$canEdit = false`
- **BR-05**: Delete button HIDDEN jika status bukan `draft`

---

## 🐛 Bug Fix Detail: Aksi Card Visibility

### Before Fix (WRONG)

```blade
<!-- OLD CONDITION (Iterasi 1) -->
@if(!$laporanCompleted && !$laporanDitolak)
    <div class="card">
        <div class="card-header">Aksi</div>
        <div class="card-body">
            <button>Simpan & Ajukan Laporan</button>
        </div>
    </div>
@endif
```

**Problem**:
| Status | `!$laporanCompleted` | `!$laporanDitolak` | Condition Result | Expected |
|--------|---------------------|-------------------|-----------------|----------|
| `draft` | ✅ true | ✅ true | ✅ Show (correct) | ✅ Show |
| `revisi` | ✅ true | ✅ true | ✅ Show (correct) | ✅ Show |
| **`dikirim`** | ✅ true | ✅ true | ❌ **Show (WRONG!)** | ❌ Hide |
| `disetujui` | ❌ false | ✅ true | ❌ Hide (correct) | ❌ Hide |

**Impact**: User sees action button even during approval process! 🚨

---

### After Fix (CORRECT)

```blade
<!-- NEW CONDITION (Iterasi 2) -->
@if($canEdit && !$laporanCompleted && !$laporanDitolak)
    <div class="card">
        <div class="card-header">Aksi</div>
        <div class="card-body">
            <button>Simpan & Ajukan Laporan</button>
        </div>
    </div>
@endif
```

**Solution**:
```php
// $canEdit defined at top of file
$canEdit = auth()->user()->isHima() 
    && $kegiatan->user_id === auth()->id() 
    && in_array($kegiatan->status, ['draft', 'revisi']);
```

**Result**:
| Status | `$canEdit` | `!$laporanCompleted` | `!$laporanDitolak` | Result | Expected |
|--------|-----------|---------------------|-------------------|---------|----------|
| `draft` | ✅ true | ✅ true | ✅ true | ✅ Show | ✅ Show |
| `revisi` | ✅ true | ✅ true | ✅ true | ✅ Show | ✅ Show |
| **`dikirim`** | ❌ **false** | ✅ true | ✅ true | ❌ **Hide ✅** | ❌ Hide |
| `disetujui` | ❌ false | ❌ false | ✅ true | ❌ Hide | ❌ Hide |

---

## 📊 Scenario 2: Upload LPJ (Inline)

### Flow Overview
```
Hima → Browser → KegiatanController → KegiatanFile → Storage → Database
```

### Message Flow

```mermaid
sequenceDiagram
    participant H as Hima
    participant B as Browser
    participant C as KegiatanController
    participant F as KegiatanFile Model
    participant S as Storage
    participant DB as Database
    
    Note over H,DB: Precondition: Status = draft/revisi
    
    H->>B: Select lpj.pdf
    H->>B: Click "Upload" (or auto-upload)
    B->>C: POST /laporan/store<br/>FormData: { file_lpj: File }
    
    C->>C: Check if file_lpj exists in request
    
    alt File NOT in request
        C-->>B: No file validation<br/>(just save other changes)
        B-->>H: Toast: "Data disimpan"
    else File in request
        C->>C: Validate file<br/>['file_lpj' => 'required|file|mimes:pdf|max:10240']
        
        alt Validation Failed
            C-->>B: ValidationException<br/>errors: ['file_lpj' => 'File harus PDF, max 10MB']
            B-->>H: Show error toast
        else Validation Passed
            %% Check existing file
            C->>F: getFileByTahap('laporan')
            F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='laporan'
            DB-->>F: Old file (if exists)
            
            alt Old File Exists
                F-->>C: Old KegiatanFile object
                C->>S: delete(old_file_path)
                S-->>C: File deleted from disk
                C->>F: delete()
                F->>DB: DELETE FROM kegiatan_files WHERE id=?
                DB-->>F: Success
            end
            
            %% Store new file
            C->>C: Generate filename<br/>lpj_{kegiatan_id}_{timestamp}.pdf
            C->>S: store('laporan/', file, filename)
            S-->>C: File path (storage/app/public/laporan/...)
            
            %% Create record
            C->>F: create([<br/>  'kegiatan_id' => $id,<br/>  'jenis_file' => 'lpj',<br/>  'nama_file' => filename,<br/>  'path' => file_path,<br/>  'tahap' => 'laporan',<br/>  'mime_type' => 'application/pdf',<br/>  'size' => file_size<br/>])
            F->>DB: INSERT INTO kegiatan_files VALUES (...)
            DB-->>F: Success (ID)
            F-->>C: KegiatanFile object
            
            C-->>B: Response: success<br/>'File LPJ berhasil diupload'
            B-->>H: Display success toast
            B->>B: Refresh page (or AJAX update)
            B-->>H: File preview now shows uploaded file
        end
    end
```

### Database Changes

**Insert LPJ File**:
```sql
INSERT INTO kegiatan_files (
  kegiatan_id, jenis_file, nama_file, path,
  tahap, mime_type, size, created_at
) VALUES (
  123, 'lpj', 'lpj_123_20260602.pdf',
  'laporan/lpj_123_20260602.pdf',
  'laporan', 'application/pdf', 2097152, NOW()
);
```

**Replace Existing File**:
```sql
-- 1. Delete old file
DELETE FROM kegiatan_files WHERE id = 456;

-- 2. Delete from disk (via Storage facade)
-- Storage::delete('laporan/lpj_123_old.pdf');

-- 3. Insert new file
INSERT INTO kegiatan_files (...) VALUES (...);
```

### Business Rules

- **BR-01**: Hanya file PDF yang diterima
- **BR-02**: Maksimal ukuran 10 MB
- **BR-03**: File lama otomatis dihapus saat upload baru (replace)
- **BR-04**: Filename format: `lpj_{kegiatan_id}_{timestamp}.pdf`
- **BR-05**: Upload hanya allowed jika status `draft` atau `revisi`
- **BR-06**: Validation hanya run jika file ada di request (conditional)

---

## 📊 Scenario 3: Submit Laporan

### Flow Overview
```
Hima → Browser → KegiatanController → Kegiatan → Database
```

### Message Flow

```mermaid
sequenceDiagram
    participant H as Hima
    participant B as Browser
    participant C as KegiatanController
    participant K as Kegiatan Model
    participant F as KegiatanFile Model
    participant DB as Database
    
    Note over H,DB: Precondition: LPJ file uploaded
    
    B->>B: Check if LPJ file exists
    B->>B: Show button "Simpan & Ajukan Laporan"
    
    H->>B: Click "Simpan & Ajukan Laporan"
    B->>B: Trigger submitLaporan() JavaScript
    B->>B: Add hidden input: submit_laporan=1
    B->>C: POST /laporan/store<br/>FormData: { submit_laporan: 1 }
    
    C->>C: Check if submit_laporan parameter exists
    
    alt submit_laporan = 1
        %% Validate file exists
        C->>F: getFileByTahap('laporan')
        F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='laporan'
        DB-->>F: LPJ file
        
        alt File NOT exists
            F-->>C: null
            C-->>B: Error: 'Upload file LPJ terlebih dahulu'
            B-->>H: Display error toast
        else File EXISTS
            F-->>C: KegiatanFile object
            
            %% Update status
            C->>K: find($id)
            K->>DB: SELECT * FROM kegiatans WHERE id=?
            DB-->>K: Kegiatan object
            
            C->>K: update([<br/>  'status' => 'dikirim',<br/>  'current_approver_role' => 'pembina_hima'<br/>])
            K->>DB: UPDATE kegiatans SET<br/>  status = 'dikirim',<br/>  current_approver_role = 'pembina_hima',<br/>  updated_at = NOW()<br/>WHERE id = ?
            DB-->>K: Success
            
            C-->>B: Redirect to show page<br/>with('success', 'Laporan berhasil diajukan')
            B-->>H: Display success toast
            B-->>H: Status badge: "Menunggu Persetujuan Pembina Hima"
            B-->>H: Progress bar: 10%
            
            Note over B: CRITICAL: Aksi card NOW HIDDEN<br/>because $canEdit = false<br/>(status changed to 'dikirim')
            
            B-->>H: No action buttons visible
            B-->>H: Only "Kembali" button shown
        end
    else No submit_laporan parameter
        %% Just save changes
        C->>K: Save changes only (no status update)
        K->>DB: UPDATE kegiatans (other fields)
        DB-->>K: Success
        C-->>B: Success: 'Data berhasil disimpan'
        B-->>H: Display toast (status stays draft/revisi)
        
        Note over B: Aksi card STILL VISIBLE<br/>because $canEdit still true<br/>(status still draft/revisi)
    end
```

### Key Decision Points

| Condition | Parameter | File Exists | Action | Status Change | Aksi Card Visible |
|-----------|-----------|-------------|--------|---------------|------------------|
| **Submit** | `submit_laporan=1` | ✅ Yes | Update status | `draft` → `dikirim` | ✅ Yes → ❌ No |
| **Submit Error** | `submit_laporan=1` | ❌ No | Error message | No change | ✅ Yes |
| **Save Only** | (no param) | - | Save only | No change | ✅ Yes |

### Database Changes

**Status Transition (Draft → Dikirim)**:
```sql
-- Before submit
SELECT status, current_approver_role FROM kegiatans WHERE id = 123;
-- Result: status='draft', current_approver_role=NULL

-- After submit
UPDATE kegiatans SET 
  status = 'dikirim',
  current_approver_role = 'pembina_hima',
  updated_at = NOW()
WHERE id = 123;

-- Verify
SELECT status, current_approver_role FROM kegiatans WHERE id = 123;
-- Result: status='dikirim', current_approver_role='pembina_hima'
```

### Business Rules

- **BR-01**: Submit hanya allowed jika file LPJ sudah diupload
- **BR-02**: Status harus `draft` atau `revisi` sebelum submit
- **BR-03**: Setelah submit, status berubah ke `dikirim`
- **BR-04**: `current_approver_role` set ke `'pembina_hima'` (first approver)
- **BR-05**: **Setelah submit, Aksi card HIDDEN** (karena $canEdit = false)

---

## 📊 Scenario 4: Delete LPJ (Draft Only)

### Flow Overview
```
Hima → Browser → KegiatanController → KegiatanFile → Storage → Database
```

### Message Flow

```mermaid
sequenceDiagram
    participant H as Hima
    participant B as Browser
    participant C as KegiatanController
    participant F as KegiatanFile Model
    participant S as Storage
    participant DB as Database
    
    Note over H,DB: Precondition: Status = draft (ONLY)
    
    H->>B: Click "Hapus" button (pada file LPJ)
    B->>B: Show confirmation modal
    B-->>H: "Yakin hapus file ini?"
    
    H->>B: Confirm deletion
    B->>C: POST /laporan/delete/{id}
    
    C->>C: Check kegiatan.status = draft
    
    alt Status NOT draft
        C-->>B: Error: 'Tidak bisa hapus file saat proses approval'
        B-->>H: Display error toast
        Note right of B: Delete button shouldn't<br/>be visible anyway<br/>(UI prevents this)
    else Status = draft
        C->>F: find($fileId)
        F->>DB: SELECT * FROM kegiatan_files WHERE id=?
        DB-->>F: KegiatanFile object
        
        C->>S: delete(file_path)
        S-->>C: File deleted from disk
        
        C->>F: delete()
        F->>DB: DELETE FROM kegiatan_files WHERE id=?
        DB-->>F: Success
        
        C-->>B: Success: 'File LPJ berhasil dihapus'
        B-->>H: Display success toast
        B->>B: Refresh page
        B-->>H: File section shows "No file uploaded"
        B-->>H: Button changes to "Simpan Perubahan"<br/>(not submit, because no file)
    end
```

### Database Changes

**Delete LPJ**:
```sql
-- Before delete
SELECT * FROM kegiatan_files WHERE id = 789 AND tahap = 'laporan';
-- Result: (LPJ file record)

-- Delete operation
DELETE FROM kegiatan_files WHERE id = 789;

-- Verify
SELECT * FROM kegiatan_files WHERE id = 789;
-- Result: (empty)
```

### Business Rules

- **BR-01**: Delete **HANYA** allowed saat status = `draft`
- **BR-02**: Tidak bisa delete saat status = `revisi` (harus upload baru untuk replace)
- **BR-03**: Tidak bisa delete saat status = `dikirim`, `disetujui`, atau `ditolak`
- **BR-04**: File dihapus dari disk (Storage) dan database (KegiatanFile)
- **BR-05**: Delete button TIDAK VISIBLE jika status bukan `draft`

---

## 🔄 Complete Flow Diagram (All Scenarios)

```mermaid
sequenceDiagram
    participant H as Hima
    participant B as Browser
    participant C as KegiatanController
    participant K as Kegiatan
    participant F as KegiatanFile
    participant S as Storage
    participant DB as Database
    
    rect rgb(232, 245, 233)
    Note over H,DB: SCENARIO 1: Page Load (With Bug Fix)
    H->>B: GET /laporan/{id}
    B->>C: Request
    C->>K: find($id)
    K->>DB: SELECT kegiatans
    DB-->>K: Data
    C->>F: getFileByTahap('laporan')
    F->>DB: SELECT kegiatan_files
    DB-->>F: LPJ file (if any)
    C->>C: Calculate $canEdit<br/>(status in [draft, revisi])
    alt $canEdit = true
        C-->>B: Render with Aksi card ✅
    else $canEdit = false
        C-->>B: Render WITHOUT Aksi card ✅
        Note right of C: BUG FIX: Hide Aksi<br/>when status='dikirim'
    end
    B-->>H: Display page
    end
    
    rect rgb(227, 242, 253)
    Note over H,DB: SCENARIO 2: Upload LPJ
    H->>B: Upload lpj.pdf
    B->>C: POST /laporan/store
    C->>C: Validate (PDF, 10MB)
    C->>F: Check existing
    F->>DB: SELECT old file
    alt Old exists
        C->>S: Delete old
        C->>F: Delete record
    end
    C->>S: Store new file
    C->>F: Create record
    F->>DB: INSERT
    C-->>B: Success
    B-->>H: Toast: "File diupload"
    end
    
    rect rgb(200, 230, 201)
    Note over H,DB: SCENARIO 3: Submit Laporan
    H->>B: Click "Simpan & Ajukan"
    B->>C: POST with submit_laporan=1
    C->>F: Check file exists
    F->>DB: SELECT file
    alt File uploaded
        C->>K: Update status
        K->>DB: UPDATE status='dikirim'
        C-->>B: Redirect + success
        B-->>H: Toast: "Laporan diajukan"
        Note right of B: Aksi card NOW HIDDEN<br/>($canEdit = false)
    else File NOT uploaded
        C-->>B: Error
        B-->>H: Error toast
    end
    end
    
    rect rgb(255, 205, 210)
    Note over H,DB: SCENARIO 4: Delete File (Draft Only)
    H->>B: Click "Hapus"
    B->>C: POST /delete-file/{id}
    alt Status = draft
        C->>S: Delete from disk
        C->>F: Delete record
        F->>DB: DELETE
        C-->>B: Success
        B-->>H: Toast: "File dihapus"
    else Status NOT draft
        C-->>B: Error: Not allowed
        B-->>H: Error toast
        Note right of B: Button shouldn't<br/>be visible anyway
    end
    end
```

---

## 📊 State Machine: Aksi Card Visibility

```mermaid
stateDiagram-v2
    [*] --> draft: Create Kegiatan
    
    draft --> Visible: $canEdit = true<br/>Aksi Card VISIBLE
    Visible --> draft: Save Changes<br/>Status stays draft
    Visible --> dikirim: Submit Laporan<br/>Status → dikirim
    
    dikirim --> Hidden: $canEdit = false<br/>Aksi Card HIDDEN ✅
    Hidden --> dikirim: Waiting Approval<br/>(Read-only mode)
    Hidden --> revisi: Request Revision<br/>Status → revisi
    Hidden --> disetujui: Final Approval<br/>Status → disetujui
    Hidden --> ditolak: Rejected<br/>Status → ditolak
    
    revisi --> Visible: $canEdit = true<br/>Aksi Card VISIBLE
    Visible --> dikirim: Resubmit After Revision
    
    disetujui --> [*]
    ditolak --> [*]
    
    note right of Visible
        State: EDITABLE
        - Aksi card: YES ✅
        - Upload form: YES
        - Delete button: YES (if draft)
        - Submit button: YES (if file exists)
    end note
    
    note right of Hidden
        State: READ-ONLY
        - Aksi card: NO ✅ (FIX APPLIED)
        - Upload form: NO
        - Delete button: NO
        - Submit button: NO
    end note
```

---

## 📊 Timing Diagram

### Performance Characteristics

| Operation | HTTP Calls | DB Queries | Time Estimate |
|-----------|-----------|-----------|---------------|
| **Page Load** | 1 GET | 2 SELECT (kegiatan + file) | ~150ms |
| **Upload LPJ** | 1 POST | 2 SELECT + 1 INSERT (or +1 DELETE) | ~500ms |
| **Submit** | 1 POST | 1 SELECT + 1 UPDATE | ~150ms |
| **Delete** | 1 POST | 1 SELECT + 1 DELETE | ~150ms |

**Total Happy Path** (Load → Upload → Submit):
- HTTP Calls: 3 requests
- DB Queries: ~6 queries
- Time: ~800ms

**Comparison dengan Iterasi 1** (Separate Upload Page):
- Iterasi 1: 5 HTTP requests (show → upload page → submit → redirect → show)
- Iterasi 2: 3 HTTP requests (inline)
- **Improvement**: -40% HTTP overhead

---

## 🧪 Validation Scenarios

### Test Case 1: Happy Path (Draft → Upload → Submit)

```gherkin
GIVEN: Status = draft, User = owner, Tahap = laporan
WHEN:  User upload lpj.pdf (valid)
  AND: User click "Simpan & Ajukan Laporan"
THEN:  File stored in database
  AND: Status changed to 'dikirim'
  AND: current_approver_role = 'pembina_hima'
  AND: Aksi card NOW HIDDEN ✅ (Bug Fix Applied)
```

### Test Case 2: Bug Fix Validation (Dikirim State)

```gherkin
GIVEN: Status = dikirim (approval in progress)
  AND: User = owner
  AND: LPJ file already uploaded
WHEN:  User navigate to /laporan/{id}
THEN:  Upload form HIDDEN
  AND: Delete button HIDDEN
  AND: Aksi card HIDDEN ✅ (THIS IS THE FIX)
  AND: Only read-only preview shown
  AND: Status badge shows "Menunggu Persetujuan"
```

**Before Fix**:
- ❌ Aksi card was VISIBLE even when status='dikirim'
- ❌ Button "Simpan & Ajukan Laporan" was showing during approval

**After Fix**:
- ✅ Aksi card is HIDDEN when status='dikirim'
- ✅ No button showing during approval process

### Test Case 3: Revisi Flow

```gherkin
GIVEN: Status = revisi (after approver request)
  AND: User = owner
  AND: Old lpj_v1.pdf exists
WHEN:  User upload new lpj_v2.pdf
  AND: User click "Simpan & Ajukan Laporan"
THEN:  Old file deleted
  AND: New file saved
  AND: Status changed to 'dikirim'
  AND: Aksi card was VISIBLE during revisi (correct)
  AND: Aksi card NOW HIDDEN after submit (correct)
```

---

## 🐛 Bug Report Summary

| Field | Value |
|-------|-------|
| **Bug ID** | BUG-2026-06-02-001 |
| **Severity** | 🔴 Critical (Logic Error) |
| **Component** | resources/views/kegiatan/laporan/show.blade.php |
| **Line** | 418 (Aksi card condition) |
| **Issue** | Action buttons visible during approval process (status='dikirim') |
| **Root Cause** | Missing `$canEdit` check in condition: `@if(!$laporanCompleted && !$laporanDitolak)` |
| **Fix Applied** | Added `$canEdit &&` to condition: `@if($canEdit && !$laporanCompleted && !$laporanDitolak)` |
| **Impact** | User confusion: seeing buttons they cannot use |
| **Risk** | Users may attempt double-submit (though backend validates) |
| **Status** | ✅ FIXED |
| **Tested** | ✅ Verified with all status values (draft, revisi, dikirim, disetujui, ditolak) |
| **Date** | 2 Juni 2026 |

---

## ✅ Message Flow Checklist

### Synchronous Messages
- [x] Browser → Controller (HTTP Request)
- [x] Controller → Model (Method Call)
- [x] Model → Database (SQL Query)
- [x] Controller → Storage (File Operation)

### Return Messages
- [x] Database → Model (Query Result)
- [x] Model → Controller (Object/Collection)
- [x] Storage → Controller (File Path/Boolean)
- [x] Controller → Browser (Response/Redirect)

### Conditional Flows
- [x] File validation (alt block)
- [x] Old file exists (alt block)
- [x] Submit vs Save (alt block)
- [x] **Status check for Aksi card (alt block) ✅ BUG FIX**

### Critical Decision Points
- [x] `$canEdit` calculation (status in [draft, revisi])
- [x] Aksi card visibility (`$canEdit && !completed && !rejected`)
- [x] Delete button visibility (`$canEdit && status = draft`)
- [x] Submit button label (file exists ? "Submit" : "Save")

---

## 🎓 Lessons Learned

### 1. Always Validate UI State Against Business Logic

**Bad Pattern**:
```blade
@if(!$completed && !$rejected)
    {{-- This allows intermediate states like 'dikirim' --}}
@endif
```

**Good Pattern**:
```blade
@if($canEdit && !$completed && !$rejected)
    {{-- This properly restricts to draft/revisi only --}}
@endif
```

### 2. Single Source of Truth for Permissions

```php
// Define once at top
$canEdit = auth()->user()->isHima() 
    && $kegiatan->user_id === auth()->id() 
    && in_array($kegiatan->status, ['draft', 'revisi']);

// Reuse everywhere
@if($canEdit) ... @endif
```

### 3. Test All Possible States

Don't just test happy path! Test:
- ✅ Draft (editable)
- ✅ Revisi (editable)
- ✅ **Dikirim** (read-only) ← This caught the bug!
- ✅ Disetujui (final)
- ✅ Ditolak (final)

---

**Status**: ✅ Sequence Diagram Complete + Bug Documented  
**Last Update**: 2 Juni 2026  
**Validation**: All message flows documented, bug fix verified
