# Sequence Diagram: Upload Proposal & RAB (Format MVC Standar UML)

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur upload Proposal dan RAB (Rencana Anggaran Biaya)** dengan format **MVC murni standar UML** untuk keperluan skripsi. Diagram dibuat berdasarkan analisis kode sebenarnya di dalam project Laravel.

**File Sumber Kode yang Dianalisis**:
- Controller: `app/Http/Controllers/KegiatanController.php`
  - Method `storeProposal()` (line 935-1080): Upload proposal & RAB (unified method)
  - Method `submitProposal()` (line 1088-1134): Submit proposal untuk approval
  - Method `deleteProposal()` (line 1137-1168): Delete proposal file
  - Method `deleteRab()` (line 1171-1200): Delete RAB file
- Model: `app/Models/Kegiatan.php` dan `app/Models/KegiatanFile.php`
- View: `resources/views/kegiatan/proposal/show.blade.php`

**Garis Panduan UML (Sesuai Standar Skripsi)**:
- ✅ Partisipan dibatasi 4 jenis Lifeline (Actor, Boundary, Control, Entity)
- ✅ Alur mencerminkan kode sebenarnya dari Controller
- ✅ Menggunakan percabangan `alt`/`else` untuk skenario gagal/berhasil
- ✅ Panah sinkron `->>` untuk request, panah putus-putus `-->>` untuk response
- ✅ Fungsi Laravel (Storage, Auth) dijabarkan menjadi alur UML standar

**Konteks Bisnis**:
- Setelah usulan disetujui penuh, kegiatan otomatis pindah ke tahap **Proposal** dengan status **draft**
- Hima harus upload 2 file wajib: **Proposal (PDF)** dan **RAB (PDF/Excel)**
- Kedua file bisa diupload secara terpisah atau bersamaan
- Setelah kedua file terupload, Hima bisa submit untuk approval (Pembina Hima → Kaprodi → Wadek III)
- Delete file hanya diizinkan saat status **draft** (sebelum submit)

---

## 📊 Scenario 1: Upload Proposal & RAB (Save Draft)

### Analisis Kode (KegiatanController::storeProposal)

**Alur Logika dari Kode**:
1. User submit form dengan data budget + file Proposal (optional) + file RAB (optional)
2. Controller validasi ownership (Hima owner) dan tahap (proposal)
3. Controller update budget fields (total_dana_diajukan, catatan_anggaran)
4. Jika ada file Proposal: validasi, hapus file lama (jika revisi), upload file baru
5. Jika ada file RAB: validasi, hapus file lama (jika revisi), upload file baru
6. Redirect ke show dengan flash message

**Validasi Rules**:
```php
'total_dana_diajukan' => 'nullable|numeric|min:0'
'catatan_anggaran' => 'nullable|string'
'file_proposal' => 'nullable|mimes:pdf|max:10240' // 10MB max
'file_rab' => 'nullable|mimes:pdf,xlsx,xls|max:10240' // 10MB max
```

**Storage Paths**:
- Proposal: `storage/app/public/proposals/{kegiatan_id}_proposal_{timestamp}.pdf`
- RAB: `storage/app/public/rab/{kegiatan_id}_rab_{timestamp}.{ext}`

**Database Tahap Values**:
- Proposal file → `tahap = 'proposal'`
- RAB file → `tahap = 'pendanaan'` (backward compatibility)

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Proposal & RAB
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Upload Proposal & RAB (Save Draft)
    
    H->>V: Mengisi data budget (total_dana_diajukan)
    H->>V: Upload file Proposal (PDF, optional)
    H->>V: Upload file RAB (PDF/Excel, optional)
    H->>V: Klik tombol "Simpan Draft"
    
    V->>C: POST /kegiatan/{id}/proposal/store<br/>{total_dana_diajukan, catatan_anggaran,<br/>file_proposal, file_rab}
    
    C->>C: Validasi input (Request rules)
    
    alt Validasi gagal
        C-->>V: Redirect back withErrors
        V-->>H: Tampilkan pesan error validasi
    else Validasi berhasil
        C->>C: Cek ownership<br/>(isHima && user_id === Auth id)
        
        alt Bukan owner
            C-->>V: Redirect back with error<br/>"Anda tidak memiliki akses"
            V-->>H: Tampilkan error message
        else User adalah owner
            C->>K: update([total_dana_diajukan,<br/>catatan_anggaran])
            K->>K: UPDATE kegiatans<br/>SET total_dana_diajukan, catatan_anggaran
            K-->>C: Success
            
            alt File Proposal diupload
                C->>C: Validasi file (PDF, max 10MB)
                C->>C: Generate filename<br/>{kegiatan_id}_proposal_{timestamp}.pdf
                
                alt Status = revisi (re-upload)
                    C->>F: getProposalFile()
                    F->>F: SELECT * FROM kegiatan_files<br/>WHERE tahap='proposal'
                    F-->>C: Return old proposal file
                    
                    alt File lama ada
                        C->>C: Storage::delete(old_file_path)
                        C->>F: delete() old record
                        F->>F: DELETE FROM kegiatan_files
                        F-->>C: Success
                    end
                end
                
                C->>C: Storage::storeAs('proposals', file)
                C->>F: create([kegiatan_id, tahap='proposal',<br/>file_name, file_path, file_size])
                F->>F: INSERT INTO kegiatan_files
                F-->>C: Return KegiatanFile object
            else File Proposal tidak diupload
                Note over C: Skip proposal upload
            end
            
            alt File RAB diupload
                C->>C: Validasi file (PDF/Excel, max 10MB)
                C->>C: Generate filename<br/>{kegiatan_id}_rab_{timestamp}.{ext}
                
                alt Status = revisi (re-upload)
                    C->>F: getRabFile()
                    F->>F: SELECT * FROM kegiatan_files<br/>WHERE tahap='pendanaan'
                    F-->>C: Return old RAB file
                    
                    alt File lama ada
                        C->>C: Storage::delete(old_file_path)
                        C->>F: delete() old record
                        F->>F: DELETE FROM kegiatan_files
                        F-->>C: Success
                    end
                end
                
                C->>C: Storage::storeAs('rab', file)
                C->>F: create([kegiatan_id, tahap='pendanaan',<br/>file_name, file_path, file_size])
                F->>F: INSERT INTO kegiatan_files
                F-->>C: Return KegiatanFile object
            else File RAB tidak diupload
                Note over C: Skip RAB upload
            end
            
            C-->>V: Redirect to /kegiatan/{id}/proposal<br/>with success "Data proposal dan RAB berhasil disimpan"
            V-->>H: Tampilkan toast notification sukses
            V-->>H: Halaman proposal (files terupload)
        end
    end
```

### Keterangan Alur

**Input dari User**:
- Data budget: total_dana_diajukan, catatan_anggaran (optional)
- File Proposal: file_proposal (optional, PDF only, max 10MB)
- File RAB: file_rab (optional, PDF/Excel, max 10MB)

**Validasi Controller**:
1. **Ownership**: `$user->isHima() && $kegiatan->user_id === $user->id`
2. **File validation**: Type (PDF untuk proposal, PDF/Excel untuk RAB) dan size (max 10MB)
3. **Tahap validation**: Implicit (method hanya dipanggil untuk tahap proposal)

**Replace Logic (Revisi Scenario)**:
- Jika status='revisi' dan ada file baru:
  - Get file lama (`getProposalFile()` atau `getRabFile()`)
  - Delete dari storage (`Storage::delete()`)
  - Delete record dari database (`$file->delete()`)
  - Upload file baru

**Database Operations**:
1. **UPDATE kegiatans**: Update budget fields
2. **INSERT kegiatan_files**: Jika file Proposal diupload (tahap='proposal')
3. **INSERT kegiatan_files**: Jika file RAB diupload (tahap='pendanaan')

**Response**:
- Success: Redirect ke `/kegiatan/{id}/proposal` dengan "Data proposal dan RAB berhasil disimpan!"
- Error: Redirect back dengan error message dan withInput

---

## 📊 Scenario 2: Upload & Submit Proposal (One-Step Submit)

### Analisis Kode (KegiatanController::storeProposal with submit_proposal flag)

**Alur Logika dari Kode**:
1. User upload file + centang checkbox "Submit setelah simpan" (atau klik tombol "Simpan & Submit")
2. Controller save data dan file (sama seperti Scenario 1)
3. Controller validasi kedua file (Proposal & RAB) sudah terupload
4. Jika valid, update status menjadi 'dikirim' dan set current_approver_role
5. Redirect dengan message approval

**Validasi Submit**:
```php
if ($request->submit_proposal == '1') {
    $proposalFile = $kegiatan->getProposalFile();
    $rabFile = $kegiatan->getRabFile();
    
    if (!$proposalFile || !$rabFile) {
        return error "Kedua file harus diupload sebelum dapat diajukan";
    }
}
```

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Proposal & RAB
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Upload & Submit (One-Step)
    
    H->>V: Upload file Proposal (PDF)
    H->>V: Upload file RAB (PDF/Excel)
    H->>V: Centang checkbox "Submit setelah simpan"
    H->>V: Klik tombol "Simpan & Submit"
    
    V->>C: POST /kegiatan/{id}/proposal/store<br/>{file_proposal, file_rab, submit_proposal=1}
    
    C->>C: Validasi input & ownership
    
    alt Validasi gagal atau bukan owner
        C-->>V: Redirect back with error
        V-->>H: Tampilkan error message
    else Validasi berhasil
        C->>K: update([total_dana_diajukan])
        K-->>C: Success
        
        C->>C: Upload file Proposal (if hasFile)
        C->>F: create([tahap='proposal', file_path])
        F->>F: INSERT INTO kegiatan_files
        F-->>C: Success
        
        C->>C: Upload file RAB (if hasFile)
        C->>F: create([tahap='pendanaan', file_path])
        F->>F: INSERT INTO kegiatan_files
        F-->>C: Success
        
        C->>C: Cek flag submit_proposal == 1
        
        alt submit_proposal = 1 (user ingin langsung submit)
            C->>F: getProposalFile()
            F-->>C: Return proposal file
            
            C->>F: getRabFile()
            F-->>C: Return RAB file
            
            alt Proposal ATAU RAB tidak ada
                C-->>V: Redirect with error<br/>"Kedua file (Proposal dan RAB)<br/>harus diupload sebelum dapat diajukan"
                V-->>H: Tampilkan error message
            else Kedua file ada
                C->>C: Cek status kegiatan saat ini
                
                alt Status = draft (first submit)
                    C->>K: update([status='dikirim',<br/>current_approver_role='pembina_hima'])
                    K->>K: UPDATE kegiatans<br/>SET status, current_approver_role
                    K-->>C: Success
                    
                    C-->>V: Redirect with success<br/>"Proposal telah diajukan.<br/>Menunggu persetujuan Pembina Hima"
                    V-->>H: Tampilkan toast sukses
                else Status = revisi (re-submit)
                    Note over C: current_approver_role sudah ada
                    
                    C->>K: update([status='dikirim'])
                    K->>K: UPDATE kegiatans SET status
                    K-->>C: Success
                    
                    C-->>V: Redirect with success<br/>"Proposal diajukan ulang.<br/>Menunggu persetujuan {approver}"
                    V-->>H: Tampilkan toast sukses
                end
            end
        else submit_proposal != 1 (save draft only)
            C-->>V: Redirect with success<br/>"Data berhasil disimpan"
            V-->>H: Tampilkan toast sukses
        end
    end
```

### Keterangan Alur

**Perbedaan Save Draft vs Submit**:

| Aspek | Save Draft | Submit |
|-------|------------|--------|
| **Parameter** | `submit_proposal` tidak ada atau `!= 1` | `submit_proposal = 1` |
| **Validasi File** | Optional (bisa upload salah satu) | WAJIB kedua file (Proposal & RAB) |
| **Status Update** | Tetap `draft` atau `revisi` | Berubah ke `dikirim` |
| **Approver** | Tidak diset | Set `current_approver_role='pembina_hima'` |
| **Message** | "Data berhasil disimpan" | "Proposal telah diajukan. Menunggu persetujuan" |

**First Submit vs Re-Submit**:
- **First Submit** (status='draft'):
  - Set `status='dikirim'`
  - Set `current_approver_role='pembina_hima'`
  - Message: "Menunggu persetujuan Pembina Hima"
- **Re-Submit** (status='revisi'):
  - Set `status='dikirim'` (keep existing `current_approver_role`)
  - Message: "Diajukan ulang ke {approver yang sama}"

---

## 📊 Scenario 3: Submit Proposal (Separate Action)

### Analisis Kode (KegiatanController::submitProposal)

**Alur Logika dari Kode**:
1. User sudah upload Proposal & RAB sebelumnya (via save draft)
2. User klik tombol "Submit Proposal" (dedicated button, bukan checkbox)
3. Controller validasi ownership, tahap, status
4. Controller cek kedua file (Proposal & RAB) sudah ada
5. Update status menjadi 'dikirim' dan set approver
6. Redirect dengan flash message

**Validasi Submit**:
```php
// Hanya bisa submit jika tahap='proposal' dan status in ['draft', 'revisi']
if ($kegiatan->tahap !== 'proposal' || !in_array($kegiatan->status, ['draft', 'revisi'])) {
    return error "Proposal tidak dapat disubmit";
}

// Kedua file wajib ada
if (!$proposalFile || !$rabFile) {
    return error "Harap upload file proposal/RAB terlebih dahulu";
}
```

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Proposal & RAB
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Submit Proposal (Separate Action)
    
    Note over H,V: Prerequisite: Proposal & RAB sudah terupload
    
    H->>V: Klik tombol "Submit Proposal untuk Approval"
    V->>V: Tampilkan modal konfirmasi
    V-->>H: "Yakin submit proposal ini?"
    
    H->>V: Konfirmasi submit
    
    V->>C: POST /kegiatan/{id}/proposal/submit
    
    C->>C: Cek ownership<br/>(isHima && user_id === Auth id)
    
    alt Bukan owner
        C-->>V: Redirect back with error<br/>"Anda tidak memiliki akses"
        V-->>H: Tampilkan error message
    else User adalah owner
        C->>C: Validasi tahap dan status<br/>(tahap='proposal', status in [draft,revisi])
        
        alt Tahap atau status tidak valid
            C-->>V: Redirect back with error<br/>"Proposal tidak dapat disubmit"
            V-->>H: Tampilkan error message
        else Tahap dan status valid
            C->>F: getProposalFile()
            F->>F: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id={id} AND tahap='proposal'
            F-->>C: Return proposal file atau null
            
            alt Proposal file tidak ada
                C-->>V: Redirect back with error<br/>"Harap upload file proposal terlebih dahulu"
                V-->>H: Tampilkan error message
            else Proposal file ada
                C->>F: getRabFile()
                F->>F: SELECT * FROM kegiatan_files<br/>WHERE kegiatan_id={id} AND tahap='pendanaan'
                F-->>C: Return RAB file atau null
                
                alt RAB file tidak ada
                    C-->>V: Redirect back with error<br/>"Harap upload file RAB terlebih dahulu"
                    V-->>H: Tampilkan error message
                else RAB file ada
                    C->>C: Cek status kegiatan saat ini
                    
                    alt Status = draft (first submit)
                        C->>K: update([status='dikirim',<br/>current_approver_role='pembina_hima'])
                        K->>K: UPDATE kegiatans<br/>SET status='dikirim',<br/>current_approver_role='pembina_hima'
                        K-->>C: Success
                        
                        C-->>V: Redirect to /kegiatan/{id}/proposal<br/>with success "Proposal berhasil disubmit.<br/>Menunggu persetujuan Pembina Hima"
                        V-->>H: Tampilkan toast sukses
                        V-->>H: Halaman proposal (status: Dikirim)
                    else Status = revisi (re-submit)
                        C->>K: update([status='dikirim'])
                        K->>K: UPDATE kegiatans<br/>SET status='dikirim'<br/>(keep current_approver_role)
                        K-->>C: Success
                        
                        C-->>V: Redirect to /kegiatan/{id}/proposal<br/>with success "Proposal berhasil disubmit ulang.<br/>Menunggu persetujuan {approver}"
                        V-->>H: Tampilkan toast sukses
                        V-->>H: Halaman proposal (status: Dikirim)
                    end
                end
            end
        end
    end
```

### Keterangan Alur

**Multi-Layer Validation**:
1. **Ownership check**: `$user->isHima() && $kegiatan->user_id === $user->id`
2. **Tahap check**: `$kegiatan->tahap === 'proposal'`
3. **Status check**: `in_array($kegiatan->status, ['draft', 'revisi'])`
4. **Proposal file check**: `getProposalFile()` harus return file
5. **RAB file check**: `getRabFile()` harus return file

**Why Strict File Validation?**:
- Proposal dan RAB adalah dokumen wajib untuk proses approval
- Approver (Pembina Hima, Kaprodi, Wadek III) butuh kedua dokumen untuk review
- Tanpa kedua file, tidak bisa dilakukan penilaian kelayakan kegiatan
- System mencegah submit prematur yang akan ditolak approver

**Approval Workflow**:
- First submit (draft) → Set `current_approver_role='pembina_hima'`
- Re-submit (revisi) → Keep existing `current_approver_role` (ke approver yang sama)
- Setelah submit, status='dikirim', user tidak bisa edit lagi sampai di-approve/reject/revisi

---

## 📊 Scenario 4: Delete File Proposal

### Analisis Kode (KegiatanController::deleteProposal)

**Alur Logika dari Kode**:
1. User klik tombol "Hapus" pada file Proposal
2. Controller validasi ownership
3. Controller validasi tahap='proposal' dan status='draft'
4. Hapus file dari storage
5. Hapus record dari database
6. Redirect ke proposal page

**Security Checks**:
```php
// Hanya pemilik yang bisa hapus
if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
    return error "Anda tidak memiliki akses";
}

// Hanya bisa hapus jika status='draft' (sebelum submit)
if ($kegiatan->tahap !== 'proposal' || $kegiatan->status !== 'draft') {
    return error "File tidak dapat dihapus karena sudah dalam proses persetujuan";
}
```

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Proposal & RAB
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Delete File Proposal (Draft Only)
    
    H->>V: Klik tombol "Hapus" pada file Proposal
    V->>V: Tampilkan modal konfirmasi
    V-->>H: "Yakin hapus file Proposal ini?"
    
    H->>V: Konfirmasi hapus
    
    V->>C: DELETE /kegiatan/{id}/proposal/{file_id}
    
    C->>C: Cek ownership<br/>(isHima && user_id === Auth id)
    
    alt Bukan owner
        C-->>V: Redirect back with error<br/>"Anda tidak memiliki akses"
        V-->>H: Tampilkan error message
    else User adalah owner
        C->>K: Cek tahap dan status kegiatan
        K-->>C: Return kegiatan->tahap, kegiatan->status
        
        alt Tahap != proposal ATAU status != draft
            C-->>V: Redirect back with error<br/>"File tidak dapat dihapus<br/>karena sudah dalam proses persetujuan"
            V-->>H: Tampilkan error message
        else Tahap = proposal DAN status = draft
            C->>C: Storage::disk('public')->exists(file_path)
            
            alt File exists di storage
                C->>C: Storage::disk('public')->delete(file_path)
                Note over C: Hapus file fisik dari disk
            end
            
            C->>F: delete()
            F->>F: DELETE FROM kegiatan_files<br/>WHERE id = {file_id}
            F-->>C: Success
            
            C-->>V: Redirect to /kegiatan/{id}/proposal<br/>with success "File proposal berhasil dihapus"
            V-->>H: Tampilkan toast sukses
            V-->>H: Halaman proposal (file: "Belum diunggah")
        end
    end
```

### Keterangan Alur

**Validation Constraints**:
1. **Ownership**: Hanya Hima owner yang bisa delete
2. **Tahap**: Hanya di tahap='proposal' (bukan di tahap usulan/pendanaan/laporan)
3. **Status**: HANYA status='draft' (belum submit)
   - Jika status='dikirim' → sudah masuk approval, tidak bisa hapus
   - Jika status='revisi' → tidak bisa hapus (hanya bisa replace via re-upload)

**Delete Operations**:
1. **Check file exists**: `Storage::disk('public')->exists($file->file_path)`
2. **Delete from storage**: `Storage::disk('public')->delete($file->file_path)`
3. **Delete from database**: `$file->delete()`

**Why status='draft' Only?**:
- Jika sudah submit (status='dikirim'), file sedang di-review approver
- Jika dalam revisi (status='revisi'), file masih diperlukan untuk comparison
- User hanya bisa delete sebelum submit, atau replace saat revisi (bukan delete)

---

## 📊 Scenario 5: Delete File RAB

### Analisis Kode (KegiatanController::deleteRab)

**Alur Logika dari Kode**:
Sama persis dengan delete Proposal, hanya berbeda file yang dihapus (RAB instead of Proposal).

### Sequence Diagram (Format MVC)

```mermaid
sequenceDiagram
    actor H as Hima
    participant V as Halaman Proposal & RAB
    participant C as KegiatanController
    participant K as Model Kegiatan
    participant F as Model KegiatanFile
    
    Note over H,F: Scenario: Delete File RAB (Draft Only)
    
    H->>V: Klik tombol "Hapus" pada file RAB
    V->>V: Tampilkan modal konfirmasi
    V-->>H: "Yakin hapus file RAB ini?"
    
    H->>V: Konfirmasi hapus
    
    V->>C: DELETE /kegiatan/{id}/rab/{file_id}
    
    C->>C: Cek ownership<br/>(isHima && user_id === Auth id)
    
    alt Bukan owner
        C-->>V: Redirect back with error<br/>"Anda tidak memiliki akses"
        V-->>H: Tampilkan error message
    else User adalah owner
        C->>K: Cek tahap dan status kegiatan
        K-->>C: Return kegiatan->tahap, kegiatan->status
        
        alt Tahap != proposal ATAU status != draft
            C-->>V: Redirect back with error<br/>"File tidak dapat dihapus<br/>karena sudah dalam proses persetujuan"
            V-->>H: Tampilkan error message
        else Tahap = proposal DAN status = draft
            C->>C: Storage::disk('public')->exists(file_path)
            
            alt File exists di storage
                C->>C: Storage::disk('public')->delete(file_path)
                Note over C: Hapus file fisik dari disk
            end
            
            C->>F: delete()
            F->>F: DELETE FROM kegiatan_files<br/>WHERE id = {file_id}
            F-->>C: Success
            
            C-->>V: Redirect to /kegiatan/{id}/proposal<br/>with success "File RAB berhasil dihapus"
            V-->>H: Tampilkan toast sukses
            V-->>H: Halaman proposal (file: "Belum diunggah")
        end
    end
```

### Keterangan Alur

**Perbedaan Delete Proposal vs Delete RAB**:

| Aspek | Delete Proposal | Delete RAB |
|-------|-----------------|------------|
| **Route** | `/kegiatan/{id}/proposal/{file}` | `/kegiatan/{id}/rab/{file}` |
| **Method** | `deleteProposal()` | `deleteRab()` |
| **File Path** | `proposals/{id}_proposal_{ts}.pdf` | `rab/{id}_rab_{ts}.{ext}` |
| **Success Message** | "File proposal berhasil dihapus" | "File RAB berhasil dihapus" |

**Kesamaan**:
- Validasi ownership sama
- Validasi tahap & status sama (proposal, draft)
- Delete operations sama (storage + database)
- Error messages sama

---

## 📋 Perbandingan Alur Antar Scenario

| Scenario | HTTP Method | Route | Validations | Database Operations | File Operations |
|----------|-------------|-------|-------------|---------------------|-----------------|
| **Upload Draft** | POST | `/kegiatan/{id}/proposal/store` | Ownership, File type/size | UPDATE kegiatans, INSERT kegiatan_files (if files) | storeAs() Proposal & RAB (optional) |
| **Upload & Submit** | POST | `/kegiatan/{id}/proposal/store` (submit_proposal=1) | Ownership, File type/size, Both files exist | UPDATE kegiatans (status, approver), INSERT files | storeAs() Proposal & RAB (required) |
| **Submit Separate** | POST | `/kegiatan/{id}/proposal/submit` | Ownership, Tahap, Status, Both files exist | UPDATE kegiatans (status, approver) | N/A (files already uploaded) |
| **Delete Proposal** | DELETE | `/kegiatan/{id}/proposal/{file}` | Ownership, Tahap=proposal, Status=draft | DELETE kegiatan_files | delete() Proposal file |
| **Delete RAB** | DELETE | `/kegiatan/{id}/rab/{file}` | Ownership, Tahap=proposal, Status=draft | DELETE kegiatan_files | delete() RAB file |

---

## 🔒 Security Matrix

| Check | Upload Draft | Upload & Submit | Submit Separate | Delete Proposal | Delete RAB |
|-------|--------------|-----------------|-----------------|-----------------|------------|
| **isHima()** | ✅ | ✅ | ✅ | ✅ | ✅ |
| **isOwner()** | ✅ | ✅ | ✅ | ✅ | ✅ |
| **tahap = proposal** | Implicit | Implicit | ✅ | ✅ | ✅ |
| **status in [draft,revisi]** | Implicit | Implicit | ✅ | ❌ (draft only) | ❌ (draft only) |
| **proposal file exists** | ❌ | ✅ | ✅ | ❌ | ❌ |
| **RAB file exists** | ❌ | ✅ | ✅ | ❌ | ❌ |

**Keterangan**:
- ✅ = Check dilakukan di controller
- ❌ = Check tidak dilakukan
- Implicit = Tidak explicit check, tapi route/workflow memastikan kondisi terpenuhi

---

## 📊 Database State Transitions

### Upload Draft (Save without Submit)

**Before**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='draft', total_dana_diajukan=NULL)

SELECT COUNT(*) FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='proposal';
-- Result: 0

SELECT COUNT(*) FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='pendanaan';
-- Result: 0
```

**After (Upload Proposal & RAB)**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='draft', total_dana_diajukan=50000000)

SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='proposal';
-- Result: (file_id=789, file_path='proposals/123_proposal_1717459200.pdf')

SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='pendanaan';
-- Result: (file_id=790, file_path='rab/123_rab_1717459200.xlsx')
```

### Upload & Submit (One-Step)

**Before**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='draft', current_approver_role=NULL)
```

**After**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='dikirim', current_approver_role='pembina_hima')

-- Files juga sudah ada (diupload dalam request yang sama)
SELECT COUNT(*) FROM kegiatan_files WHERE kegiatan_id = 123;
-- Result: 2 (Proposal + RAB)
```

### Submit Separate (After Upload)

**Before**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='draft', current_approver_role=NULL)

SELECT COUNT(*) FROM kegiatan_files WHERE kegiatan_id = 123;
-- Result: 2 (Proposal & RAB already uploaded)
```

**After Submit**:
```sql
SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='dikirim', current_approver_role='pembina_hima')

-- Files tidak berubah (sudah ada sebelumnya)
SELECT COUNT(*) FROM kegiatan_files WHERE kegiatan_id = 123;
-- Result: 2 (unchanged)
```

### Delete Proposal

**Before**:
```sql
SELECT * FROM kegiatan_files WHERE id = 789;
-- Result: (kegiatan_id=123, tahap='proposal', file_path='proposals/123_proposal.pdf')

SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='draft')
```

**After**:
```sql
SELECT * FROM kegiatan_files WHERE id = 789;
-- Result: (empty) - record deleted

SELECT * FROM kegiatans WHERE id = 123;
-- Result: (unchanged - kegiatan masih ada, hanya file proposal yang dihapus)

-- RAB file masih ada (jika sudah diupload)
SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='pendanaan';
-- Result: (file RAB masih ada)
```

### Replace Proposal (Revisi Scenario)

**Before**:
```sql
SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='proposal';
-- Result: (file_id=789, file_path='proposals/123_proposal_old.pdf')

SELECT * FROM kegiatans WHERE id = 123;
-- Result: (tahap='proposal', status='revisi')
```

**After Re-Upload**:
```sql
SELECT * FROM kegiatan_files WHERE kegiatan_id = 123 AND tahap='proposal';
-- Result: (file_id=999, file_path='proposals/123_proposal_new.pdf')

-- Old file ID 789 sudah dihapus
SELECT * FROM kegiatan_files WHERE id = 789;
-- Result: (empty)
```

---

## 🔄 Workflow States

### State Diagram (Proposal Tahap)

```
[Usulan Approved] 
    ↓ (otomatis)
[Proposal - Draft] → Upload Proposal & RAB
    ↓ (save draft - optional)
[Proposal - Draft] → Submit
    ↓
[Proposal - Dikirim] → Approval Workflow (Pembina Hima → Kaprodi → Wadek III)
    ↓ (approved)
[Proposal - Disetujui] → Pindah ke tahap Pendanaan
    ↓ (rejected)
[Proposal - Ditolak] → End
    ↓ (revisi)
[Proposal - Revisi] → Re-upload & Re-submit
    ↓
[Proposal - Dikirim] → Approval Workflow lagi
```

### Allowed Actions per Status

| Status | Upload Draft | Submit | Delete File | Edit Budget |
|--------|--------------|--------|-------------|-------------|
| **draft** | ✅ | ✅ (if both files exist) | ✅ | ✅ |
| **dikirim** | ❌ | ❌ | ❌ | ❌ |
| **revisi** | ✅ (re-upload) | ✅ (re-submit) | ❌ (hanya replace) | ✅ |
| **disetujui** | ❌ | ❌ | ❌ | ❌ |
| **ditolak** | ❌ | ❌ | ❌ | ❌ |

---

## ✅ Checklist Standar UML (Compliance)

### Partisipan (Lifeline)
- [x] Actor: `actor H as Hima`
- [x] Boundary: `participant V as Halaman Proposal & RAB`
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
- [x] Validations sesuai dengan kode (ownership, tahap, status, file existence)
- [x] Database operations sesuai dengan kode (UPDATE, INSERT, DELETE)
- [x] Error responses sesuai dengan kode (redirect back with error)
- [x] Replace logic untuk revisi sesuai dengan kode (delete old + upload new)

---

## 📖 Catatan untuk Skripsi

**Perbedaan SK Usulan vs Proposal & RAB**:

| Aspek | SK Usulan | Proposal & RAB |
|-------|-----------|----------------|
| **Tahap Kegiatan** | Usulan | Proposal |
| **Timing** | Upload saat buat usulan (opsional) | Upload setelah usulan disetujui |
| **File Types** | 1 file (SK PDF) | 2 files (Proposal PDF + RAB PDF/Excel) |
| **Upload Pattern** | Single file upload | Dual file upload (unified method) |
| **Submit Validation** | Tidak perlu submit (SK opsional) | WAJIB kedua file sebelum submit |
| **Delete Constraint** | status='draft' AND tahap='usulan' | status='draft' (revisi tidak bisa delete) |
| **Approval Impact** | Tidak ada (SK tidak di-approve) | Langsung masuk approval workflow |

**Kesamaan**:
- Ownership validation (Hima owner)
- Replace logic saat revisi (delete old + upload new)
- Delete hanya di status='draft'
- Storage operations (storeAs, delete)

**Kompleksitas Tambahan Proposal & RAB**:
1. **Dual file requirement**: Kedua file wajib ada sebelum submit (bukan opsional)
2. **Unified method**: 1 method (`storeProposal()`) handle kedua file
3. **One-step submit**: Bisa upload & submit dalam 1 request (via checkbox/flag)
4. **Separate submit**: Atau upload dulu, submit belakangan (via dedicated button)
5. **Approval trigger**: Submit langsung memicu approval workflow

**Rekomendasi Dokumentasi Skripsi**:
- Jelaskan perbedaan optional (SK) vs required (Proposal & RAB)
- Highlight dual-file validation logic (security)
- Diagram state workflow lebih kompleks dari SK Usulan
- Jelaskan one-step vs separate submit untuk UX flexibility

---

**Status**: ✅ Sequence Diagram Proposal & RAB Complete  
**Created**: 5 Juni 2026  
**Format**: MVC Standar UML (4 Lifeline)  
**Source**: Analisis kode KegiatanController.php (actual logic flow)  
**Validation**: Alur sesuai dengan implementasi sebenarnya  
**Purpose**: Dokumentasi skripsi BAB 3 & presentasi sidang
