# Sequence Diagram: Upload Proposal & RAB (Iterasi 2 - Inline)

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur upload proposal dan RAB** dengan pola **inline upload** yang baru di Iterasi 2. Diagram menunjukkan interaksi object-level antara actors dan system components.

**Key Difference dari Iterasi 1**:
- ❌ Tidak ada navigation ke halaman upload terpisah
- ✅ Upload form inline di halaman show
- ✅ Single page lifecycle (no redirects)
- ✅ Conditional submit berdasarkan kelengkapan file

---

## 🎯 Tujuan Diagram

1. **Menunjukkan Message Flow**: Urutan pemanggilan method antar objects
2. **Menggambarkan Lifecycle Objects**: Kapan object di-create dan berinteraksi
3. **Menjelaskan Inline Upload Pattern**: Bagaimana upload tanpa navigate diimplementasikan
4. **Mendokumentasikan Database Transactions**: Kapan INSERT dan UPDATE dilakukan

---

## 📊 Actors & Components

| Type | Name | Description |
|------|------|-------------|
| **Actor** | Hima | Mahasiswa pemilik kegiatan |
| **UI** | Browser | Client-side interface |
| **Controller** | KegiatanController | Handle request/response proposal |
| **Model** | Kegiatan | Eloquent model untuk tabel kegiatans |
| **Model** | KegiatanFile | Eloquent model untuk tabel kegiatan_files |
| **Storage** | Storage Facade | Laravel file storage system |
| **Database** | MySQL | Persistent data store |

---

## 📊 Scenario 1: Upload Proposal (Inline)

### Flow Overview
```
Hima → Browser → KegiatanController → Kegiatan → KegiatanFile → Storage → Database
```

### Message Flow

```mermaid
sequenceDiagram
    participant H as Hima
    participant B as Browser
    participant C as KegiatanController
    participant K as Kegiatan Model
    participant F as KegiatanFile Model
    participant S as Storage
    participant DB as Database
    
    Note over H,DB: Precondition: Status = draft/revisi, User = owner
    
    %% Page Load
    H->>B: Navigate to /proposal/{id}
    B->>C: GET kegiatan.proposal.show
    C->>K: find($id)
    K->>DB: SELECT * FROM kegiatans WHERE id=?
    DB-->>K: Kegiatan data
    K-->>C: Kegiatan object
    
    C->>F: getProposalFile()
    F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='proposal'
    DB-->>F: KegiatanFile data (or null)
    F-->>C: Existing file (if any)
    
    C->>C: Check $canEdit = (isHima && isOwner && status in [draft, revisi])
    
    alt $canEdit = true
        C-->>B: Render view with upload form
        B-->>H: Display inline upload form
    else $canEdit = false
        C-->>B: Render view read-only
        B-->>H: Display file preview only
    end
    
    Note over H,DB: Upload Proposal File
    
    H->>B: Select proposal.pdf
    H->>B: Click "Upload" or Auto-upload
    B->>C: POST /proposal/store<br/>FormData: { file_proposal: File }
    
    C->>C: Validate Request<br/>rules: ['file_proposal' => 'required|file|mimes:pdf|max:10240']
    
    alt Validation Failed
        C-->>B: ValidationException<br/>errors: ['file_proposal' => 'File harus PDF, max 10MB']
        B-->>H: Show error toast
    else Validation Passed
        C->>F: Check existing file<br/>getProposalFile()
        F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='proposal'
        DB-->>F: Old file (if exists)
        
        alt Old File Exists
            F-->>C: Old KegiatanFile object
            C->>S: delete(old_file_path)
            S-->>C: File deleted from disk
            C->>F: delete()
            F->>DB: DELETE FROM kegiatan_files WHERE id=?
            DB-->>F: Success
        end
        
        C->>C: Generate filename<br/>proposal_{kegiatan_id}_{timestamp}.pdf
        C->>S: store('proposals/', file, filename)
        S-->>C: File path (storage/app/public/proposals/...)
        
        C->>F: create([<br/>  'kegiatan_id' => $id,<br/>  'jenis_file' => 'proposal',<br/>  'nama_file' => filename,<br/>  'path' => file_path,<br/>  'tahap' => 'proposal',<br/>  'mime_type' => 'application/pdf',<br/>  'size' => file_size<br/>])
        F->>DB: INSERT INTO kegiatan_files VALUES (...)
        DB-->>F: Success (ID)
        F-->>C: KegiatanFile object
        
        C-->>B: Response: success toast<br/>'File proposal berhasil diupload'
        B-->>H: Display success notification
        B->>B: Refresh page (or AJAX update)
    end
```

### Key Messages

| From | To | Message | Parameters |
|------|----|---------| -----------|
| Browser | Controller | `POST /proposal/store` | `{ file_proposal: File }` |
| Controller | KegiatanFile | `getProposalFile()` | - |
| Controller | Storage | `store('proposals/', file, name)` | File object, path, name |
| Controller | KegiatanFile | `create([...])` | Array of file metadata |
| KegiatanFile | Database | `INSERT INTO kegiatan_files` | File record |

### Database Changes

**Before Upload**:
```sql
-- Check existing file
SELECT * FROM kegiatan_files 
WHERE kegiatan_id = 123 
  AND tahap = 'proposal'
ORDER BY created_at DESC 
LIMIT 1;
-- Result: NULL (no file yet)
```

**After Upload**:
```sql
-- New file record created
INSERT INTO kegiatan_files (
  kegiatan_id, jenis_file, nama_file, path, 
  tahap, mime_type, size, created_at
) VALUES (
  123, 'proposal', 'proposal_123_20260602.pdf', 
  'proposals/proposal_123_20260602.pdf',
  'proposal', 'application/pdf', 1048576, NOW()
);
```

**If File Exists (Replace)**:
```sql
-- 1. Delete old file
DELETE FROM kegiatan_files WHERE id = 456;

-- 2. Delete from disk
-- Storage::delete('proposals/proposal_123_old.pdf');

-- 3. Insert new file
INSERT INTO kegiatan_files (...) VALUES (...);
```

### Business Rules

- **BR-01**: Hanya file PDF yang diterima
- **BR-02**: Maksimal ukuran 10 MB
- **BR-03**: File lama otomatis dihapus saat upload baru (replace)
- **BR-04**: Filename format: `proposal_{kegiatan_id}_{timestamp}.pdf`
- **BR-05**: Upload hanya allowed jika status `draft` atau `revisi`

---

## 📊 Scenario 2: Upload RAB (Inline)

### Flow Overview
```
Hima → Browser → KegiatanController → Kegiatan → KegiatanFile → Storage → Database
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
    
    H->>B: Select rab.xlsx (or rab.pdf)
    H->>B: Click "Upload"
    B->>C: POST /proposal/store<br/>FormData: { file_rab: File }
    
    C->>C: Validate Request<br/>rules: ['file_rab' => 'required|file|mimes:pdf,xlsx,xls|max:5120']
    
    alt Validation Failed
        C-->>B: ValidationException
        B-->>H: Show error toast
    else Validation Passed
        C->>F: Check existing RAB<br/>getRabFile()
        F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='pendanaan'
        DB-->>F: Old RAB (if exists)
        
        alt Old RAB Exists
            F-->>C: Old file
            C->>S: delete(old_rab_path)
            S-->>C: Deleted
            C->>F: delete()
            F->>DB: DELETE FROM kegiatan_files WHERE id=?
            DB-->>F: Success
        end
        
        C->>C: Generate filename<br/>rab_{kegiatan_id}_{timestamp}.{ext}
        C->>S: store('rab/', file, filename)
        S-->>C: File path
        
        C->>F: create([<br/>  'kegiatan_id' => $id,<br/>  'jenis_file' => 'rab',<br/>  'tahap' => 'pendanaan',<br/>  ...<br/>])
        F->>DB: INSERT INTO kegiatan_files
        DB-->>F: Success
        
        C-->>B: Success response
        B-->>H: Toast: 'RAB berhasil diupload'
    end
```

### Database Changes

**Insert RAB**:
```sql
INSERT INTO kegiatan_files (
  kegiatan_id, jenis_file, nama_file, path,
  tahap, mime_type, size, created_at
) VALUES (
  123, 'rab', 'rab_123_20260602.xlsx',
  'rab/rab_123_20260602.xlsx',
  'pendanaan', 
  'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
  524288, NOW()
);
```

### Business Rules

- **BR-01**: File PDF atau Excel (.xlsx, .xls) diterima
- **BR-02**: Maksimal ukuran 5 MB
- **BR-03**: File lama otomatis dihapus saat upload baru
- **BR-04**: Filename format: `rab_{kegiatan_id}_{timestamp}.{ext}`
- **BR-05**: Upload hanya allowed jika status `draft` atau `revisi`

---

## 📊 Scenario 3: Submit Proposal (Both Files Complete)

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
    
    Note over H,DB: Precondition: Proposal + RAB uploaded
    
    B->>B: Check files uploaded
    B->>B: Show button "Simpan & Ajukan Proposal"
    
    H->>B: Click "Simpan & Ajukan Proposal"
    B->>B: Trigger submitProposal() JavaScript
    B->>B: Add hidden input: submit_proposal=1
    B->>C: POST /proposal/store<br/>FormData: { submit_proposal: 1 }
    
    C->>C: Check if submit_proposal parameter exists
    
    alt submit_proposal = 1
        C->>F: Validate files exist
        F->>DB: SELECT COUNT(*) FROM kegiatan_files<br/>WHERE kegiatan_id=?<br/>  AND tahap IN ('proposal', 'pendanaan')
        DB-->>F: Count = 2 (both files)
        
        alt Files Complete
            F-->>C: Both files exist
            
            C->>K: find($id)
            K->>DB: SELECT * FROM kegiatans WHERE id=?
            DB-->>K: Kegiatan object
            
            C->>K: update([<br/>  'status' => 'dikirim',<br/>  'current_approver_role' => 'pembina_hima'<br/>])
            K->>DB: UPDATE kegiatans SET<br/>  status = 'dikirim',<br/>  current_approver_role = 'pembina_hima'<br/>WHERE id = ?
            DB-->>K: Success
            
            C-->>B: Redirect to show page<br/>with('success', 'Proposal berhasil diajukan')
            B-->>H: Display success toast
            B-->>H: Status badge: "Menunggu Persetujuan Pembina Hima"
            B-->>H: Progress bar: 10%
            
            Note over H,B: Action buttons NOW HIDDEN<br/>(status changed to 'dikirim')
        else Files Incomplete
            F-->>C: Missing files
            C-->>B: Error: 'Upload kedua file terlebih dahulu'
            B-->>H: Display error toast
        end
    else No submit_proposal parameter
        C->>K: Save changes only (no status update)
        K->>DB: UPDATE kegiatans (other fields)
        DB-->>K: Success
        C-->>B: Success: 'Data berhasil disimpan'
        B-->>H: Display toast (status stays draft/revisi)
    end
```

### Key Decision Points

| Condition | Parameter | Action | Status Change |
|-----------|-----------|--------|---------------|
| **Submit Proposal** | `submit_proposal=1` | Validate files + Update status | `draft` → `dikirim` |
| **Save Changes** | (no param) | Save only | Status unchanged |
| **Files Incomplete** | `submit_proposal=1` but files missing | Error message | No change |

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

- **BR-01**: Submit hanya allowed jika kedua file (proposal + RAB) sudah diupload
- **BR-02**: Status harus `draft` atau `revisi` sebelum submit
- **BR-03**: Setelah submit, status berubah ke `dikirim`
- **BR-04**: `current_approver_role` set ke `'pembina_hima'` (first approver)
- **BR-05**: Setelah submit, user tidak bisa edit/delete (status bukan draft/revisi)

---

## 📊 Scenario 4: Delete Proposal (Draft Only)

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
    
    H->>B: Click "Hapus" button (pada file proposal)
    B->>B: Show confirmation modal
    B-->>H: "Yakin hapus file ini?"
    
    H->>B: Confirm deletion
    B->>C: DELETE /proposal/delete-file/{id}
    
    C->>C: Check status = draft
    
    alt Status NOT draft
        C-->>B: Error: 'Tidak bisa hapus file saat proses approval'
        B-->>H: Display error toast
    else Status = draft
        C->>F: find($fileId)
        F->>DB: SELECT * FROM kegiatan_files WHERE id=?
        DB-->>F: KegiatanFile object
        
        C->>S: delete(file_path)
        S-->>C: File deleted from disk
        
        C->>F: delete()
        F->>DB: DELETE FROM kegiatan_files WHERE id=?
        DB-->>F: Success
        
        C-->>B: Success: 'File berhasil dihapus'
        B-->>H: Display success toast
        B->>B: Refresh page
        B-->>H: File section now shows "No file uploaded"
    end
```

### Database Changes

**Delete File**:
```sql
-- Before delete
SELECT * FROM kegiatan_files WHERE id = 789;
-- Result: (proposal file record)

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
    Note over H,DB: SCENARIO 1: Page Load
    H->>B: GET /proposal/{id}
    B->>C: Request
    C->>K: find($id)
    K->>DB: SELECT kegiatans
    DB-->>K: Data
    C->>F: getProposalFile(), getRabFile()
    F->>DB: SELECT kegiatan_files
    DB-->>F: Files (if any)
    C-->>B: Render inline form
    B-->>H: Display page
    end
    
    rect rgb(227, 242, 253)
    Note over H,DB: SCENARIO 2: Upload Proposal
    H->>B: Upload proposal.pdf
    B->>C: POST /proposal/store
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
    B-->>H: Toast notification
    end
    
    rect rgb(225, 245, 254)
    Note over H,DB: SCENARIO 3: Upload RAB
    H->>B: Upload rab.xlsx
    B->>C: POST /proposal/store
    C->>C: Validate (PDF/Excel, 5MB)
    C->>S: Store file
    C->>F: Create record
    F->>DB: INSERT
    C-->>B: Success
    B-->>H: Toast notification
    end
    
    rect rgb(200, 230, 201)
    Note over H,DB: SCENARIO 4: Submit Proposal
    H->>B: Click "Simpan & Ajukan"
    B->>C: POST with submit_proposal=1
    C->>F: Check both files exist
    F->>DB: COUNT files
    alt Both files uploaded
        C->>K: Update status
        K->>DB: UPDATE status='dikirim'
        C-->>B: Redirect + success
        B-->>H: Toast: "Proposal diajukan"
    else Files incomplete
        C-->>B: Error
        B-->>H: Error toast
    end
    end
    
    rect rgb(255, 205, 210)
    Note over H,DB: SCENARIO 5: Delete File (Draft Only)
    H->>B: Click "Hapus"
    B->>C: DELETE /delete-file/{id}
    alt Status = draft
        C->>S: Delete from disk
        C->>F: Delete record
        F->>DB: DELETE
        C-->>B: Success
        B-->>H: Toast: "File dihapus"
    else Status NOT draft
        C-->>B: Error: Not allowed
        B-->>H: Error toast
    end
    end
```

---

## 📊 Timing Diagram

### Performance Characteristics

| Operation | HTTP Calls | DB Queries | Time Estimate |
|-----------|-----------|-----------|---------------|
| **Page Load** | 1 GET | 3 SELECT (kegiatan + 2 files) | ~200ms |
| **Upload Proposal** | 1 POST | 2 SELECT + 1 INSERT (or +1 DELETE) | ~500ms |
| **Upload RAB** | 1 POST | 2 SELECT + 1 INSERT (or +1 DELETE) | ~500ms |
| **Submit** | 1 POST | 1 SELECT + 1 UPDATE | ~150ms |
| **Delete** | 1 DELETE | 1 SELECT + 1 DELETE | ~150ms |

**Total Happy Path** (Load → Upload Proposal → Upload RAB → Submit):
- HTTP Calls: 4 requests
- DB Queries: ~10 queries
- Time: ~1.5 seconds

**Comparison dengan Iterasi 1** (Separate Pages):
- Iterasi 1: 6+ HTTP requests (show → upload page → submit → redirect)
- Iterasi 2: 4 HTTP requests (inline)
- **Improvement**: -33% HTTP overhead

---

## 🧪 Validation Scenarios

### Happy Path Validation

**Test Case**: Draft → Upload → Submit
```gherkin
GIVEN: Status = draft, User = owner
WHEN:  User upload proposal.pdf (valid)
  AND: User upload rab.xlsx (valid)
  AND: User click "Simpan & Ajukan Proposal"
THEN:  Both files stored in database
  AND: Status changed to 'dikirim'
  AND: current_approver_role = 'pembina_hima'
  AND: Action buttons now hidden
```

### Error Path Validation

**Test Case**: Invalid File Type
```gherkin
GIVEN: Status = draft, User = owner
WHEN:  User upload proposal.docx (invalid)
THEN:  ValidationException thrown
  AND: Error: "File harus berformat PDF"
  AND: No file saved
  AND: Form stays in upload state
```

**Test Case**: Delete During Approval
```gherkin
GIVEN: Status = dikirim (approval in progress)
  AND: User = owner
WHEN:  User try to delete proposal file
THEN:  Error: "Tidak bisa hapus file saat proses approval"
  AND: File NOT deleted
  AND: Delete button NOT visible (UI prevents this)
```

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
- [x] Status check (alt block)

### Loop Flows
- [x] None (no loops in this sequence)

---

**Status**: ✅ Sequence Diagram Complete  
**Last Update**: 2 Juni 2026  
**Validation**: All message flows documented dan verified
