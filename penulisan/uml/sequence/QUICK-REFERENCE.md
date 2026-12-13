# 📋 Sequence Diagram Quick Reference

**Quick cheat sheet untuk membuat sequence diagram sesuai SEQUENCE-STANDARDS.md**  
**Last Updated:** May 21, 2026 (Revisi: Hybrid Language)

---

## 🚀 Quick Start Template

Copy template ini untuk diagram baru:

```mermaid
sequenceDiagram
    title Sequence Diagram - [Nama Proses]
    
    actor A as [Nama Aktor]
    participant V as View [Nama Halaman]
    participant C as [NamaController]
    participant M as Model [NamaModel]
    
    Note over A,M: [Deskripsi Scenario]
    
    A->>V: [Action dari user]
    V->>C: [HTTP Method] [Route]
    
    C->>C: validate(request)
    
    alt validation failed
        C-->>V: redirect()->back()->withErrors()
        V-->>A: tampilkan error
    else validation passed
        C->>M: create(data)
        M-->>C: kembalikan instance
        C-->>V: redirect()->route('index')
        V-->>A: tampilkan halaman index
    end
```

---

## ✅ Checklist Cepat

Sebelum commit:
- [ ] Ada judul `title Sequence Diagram - ...`
- [ ] 4 partisipan berurutan (Actor → View → Controller → Model)
- [ ] Nama Controller & Model exact
- [ ] Method names sesuai kode Laravel
- [ ] `->>` untuk request, `-->>` untuk response
- [ ] `alt` untuk error, `else` untuk success
- [ ] Bahasa hybrid (teknis + Indonesia)
- [ ] Output raw Mermaid only (no teks lain)

---

## 🎯 Partisipan Template

```mermaid
actor U as User                         # Generic user
actor H as Mahasiswa HIMA               # Specific role
actor P as Pembina HIMA
actor K as Kaprodi
actor W as Wadek III

participant V as View Halaman Login     # View + nama halaman
participant V as View Dashboard Kaprodi

participant C as LoginController        # Nama exact dari project
participant C as KegiatanController
participant C as ApprovalController

participant M as Model User             # Model + nama model
participant M as Model Kegiatan

# Multiple models:
participant MU as Model User
participant MK as Model Kegiatan
```

---

## 🏹 Arrow Labels - Hybrid Language

### Request Arrows (`->>`)
```mermaid
A->>V: request GET /login
V->>C: GET /login (showLoginForm)
C->>C: validate(request)
C->>M: where('status', 'active')->get()
C->>M: create(validated_data)
```

### Response Arrows (`-->>`)
```mermaid
M-->>C: kembalikan collection
M-->>C: kembalikan User instance
M-->>C: konfirmasi sukses
C-->>V: redirect()->route('dashboard')
V-->>A: tampilkan dashboard
```

---

## 🔀 Alt-Else Patterns (Hybrid Language)

### Pattern: Validasi
```mermaid
alt validation failed
    C-->>V: redirect()->back()->withErrors()
    V-->>A: tampilkan error
else validation passed
    C->>M: create(data)
end
```

### Pattern: Data Not Found
```mermaid
alt data tidak ditemukan
    M-->>C: kembalikan null
    C-->>V: abort(404)
else data ditemukan
    C->>M: update(data)
end
```

### Pattern: Authorization
```mermaid
alt authorization gagal
    C-->>V: abort(403)
    V-->>A: tampilkan error akses ditolak
else authorization passed
    C->>M: load data
end
```

### Pattern: Nested Conditions
```mermaid
alt validation failed
    C-->>V: redirect back
else validation passed
    C->>M: find(id)
    alt data tidak ada
        C-->>V: abort(404)
    else data ditemukan
        C->>M: update(data)
        M-->>C: konfirmasi sukses
    end
end
```

---

## 🔧 Laravel Methods Reference

### Auth
```mermaid
C->>M: Auth::attempt(credentials)
C->>M: Auth::user()
C->>C: Auth::check()
```

### Validation
```mermaid
C->>C: validate(request)
C->>C: $request->validated()
```

### Eloquent Query
```mermaid
C->>M: find(id)
C->>M: where('column', value)
C->>M: with('relation')->get()
C->>M: create(data)
M->>M: save()
```

### Response
```mermaid
C-->>V: redirect()->route('name')
C-->>V: return view('name', data)
C-->>V: redirect()->back()->with('error', msg)
```

---

## 📝 Notes Templates

### Business Logic
```mermaid
Note over C: Validasi input:<br/>- Email: required|email<br/>- Password: required
```

### Database Query
```mermaid
Note over M: Query database:<br/>SELECT * FROM users<br/>WHERE email = ?
```

### Scenario Separator
```mermaid
Note over A,M: Scenario 1: Login Berhasil
```

---

## ❌ Common Mistakes

### ❌ Wrong: Partisipan tidak berurutan
```mermaid
participant C as Controller
actor U as User
```
### ✅ Right:
```mermaid
actor U as User
participant V as View
participant C as Controller
```

---

### ❌ Wrong: Method tidak akurat
```mermaid
C->>M: ambil user dari database
```
### ✅ Right:
```mermaid
C->>M: where('email', email)->first()
```

---

### ❌ Wrong: Alt-else terbalik
```mermaid
alt Success
    # success flow
else Error
    # error flow
end
```
### ✅ Right:
```mermaid
alt Error
    # error flow
else Success
    # success flow
end
```

---

### ❌ Wrong: Arrow type salah
```mermaid
C-->>M: find(id)    # Response arrow untuk call
M->>C: Return data  # Request arrow untuk return
```
### ✅ Right:
```mermaid
C->>M: find(id)
M-->>C: Return data
```

---

## 🎬 Real Example

```mermaid
sequenceDiagram
    title Sequence Diagram - Login
    
    actor U as User
    participant V as View Halaman Login
    participant C as LoginController
    participant M as Model User
    
    U->>V: Buka URL /login
    V->>C: GET /login
    
    C->>C: Auth::check()
    
    alt Sudah login
        C-->>V: redirect()->route('dashboard')
    else Belum login
        C-->>V: return view('auth.login')
        V-->>U: Tampilkan form login
    end
    
    U->>V: Input email & password
    U->>V: Klik "Login"
    V->>C: POST /login (credentials)
    
    C->>C: validate(request)
    
    alt Validasi gagal
        C-->>V: Return withErrors()
        V-->>U: Tampilkan error validasi
    else Validasi berhasil
        C->>M: where('email', email)->first()
        
        alt User tidak ditemukan
            M-->>C: Return null
            C-->>V: Return error
            V-->>U: "Email atau password salah"
        else User ditemukan
            M-->>C: Return User object
            C->>C: Hash::check(password, hash)
            
            alt Password salah
                C-->>V: Return error
                V-->>U: "Email atau password salah"
            else Password benar
                C->>M: load('role')
                M-->>C: Return User dengan Role
                C->>C: Auth::login(user)
                C->>C: Session::regenerate()
                C-->>V: redirect()->route('dashboard')
                V-->>U: Tampilkan Dashboard
            end
        end
    end
```

---

## 📚 Full Documentation

**Lihat dokumen lengkap:** [`SEQUENCE-STANDARDS.md`](SEQUENCE-STANDARDS.md)

- Prompt template untuk AI
- Method naming rules
- Framework methods reference
- Testing scenarios
- Pre-submit checklist lengkap

---

**Version:** 1.0  
**Last Updated:** May 21, 2026
