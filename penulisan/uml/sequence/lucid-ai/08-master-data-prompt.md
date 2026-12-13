# Lucid AI Prompt - Sequence Diagram: Manajemen Master Data (CRUD User)

## 📝 Copy Prompt Ini ke Lucidchart AI:

```
Create a UML Sequence Diagram dengan judul "Sequence Diagram - Manajemen Master Data (CRUD User)" dengan partisipan dan flow berikut:

PARTISIPAN (kiri ke kanan):
1. Actor: "Admin"
2. Boundary: "View Form User"
3. Control: "UsersController"
4. Entity: "Model User"

FLOW DIAGRAM - PART 1: CREATE USER

1. Note: "=== CREATE: Tambah User Baru ==="
2. Admin → View: "Buka halaman create user"
3. View → UsersController: "GET /users/create"
4. UsersController → Model User: "Role::all()"
5. Model User → UsersController: "Return all roles"
6. UsersController → Model User: "Prodi::all()"
7. Model User → UsersController: "Return all prodis"
8. UsersController → View: "return view('users.create')"
9. View → Admin: "Tampilkan form tambah user"

10. Note: "Admin mengisi form: Name, Username, Email, Password & Confirmation, Role, Prodi"

11. Admin → View: "Submit form user baru"
12. View → UsersController: "POST /users (data user)"
13. UsersController → UsersController: "validate(request)"
    - Note: "Validasi: name (required|max:255), username (required|max:255|unique:users), email (required|email|unique:users), password (required|min:8|confirmed), role_id (required|exists:roles,id), prodi_id (nullable|exists:prodis,id)"

14. [ALT] Jika validasi gagal:
    - UsersController → View: "redirect()->back()->withInput() with errors"
    - View → Admin: "Tampilkan error validasi"

15. [ELSE] Jika validasi berhasil:
    - UsersController → UsersController: "Hash::make(password)"
    - Note: "Hash password dengan bcrypt"
    - UsersController → Model User: "User::create(validated_data)"
    - Note: "INSERT ke users: name, username, email, password (hashed), role_id, prodi_id, created_at, updated_at"
    - Model User → UsersController: "Return User object"
    - UsersController → View: "redirect()->route('users.index') with success"
    - View → Admin: "Success: User berhasil ditambahkan!"

FLOW DIAGRAM - PART 2: UPDATE USER

16. Note: "=== UPDATE: Edit User ==="
17. Admin → View: "Buka halaman edit user"
18. View → UsersController: "GET /users/{id}/edit"
19. UsersController → Model User: "find(id)"
20. Model User → UsersController: "Return User object"
21. UsersController → Model User: "Role::all()"
22. Model User → UsersController: "Return all roles"
23. UsersController → Model User: "Prodi::all()"
24. Model User → UsersController: "Return all prodis"
25. UsersController → View: "return view('users.edit')"
26. View → Admin: "Tampilkan form edit (pre-filled)"

27. Note: "Admin ubah data user (password opsional jika tidak diubah)"

28. Admin → View: "Submit form update"
29. View → UsersController: "PUT /users/{id} (data update)"
30. UsersController → Model User: "find(id)"
31. Model User → UsersController: "Return User object"
32. UsersController → UsersController: "validate(request)"
    - Note: "Validasi: name (required|max:255), username (required|unique:users ignore current), email (required|email|unique:users ignore current), password (nullable|min:8|confirmed), role_id (required|exists:roles,id), prodi_id (nullable|exists:prodis,id)"

33. [ALT] Jika validasi gagal:
    - UsersController → View: "redirect()->back()->withInput() with errors"
    - View → Admin: "Tampilkan error validasi"

34. [ELSE] Jika validasi berhasil:

35. [ALT] Jika password diisi:
    - UsersController → UsersController: "Hash::make(new_password)"
    - Note: "Update password dengan hash baru"

36. [ELSE] Jika password kosong:
    - UsersController → UsersController: "unset(password)"
    - Note: "Password tidak diupdate"

37. UsersController → Model User: "user->update(validated_data)"
    - Note: "UPDATE users SET name, username, email, [password], role_id, prodi_id, updated_at=now() WHERE id=?"
38. Model User → UsersController: "Updated"
39. UsersController → View: "redirect()->route('users.index') with success"
40. View → Admin: "Success: User berhasil diupdate!"

FLOW DIAGRAM - PART 3: DELETE USER

41. Note: "=== DELETE: Hapus User ==="
42. Admin → View: "Klik tombol 'Hapus' di list user"
43. View → UsersController: "DELETE /users/{id}"
44. UsersController → Model User: "find(id)"
45. Model User → UsersController: "Return User object"
46. UsersController → UsersController: "user->id === auth()->id()"

47. [ALT] Jika hapus diri sendiri:
    - UsersController → View: "redirect()->route('users.index') with error"
    - View → Admin: "Error: Anda tidak bisa menghapus akun sendiri!"

48. [ELSE] Jika user lain:
    - UsersController → Model User: "user->delete()"
    - Note: "DELETE FROM users WHERE id=?"
    - Model User → UsersController: "Deleted"
    - UsersController → View: "redirect()->route('users.index') with success"
    - View → Admin: "Success: User berhasil dihapus!"

49. Final Note: "Master data user berhasil dikelola"

STYLE REQUIREMENTS:
- Gunakan solid arrows (→) untuk request/call
- Gunakan dashed arrows (- - >) untuk response/return
- Gunakan separator notes untuk membedakan CREATE, UPDATE, DELETE
- Highlight CRUD operations dengan warna berbeda
- Group validation flow dengan background kuning
```

---

## 🎨 Customization Tips

1. **Section Colors:**
   - CREATE section: Background hijau muda
   - UPDATE section: Background biru muda
   - DELETE section: Background merah muda

2. **Operation Highlights:**
   - Hash password: Background kuning
   - Database INSERT: Background hijau
   - Database UPDATE: Background biru
   - Database DELETE: Background merah

3. **Flow Grouping:**
   - Group validation blocks
   - Group database operations
   - Use swimlanes untuk separate CRUD ops

---

## 📋 Verification Checklist

- [ ] 4 partisipan (Actor, Boundary, Control, Entity)
- [ ] 3 main flows (CREATE, UPDATE, DELETE)
- [ ] Validation untuk setiap operasi
- [ ] Password hashing (CREATE & UPDATE)
- [ ] Unique validation (username & email)
- [ ] Self-delete prevention (DELETE)
- [ ] Optional password update (UPDATE)

---

## 🔗 Related Files

- **Mermaid Code:** [`../code/08-sequence-master-data.mmd`](../code/08-sequence-master-data.mmd)
- **Documentation:** [`../code/08-sequence-master-data.md`](../code/08-sequence-master-data.md)

---

**Version:** 1.0  
**Last Updated:** May 21, 2026
