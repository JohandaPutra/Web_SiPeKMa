# Sequence Diagram: Login Process - SIPEKMA

## 📋 Deskripsi

Sequence diagram ini menggambarkan **alur proses autentikasi login** pada sistem SIPEKMA, dari user membuka halaman login hingga berhasil masuk ke dashboard.

Diagram ini menunjukkan interaksi object-level antara:
- **Actor**: User (mahasiswa/dosen/admin)
- **Boundary**: Halaman Login (View)
- **Control**: LoginController
- **Entity**: Model User, Database

## 🎯 Tujuan Diagram

1. **Menunjukkan Authentication Flow**: Urutan validasi credentials dan pembuatan session
2. **Menggambarkan Security Measures**: Password hashing, session regeneration, CSRF protection
3. **Menjelaskan Error Handling**: Berbagai skenario error dan response yang diberikan
4. **Mendokumentasikan Database Queries**: Query untuk autentikasi dan load relasi

## 📊 2 Scenario Utama

### Scenario 1: Buka Halaman Login

**Flow:**
```
User → Browser → LoginController → View
```

**Key Actions:**
1. User mengakses URL `/login`
2. Controller cek apakah user sudah login (`Auth::check()`)
3. Jika sudah login → redirect ke dashboard
4. Jika belum login → tampilkan form login

**Controller Method:**
```php
public function showLoginForm()
{
    if (Auth::check()) {
        return redirect()->route('dashboard-analytics');
    }
    return view('auth.login');
}
```

**View Components:**
- Form dengan method POST ke `/login`
- Input field: `email`, `password`, `remember` (checkbox)
- CSRF token protection
- Error messages placeholder

---

### Scenario 2: Submit Login

**Flow:**
```
User → View → LoginController → Model User → Database → Session
```

**Key Actions:**

#### 2.1. Validasi Input
Controller melakukan validasi request:
- `email`: required, format email valid
- `password`: required

**Validation Rules:**
```php
$credentials = $request->validate([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

**Error Response jika gagal:**
- Return ke halaman login dengan pesan error
- Input email tetap dipertahankan (`onlyInput('email')`)
- Password tidak di-retain (security best practice)

#### 2.2. Query User dari Database
Model User query berdasarkan email:
```sql
SELECT * FROM users WHERE email = ?
```

**Possible Outcomes:**
- ❌ **User tidak ditemukan**: Return error "Email atau password salah"
- ✅ **User ditemukan**: Lanjut ke verifikasi password

#### 2.3. Verify Password Hash
Laravel menggunakan `Hash::check()` untuk membandingkan:
- Input password (plain text)
- Stored password (hashed dengan bcrypt)

```php
Auth::attempt($credentials, $remember)
```

Method `Auth::attempt()` secara internal:
1. Query user berdasarkan email
2. Verify password dengan `Hash::check()`
3. Jika cocok → set user sebagai authenticated
4. Jika tidak cocok → return false

**Possible Outcomes:**
- ❌ **Password tidak cocok**: Return error "Email atau password salah"
- ✅ **Password cocok**: Lanjut ke pembuatan session

#### 2.4. Load Relasi Role
Setelah autentikasi berhasil, load relasi untuk mendapatkan data role:
```php
$user = Auth::user();
// User sudah ter-load dengan relasi role via eager loading
```

**Database Query:**
```sql
SELECT * FROM roles WHERE id = (user.role_id)
```

**Data yang di-load:**
- `role.name`: slug role (hima, pembina_hima, kaprodi, wadek_iii, admin, super_admin, guest)
- `role.display_name`: nama role untuk display di UI

#### 2.5. Buat Session
Laravel membuat session untuk user yang authenticated:

**Session Regeneration:**
```php
$request->session()->regenerate();
```

**Session Data yang dibuat:**
- `user_id`: ID user yang login
- `email`: Email user
- `role_id`: ID role user
- CSRF token: Di-regenerate untuk security
- Remember token (jika checkbox "remember" dicentang)

**Security Measures:**
- ✅ Session ID di-regenerate (prevent session fixation)
- ✅ CSRF token di-refresh
- ✅ Password tidak pernah disimpan di session
- ✅ Remember token hanya dibuat jika user pilih "remember me"

#### 2.6. Redirect ke Dashboard
Setelah session dibuat, redirect ke dashboard dengan success message:

```php
return redirect()->intended(route('dashboard-analytics'))
    ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
```

**Flash Message:**
- Type: success
- Content: "Selamat datang, [Nama User]!"
- Displayed via toast notification di dashboard

---

## 🔐 Security Features

### 1. Password Hashing
- ❌ Password **TIDAK PERNAH** disimpan plain text
- ✅ Menggunakan bcrypt (cost factor 12 by default)
- ✅ Laravel auto-hash password saat User::create()

### 2. Session Protection
- ✅ Session regeneration setelah login (prevent fixation attack)
- ✅ CSRF token protection di semua form
- ✅ HttpOnly cookies (tidak bisa diakses JavaScript)

### 3. Rate Limiting
- ⚠️ **Rekomendasi**: Implementasi throttle middleware
- Target: Max 5 attempts per 1 menit per IP

```php
// Tambahkan di route:
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1');
```

### 4. Error Messages
- ✅ Generic error message untuk email/password salah
- Alasan: Prevent enumeration attack (tidak kasih tahu apakah email exist)
- Message: "Email atau password salah" (untuk kedua kasus)

---

## 📌 Business Rules

### 1. Login Requirements
- ✅ Email harus terdaftar di database
- ✅ Password harus cocok dengan hash di database
- ✅ User tidak sedang banned/suspended (future feature)

### 2. Redirect Logic
- User sudah login → langsung ke dashboard (no access ke /login)
- User belum login → tampilkan form login
- Setelah login berhasil → redirect ke dashboard
- Jika ada intended URL → redirect ke intended URL

### 3. Remember Me
- Jika checkbox dicentang → session bertahan 30 hari
- Jika tidak dicentang → session hilang saat browser ditutup

---

## 🗄️ Database Queries Summary

### Query 1: Load Login Form
```sql
-- Tidak ada query, hanya render view
```

### Query 2: Autentikasi
```sql
SELECT * FROM users WHERE email = ?
```

### Query 3: Load Role
```sql
SELECT * FROM roles WHERE id = ?
```

**Total Queries:** 2 queries per login

**Optimization:**
- ✅ Eager loading role untuk menghindari N+1 query
- ✅ Index pada `users.email` (unique constraint)
- ✅ Index pada `roles.id` (primary key)

---

## 🎨 UI/UX Elements

### Login Page Components
1. **Logo & Branding**
   - Logo UNJA
   - Title: "SIPEKMA V.2"
   - Subtitle: "Sistem Informasi Pengelolaan Kegiatan Mahasiswa"

2. **Form Fields**
   - Email input (type: email, validation: required, email format)
   - Password input (type: password, validation: required)
   - Remember Me checkbox (optional)
   - Submit button: "Login"

3. **Error Display**
   - Validation errors (per-field)
   - Authentication errors (global alert)
   - Success messages (flash toast)

4. **Visual Design**
   - Background: Image dengan overlay (rgba(10, 25, 47, 0.75))
   - Card: White dengan shadow & backdrop blur
   - Responsive: Mobile-first design

---

## 🧪 Testing Scenarios

### Test Case 1: Login Berhasil
**Given:** User dengan email & password valid
**When:** Submit form login
**Then:** 
- ✅ Redirect ke dashboard
- ✅ Session dibuat
- ✅ Flash message success muncul
- ✅ User dapat akses protected routes

### Test Case 2: Email Tidak Terdaftar
**Given:** Email yang tidak ada di database
**When:** Submit form login
**Then:**
- ❌ Tetap di halaman login
- ❌ Error: "Email atau password salah"
- ❌ Session tidak dibuat

### Test Case 3: Password Salah
**Given:** Email valid, password salah
**When:** Submit form login
**Then:**
- ❌ Tetap di halaman login
- ❌ Error: "Email atau password salah"
- ❌ Session tidak dibuat

### Test Case 4: Validasi Email Format
**Given:** Input email dengan format invalid (misal: "test@")
**When:** Submit form login
**Then:**
- ❌ Error: "The email field must be a valid email address"
- ❌ Tidak sampai ke proses autentikasi

### Test Case 5: Field Kosong
**Given:** Email atau password kosong
**When:** Submit form login
**Then:**
- ❌ Error: "Field wajib diisi"
- ❌ Highlight field yang error

### Test Case 6: Remember Me
**Given:** Checkbox "remember" dicentang
**When:** Login berhasil
**Then:**
- ✅ Session bertahan 30 hari
- ✅ Cookie `remember_token` dibuat

### Test Case 7: Sudah Login
**Given:** User sudah authenticated
**When:** Akses /login
**Then:**
- ✅ Langsung redirect ke dashboard
- ✅ Tidak tampilkan form login

---

## 📝 Implementation Notes

### Controller: `LoginController.php`
Location: `app/Http/Controllers/Auth/LoginController.php`

**Methods:**
1. `showLoginForm()` - Tampilkan form login
2. `login(Request $request)` - Handle login submission
3. `logout(Request $request)` - Handle logout

### View: `login.blade.php`
Location: `resources/views/auth/login.blade.php`

**Sections:**
- Form dengan CSRF token
- Error messages display
- Success messages display
- Background image dengan overlay

### Routes: `web.php`
```php
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');
    
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');
```

### Middleware
- `guest` middleware untuk route GET /login
- Rate limiting (recommended): `throttle:5,1`

---

## 🔗 Related Diagrams

- **Use Case Diagram**: UC-01 Login
- **Activity Diagram**: Activity-Login (if exists)
- **Class Diagram**: User, Role, LoginController

---

## 📚 References

- Laravel Authentication Documentation: https://laravel.com/docs/11.x/authentication
- Laravel Session Documentation: https://laravel.com/docs/11.x/session
- UML Sequence Diagram Standards: ISO/IEC 19505-2

---

## ✅ Checklist Compliance

### Panduan Skripsi
- ✅ 4 Partisipan: Actor (User), Boundary (View), Control (Controller), Entity (Model)
- ✅ Panah sinkron `->>` untuk request
- ✅ Panah asinkron `-->>` untuk response
- ✅ Percabangan `alt-else` untuk error scenarios
- ✅ Activation bars untuk menunjukkan object lifetime
- ✅ Notes untuk penjelasan logika penting

### Best Practices
- ✅ Sequence sesuai dengan kode asli di project
- ✅ Method names sesuai dengan controller
- ✅ Database queries akurat
- ✅ Security measures terdokumentasi
- ✅ Error handling complete

---

**Version:** 1.0  
**Last Updated:** May 21, 2026  
**Author:** SIPEKMA Development Team
