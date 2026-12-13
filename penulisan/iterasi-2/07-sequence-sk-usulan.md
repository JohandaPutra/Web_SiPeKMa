# Sequence Diagram: Upload SK Usulan

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur upload SK (Surat Keputusan) Usulan** yang ditambahkan pada 1 Juni 2026. Diagram menunjukkan interaksi object-level antara actors dan system components untuk mengelola dokumen SK.

**Key Features**:
- ✅ Upload SK saat create usulan kegiatan (optional)
- ✅ Upload SK saat update usulan kegiatan (optional)
- ✅ Preview SK inline (desktop) atau new tab (mobile)
- ✅ Download SK sebagai attachment
- ✅ Delete SK (hanya saat status draft)

**File Storage**:
- Path: `storage/app/public/sk_usulan/`
- Naming: `{kegiatan_id}_sk_{timestamp}.pdf`
- Format: PDF only (dokumen resmi)
- Max Size: 10 MB

---

## 🎯 Tujuan Diagram

1. **Menunjukkan Message Flow**: Urutan pemanggilan method antar objects untuk SK operations
2. **Menggambarkan Lifecycle Objects**: Kapan object di-create dan berinteraksi dalam SK upload
3. **Mendokumentasikan Optional Upload**: Bagaimana SK bersifat optional saat create/update usulan
4. **Menjelaskan Preview/Download Pattern**: Bagaimana file SK diakses setelah upload

---

## 📊 Actors & Components

| Type | Name | Description |
|------|------|-------------|
| **Actor** | Hima | Mahasiswa yang membuat usulan kegiatan |
| **UI** | Browser | Client-side interface |
| **Controller** | KegiatanController | Handle request/response untuk usulan |
| **Model** | Kegiatan | Eloquent model untuk tabel kegiatans |
| **Model** | KegiatanFile | Eloquent model untuk tabel kegiatan_files |
| **Storage** | Storage Facade | Laravel file storage system |
| **Database** | MySQL | Persistent data store |

---

## 📊 Scenario 1: Create Usulan dengan SK (Optional)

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
    
    Note over H,DB: Create Usulan Kegiatan Baru
    
    H->>B: Navigate to /kegiatan/create
    B->>C: GET kegiatan.create
    C->>C: Check isHima()
    
    alt User is NOT Hima
        C-->>B: 403 Forbidden
        B-->>H: Error: "Hanya Hima yang dapat membuat usulan"
    else User is Hima
        C-->>B: Render create form
        B-->>H: Display form with SK upload field (optional)
    end
    
    Note over H,DB: Fill Form & Upload SK
    
    H->>B: Fill usulan data (nama, deskripsi, tanggal, etc)
    H->>B: Select sk_usulan.pdf (optional)
    H->>B: Click "Simpan Usulan"
    B->>C: POST /kegiatan/store<br/>FormData: {<br/>  nama_kegiatan: string,<br/>  deskripsi_kegiatan: text,<br/>  file_sk: File (optional)<br/>}
    
    C->>C: Validate Request<br/>rules: {<br/>  'nama_kegiatan' => 'required|max:255',<br/>  'file_sk' => 'nullable|file|mimes:pdf|max:10240'<br/>}
    
    alt Validation Failed
        C-->>B: ValidationException<br/>errors: {...}
        B-->>H: Show error messages
    else Validation Passed
        C->>K: create([<br/>  'user_id' => auth()->id(),<br/>  'prodi_id' => user->prodi_id,<br/>  'nama_kegiatan' => request->nama_kegiatan,<br/>  'tahap' => 'usulan',<br/>  'status' => 'draft',<br/>  ...<br/>])
        K->>DB: INSERT INTO kegiatans VALUES (...)
        DB-->>K: Success (ID)
        K-->>C: Kegiatan object (id = 123)
        
        alt SK File Uploaded (optional)
            C->>C: Check hasFile('file_sk')
            C->>C: Generate filename<br/>123_sk_{timestamp}.pdf
            C->>S: storeAs('sk_usulan/', file, filename)
            S-->>C: File path (sk_usulan/123_sk_1717459200.pdf)
            
            C->>F: create([<br/>  'kegiatan_id' => 123,<br/>  'tahap' => 'sk_usulan',<br/>  'file_name' => 'SK Kegiatan XYZ.pdf',<br/>  'file_path' => file_path,<br/>  'file_size' => file_size,<br/>  'file_type' => 'application/pdf',<br/>  'uploaded_by' => auth()->id(),<br/>  'uploaded_at' => now()<br/>])
            F->>DB: INSERT INTO kegiatan_files VALUES (...)
            DB-->>F: Success (ID)
            F-->>C: KegiatanFile object
        else No SK File
            Note over C: Skip SK upload (optional field)
        end
        
        C-->>B: Redirect to /kegiatan<br/>with('success', 'Usulan kegiatan berhasil dibuat')
        B-->>H: Display success toast
        B->>B: Navigate to index page
    end
```

### Key Messages

| From | To | Message | Parameters |
|------|----|---------| -----------|
| Browser | Controller | `POST /kegiatan/store` | `{ nama_kegiatan, ..., file_sk?: File }` |
| Controller | Kegiatan | `create([...])` | Array of usulan data |
| Kegiatan | Database | `INSERT INTO kegiatans` | Usulan record |
| Controller | Storage | `storeAs('sk_usulan/', file, name)` | File object, path, name |
| Controller | KegiatanFile | `create([...])` | Array of file metadata |
| KegiatanFile | Database | `INSERT INTO kegiatan_files` | File record with tahap='sk_usulan' |

### Database Changes

**Usulan Created**:
```sql
-- Create usulan record
INSERT INTO kegiatans (
  user_id, prodi_id, nama_kegiatan, deskripsi_kegiatan,
  jenis_kegiatan_id, tempat_kegiatan, tanggal_mulai, tanggal_akhir,
  jenis_pendanaan_id, tahap, status, created_at, updated_at
) VALUES (
  5, 2, 'Seminar Nasional ABC', 'Deskripsi kegiatan...',
  1, 'Auditorium', '2026-07-01', '2026-07-02',
  1, 'usulan', 'draft', NOW(), NOW()
);
-- Result: New kegiatan ID = 123
```

**SK File Uploaded (if provided)**:
```sql
-- Create file record
INSERT INTO kegiatan_files (
  kegiatan_id, tahap, file_name, file_path,
  file_size, file_type, uploaded_by, uploaded_at,
  created_at, updated_at
) VALUES (
  123, 'sk_usulan', 'SK Kegiatan Seminar.pdf',
  'sk_usulan/123_sk_1717459200.pdf',
  1048576, 'application/pdf', 5, NOW(),
  NOW(), NOW()
);
-- Result: New file ID = 456
```

**If No SK Uploaded**:
```sql
-- Only usulan created, no SK record
SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap = 'sk_usulan';
-- Result: (empty) - no SK file
```

### Business Rules

- **BR-01**: SK upload bersifat **optional** (nullable)
- **BR-02**: Hanya file PDF yang diterima
- **BR-03**: Maksimal ukuran 10 MB
- **BR-04**: Filename format: `{kegiatan_id}_sk_{timestamp}.pdf`
- **BR-05**: SK dapat diupload saat create usulan atau nanti saat update
- **BR-06**: Hanya Hima yang dapat membuat usulan (dan upload SK)

---

## 📊 Scenario 2: Update Usulan & Upload/Replace SK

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
    
    Note over H,DB: Update Usulan Kegiatan
    
    H->>B: Navigate to /kegiatan/{id}/edit
    B->>C: GET kegiatan.edit
    C->>K: find($id)
    K->>DB: SELECT * FROM kegiatans WHERE id=?
    DB-->>K: Kegiatan data
    K-->>C: Kegiatan object
    
    C->>C: Check authorization<br/>(isOwner && status in [draft, revisi])
    
    alt NOT authorized
        C-->>B: 403 Forbidden
        B-->>H: Error message
    else Authorized
        C->>F: getSkUsulanFile()
        F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='sk_usulan'
        DB-->>F: Existing SK (or null)
        F-->>C: KegiatanFile object (if exists)
        
        C-->>B: Render edit form with data
        B-->>H: Display form + existing SK info (if any)
    end
    
    Note over H,DB: Update Data & Upload/Replace SK
    
    H->>B: Modify usulan data (optional)
    H->>B: Select new sk_usulan.pdf (optional)
    H->>B: Click "Simpan Perubahan"
    B->>C: PUT /kegiatan/{id}<br/>FormData: {<br/>  nama_kegiatan: string,<br/>  file_sk: File (optional)<br/>}
    
    C->>C: Validate Request
    
    alt Validation Passed
        C->>K: find($id)
        K->>DB: SELECT * FROM kegiatans WHERE id=?
        DB-->>K: Kegiatan object
        
        C->>K: update([<br/>  'nama_kegiatan' => request->nama_kegiatan,<br/>  'deskripsi_kegiatan' => request->deskripsi,<br/>  ...<br/>])
        K->>DB: UPDATE kegiatans SET ... WHERE id=?
        DB-->>K: Success
        
        alt New SK File Uploaded
            C->>F: getSkUsulanFile()
            F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='sk_usulan'
            DB-->>F: Old SK file (if exists)
            
            alt Old SK Exists
                F-->>C: Old KegiatanFile object
                C->>S: delete(old_file_path)
                S-->>C: Old file deleted from disk
                C->>F: delete()
                F->>DB: DELETE FROM kegiatan_files WHERE id=?
                DB-->>F: Success
            end
            
            C->>C: Generate new filename<br/>{id}_sk_{timestamp}.pdf
            C->>S: storeAs('sk_usulan/', file, filename)
            S-->>C: New file path
            
            C->>F: create([<br/>  'kegiatan_id' => id,<br/>  'tahap' => 'sk_usulan',<br/>  ...<br/>])
            F->>DB: INSERT INTO kegiatan_files
            DB-->>F: Success
        else No New SK File
            Note over C: Keep existing SK (or no SK)
        end
        
        C-->>B: Redirect back<br/>with('success', 'Usulan berhasil diperbarui')
        B-->>H: Display success toast
    end
```

### Database Changes

**Update Usulan Data**:
```sql
-- Update existing usulan
UPDATE kegiatans SET
  nama_kegiatan = 'Seminar Nasional ABC (Updated)',
  deskripsi_kegiatan = 'Deskripsi baru...',
  updated_at = NOW()
WHERE id = 123;
```

**Replace SK File**:
```sql
-- 1. Delete old SK record
DELETE FROM kegiatan_files WHERE id = 456;

-- 2. Delete old file from disk (via Storage facade)
-- Storage::delete('sk_usulan/123_sk_1717459200.pdf');

-- 3. Insert new SK record
INSERT INTO kegiatan_files (
  kegiatan_id, tahap, file_name, file_path,
  file_size, file_type, uploaded_by, uploaded_at,
  created_at, updated_at
) VALUES (
  123, 'sk_usulan', 'SK Revisi.pdf',
  'sk_usulan/123_sk_1717545600.pdf',
  1200000, 'application/pdf', 5, NOW(),
  NOW(), NOW()
);
-- Result: New file ID = 789
```

### Business Rules

- **BR-01**: SK dapat di-replace dengan upload file baru
- **BR-02**: File SK lama otomatis dihapus (dari disk dan database)
- **BR-03**: Update SK hanya allowed saat status `draft` atau `revisi`
- **BR-04**: SK tetap bersifat optional saat update

---

## 📊 Scenario 3: Preview SK (Show Page)

### Flow Overview
```
Hima/Admin → Browser → KegiatanController → KegiatanFile → Storage
```

### Message Flow

```mermaid
sequenceDiagram
    participant U as User
    participant B as Browser
    participant C as KegiatanController
    participant K as Kegiatan Model
    participant F as KegiatanFile Model
    participant S as Storage
    participant DB as Database
    
    Note over U,DB: View Usulan Detail with SK
    
    U->>B: Navigate to /kegiatan/{id}
    B->>C: GET kegiatan.show
    C->>K: find($id)
    K->>DB: SELECT * FROM kegiatans WHERE id=?
    DB-->>K: Kegiatan data
    K-->>C: Kegiatan object
    
    C->>C: Check authorization<br/>(isOwner || isAdmin || isApprover)
    
    alt Authorized
        C->>F: getSkUsulanFile()
        F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='sk_usulan'<br/>ORDER BY uploaded_at DESC LIMIT 1
        DB-->>F: Latest SK file (or null)
        F-->>C: KegiatanFile object (if exists)
        
        C-->>B: Render show page with SK data
        
        alt SK Exists
            B-->>U: Display SK info<br/>- File name<br/>- Preview button<br/>- Download button
            
            Note over B: Desktop: Inline PDF preview
            B->>B: Render <embed> tag
            B->>C: GET /kegiatan/sk/{fileId}/preview
            C->>F: find($fileId)
            F->>DB: SELECT * FROM kegiatan_files WHERE id=?
            DB-->>F: File metadata
            
            C->>C: Verify kegiatan_id matches
            C->>C: Verify tahap = 'sk_usulan'
            
            C->>S: path(file_path)
            S-->>C: Full file path
            
            C-->>B: Response: PDF content<br/>Content-Type: application/pdf<br/>Content-Disposition: inline
            B-->>U: Display PDF in <embed> (desktop only)
            
        else No SK
            B-->>U: Display badge: "Belum diunggah"
        end
    else NOT Authorized
        C-->>B: 403 Forbidden
        B-->>U: Error message
    end
```

### Key Messages

| From | To | Message | Parameters |
|------|----|---------| -----------|
| Browser | Controller | `GET /kegiatan/{id}` | Kegiatan ID |
| Controller | Kegiatan | `find($id)` | - |
| Controller | KegiatanFile | `getSkUsulanFile()` | - |
| Browser | Controller | `GET /kegiatan/sk/{file}/preview` | File ID |
| Controller | Storage | `path(file_path)` | Relative path |
| Controller | Browser | `response()->file(...)` | PDF content with inline disposition |

### Business Rules

- **BR-01**: Preview hanya accessible jika user authorized (owner, admin, atau approver)
- **BR-02**: Preview inline (embed) hanya di desktop (d-none d-md-flex)
- **BR-03**: Mobile users harus click "Preview" button → open new tab
- **BR-04**: Content-Disposition: inline (bukan attachment) untuk preview

---

## 📊 Scenario 4: Download SK

### Flow Overview
```
User → Browser → KegiatanController → KegiatanFile → Storage → Browser (Download)
```

### Message Flow

```mermaid
sequenceDiagram
    participant U as User
    participant B as Browser
    participant C as KegiatanController
    participant F as KegiatanFile Model
    participant S as Storage
    participant DB as Database
    
    Note over U,DB: Download SK File
    
    U->>B: Click "Download" button
    B->>C: GET /kegiatan/sk/{fileId}/download
    
    C->>F: find($fileId)
    F->>DB: SELECT * FROM kegiatan_files WHERE id=?
    DB-->>F: File metadata
    F-->>C: KegiatanFile object
    
    C->>C: Check authorization<br/>(user can view kegiatan?)
    
    alt NOT Authorized
        C-->>B: 403 Forbidden
        B-->>U: Error message
    else Authorized
        C->>C: Verify tahap = 'sk_usulan'
        
        alt Wrong tahap
            C-->>B: 404 Not Found
            B-->>U: Error: "File tidak ditemukan"
        else Correct file
            C->>S: path(file_path)
            S-->>C: Full file path
            
            C->>S: exists(file_path)
            S-->>C: true
            
            C-->>B: Response: File download<br/>Content-Type: application/pdf<br/>Content-Disposition: attachment; filename="SK_Kegiatan.pdf"
            B->>B: Trigger browser download
            B-->>U: Save file dialog / Auto download
        end
    end
```

### Key Messages

| From | To | Message | Parameters |
|------|----|---------| -----------|
| Browser | Controller | `GET /kegiatan/sk/{file}/download` | File ID |
| Controller | KegiatanFile | `find($fileId)` | - |
| Controller | Storage | `path(file_path)` | Relative path |
| Controller | Browser | `response()->download(...)` | File with attachment disposition |

### Business Rules

- **BR-01**: Download hanya accessible jika user authorized
- **BR-02**: Content-Disposition: attachment (trigger download, bukan preview)
- **BR-03**: Filename di-preserve dari original upload name
- **BR-04**: Download tidak mengubah record di database

---

## 📊 Scenario 5: Delete SK (Draft Only)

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
    participant K as Kegiatan Model
    participant F as KegiatanFile Model
    participant S as Storage
    participant DB as Database
    
    Note over H,DB: Delete SK File (Draft Only)
    
    H->>B: Navigate to /kegiatan/{id}/edit
    B->>C: GET kegiatan.edit
    C->>K: find($id)
    K->>DB: SELECT * FROM kegiatans WHERE id=?
    DB-->>K: Kegiatan data
    
    C->>C: Check status
    
    alt Status = draft
        C->>F: getSkUsulanFile()
        F->>DB: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id=? AND tahap='sk_usulan'
        DB-->>F: SK file
        F-->>C: KegiatanFile object
        
        C-->>B: Render form with delete button visible
        B-->>H: Show delete button on SK
    else Status NOT draft
        C-->>B: Render form WITHOUT delete button
        B-->>H: No delete button (read-only)
    end
    
    Note over H,DB: User Deletes SK
    
    H->>B: Click "Hapus" button on SK
    B->>B: Show confirmation modal
    B-->>H: "Yakin hapus file SK ini?"
    
    H->>B: Confirm deletion
    B->>C: DELETE /kegiatan/sk/{fileId}
    
    C->>F: find($fileId)
    F->>DB: SELECT * FROM kegiatan_files WHERE id=?
    DB-->>F: File metadata
    F-->>C: KegiatanFile object
    
    C->>K: find($file->kegiatan_id)
    K->>DB: SELECT * FROM kegiatans WHERE id=?
    DB-->>K: Kegiatan data
    K-->>C: Kegiatan object
    
    C->>C: Check authorization<br/>(isOwner && status = draft && tahap = usulan)
    
    alt NOT Authorized OR Status NOT draft
        C-->>B: 403 Forbidden<br/>"Tidak bisa hapus SK saat proses approval"
        B-->>H: Display error toast
    else Authorized AND Status = draft
        C->>C: Verify file->tahap = 'sk_usulan'
        C->>C: Verify file->kegiatan_id matches
        
        C->>S: delete(file_path)
        S-->>C: File deleted from disk
        
        C->>F: delete()
        F->>DB: DELETE FROM kegiatan_files WHERE id=?
        DB-->>F: Success
        
        C-->>B: Redirect back<br/>with('success', 'File SK berhasil dihapus')
        B-->>H: Display success toast
        B->>B: Refresh page
        B-->>H: SK section shows "Belum diunggah"
    end
```

### Database Changes

**Delete SK File**:
```sql
-- Before delete
SELECT * FROM kegiatan_files WHERE id = 456 AND tahap = 'sk_usulan';
-- Result: (SK file record)

-- Delete operation
DELETE FROM kegiatan_files WHERE id = 456;

-- Verify deletion
SELECT * FROM kegiatan_files WHERE id = 456;
-- Result: (empty)

-- Check kegiatan still exists
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (usulan still exists, only SK file deleted)
```

### Business Rules

- **BR-01**: Delete **HANYA** allowed saat status = `draft`
- **BR-02**: Delete **HANYA** allowed saat tahap = `usulan`
- **BR-03**: Tidak bisa delete saat status = `revisi`, `dikirim`, `disetujui`, atau `ditolak`
- **BR-04**: Hanya owner (Hima pembuat) yang bisa delete
- **BR-05**: File dihapus dari disk (Storage) dan database (KegiatanFile)
- **BR-06**: Menghapus SK tidak menghapus usulan kegiatan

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
    Note over H,DB: SCENARIO 1: Create Usulan + SK
    H->>B: GET /kegiatan/create
    B->>C: Request
    C-->>B: Render form
    H->>B: Fill form + upload SK (optional)
    B->>C: POST /kegiatan/store
    C->>K: create()
    K->>DB: INSERT kegiatans
    alt SK uploaded
        C->>S: Store SK file
        C->>F: Create SK record
        F->>DB: INSERT kegiatan_files (tahap='sk_usulan')
    end
    C-->>B: Redirect + success
    B-->>H: Toast: "Usulan dibuat"
    end
    
    rect rgb(227, 242, 253)
    Note over H,DB: SCENARIO 2: Update Usulan & Replace SK
    H->>B: GET /kegiatan/{id}/edit
    B->>C: Request
    C->>K: find()
    C->>F: getSkUsulanFile()
    F->>DB: SELECT existing SK
    C-->>B: Render form with data
    H->>B: Modify + upload new SK (optional)
    B->>C: PUT /kegiatan/{id}
    C->>K: update()
    alt New SK uploaded
        alt Old SK exists
            C->>S: Delete old file
            C->>F: Delete old record
        end
        C->>S: Store new file
        C->>F: Create new record
        F->>DB: INSERT
    end
    C-->>B: Redirect + success
    B-->>H: Toast: "Usulan diperbarui"
    end
    
    rect rgb(225, 245, 254)
    Note over H,DB: SCENARIO 3: Preview SK
    H->>B: GET /kegiatan/{id}
    B->>C: Request
    C->>K: find()
    C->>F: getSkUsulanFile()
    F->>DB: SELECT SK
    C-->>B: Render show page
    alt Desktop
        B->>C: GET /kegiatan/sk/{file}/preview
        C->>S: path()
        C-->>B: PDF content (inline)
        B-->>H: Display PDF in embed
    else Mobile
        B-->>H: Preview button → new tab
    end
    end
    
    rect rgb(200, 230, 201)
    Note over H,DB: SCENARIO 4: Download SK
    H->>B: Click "Download"
    B->>C: GET /kegiatan/sk/{file}/download
    C->>F: find()
    C->>S: path()
    C-->>B: File (attachment)
    B-->>H: Save file dialog
    end
    
    rect rgb(255, 205, 210)
    Note over H,DB: SCENARIO 5: Delete SK (Draft Only)
    H->>B: GET /kegiatan/{id}/edit
    B->>C: Request
    C->>K: find()
    alt Status = draft
        C-->>B: Show delete button
        H->>B: Click "Hapus"
        B->>C: DELETE /kegiatan/sk/{file}
        C->>S: Delete from disk
        C->>F: delete()
        F->>DB: DELETE
        C-->>B: Success
        B-->>H: Toast: "SK dihapus"
    else Status NOT draft
        C-->>B: Hide delete button
    end
    end
```

---

## 📊 Timing Diagram

### Performance Characteristics

| Operation | HTTP Calls | DB Queries | Time Estimate |
|-----------|-----------|-----------|---------------|
| **Create Usulan + SK** | 1 POST | 1 INSERT (usulan) + 1 INSERT (SK if uploaded) | ~400ms |
| **Update Usulan + Replace SK** | 1 PUT | 1 SELECT + 1 UPDATE + 1 DELETE + 1 INSERT (if SK) | ~500ms |
| **Show with SK** | 1 GET | 1 SELECT (usulan) + 1 SELECT (SK) | ~200ms |
| **Preview SK** | 1 GET | 1 SELECT (file metadata) | ~100ms |
| **Download SK** | 1 GET | 1 SELECT (file metadata) | ~100ms |
| **Delete SK** | 1 DELETE | 1 SELECT + 1 DELETE | ~150ms |

**Total Happy Path** (Create → Upload SK → View → Download):
- HTTP Calls: 3 requests
- DB Queries: ~4 queries
- Time: ~800ms

**SK vs Other Files Comparison**:
- SK: Optional, single file, PDF only
- Proposal: Required for submission, PDF only, 10MB
- RAB: Required for submission, PDF/Excel, 5MB
- Laporan: Required for completion, PDF only, 10MB

---

## 🧪 Validation Scenarios

### Happy Path Validation

**Test Case**: Create Usulan dengan SK
```gherkin
GIVEN: User is Hima
  AND: User di halaman create usulan
WHEN:  User fill form data lengkap
  AND: User upload sk_usulan.pdf (valid, <10MB)
  AND: User click "Simpan Usulan"
THEN:  Usulan created with status 'draft'
  AND: SK file stored in storage/app/public/sk_usulan/
  AND: SK record created in kegiatan_files with tahap='sk_usulan'
  AND: Success toast displayed
```

**Test Case**: Create Usulan tanpa SK
```gherkin
GIVEN: User is Hima
  AND: User di halaman create usulan
WHEN:  User fill form data lengkap
  AND: User NOT upload SK (optional field)
  AND: User click "Simpan Usulan"
THEN:  Usulan created with status 'draft'
  AND: No SK record in kegiatan_files
  AND: Success toast displayed
  AND: Show page displays "Belum diunggah" badge
```

### Error Path Validation

**Test Case**: Upload SK Invalid Format
```gherkin
GIVEN: User is Hima
  AND: User di halaman create usulan
WHEN:  User upload sk_usulan.docx (invalid format)
THEN:  ValidationException thrown
  AND: Error: "File SK harus berformat PDF"
  AND: Form stays in create state
  AND: No data saved
```

**Test Case**: Delete SK During Approval
```gherkin
GIVEN: User is Hima (owner)
  AND: Usulan status = 'dikirim' (in approval)
  AND: SK file exists
WHEN:  User navigate to /kegiatan/{id}/edit
THEN:  Delete button NOT visible (UI prevents)
  AND: If user somehow access DELETE endpoint
  THEN: 403 Forbidden response
  AND: Error: "Tidak bisa hapus SK saat proses approval"
  AND: SK file NOT deleted
```

**Test Case**: Non-Owner Try Delete SK
```gherkin
GIVEN: User is Hima (NOT owner)
  AND: Usulan status = 'draft'
  AND: SK file exists
WHEN:  User try to access DELETE /kegiatan/sk/{file}
THEN:  Authorization check fails
  AND: 403 Forbidden response
  AND: SK file NOT deleted
```

### Edge Cases

**Test Case**: Replace SK Multiple Times
```gherkin
GIVEN: Usulan exists with SK v1
WHEN:  User upload SK v2 (replace)
THEN:  SK v1 deleted from disk and database
  AND: SK v2 saved successfully
WHEN:  User upload SK v3 (replace again)
THEN:  SK v2 deleted from disk and database
  AND: SK v3 saved successfully
  AND: Only 1 SK record exists (latest)
```

**Test Case**: Preview SK After Delete
```gherkin
GIVEN: SK file was uploaded
  AND: User deleted the SK
WHEN:  Another user (Admin) view show page
THEN:  SK section displays "Belum diunggah"
  AND: Preview button NOT visible
  AND: Download button NOT visible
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
- [x] Controller → Browser (Response/Redirect/File)

### Conditional Flows
- [x] SK file uploaded (alt block)
- [x] Old SK exists (alt block for replace)
- [x] Authorization check (alt block)
- [x] Status check (alt block for delete)

### Error Handling
- [x] Validation failures
- [x] Authorization failures
- [x] File not found
- [x] Storage errors

---

## 📋 Integration with Other Diagrams

### Related to Activity Diagram
- Activity Diagram "Kelola Usulan" (file 04) menunjukkan decision "SK uploaded?"
- Sequence ini menunjukkan implementasi detail dari decision tersebut

### Related to Use Case Diagram
- UC-XX: Upload SK Usulan
- UC-YY: Delete SK Usulan
- Sequence ini menunjukkan message flow untuk use cases tersebut

### Related to Class Diagram
- Kegiatan.getSkUsulanFile() method call
- KegiatanFile dengan tahap='sk_usulan'
- Relationship Kegiatan 1 → * KegiatanFile

---

## 📝 Key Differences: SK vs Other Files

| Aspect | SK Usulan | Proposal | RAB | Laporan |
|--------|-----------|----------|-----|---------|
| **Upload Timing** | Create/Update usulan | Proposal page | Proposal page | Laporan page |
| **Required?** | ❌ Optional | ✅ Required for submit | ✅ Required for submit | ✅ Required for submit |
| **File Format** | PDF only | PDF only | PDF/Excel | PDF only |
| **Max Size** | 10 MB | 10 MB | 5 MB | 10 MB |
| **Tahap Value** | `sk_usulan` | `proposal` | `pendanaan` | `laporan` |
| **Delete Allowed** | Draft only | Draft only | Draft only | Draft only |
| **Storage Path** | `sk_usulan/` | `proposals/` | `rab/` | `laporan/` |
| **When Added** | 1 Juni 2026 | Iterasi 1 | Iterasi 1 | Iterasi 1 |

---

**Status**: ✅ Sequence Diagram SK Usulan Complete  
**Created**: 5 Juni 2026  
**Context**: SK Usulan feature added 1 Juni 2026  
**Validation**: All message flows documented and verified  
**Format**: Following standard sequence diagram conventions from 04-sequence-proposal.md
