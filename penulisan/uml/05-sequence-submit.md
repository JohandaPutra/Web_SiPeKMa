# Sequence Diagram: Submit & Approve (Happy Path)

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur happy path** dari proses submit usulan kegiatan hingga mendapat persetujuan penuh dari 3 level approver (Pembina Hima → Kaprodi → Wadek III).

Diagram ini menunjukkan interaksi object-level antara:
- **Actors**: Hima (mahasiswa), Pembina Hima, Kaprodi, Wadek III
- **Components**: Browser, KegiatanController, Kegiatan Model, ApprovalHistory Model, Database

## 🎯 Tujuan Diagram

1. **Menunjukkan Message Flow**: Urutan pemanggilan method antar objects
2. **Menggambarkan Lifecycle Objects**: Kapan object di-create dan di-destroy
3. **Menjelaskan Sequential Approval Logic**: Bagaimana approval bertingkat diimplementasikan
4. **Mendokumentasikan Database Transactions**: Kapan INSERT dan UPDATE dilakukan

## 📊 4 Scenario Utama

### Scenario 1: Hima Submit Usulan
**Flow:**
```
Hima → Browser → Controller → Model → Database
```

**Key Actions:**
1. Hima membuka halaman detail usulan (status: `draft`)
2. Hima review data usulan untuk memastikan kelengkapan
3. Hima click "Submit untuk Persetujuan"
4. Controller validasi status (harus `draft` atau `revisi`)
5. Update database:
   - `status` = `'dikirim'`
   - `current_approver_role` = `'pembina_hima'`
6. Redirect ke halaman detail dengan success message

**Database Changes:**
```sql
UPDATE kegiatans SET
  status = 'dikirim',
  current_approver_role = 'pembina_hima'
WHERE id = ?
```

**Business Rules:**
- ❌ Tidak bisa submit jika status sudah `dikirim`, `disetujui`, atau `ditolak`
- ✅ Hanya bisa submit jika status `draft` atau `revisi`
- ✅ Hanya Hima pemilik yang bisa submit

---

### Scenario 2: Pembina Hima Approve

**Flow:**
```
Pembina → Browser → Controller → ApprovalHistory & Kegiatan → Database
```

**Key Actions:**
1. Pembina filter usulan dengan `current_approver_role = 'pembina_hima'` dan `status = 'dikirim'`
2. Pembina buka detail usulan untuk review
3. Pembina lihat approval history (timeline) untuk tracking
4. Pembina review kelayakan kegiatan (alignment dengan prodi, budget, jadwal)
5. Pembina click "Setujui"
6. Controller validasi:
   - User adalah Pembina Hima (cek role)
   - `current_approver_role` == `'pembina_hima'`
7. Create approval history record:
   ```php
   ApprovalHistory::create([
     'kegiatan_id' => $id,
     'approver_user_id' => auth()->id(),
     'approver_role' => 'pembina_hima',
     'action' => 'disetujui',
     'tahap' => 'usulan',
     'approved_at' => now(),
   ]);
   ```
8. Update kegiatan ke approver berikutnya:
   - `current_approver_role` = `'kaprodi'`
9. Redirect dengan success message

**Database Changes:**
```sql
-- 1. Insert approval history
INSERT INTO approval_histories (
  kegiatan_id, approver_user_id, approver_role,
  action, tahap, approved_at
) VALUES (?, ?, 'pembina_hima', 'disetujui', 'usulan', NOW());

-- 2. Update current approver
UPDATE kegiatans SET
  current_approver_role = 'kaprodi'
WHERE id = ?
```

**Business Rules:**
- ❌ Hanya approver yang sesuai bisa approve (cek `current_approver_role`)
- ✅ Approval harus sequential (tidak bisa skip level)
- ✅ Setiap approval dicatat di `approval_histories` untuk audit trail

---

### Scenario 3: Kaprodi Approve

**Flow:**
```
(Sama seperti Pembina flow, omitted in diagram untuk simplicity)
```

**Key Actions:**
1. Kaprodi filter usulan pending (`current_approver_role = 'kaprodi'`)
2. Kaprodi review dan approve
3. Create approval history (role: `kaprodi`)
4. Update `current_approver_role` = `'wadek_iii'`

**Database Changes:**
```sql
INSERT INTO approval_histories (..., approver_role = 'kaprodi', ...);
UPDATE kegiatans SET current_approver_role = 'wadek_iii' WHERE id = ?;
```

---

### Scenario 4: Wadek III Approve (Final)

**Flow:**
```
Wadek → Controller → ApprovalHistory & Kegiatan → Database
```

**Key Actions:**
1. Wadek III filter usulan pending (`current_approver_role = 'wadek_iii'`)
2. Wadek III review dan approve
3. Create approval history (role: `wadek_iii`)
4. **PINDAH TAHAP** (karena approval tahap usulan selesai):
   - `tahap` = `'proposal'`
   - `status` = `'draft'`
   - `current_approver_role` = `NULL`
5. Redirect dengan success message

**Database Changes:**
```sql
-- 1. Insert final approval
INSERT INTO approval_histories (..., approver_role = 'wadek_iii', ...);

-- 2. Pindah tahap (CRITICAL!)
UPDATE kegiatans SET
  tahap = 'proposal',
  status = 'draft',
  current_approver_role = NULL
WHERE id = ?
```

**Business Rules:**
- ✅ Wadek III approve = approval level 3 (final) untuk tahap ini
- ✅ Otomatis pindah ke tahap berikutnya (`'usulan'` → `'proposal'`)
- ✅ Status kembali ke `'draft'` di tahap baru (Hima perlu upload file proposal)
- ✅ `current_approver_role` di-reset ke `NULL` (belum ada approver di tahap baru)

---

## 🔄 Approval Lifecycle Summary

```
┌─────────────────────────────────────────────────────────┐
│ TAHAP USULAN - Sequential 3-Level Approval              │
└─────────────────────────────────────────────────────────┘

1️⃣ Hima Submit
   status: draft → dikirim
   current_approver_role: NULL → pembina_hima

2️⃣ Pembina Approve
   Create approval_history (pembina_hima, disetujui)
   current_approver_role: pembina_hima → kaprodi

3️⃣ Kaprodi Approve
   Create approval_history (kaprodi, disetujui)
   current_approver_role: kaprodi → wadek_iii

4️⃣ Wadek Approve (Final)
   Create approval_history (wadek_iii, disetujui)
   PINDAH TAHAP:
   tahap: usulan → proposal
   status: dikirim → draft
   current_approver_role: wadek_iii → NULL

✅ Tahap Usulan SELESAI
➡️ Lanjut ke Tahap Proposal
```

---

## 📊 Object Interactions

### Participants (Objects)

| Object | Type | Responsibility |
|--------|------|---------------|
| **Hima** | Actor | Submit usulan, pemilik kegiatan |
| **Pembina Hima** | Actor | Approver level 1 (pembina organisasi) |
| **Kaprodi** | Actor | Approver level 2 (program studi) |
| **Wadek III** | Actor | Approver level 3 (wakil dekan bidang kemahasiswaan) |
| **Browser** | UI Component | Interface untuk user interaction |
| **KegiatanController** | Controller | Handle HTTP requests, validasi, business logic |
| **Kegiatan Model** | Model | Eloquent ORM untuk tabel `kegiatans` |
| **ApprovalHistory Model** | Model | Eloquent ORM untuk tabel `approval_histories` |
| **Database** | Data Layer | MySQL database persistence |

### Message Types

```mermaid
graph LR
    A[Synchronous Call] -->|->| B[Object]
    B -->|Return<br/>--&gt;| A
    C[Activation] -->|activate/deactivate| D[Lifecycle]
    E[Note] -->|explain| F[Business Logic]
```

**Notasi:**
- `->` : Synchronous call (request)
- `-->` : Return message (response)
- `activate/deactivate` : Object lifecycle (method execution)
- `alt/else/end` : Conditional logic
- `Note over` : Explanation atau business rules

---

## 🛠️ Cara Menggunakan Diagram

### 1️⃣ View di VS Code

**Install Extension** (jika belum):
```
Mermaid Preview (bierner.markdown-mermaid)
```

**Cara View:**
1. Buka file `05-sequence-submit.mmd`
2. Klik kanan → "Markdown: Open Preview to the Side"
3. Diagram akan muncul di panel sebelah

### 2️⃣ View di Mermaid Live

**Online Editor**: https://mermaid.live/

**Langkah:**
1. Buka https://mermaid.live/
2. Copy semua isi file `05-sequence-submit.mmd`
3. Paste di editor sebelah kiri
4. Diagram otomatis render di kanan
5. Download sebagai PNG/SVG jika perlu

### 3️⃣ View di PlantUML Online

**Online Editor**: http://www.plantuml.com/plantuml/uml/

**Langkah:**
1. Buka http://www.plantuml.com/plantuml/uml/
2. Copy semua isi file `05-sequence-submit.puml`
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

1. **Sequential Approval Logic**
   - 3-level approval harus berurutan
   - Tidak bisa skip level
   - `current_approver_role` di-update setelah setiap approval

2. **Database Transaction Interactions**
   - Kapan INSERT dilakukan (approval_histories)
   - Kapan UPDATE dilakukan (kegiatans status)
   - Transaction untuk maintain data consistency

3. **Validation & Authorization**
   - Cek `current_approver_role` sebelum approve
   - Cek role user yang approve
   - Validasi status sebelum submit

4. **State Transitions**
   - Submit: `draft` → `dikirim`
   - Approve (non-final): `current_approver_role` berubah ke level berikutnya
   - Approve (final): Pindah tahap (`usulan` → `proposal`)

5. **Approval History Tracking**
   - Setiap approval dicatat dengan timestamp
   - Menyimpan `approver_user_id`, `approver_role`, `action`
   - Untuk audit trail dan timeline display

### ❌ Fitur yang TIDAK Ditunjukkan

- Alternate flow (revisi, tolak) → Lihat `06-sequence-revisi.mmd`
- Notification system (email/push) → Future feature
- File upload interaction → Akan di tahap Proposal
- Error handling detail → Simplified untuk clarity

---

## 🎓 Penjelasan untuk Laporan Skripsi

### Bagian yang Dikutip di Laporan

**BAB 3: Analisis dan Perancangan Sistem**

**3.X Sequence Diagram - Submit & Approve**

Sequence diagram berikut menggambarkan interaksi antar objek dalam proses pengajuan dan persetujuan usulan kegiatan. Diagram ini menunjukkan **happy path**, yaitu skenario ideal di mana usulan disetujui oleh semua approver tanpa revisi atau penolakan.

**Actors yang Terlibat:**
1. **Hima (Mahasiswa)**: Pengaju usulan kegiatan
2. **Pembina Hima**: Approver level 1 (pembimbing organisasi)
3. **Kaprodi**: Approver level 2 (Ketua Program Studi)
4. **Wadek III**: Approver level 3 (Wakil Dekan Bidang Kemahasiswaan)

**Komponen Sistem:**
1. **Browser**: User interface layer
2. **KegiatanController**: Business logic dan validasi
3. **Kegiatan Model**: Data layer untuk tabel `kegiatans`
4. **ApprovalHistory Model**: Data layer untuk tabel `approval_histories`
5. **MySQL Database**: Persistence layer

**Alur Proses:**

[Sisipkan gambar diagram di sini - export PNG dengan resolusi tinggi]

**Penjelasan Alur:**

1. **Submit Usulan (Hima → System)**
   - Hima membuka halaman detail usulan yang berstatus `draft`
   - Setelah memastikan data lengkap, Hima click "Submit untuk Persetujuan"
   - Controller melakukan validasi status (harus `draft` atau `revisi`)
   - Sistem update status menjadi `dikirim` dan set `current_approver_role` ke `pembina_hima`
   - Usulan masuk ke antrian approval Pembina Hima

2. **Approval Level 1 (Pembina Hima)**
   - Pembina Hima filter usulan yang menunggu persetujuan (`current_approver_role = 'pembina_hima'`)
   - Pembina review detail usulan dan approval history
   - Jika setuju, Pembina click "Setujui"
   - Sistem create record di `approval_histories` dengan action `disetujui`
   - Sistem update `current_approver_role` ke `kaprodi` (level 2)

3. **Approval Level 2 (Kaprodi)**
   - Kaprodi filter dan review usulan pending
   - Proses approval sama seperti Pembina
   - Setelah approve, `current_approver_role` update ke `wadek_iii` (level 3)

4. **Approval Level 3 - Final (Wadek III)**
   - Wadek III filter dan review usulan pending
   - Setelah approve, sistem melakukan:
     - Create record approval history
     - **Pindah tahap**: `tahap = 'proposal'`, `status = 'draft'`, `current_approver_role = NULL`
   - Approval untuk tahap usulan selesai, Hima bisa lanjut ke tahap Proposal

**Business Rules yang Diimplementasikan:**
- Approval harus **sequential** (tidak bisa skip level)
- Setiap approval **dicatat** di `approval_histories` untuk audit trail
- Hanya user dengan role yang sesuai dengan `current_approver_role` yang bisa approve
- Approval level 3 (Wadek III) akan **otomatis pindah tahap** ke tahap berikutnya

---

## 📝 Catatan Pengembangan

### Related Files

- **Controller**: `app/Http/Controllers/KegiatanController.php`
  - Method `submit()` - Handle submit usulan
  - Method `approve()` - Handle approval dengan sequential logic
  
- **Model**: `app/Models/Kegiatan.php`, `app/Models/ApprovalHistory.php`
  - Eloquent relationships
  - Scopes untuk filter by status/approver
  
- **Database**: `database/migrations/*_create_kegiatans_table.php`
  - Field `status`, `current_approver_role`, `tahap`
  
- **View**: `resources/views/kegiatan/show.blade.php`
  - Approval timeline display
  - Action buttons (Submit, Approve, Revisi, Tolak)

### Testing Checklist

Untuk menguji alur ini secara manual:

- [ ] Login sebagai Hima, create usulan baru (status: draft)
- [ ] Submit usulan, pastikan status berubah ke 'dikirim'
- [ ] Login sebagai Pembina Hima, filter usulan pending
- [ ] Approve usulan, pastikan create record di approval_histories
- [ ] Pastikan current_approver_role berubah ke 'kaprodi'
- [ ] Login sebagai Kaprodi, approve usulan
- [ ] Pastikan current_approver_role berubah ke 'wadek_iii'
- [ ] Login sebagai Wadek III, approve usulan
- [ ] **CRITICAL**: Pastikan tahap berubah ke 'proposal' dan status ke 'draft'
- [ ] Cek approval_histories, harus ada 3 record (pembina, kaprodi, wadek)

---

## 🔗 Diagram Terkait

- **Use Case Diagram**: `01-use-case-diagram.md` (UC-02: Mengajukan Usulan, UC-06: Menyetujui Usulan)
- **Activity Diagram - Approval**: `02-activity-approval.md` (Alur approval workflow)
- **Activity Diagram - Tahapan**: `03-activity-tahapan.md` (Pindah tahap setelah approval)
- **Sequence Diagram - Revisi**: `06-sequence-revisi.md` (Alternate flow saat ada revisi)
- **Class Diagram**: `04-class-diagram.md` (Entity Kegiatan, ApprovalHistory)
- **ERD**: `../erd/database-schema.dbml` (Database schema lengkap)

---

**File**: `penulisan/uml/05-sequence-submit.md`  
**Created**: 2026-02-02  
**Last Updated**: 2026-02-02  
**Version**: 1.0  
**Author**: AI Agent (GitHub Copilot)
