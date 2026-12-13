# Sequence Diagram: Upload SK Usulan (Format MVC Standar UML)

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur upload SK (Surat Keputusan) Usulan** dengan format **MVC murni standar UML** untuk keperluan skripsi. Diagram dibuat berdasarkan analisis kode sebenarnya di dalam project Laravel.

**File Sumber Kode yang Dianalisis**:
- Controller: `app/Http/Controllers/KegiatanController.php`
  - Method `store()` (line 245-310): Create usulan + upload SK optional
  - Method `update()` (line 360-440): Update usulan + replace SK optional
  - Method `deleteSkUsulan()` (line 1783-1830): Delete SK (draft only)
- Model: `app/Models/Kegiatan.php` dan `app/Models/KegiatanFile.php`
- View: `resources/views/kegiatan/create.blade.php` dan `edit.blade.php`

**Garis Panduan UML (Sesuai Standar Skripsi)**:
- ✅ Partisipan dibatasi 4 jenis Lifeline (Actor, Boundary, Control, Entity)
- ✅ Alur mencerminkan kode sebenarnya dari Controller
- ✅ Menggunakan percabangan `alt`/`else` untuk skenario gagal/berhasil
- ✅ Panah sinkron `->>` untuk request, panah putus-putus `-->>` untuk response
- ✅ Fungsi Laravel (Storage, Auth) dijabarkan menjadi alur UML standar

---

## 📊 Scenario 1: Create Usulan Kegiatan dengan Upload SK (Optional)

### Analisis Kode (KegiatanController::store)

**Alur Logika dari Kode**:
1. User submit form dengan data usulan + file SK (optional)
2. Controller validasi input (nama_kegiatan, tanggal, dll)
3. Controller cek role user (`isHima()`)
4. Jika valid, buat record Kegiatan ke database
5. Jika ada file SK, validasi file, simpan ke storage, buat record KegiatanFile
6. Redirect ke index dengan flash message success/error

**Validasi Rules**:
```php
'nama_kegiatan' => 'required|string|max:255'
'deskripsi_kegiatan' => 'required|string'
'tanggal_mulai' => 'required|date'
'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai'
'file_sk' => 'nullable|file|mimes:pdf|max:10240' // optional
```

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Form Usulan
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Create Usulan + Upload SK (Optional)
    
    H->>V: Mengisi form data usulan
    H->>V: Upload file SK (optional)
    H->>V: Klik tombol "Simpan Usulan"
    
    V->>C: POST /kegiatan/store<br/>{nama_kegiatan, deskripsi, tanggal_mulai,<br/>tanggal_akhir, file_sk}
    
    C->>C: Validasi input (Request rules)
    
    alt Validasi gagal
        C-->>V: Redirect back withErrors
        V-->>H: Tampilkan pesan error validasi
    else Validasi berhasil
        C->>C: Cek Auth::user()->isHima()
        
        alt User bukan Hima
            C-->>V: Redirect back with error<br/>"Hanya Hima yang dapat membuat usulan"
            V-->>H: Tampilkan error message
        else User adalah Hima
            C->>K: create([user_id, prodi_id, nama_kegiatan,<br/>tahap='usulan', status='draft'])
            K->>K: INSERT INTO kegiatans
            K-->>C: Return Kegiatan object (id)
            
            alt File SK diupload (hasFile)
                C->>C: Validasi file (PDF, max 10MB)
                C->>C: Generate filename<br/>{kegiatan_id}_sk_{timestamp}.pdf
                C->>C: Storage::disk('public')<br/>->storeAs('sk_usulan', filename)
                
                alt Storage berhasil
                    C->>F: create([kegiatan_id, tahap='sk_usulan',<br/>file_name, file_path, file_size])
                    F->>F: INSERT INTO kegiatan_files
                    F-->>C: Return KegiatanFile object
                else Storage gagal
                    C-->>V: Redirect back with error<br/>"Gagal menyimpan file SK"
                    V-->>H: Tampilkan error message
                end
            else File SK tidak diupload
                Note over C: Skip upload (optional field)
            end
            
            C-->>V: Redirect to /kegiatan<br/>with success "Usulan kegiatan berhasil dibuat"
            V-->>H: Tampilkan toast notification sukses
            V-->>H: Halaman daftar usulan
        end
    end
```

### Keterangan Alur

**Input dari User**:
- Data usulan: nama_kegiatan, deskripsi_kegiatan, jenis_kegiatan_id, tempat_kegiatan, tanggal_mulai, tanggal_akhir, jenis_pendanaan_id
- File SK: file_sk (optional, nullable)

**Validasi Controller**:
1. **Input validation**: Menggunakan Laravel Request validation rules
2. **Role validation**: `Auth::user()->isHima()` - hanya Hima yang bisa create
3. **File validation**: Jika ada file SK, validasi PDF dan max 10MB

**Database Operations**:
1. **INSERT kegiatans**: Menyimpan data usulan dengan status='draft', tahap='usulan'
2. **INSERT kegiatan_files**: Jika file SK diupload, simpan metadata file

**Response**:
- Success: Redirect ke `/kegiatan` dengan flash message "Usulan kegiatan berhasil dibuat"
- Error: Redirect back dengan error message dan input lama (withInput)

---

## 📊 Scenario 2: Update Usulan Kegiatan & Replace SK

### Analisis Kode (KegiatanController::update)

**Alur Logika dari Kode**:
1. User submit form edit dengan data usulan + file SK baru (optional)
2. Controller validasi ownership (`user_id === Auth::user()->id`)
3. Controller cek status (`draft` atau `revisi` only)
4. Controller cek tahap (`usulan` only untuk update SK)
5. Jika ada file SK baru, hapus SK lama, upload SK baru
6. Update data usulan di database
7. Redirect ke show dengan flash message

**Security Checks**:
```php
$user->isHima() && $kegiatan->user_id === $user->id
!in_array($kegiatan->status, ['draft', 'revisi']) // block if in approval
$kegiatan->tahap === 'usulan' // SK hanya bisa diubah di tahap usulan
```

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Edit Usulan
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Update Usulan + Replace SK
    
    H->>V: Memodifikasi data usulan
    H->>V: Upload file SK baru (optional)
    H->>V: Klik tombol "Simpan Perubahan"
    
    V->>C: PUT /kegiatan/{id}<br/>{nama_kegiatan, deskripsi, file_sk}
    
    C->>C: Validasi input (Request rules)
    
    alt Validasi gagal
        C-->>V: Redirect back withErrors
        V-->>H: Tampilkan pesan error
    else Validasi berhasil
        C->>C: Cek ownership<br/>(isHima && user_id === Auth id)
        
        alt Bukan owner
            C-->>V: Redirect back with error<br/>"Anda tidak memiliki akses"
            V-->>H: Tampilkan error message
        else User adalah owner
            C->>C: Cek status kegiatan
            
            alt Status bukan draft/revisi
                C-->>V: Redirect with error<br/>"Kegiatan sudah dalam proses persetujuan"
                V-->>H: Tampilkan error message
            else Status draft atau revisi
                
                alt File SK baru diupload
                    C->>C: Cek tahap kegiatan
                    
                    alt Tahap bukan usulan
                        C-->>V: Redirect back with error<br/>"SK hanya dapat diubah pada tahap usulan"
                        V-->>H: Tampilkan error message
                    else Tahap = usulan
                        C->>F: getSkUsulanFile()
                        F->>F: SELECT * FROM kegiatan_files<br/>WHERE tahap='sk_usulan'
                        F-->>C: Return old SK file (if exists)
                        
                        alt SK lama ada
                            C->>C: Storage::delete(old_file_path)
                            C->>F: delete() old SK record
                            F->>F: DELETE FROM kegiatan_files<br/>WHERE id = old_file_id
                            F-->>C: Success
                        end
                        
                        C->>C: Generate new filename<br/>{id}_sk_{timestamp}.pdf
                        C->>C: Storage::storeAs('sk_usulan', file)
                        C->>F: create([kegiatan_id, tahap='sk_usulan',<br/>file_name, file_path])
                        F->>F: INSERT INTO kegiatan_files
                        F-->>C: Return new KegiatanFile
                    end
                else Tidak upload SK baru
                    Note over C: Keep existing SK
                end
                
                C->>K: update([nama_kegiatan, deskripsi,<br/>jenis_kegiatan_id, tanggal_mulai])
                K->>K: UPDATE kegiatans<br/>WHERE id = {id}
                K-->>C: Success
                
                C-->>V: Redirect to /kegiatan/{id}<br/>with success "Usulan berhasil diupdate"
                V-->>H: Tampilkan toast sukses
                V-->>H: Halaman detail usulan
            end
        end
    end
```

### Keterangan Alur

**Security Validations (Multi-layer)**:
1. **Ownership**: `$user->isHima() && $kegiatan->user_id === $user->id`
2. **Status check**: `in_array($kegiatan->status, ['draft', 'revisi'])`
3. **Tahap check**: `$kegiatan->tahap === 'usulan'` (khusus untuk update SK)

**Replace SK Logic**:
1. Jika ada file SK baru:
   - Get SK lama dengan `getSkUsulanFile()`
   - Jika ada, hapus file dari storage (`Storage::delete()`)
   - Hapus record lama dari database (`$oldSkFile->delete()`)
   - Upload file baru ke storage
   - Simpan record baru ke database
2. Jika tidak ada file SK baru: Keep existing SK (tidak diubah)

**Response**:
- Success: Redirect ke `/kegiatan/{id}` dengan flash message
- Error ownership: Redirect back dengan "Anda tidak memiliki akses"
- Error status: Redirect dengan "Kegiatan sudah dalam proses persetujuan"
- Error tahap: Redirect dengan "SK hanya dapat diubah pada tahap usulan"

---

## 📊 Scenario 3: Delete File SK (Draft Only)

### Analisis Kode (KegiatanController::deleteSkUsulan)

**Alur Logika dari Kode**:
1. User klik tombol "Hapus" pada file SK
2. Controller validasi ownership
3. Controller validasi file belongs to kegiatan
4. Controller cek tahap (`usulan` only) dan status (`draft` only)
5. Hapus file dari storage
6. Hapus record dari database
7. Redirect ke edit dengan flash message

**Security Checks (Strict)**:
```php
$user->isHima() && $kegiatan->user_id === $user->id // ownership
$file->kegiatan_id === $kegiatan->id // file belongs to kegiatan
$file->tahap === 'sk_usulan' // correct file type
$kegiatan->tahap === 'usulan' && $kegiatan->status === 'draft' // only draft
```

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Edit Usulan
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Delete File SK (Draft Only)
    
    H->>V: Klik tombol "Hapus" pada file SK
    V->>V: Tampilkan modal konfirmasi
    V-->>H: "Yakin hapus file SK ini?"
    
    H->>V: Konfirmasi hapus
    
    V->>C: DELETE /kegiatan/{kegiatan_id}/sk/{file_id}
    
    C->>C: Cek ownership<br/>(isHima && user_id === Auth id)
    
    alt Bukan owner
        C-->>V: Redirect back with error<br/>"Anda tidak memiliki akses"
        V-->>H: Tampilkan error message
    else User adalah owner
        C->>C: Validasi file belongs to kegiatan<br/>(file->kegiatan_id === kegiatan->id)
        
        alt File tidak valid
            C-->>V: Redirect back with error<br/>"File tidak valid"
            V-->>H: Tampilkan error message
        else File valid
            C->>C: Validasi tahap file<br/>(file->tahap === 'sk_usulan')
            
            alt Tahap file salah
                C-->>V: Redirect back with error<br/>"File tidak valid"
                V-->>H: Tampilkan error message
            else Tahap file benar
                C->>K: Cek status kegiatan
                K-->>C: Return kegiatan->status, kegiatan->tahap
                
                alt Status bukan draft ATAU tahap bukan usulan
                    C-->>V: Redirect back with error<br/>"SK tidak dapat dihapus<br/>karena sudah dalam proses persetujuan"
                    V-->>H: Tampilkan error message
                else Status = draft DAN tahap = usulan
                    C->>C: Storage::disk('public')<br/>->exists(file_path)
                    
                    alt File exists di storage
                        C->>C: Storage::disk('public')<br/>->delete(file_path)
                        Note over C: Hapus file fisik dari disk
                    end
                    
                    C->>F: delete()
                    F->>F: DELETE FROM kegiatan_files<br/>WHERE id = {file_id}
                    F-->>C: Success
                    
                    C-->>V: Redirect to /kegiatan/{id}/edit<br/>with success "File SK berhasil dihapus"
                    V-->>H: Tampilkan toast sukses
                    V-->>H: Halaman edit (SK section: "Belum diunggah")
                end
            end
        end
    end
```

### Keterangan Alur

**Multi-Layer Validation (Ketat)**:
1. **Ownership check**: `$user->isHima() && $kegiatan->user_id === $user->id`
2. **File association check**: `$file->kegiatan_id === $kegiatan->id`
3. **File type check**: `$file->tahap === 'sk_usulan'`
4. **Status check**: `$kegiatan->status === 'draft'` (HANYA draft, bukan revisi)
5. **Tahap check**: `$kegiatan->tahap === 'usulan'`

**Delete Operations**:
1. **Check file exists**: `Storage::disk('public')->exists($file->file_path)`
2. **Delete from storage**: `Storage::disk('public')->delete($file->file_path)`
3. **Delete from database**: `$file->delete()` (soft delete atau hard delete)

**Why Strict Validation?**:
- Prevent unauthorized deletion
- Prevent deletion during approval process (status dikirim/disetujui/ditolak)
- Prevent deletion di tahap proposal/laporan (SK hanya untuk usulan)
- Prevent wrong file deletion (ensure tahap='sk_usulan')

**Response**:
- Success: Redirect ke `/kegiatan/{id}/edit` dengan "File SK berhasil dihapus"
- Error ownership: "Anda tidak memiliki akses"
- Error file: "File tidak valid"
- Error status: "SK tidak dapat dihapus karena sudah dalam proses persetujuan"

---

## 📊 Scenario 4: Preview File SK (Show Page)

### Analisis Kode (KegiatanController::previewSkUsulan)

**Alur Logika dari Kode**:
1. User klik "Preview" button atau page load inline embed (desktop)
2. Controller get file metadata dari KegiatanFile
3. Controller cek file exists di storage
4. Return file response dengan Content-Disposition: inline

**Security Note**: Route menggunakan model binding `KegiatanFile $file`, sehingga otomatis 404 jika file ID tidak ada.

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor U as User (Hima/Admin)
    participant V as Halaman Detail Usulan
    participant C as KegiatanController
    participant F as Model KegiatanFile
    
    Note over U,F: Scenario: Preview File SK di Browser
    
    U->>V: Klik "Preview" atau page load<br/>(desktop: inline embed)
    
    V->>C: GET /kegiatan/sk/{file_id}/preview
    
    C->>F: find(file_id)
    F->>F: SELECT * FROM kegiatan_files<br/>WHERE id = {file_id}
    
    alt File tidak ditemukan di database
        F-->>C: Return null
        C-->>V: Abort 404 "File tidak ditemukan"
        V-->>U: Error page 404
    else File ditemukan
        F-->>C: Return KegiatanFile object
        
        C->>C: Storage::disk('public')<br/>->exists(file_path)
        
        alt File tidak ada di storage
            C-->>V: Abort 404 "File tidak ditemukan"
            V-->>U: Error page 404
        else File ada di storage
            C->>C: Storage::disk('public')<br/>->response(file_path)
            
            C-->>V: Response: PDF content<br/>Content-Type: application/pdf<br/>Content-Disposition: inline
            V-->>U: Tampilkan PDF di browser<br/>(embed di desktop, new tab di mobile)
        end
    end
```

### Keterangan Alur

**Authorization**: 
- Tidak ada explicit authorization di method ini
- Diasumsikan route sudah protected dengan middleware auth
- File ID harus valid (model binding otomatis 404)

**File Response**:
- `Storage::disk('public')->response($file->file_path)` 
- Content-Disposition: **inline** (bukan attachment)
- Artinya: Browser akan mencoba menampilkan file, bukan download

**Desktop vs Mobile**:
- Desktop: `<embed>` tag merender PDF inline di halaman
- Mobile: Browser behavior varies, biasanya open new tab atau download

---

## 📊 Scenario 5: Download File SK

### Analisis Kode (KegiatanController::downloadSkUsulan)

**Alur Logika dari Kode**:
1. User klik "Download" button
2. Controller get file metadata dari KegiatanFile
3. Controller cek file exists di storage
4. Return file download dengan Content-Disposition: attachment

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor U as User
    participant V as Halaman Detail/Edit
    participant C as KegiatanController
    participant F as Model KegiatanFile
    
    Note over U,F: Scenario: Download File SK
    
    U->>V: Klik tombol "Download"
    
    V->>C: GET /kegiatan/sk/{file_id}/download
    
    C->>F: find(file_id)
    F->>F: SELECT * FROM kegiatan_files<br/>WHERE id = {file_id}
    
    alt File tidak ditemukan
        F-->>C: Return null
        C-->>V: Abort 404 "File tidak ditemukan"
        V-->>U: Error page 404
    else File ditemukan
        F-->>C: Return KegiatanFile object
        
        C->>C: Storage::disk('public')<br/>->exists(file_path)
        
        alt File tidak ada di storage
            C-->>V: Abort 404 "File tidak ditemukan"
            V-->>U: Error page 404
        else File ada di storage
            C->>C: Storage::disk('public')<br/>->download(file_path, file_name)
            
            C-->>V: Response: File download<br/>Content-Type: application/pdf<br/>Content-Disposition: attachment;<br/>filename="{original_name}.pdf"
            V->>V: Trigger browser download
            V-->>U: Save file dialog atau auto download
        end
    end
```

### Keterangan Alur

**Perbedaan Preview vs Download**:

| Aspek | Preview | Download |
|-------|---------|----------|
| **Method** | `Storage::response()` | `Storage::download()` |
| **Content-Disposition** | inline | attachment |
| **Browser Behavior** | Tampilkan di browser | Trigger download |
| **Filename** | Auto dari file_path | Preserve dari file_name |

**Security**:
- Model binding `KegiatanFile $file` ensures file exists
- No explicit authorization (diasumsikan middleware auth)
- File must exist in storage (`exists()` check)

---

## 📋 Perbandingan Alur Antar Scenario

| Scenario | HTTP Method | Route | Validations | Database Operations | File Operations |
|----------|-------------|-------|-------------|---------------------|-----------------|
| **Create + SK** | POST | `/kegiatan/store` | Input, Role (isHima) | INSERT kegiatans, INSERT kegiatan_files (if SK) | storeAs() SK (optional) |
| **Update + Replace SK** | PUT | `/kegiatan/{id}` | Input, Ownership, Status, Tahap | UPDATE kegiatans, DELETE+INSERT kegiatan_files (if new SK) | delete() old + storeAs() new |
| **Delete SK** | DELETE | `/kegiatan/{id}/sk/{file}` | Ownership, File association, Status=draft, Tahap=usulan | DELETE kegiatan_files | delete() file |
| **Preview SK** | GET | `/kegiatan/sk/{file}/preview` | File exists | SELECT kegiatan_files | response() inline |
| **Download SK** | GET | `/kegiatan/sk/{file}/download` | File exists | SELECT kegiatan_files | download() attachment |

---

## 🔒 Security Matrix

| Check | Create | Update | Delete | Preview | Download |
|-------|--------|--------|--------|---------|----------|
| **isHima()** | ✅ | ✅ | ✅ | ❌ | ❌ |
| **isOwner()** | N/A | ✅ | ✅ | ❌ | ❌ |
| **status in [draft,revisi]** | N/A | ✅ | ❌ (draft only) | ❌ | ❌ |
| **tahap = usulan** | ✅ | ✅ (for SK) | ✅ | ❌ | ❌ |
| **file->kegiatan_id match** | N/A | N/A | ✅ | ❌ | ❌ |
| **file->tahap = sk_usulan** | N/A | N/A | ✅ | ❌ | ❌ |

**Keterangan**:
- ✅ = Check dilakukan di controller
- ❌ = Check tidak dilakukan (diasumsikan middleware atau tidak perlu)
- N/A = Tidak applicable untuk scenario tersebut

---

## 📊 Database State Transitions

### Create Usulan + SK

**Before**:
```sql
SELECT COUNT(*) FROM kegiatans WHERE user_id = 5;
-- Result: 0

SELECT COUNT(*) FROM kegiatan_files WHERE tahap = 'sk_usulan';
-- Result: 0
```

**After (dengan SK)**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (usulan record, tahap='usulan', status='draft')

SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap = 'sk_usulan';
-- Result: (SK file record, file_path='sk_usulan/123_sk_1717459200.pdf')
```

**After (tanpa SK)**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (usulan record, tahap='usulan', status='draft')

SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap = 'sk_usulan';
-- Result: (empty) - no SK uploaded
```

### Update + Replace SK

**Before**:
```sql
SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap = 'sk_usulan';
-- Result: (old SK file, file_id=456, file_path='sk_usulan/123_sk_old.pdf')
```

**After Replace**:
```sql
SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap = 'sk_usulan';
-- Result: (new SK file, file_id=789, file_path='sk_usulan/123_sk_new.pdf')

-- Old file ID 456 sudah dihapus
SELECT * FROM kegiatan_files WHERE id = 456;
-- Result: (empty)
```

### Delete SK

**Before**:
```sql
SELECT * FROM kegiatan_files WHERE id = 456;
-- Result: (SK file record)

SELECT * FROM kegiatans WHERE id = 123;
-- Result: (usulan record, status='draft', tahap='usulan')
```

**After**:
```sql
SELECT * FROM kegiatan_files WHERE id = 456;
-- Result: (empty) - record deleted

SELECT * FROM kegiatans WHERE id = 123;
-- Result: (usulan record still exists, only SK deleted)
```

---

## ✅ Checklist Standar UML (Compliance)

### Partisipan (Lifeline)
- [x] Actor: `actor H as Hima` atau `actor U as User`
- [x] Boundary: `participant V as Halaman Form Usulan` / `Halaman Edit` / `Halaman Detail`
- [x] Control: `participant C as KegiatanController`
- [x] Entity: `participant K as Model Kegiatan` dan `participant F as Model KegiatanFile`

### Message Types
- [x] Panah sinkron `->>` untuk request/call method
- [x] Panah putus-putus `-->>` untuk response/return value
- [x] Notes `Note over X,Y:` untuk keterangan

### Control Flow
- [x] `alt`/`else` untuk percabangan (validasi, authorization, file check)
- [x] Nested `alt` untuk multiple conditions
- [x] Sequential flow untuk happy path

### Kesesuaian dengan Kode
- [x] Alur mencerminkan method sebenarnya di Controller
- [x] Validations sesuai dengan kode (ownership, status, tahap)
- [x] Database operations sesuai dengan kode (INSERT, UPDATE, DELETE)
- [x] Error responses sesuai dengan kode (redirect back with error)

---

## 📖 Catatan untuk Skripsi

**Keunggulan Format MVC Standar**:
1. ✅ Lebih sederhana dan mudah dipahami pembimbing/penguji
2. ✅ Fokus pada alur bisnis logic, bukan detail teknis
3. ✅ Sesuai standar UML untuk skripsi informatika
4. ✅ Clear separation of concerns (Actor, View, Controller, Model)

**Kapan Menggunakan Format Ini**:
- Untuk dokumentasi skripsi BAB 3 (Analisis & Perancangan)
- Untuk presentasi sidang skripsi
- Untuk pembimbing yang fokus pada alur bisnis

**Kapan Menggunakan Format Object-Level** (file 07):
- Untuk dokumentasi teknis developer
- Untuk debugging dan maintenance
- Untuk memahami detail implementasi Laravel

**Rekomendasi**:
- Gunakan format MVC (file 08) untuk BAB 3 skripsi
- Simpan format object-level (file 07) sebagai lampiran dokumentasi teknis

---

**Status**: ✅ Sequence Diagram MVC Complete  
**Created**: 5 Juni 2026  
**Format**: MVC Standar UML (4 Lifeline)  
**Source**: Analisis kode KegiatanController.php (actual logic flow)  
**Validation**: Alur sesuai dengan implementasi sebenarnya  
**Purpose**: Dokumentasi skripsi BAB 3 & presentasi sidang
