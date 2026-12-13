# Use Case Diagram - Perubahan Iterasi 2

## 📋 Ringkasan Perubahan

**Iterasi 1** (Before):
- Upload Proposal → Halaman terpisah
- Upload RAB → Halaman terpisah  
- Upload Laporan → Halaman terpisah

**Iterasi 2** (After):
- Upload Proposal + RAB → Inline di halaman show (merged)
- Upload Laporan → Inline di halaman show
- **New Constraints**: Status-based access control

---

## 🎯 Use Cases yang Berubah

### 1. Upload Proposal & RAB (Merged)

**Before (Iterasi 1)**:
```
UC-05: Upload Proposal
  Actor: Hima
  Precondition: Status = draft OR revisi
  Flow:
    1. Hima click "Upload Proposal" dari show page
    2. Navigate ke /proposal/upload
    3. Upload file proposal (PDF, max 10MB)
    4. Submit form
    5. Redirect kembali ke show page

UC-06: Upload RAB
  Actor: Hima  
  Precondition: Status = draft OR revisi
  Flow:
    1. Hima click "Upload RAB" dari show page
    2. Navigate ke /pendanaan/upload
    3. Upload file RAB (Excel/PDF, max 5MB)
    4. Submit form
    5. Redirect kembali ke show page
```

**After (Iterasi 2)**:
```
UC-05: Upload Proposal & RAB (Inline)
  Actor: Hima
  Precondition: 
    - Status = draft OR revisi
    - User is owner
  Flow:
    1. Hima buka halaman detail kegiatan (/proposal/{id})
    2. Scroll ke section "File Proposal"
    3. Click "Choose File" → Select proposal PDF
    4. Upload langsung tanpa navigate
    5. Scroll ke section "Rencana Anggaran Biaya (RAB)"
    6. Click "Choose File" → Select RAB Excel/PDF
    7. Upload langsung tanpa navigate
    8. Click "Simpan Perubahan" (auto-save)
    9. Page refresh dengan toast notification
    
  Alternative Flow (Submit):
    7a. Jika kedua file sudah diupload
    7b. Click "Simpan & Ajukan Proposal"
    7c. Status berubah draft → dikirim
    7d. current_approver_role = 'pembina_hima'
```

**Key Changes**:
- ✅ No separate page navigation
- ✅ Upload form inline di show page
- ✅ Auto-save on file upload
- ✅ Conditional submit button (only if both files exist)

---

### 2. Upload Laporan (Inline)

**Before (Iterasi 1)**:
```
UC-12: Upload Laporan
  Actor: Hima
  Precondition: 
    - Tahap = laporan
    - Status = draft OR revisi
  Flow:
    1. Hima click "Upload Laporan" dari show page
    2. Navigate ke /laporan/upload
    3. Upload file LPJ (PDF, max 10MB)
    4. Submit form
    5. Redirect kembali ke show page
```

**After (Iterasi 2)**:
```
UC-12: Upload Laporan (Inline)
  Actor: Hima
  Precondition:
    - Tahap = laporan
    - Status = draft OR revisi
    - User is owner
  Flow:
    1. Hima buka halaman detail laporan (/laporan/{id})
    2. Scroll ke section "Laporan Pertanggungjawaban (LPJ)"
    3. Click "Choose File" → Select LPJ PDF
    4. Upload langsung tanpa navigate
    5. Click "Simpan Perubahan" (auto-save)
    6. Page refresh dengan toast notification
    
  Alternative Flow (Submit):
    5a. Jika file LPJ sudah diupload
    5b. Click "Simpan & Ajukan Laporan"
    5c. Status berubah draft → dikirim
    5d. current_approver_role = 'pembina_hima'
```

**Key Changes**:
- ✅ No separate page navigation
- ✅ Upload form inline di show page
- ✅ Auto-save on file upload
- ✅ Conditional submit button (only if file exists)

---

### 3. Delete File (New Constraint)

**Before (Iterasi 1)**:
```
UC-XX: Delete File
  Actor: Hima
  Precondition: Status = draft OR revisi
  Flow:
    1. Hima click "Hapus" button pada file
    2. Confirm modal
    3. File deleted from storage
    4. Record deleted from database
```

**After (Iterasi 2)**:
```
UC-XX: Delete File (Draft Only)
  Actor: Hima
  Precondition: 
    - Status = draft (ONLY)
    - User is owner
  Flow:
    1. Hima buka halaman detail
    2. Delete button ONLY visible if status = draft
    3. Hima click "Hapus" button
    4. Confirm modal
    5. File deleted from storage
    6. Record deleted from database
    
  Exception:
    - If status = revisi → Delete button HIDDEN
    - If status = dikirim/disetujui/ditolak → Delete button HIDDEN
```

**Key Changes**:
- ✅ Delete ONLY allowed in draft status
- ❌ Cannot delete during revisi (harus edit, bukan delete)
- ❌ Cannot delete during approval process

---

## 🔒 New Constraints

### Status-Based Access Control

| Status | Upload Allowed | Delete Allowed | Submit Allowed |
|--------|----------------|----------------|----------------|
| `draft` | ✅ Yes | ✅ Yes | ✅ Yes (if file exists) |
| `revisi` | ✅ Yes | ❌ No | ✅ Yes (if file exists) |
| `dikirim` | ❌ No | ❌ No | ❌ No |
| `disetujui` | ❌ No | ❌ No | ❌ No |
| `ditolak` | ❌ No | ❌ No | ❌ No |

### Button Visibility Logic

```php
// Can edit (upload, submit)
$canEdit = auth()->user()->isHima() 
    && $kegiatan->user_id === auth()->id() 
    && in_array($kegiatan->status, ['draft', 'revisi']);

// Can delete (draft only)
$canDelete = auth()->user()->isHima() 
    && $kegiatan->user_id === auth()->id() 
    && $kegiatan->status === 'draft';
```

---

## 📊 Mermaid Diagram: Use Case (Simplified)

```mermaid
graph TB
    subgraph "SIPEKMA - Iterasi 2 Upload Workflow"
        Hima((Hima<br/>Mahasiswa))
        
        UC1[Upload Proposal & RAB<br/>Inline]
        UC2[Upload Laporan<br/>Inline]
        UC3[Delete File<br/>Draft Only]
        UC4[Submit Proposal<br/>Conditional]
        UC5[Submit Laporan<br/>Conditional]
        
        Hima -->|status: draft/revisi| UC1
        Hima -->|status: draft/revisi| UC2
        Hima -->|status: draft| UC3
        Hima -->|has files| UC4
        Hima -->|has file| UC5
        
        UC1 -.->|include| UC4
        UC2 -.->|include| UC5
    end
    
    style UC1 fill:#e3f2fd
    style UC2 fill:#e3f2fd
    style UC3 fill:#ffebee
    style UC4 fill:#e8f5e9
    style UC5 fill:#e8f5e9
    style Hima fill:#fff3e0
```

---

## 📊 Mermaid Diagram: Use Case (Detailed with Constraints)

```mermaid
graph TB
    subgraph "Actor"
        Hima((Hima<br/>Mahasiswa))
    end
    
    subgraph "Preconditions"
        C1{Status = draft<br/>OR revisi?}
        C2{User = owner?}
        C3{Status = draft?}
        C4{File exists?}
    end
    
    subgraph "Use Cases - Proposal"
        UC1[UC-05: Upload Proposal<br/>Inline]
        UC2[UC-06: Upload RAB<br/>Inline]
        UC3[UC-07: Submit Proposal]
        UC4[UC-08: Delete Proposal<br/>Draft Only]
        UC5[UC-09: Delete RAB<br/>Draft Only]
    end
    
    subgraph "Use Cases - Laporan"
        UC6[UC-12: Upload Laporan<br/>Inline]
        UC7[UC-13: Submit Laporan]
        UC8[UC-14: Delete Laporan<br/>Draft Only]
    end
    
    %% Proposal Flow
    Hima --> C1
    C1 -->|Yes| C2
    C2 -->|Yes| UC1
    C2 -->|Yes| UC2
    
    UC1 --> C4
    UC2 --> C4
    C4 -->|Both files exist| UC3
    
    Hima --> C3
    C3 -->|Yes| UC4
    C3 -->|Yes| UC5
    
    %% Laporan Flow
    C1 -->|Yes| UC6
    UC6 --> C4
    C4 -->|File exists| UC7
    C3 -->|Yes| UC8
    
    style Hima fill:#fff3e0
    style C1 fill:#fffde7
    style C2 fill:#fffde7
    style C3 fill:#ffebee
    style C4 fill:#e8f5e9
    style UC1 fill:#e3f2fd
    style UC2 fill:#e3f2fd
    style UC3 fill:#c8e6c9
    style UC4 fill:#ffcdd2
    style UC5 fill:#ffcdd2
    style UC6 fill:#e3f2fd
    style UC7 fill:#c8e6c9
    style UC8 fill:#ffcdd2
```

---

## 📝 Use Case Specifications

### UC-05: Upload Proposal & RAB (Inline)

| Field | Value |
|-------|-------|
| **Use Case ID** | UC-05 |
| **Name** | Upload Proposal & RAB (Inline) |
| **Actor** | Hima (Mahasiswa) |
| **Preconditions** | - User logged in as Hima<br/>- User is owner of kegiatan<br/>- Status = `draft` OR `revisi`<br/>- Tahap = `proposal` |
| **Postconditions** | - Files uploaded to storage<br/>- KegiatanFile records created<br/>- Page shows success toast |
| **Main Flow** | 1. Hima navigate ke halaman proposal detail<br/>2. System display inline upload form<br/>3. Hima upload proposal PDF<br/>4. System validate file (PDF, max 10MB)<br/>5. System save to storage/proposals/<br/>6. System create KegiatanFile record<br/>7. Hima upload RAB Excel/PDF<br/>8. System validate file (Excel/PDF, max 5MB)<br/>9. System save to storage/rab/<br/>10. System create KegiatanFile record<br/>11. Hima click "Simpan Perubahan"<br/>12. System refresh page with success message |
| **Alternative Flow 1** | **3a. Submit Proposal**<br/>Condition: Both files uploaded<br/>3a1. Button label changes to "Simpan & Ajukan Proposal"<br/>3a2. Hima click submit button<br/>3a3. System validate files exist<br/>3a4. System update status: draft → dikirim<br/>3a5. System set current_approver_role = 'pembina_hima'<br/>3a6. System redirect with success message |
| **Exception Flow 1** | **4a. Invalid File**<br/>4a1. System show validation error<br/>4a2. Return to step 3 |
| **Exception Flow 2** | **E1. Status not draft/revisi**<br/>E1. System hide upload form<br/>E2. Show read-only file preview |
| **Business Rules** | - BR-01: Only PDF accepted for proposal<br/>- BR-02: PDF/Excel accepted for RAB<br/>- BR-03: Max 10MB for proposal, 5MB for RAB<br/>- BR-04: Cannot submit without both files<br/>- BR-05: Auto-replace if file exists (delete old) |

---

### UC-12: Upload Laporan (Inline)

| Field | Value |
|-------|-------|
| **Use Case ID** | UC-12 |
| **Name** | Upload Laporan (Inline) |
| **Actor** | Hima (Mahasiswa) |
| **Preconditions** | - User logged in as Hima<br/>- User is owner of kegiatan<br/>- Status = `draft` OR `revisi`<br/>- Tahap = `laporan` |
| **Postconditions** | - File uploaded to storage<br/>- KegiatanFile record created<br/>- Page shows success toast |
| **Main Flow** | 1. Hima navigate ke halaman laporan detail<br/>2. System display inline upload form<br/>3. Hima upload LPJ PDF<br/>4. System validate file (PDF, max 10MB)<br/>5. System save to storage/laporan/<br/>6. System create KegiatanFile record<br/>7. Hima click "Simpan Perubahan"<br/>8. System refresh page with success message |
| **Alternative Flow 1** | **3a. Submit Laporan**<br/>Condition: File uploaded<br/>3a1. Button label changes to "Simpan & Ajukan Laporan"<br/>3a2. Hima click submit button<br/>3a3. System validate file exists<br/>3a4. System update status: draft → dikirim<br/>3a5. System set current_approver_role = 'pembina_hima'<br/>3a6. System redirect with success message |
| **Exception Flow 1** | **4a. Invalid File**<br/>4a1. System show validation error<br/>4a2. Return to step 3 |
| **Exception Flow 2** | **E1. Status not draft/revisi**<br/>E1. System hide upload form<br/>E2. Show read-only file preview |
| **Business Rules** | - BR-01: Only PDF accepted for LPJ<br/>- BR-02: Max 10MB file size<br/>- BR-03: Cannot submit without file<br/>- BR-04: Auto-replace if file exists (delete old) |

---

### UC-XX: Delete File (Draft Only)

| Field | Value |
|-------|-------|
| **Use Case ID** | UC-XX |
| **Name** | Delete File (Draft Only) |
| **Actor** | Hima (Mahasiswa) |
| **Preconditions** | - User logged in as Hima<br/>- User is owner of kegiatan<br/>- Status = `draft` (ONLY)<br/>- File exists |
| **Postconditions** | - File deleted from storage<br/>- KegiatanFile record deleted<br/>- Page shows success toast |
| **Main Flow** | 1. Hima buka halaman detail<br/>2. System show delete button (if status=draft)<br/>3. Hima click "Hapus" button<br/>4. System show confirmation modal<br/>5. Hima confirm deletion<br/>6. System delete file from storage<br/>7. System delete KegiatanFile record<br/>8. System refresh page with success message |
| **Exception Flow 1** | **E1. Status not draft**<br/>E1. System hide delete button<br/>E2. User cannot delete |
| **Business Rules** | - BR-01: Delete ONLY allowed in draft status<br/>- BR-02: Cannot delete during revisi<br/>- BR-03: Cannot delete during approval (dikirim)<br/>- BR-04: Cannot delete after final decision (disetujui/ditolak) |

---

## 🔄 Comparison: Before vs After

| Aspect | Before (Iterasi 1) | After (Iterasi 2) |
|--------|-------------------|-------------------|
| **Navigation** | Show → Upload → Show | Show (inline upload) |
| **Page Count** | 3 pages (show, upload proposal, upload laporan) | 1 page (show with inline) |
| **User Clicks** | 5+ clicks (navigate, upload, submit, redirect) | 2 clicks (upload, submit) |
| **Delete Constraint** | draft OR revisi | draft ONLY |
| **Upload Access** | draft OR revisi | draft OR revisi |
| **Submit Guard** | No validation | Validate file exists |
| **Status Check** | Partial | Comprehensive (all buttons) |
| **UX Flow** | Interrupted (page change) | Seamless (same page) |

---

## ✅ Validasi

### Test Scenarios

#### Scenario 1: Upload Proposal (Draft)
```
GIVEN: Status = draft, User = owner
WHEN: Hima upload proposal PDF
THEN: File saved, success toast, delete button visible
```

#### Scenario 2: Submit Proposal (Both Files)
```
GIVEN: Status = draft, Proposal + RAB uploaded
WHEN: Hima click "Simpan & Ajukan Proposal"
THEN: Status = dikirim, current_approver_role = pembina_hima, delete button hidden
```

#### Scenario 3: Try Delete During Approval
```
GIVEN: Status = dikirim (approval process)
WHEN: Hima view page
THEN: Delete button NOT visible, action card NOT visible
```

#### Scenario 4: Upload During Revisi
```
GIVEN: Status = revisi, User = owner
WHEN: Hima upload new proposal PDF
THEN: File replaced, success toast, delete button HIDDEN (not draft)
```

---

**Status**: ✅ All use cases updated dan validated  
**Last Update**: 2 Juni 2026
