# 📐 Sequence Diagram Standards - SIPEKMA

**Purpose:** Aturan khusus pembuatan Sequence Diagram untuk Bab 4 Skripsi  
**Scope:** Berlaku HANYA untuk sequence diagram, tidak berlaku untuk diagram UML lainnya  
**Last Updated:** May 21, 2026

---

## 🎯 Prompt Template untuk AI

Gunakan prompt berikut saat meminta AI membuat sequence diagram baru:

```markdown
@workspace /explain

Saya sedang menyusun Sequence Diagram untuk Bab 4 Skripsi. Tolong analisis kode project Laravel ini untuk fitur: [NAMA FITUR, contoh: Kelola Usulan Kegiatan / Validasi Dokumen].

Cari dan pelajari file-file terkait dalam workspace:
- Controller: [NAMA CONTROLLER, contoh: KegiatanController]
- Model: [NAMA MODEL, contoh: Kegiatan, KegiatanFile]
- View: [NAMA VIEW, contoh: form-usulan.blade.php]

Hasilkan kode Mermaid Sequence Diagram dengan arsitektur MVC murni menggunakan campuran bahasa Indonesia dan istilah teknis pemrograman Laravel.

Aturan Penulisan Label & Alur (Wajib Diikuti):
1. Partisipan Lifeline (Urut dari Kiri ke Kanan):
   - Actor: actor A as [NAMA AKTOR, contoh: HIMA / Pembina]
   - Boundary: participant V as View [NAMA HALAMAN]
   - Control: participant C as [NAMA CONTROLLER]
   - Entity: participant M as Model [NAMA MODEL]

2. Metode Panah (->>): Gunakan fungsi/sintaks asli Laravel yang ada di kode Controller (misal: validate(), Auth::user(), save(), create(), update(), where()).

3. Balasan Panah (-->>): Gunakan frasa teknis pendek (misal: kembalikan data, konfirmasi sukses).

4. Percabangan alt/else: Sederhanakan menggunakan kombinasi semi-bahasa Indonesia dan istilah teknis pemrograman. Contoh:
   - [Jika valid / sukses]: alt validasi sukses -> buat session -> redirect ke [Halaman]
   - [Jika tidak valid / gagal]: else validasi gagal -> kembalikan error -> redirect back dengan error

Keluarkan HANYA raw blok kode Mermaid tanpa teks penjelasan tambahan apapun.
```

---

## 📋 Aturan Wajib Sequence Diagram

### 1. **Judul Diagram**

Setiap sequence diagram WAJIB memiliki judul di bagian atas:

```mermaid
sequenceDiagram
    title Sequence Diagram - [Nama Proses]
    
    actor U as User
    ...
```

**Format Judul:**
- `Sequence Diagram - Login`
- `Sequence Diagram - Submit Usulan Kegiatan`
- `Sequence Diagram - Approval oleh Kaprodi`

**Rules:**
- ✅ Capitalize "Sequence Diagram"
- ✅ Gunakan dash `-` sebagai separator
- ✅ Nama proses dalam Bahasa Indonesia (sesuai user-facing feature)
- ❌ Jangan gunakan underscore atau camelCase

---

### 2. **Partisipan (4 Lifeline Wajib)**

Partisipan HARUS berurutan dari KIRI ke KANAN:

```mermaid
sequenceDiagram
    actor A as [Nama Aktor]
    participant V as View [Nama Halaman]
    participant C as [Nama ControllerAsli]
    participant M as Model [Nama ModelAsli]
```

#### 2.1. Actor (Lifeline 1)

**Syntax:**
```mermaid
actor A as [Nama Aktor]
```

**Contoh:**
```mermaid
actor U as User
actor H as Mahasiswa HIMA
actor P as Pembina HIMA
actor K as Kaprodi
actor W as Wadek III
```

**Rules:**
- ✅ Gunakan keyword `actor` (bukan `participant`)
- ✅ Alias 1 huruf kapital (U, H, P, K, W)
- ✅ Nama role spesifik sesuai sistem
- ❌ Jangan gunakan "Admin" atau "System" sebagai actor

#### 2.2. Boundary (Lifeline 2)

**Syntax:**
```mermaid
participant V as View [Nama Halaman]
```

**Contoh:**
```mermaid
participant V as View Halaman Login
participant V as View Halaman Detail Kegiatan
participant V as View Form Usulan Kegiatan
participant V as View Dashboard Kaprodi
```

**Rules:**
- ✅ Prefix "View" WAJIB ada
- ✅ Nama halaman deskriptif (sesuai user-facing)
- ✅ Alias `V` untuk View
- ❌ Jangan tulis nama file Blade (misal: `login.blade.php`)

#### 2.3. Control (Lifeline 3)

**Syntax:**
```mermaid
participant C as [Nama ControllerAsli]
```

**Contoh:**
```mermaid
participant C as LoginController
participant C as KegiatanController
participant C as ApprovalController
participant C as DashboardController
```

**Rules:**
- ✅ Nama HARUS sama persis dengan class Controller di project
- ✅ Tidak perlu namespace (cukup nama class)
- ✅ Alias `C` untuk Controller
- ❌ Jangan singkat nama controller (misal: `Kegiatan` saja)

#### 2.4. Entity (Lifeline 4)

**Syntax:**
```mermaid
participant M as Model [Nama ModelAsli]
```

**Contoh:**
```mermaid
participant M as Model User
participant M as Model Kegiatan
participant M as Model ApprovalHistory
```

**Untuk Multiple Models:**
```mermaid
participant MU as Model User
participant MK as Model Kegiatan
participant MA as Model ApprovalHistory
```

**Rules:**
- ✅ Prefix "Model" WAJIB ada
- ✅ Nama model sama persis dengan class Model di project
- ✅ Jika multiple models, gunakan alias 2 huruf (MU, MK, MA)
- ❌ Jangan gunakan "Database" sebagai partisipan terpisah

---

### 3. **Method Names (Akurasi Kode)**

Nama method pada garis panah WAJIB sama persis dengan:
1. **Laravel Framework Methods** (bawaan Laravel)
2. **Custom Methods** (yang ada di Controller/Model)

#### 3.1. Laravel Framework Methods

**Contoh Valid:**
```mermaid
C->>C: validate(request)
C->>M: Auth::attempt(credentials)
C->>M: where('status', 'draft')
C->>M: save()
C->>M: create(data)
C->>M: find(id)
C->>M: with('role')->get()
```

**Framework Methods yang Sering Dipakai:**
| Method | Purpose | Usage |
|--------|---------|-------|
| `validate()` | Validasi input | `C->>C: validate(request)` |
| `Auth::attempt()` | Autentikasi | `C->>M: Auth::attempt(credentials)` |
| `Auth::user()` | Get user | `C->>M: Auth::user()` |
| `where()` | Query filter | `C->>M: where('column', value)` |
| `find()` | Find by ID | `C->>M: find(id)` |
| `create()` | Insert record | `C->>M: create(data)` |
| `save()` | Save/update | `C->>M: save()` |
| `with()` | Eager load | `C->>M: with('relation')` |
| `get()` | Execute query | `C->>M: get()` |
| `redirect()` | Redirect response | `C-->>V: redirect()->route()` |

#### 3.2. Custom Methods

Jika ada custom method di Controller/Model, gunakan nama exact:

**Contoh di Controller:**
```php
// File: KegiatanController.php
public function submitUsulan($id) { ... }
public function approveKegiatan($id) { ... }
```

**Di Sequence Diagram:**
```mermaid
V->>C: submitUsulan(id)
V->>C: approveKegiatan(id)
```

**Contoh di Model:**
```php
// File: Kegiatan.php
public function getStatusLabelAttribute() { ... }
public function scopeApproved($query) { ... }
```

**Di Sequence Diagram:**
```mermaid
C->>M: getStatusLabelAttribute()
C->>M: Approved()->get()
```

**Rules:**
- ✅ Copy-paste nama method exact dari kode
- ✅ Include parameter jika method menerima parameter
- ✅ Gunakan format Laravel Query Builder (method chaining)
- ❌ Jangan parafrase atau singkat nama method

---

### 4. **Arrow Types**

#### 4.1. Request/Call (`->>`)

Gunakan untuk pemanggilan fungsi, request, atau aktivasi proses:

```mermaid
A->>V: Klik tombol Login
V->>C: POST /login (credentials)
C->>C: validate(request)
C->>M: where('email', email)->first()
```

**Kapan Pakai `->>` (Solid Arrow):**
- ✅ User action (klik, input, submit)
- ✅ HTTP request (GET, POST)
- ✅ Method call (controller → model)
- ✅ Self-call (controller → controller)
- ✅ Query execution

#### 4.2. Response/Return (`-->>`)

Gunakan untuk return value atau response:

```mermaid
M-->>C: Return User object
C-->>V: redirect()->route('dashboard')
V-->>A: Tampilkan Dashboard
```

**Kapan Pakai `-->>` (Dashed Arrow):**
- ✅ Return value dari method
- ✅ Response dari server ke client
- ✅ Data yang dikembalikan dari query
- ✅ Render view
- ✅ Redirect response

**Rules:**
- ✅ Setiap `->>` harus punya pasangan `-->>` (kecuali self-call internal)
- ✅ Response arrow searah balik dengan request
- ❌ Jangan pakai arrow type lain (`-x`, `--x`, dll) kecuali ada kebutuhan khusus

---

### 5. **Percabangan (Alt-Else) - Hybrid Language**

Gunakan `alt` dan `else` dengan **kombinasi bahasa Indonesia + istilah teknis pemrograman**:

```mermaid
alt validasi gagal
    C-->>V: redirect()->back()->withErrors()
    V-->>A: tampilkan error
else validasi sukses
    C->>M: create(data)
    M-->>C: kembalikan instance
    C-->>V: redirect()->route('index')->with('success')
end
```

#### 5.1. Alt-Else Labeling Rules

**Format Kondisi:**
- ✅ Lowercase untuk kondisi (alt validation failed, else validation passed)
- ✅ Gunakan istilah teknis Laravel (validation, authorization, authentication)
- ✅ Campuran: "alt authorization gagal", "else query berhasil"
- ❌ Jangan verbose: "Jika validasi gagal maka..."

**Common Patterns:**

| Skenario | Alt (Error Case) | Else (Success Case) |
|----------|------------------|---------------------|
| **Validasi** | `alt validasi gagal` | `else validasi sukses` |
| **Autentikasi** | `alt authentication failed` | `else authentication passed` |
| **Otorisasi** | `alt authorization gagal` | `else authorization passed` |
| **Query** | `alt data tidak ditemukan` | `else data ditemukan` |
| **Exception** | `alt terjadi error` | `else proses berhasil` |

**Contoh Nested Alt-Else:**
```mermaid
alt validation failed
    C-->>V: redirect back with errors
else validation passed
    C->>M: find(id)
    alt data tidak ditemukan
        C-->>V: abort(404)
    else data ditemukan
        C->>M: update(data)
        M-->>C: konfirmasi sukses
        C-->>V: redirect dengan success message
    end
end
```

#### 5.2. Response Arrow Labels

**Balasan panah (`-->>`) menggunakan frasa teknis pendek:**

**Response Patterns:**

| Context | Response Label | Example |
|---------|----------------|---------|
| **Return data** | `kembalikan [object]` | `M-->>C: kembalikan User instance` |
| **Return collection** | `kembalikan collection` | `M-->>C: kembalikan collection` |
| **Confirmation** | `konfirmasi sukses` | `M-->>C: konfirmasi sukses` |
| **Redirect** | `redirect ke [route]` | `C-->>V: redirect ke dashboard` |
| **Render view** | `tampilkan [halaman]` | `V-->>A: tampilkan form` |
| **Error** | `kembalikan error` | `C-->>V: kembalikan error message` |

**Contoh Lengkap:**
```mermaid
C->>M: where('status', 'active')->get()
M-->>C: kembalikan collection
C->>M: create(validated_data)
M-->>C: kembalikan Kegiatan instance
C-->>V: redirect()->route('kegiatan.index')
V-->>A: tampilkan halaman index
```

---

### 6. **Notes (Penjelasan)**

Gunakan `Note over` untuk memberikan konteks atau penjelasan:

```mermaid
Note over A,V: User membuka halaman login
Note over C: Validasi credentials:<br/>- Email: required, email format<br/>- Password: required
Note over M: Query database:<br/>SELECT * FROM users WHERE email = ?
```

**Kapan Pakai Notes:**
- ✅ Di awal scenario baru (misal: "Scenario 1: Happy Path")
- ✅ Untuk menjelaskan business logic kompleks
- ✅ Untuk detail database query (SQL)
- ✅ Untuk list validasi rules
- ❌ Jangan overuse notes (bisa bikin diagram ramai)

**Syntax:**
```mermaid
Note over [Partisipan]: Single line note
Note over [P1],[P2]: Spanning note across multiple participants
Note over P: Multi-line note<br/>Line 2<br/>Line 3
```

---

## 🎨 Output Format

### WAJIB: Raw Mermaid Code Only

Output yang WAJIB:
```
sequenceDiagram
    title Sequence Diagram - Login
    
    actor U as User
    participant V as View Halaman Login
    participant C as LoginController
    participant M as Model User
    
    U->>V: Buka URL /login
    V->>C: GET /login
    ...
```

### DILARANG: Teks Pengantar/Penutup

❌ **JANGAN tambahkan:**
- "Berikut adalah sequence diagram..."
- "Diagram di atas menggambarkan..."
- Penjelasan sebelum atau sesudah kode
- Markdown formatting di luar code block

✅ **Output harus langsung:**
- Dimulai dengan `sequenceDiagram`
- Diakhiri dengan last arrow/note
- Tidak ada teks lain

---

## 📂 File Structure

Setiap sequence diagram harus menghasilkan 2 file:

### 1. File Mermaid (`.mmd`)

**Location:** `penulisan/uml/sequence/code/[nomor]-sequence-[nama].mmd`

**Content:** Raw Mermaid code only (sesuai aturan output)

**Example:** `04-sequence-login.mmd`

### 2. File Dokumentasi (`.md`)

**Location:** `penulisan/uml/sequence/code/[nomor]-sequence-[nama].md`

**Content:** Dokumentasi lengkap dengan sections:
1. Deskripsi
2. Tujuan Diagram
3. Scenario Utama (detail per step)
4. Business Rules
5. Database Queries (SQL)
6. Security Features
7. Testing Scenarios
8. Implementation Notes
9. References

**Example:** `04-sequence-login.md`

---

## ✅ Pre-Submit Checklist

Sebelum commit sequence diagram baru, pastikan:

### Kode Mermaid (`.mmd`)
- [ ] Judul diagram ada (`title Sequence Diagram - ...`)
- [ ] 4 partisipan berurutan (Actor → Boundary → Control → Entity)
- [ ] Nama Controller exact dengan class di project
- [ ] Nama Model exact dengan class di project
- [ ] Method names sesuai kode asli (Laravel framework atau custom)
- [ ] Arrow types benar (`->>` request, `-->>` response)
- [ ] Alt-else untuk error handling lengkap
- [ ] Notes untuk business logic kompleks
- [ ] Syntax valid (no errors di Mermaid preview)

### Dokumentasi (`.md`)
- [ ] Deskripsi jelas
- [ ] Scenario lengkap (step-by-step)
- [ ] Business rules tercantum
- [ ] Database queries (SQL) dicantumkan
- [ ] Testing scenarios ada
- [ ] Implementation notes (controller/view locations)
- [ ] Version & date update

### Akurasi Kode
- [ ] Route sesuai dengan `routes/web.php`
- [ ] Controller method ada di project
- [ ] Model method/scope sesuai kode
- [ ] View name sesuai folder `resources/views/`
- [ ] Validation rules sesuai controller
- [ ] Query sesuai Eloquent methods

---

## 🔗 Related Documents

- **Main README:** [`sequence/README.md`](README.md)
- **Index UML:** [`../INDEX.md`](../INDEX.md)
- **Copilot Instructions:** [`../../.github/copilot-instructions.md`](../../.github/copilot-instructions.md)

---

## 📝 Example Reference

Gunakan diagram ini sebagai referensi standar:
- **Login Process:** [`code/04-sequence-login.mmd`](code/04-sequence-login.mmd)
- Documentation: [`code/04-sequence-login.md`](code/04-sequence-login.md)

---

## 🚨 Common Mistakes to Avoid

### ❌ Mistake 1: Partisipan Tidak Berurutan
```mermaid
❌ SALAH:
participant C as Controller
actor U as User
participant M as Model
participant V as View
```

```mermaid
✅ BENAR:
actor U as User
participant V as View Halaman
participant C as Controller
participant M as Model
```

### ❌ Mistake 2: Method Name Tidak Akurat
```mermaid
❌ SALAH:
C->>M: cek user di database
```

```mermaid
✅ BENAR:
C->>M: where('email', email)->first()
```

### ❌ Mistake 3: Alt-Else Terbalik
```mermaid
❌ SALAH:
alt Login berhasil
    [success flow]
else Login gagal
    [error flow]
end
```

```mermaid
✅ BENAR:
alt Login gagal
    [error flow]
else Login berhasil
    [success flow]
end
```

### ❌ Mistake 4: Arrow Type Salah
```mermaid
❌ SALAH:
C-->>M: find(id)  # Response arrow untuk call
M->>C: Return data  # Request arrow untuk return
```

```mermaid
✅ BENAR:
C->>M: find(id)
M-->>C: Return data
```

### ❌ Mistake 5: Output dengan Teks Tambahan
```
❌ SALAH:
Berikut adalah sequence diagram untuk login:

```mermaid
sequenceDiagram
...
```

Diagram di atas menggambarkan...
```

```
✅ BENAR:
sequenceDiagram
    title Sequence Diagram - Login
    ...
```

---

## 📚 Framework Methods Reference

### Laravel Authentication
```php
Auth::attempt($credentials)       // Autentikasi user
Auth::user()                      // Get authenticated user
Auth::check()                     // Check if authenticated
Auth::login($user)                // Manual login
Auth::logout()                    // Logout user
```

### Laravel Validation
```php
$request->validate([...])         // Validate request
$request->validated()             // Get validated data
$request->only('field')           // Get specific fields
```

### Eloquent Query Builder
```php
Model::find($id)                  // Find by primary key
Model::where('column', value)     // Where clause
Model::create($data)              // Insert record
Model::with('relation')           // Eager load
$model->save()                    // Save/update
$query->get()                     // Execute query
$query->first()                   // Get first result
```

### Laravel Response
```php
return redirect()->route('name')  // Redirect to route
return back()                     // Redirect back
return view('name', $data)        // Render view
return response()->json($data)    // JSON response
->with('key', 'message')          // Flash message
->withErrors($errors)             // With errors
```

---

**Version:** 1.0  
**Last Updated:** May 21, 2026  
**Status:** 🟢 Active Standard  
**Scope:** Sequence Diagrams Only
