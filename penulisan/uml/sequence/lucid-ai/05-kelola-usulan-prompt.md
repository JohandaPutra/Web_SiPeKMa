# Lucid AI Prompt - Sequence Diagram: Kelola Usulan Kegiatan

## 📝 Copy Prompt Ini ke Lucidchart AI:

```
Create a UML Sequence Diagram dengan judul "Sequence Diagram - Kelola Usulan Kegiatan" dengan partisipan dan flow berikut:

PARTISIPAN (kiri ke kanan):
1. Actor: "Mahasiswa HIMA"
2. Boundary: "View Form Usulan Kegiatan"
3. Control: "KegiatanController"
4. Entity: "Model Kegiatan"

FLOW DIAGRAM:

1. Mahasiswa HIMA → View: "Buka halaman create"
2. View → KegiatanController: "GET /kegiatan/create"
3. KegiatanController → KegiatanController: "Auth::user()->isHima()"

4. [ALT] Jika bukan Hima:
   - KegiatanController → View: "abort(403)"
   - View → Mahasiswa HIMA: "Error: Hanya Hima yang dapat membuat usulan"

5. [ELSE] Jika user adalah Hima:
   - KegiatanController → Model Kegiatan: "JenisKegiatan::where('is_active', true)->get()"
   - Model Kegiatan → KegiatanController: "Return jenis kegiatan aktif"
   - KegiatanController → Model Kegiatan: "JenisPendanaan::where('is_active', true)->get()"
   - Model Kegiatan → KegiatanController: "Return jenis pendanaan aktif"
   - KegiatanController → View: "return view('kegiatan.create')"
   - View → Mahasiswa HIMA: "Tampilkan form usulan"

6. Note: "Hima mengisi form: Nama kegiatan, Deskripsi, Jenis kegiatan, Tempat, Tanggal mulai & akhir, Jenis pendanaan"

7. Mahasiswa HIMA → View: "Submit form usulan"
8. View → KegiatanController: "POST /kegiatan (data usulan)"

9. KegiatanController → KegiatanController: "Auth::user()"
10. KegiatanController → KegiatanController: "user->isHima()"

11. [ALT] Jika bukan Hima:
    - KegiatanController → View: "redirect()->back() with error"
    - View → Mahasiswa HIMA: "Error: Hanya Hima yang dapat membuat usulan"

12. [ELSE] Jika user adalah Hima:
    - KegiatanController → KegiatanController: "validate(request)"
    - Note: "Validasi: nama_kegiatan (required|max:255), deskripsi_kegiatan (required), jenis_kegiatan_id (required|exists), tempat_kegiatan (required|max:255), jenis_pendanaan_id (required|exists), tanggal_mulai (required|date), tanggal_akhir (required|date|after_or_equal:tanggal_mulai)"

13. [ALT] Jika validasi gagal:
    - KegiatanController → View: "redirect()->back()->withInput() with errors"
    - View → Mahasiswa HIMA: "Tampilkan error validasi"

14. [ELSE] Jika validasi berhasil:
    - KegiatanController → Model Kegiatan: "Kegiatan::create(data)"
    - Note: "INSERT ke database: user_id = Auth::user()->id, prodi_id = user->prodi_id, tahap = 'usulan', status = 'draft', current_approver_role = null, + data form"

15. [ALT] Jika create gagal (Exception):
    - Model Kegiatan → KegiatanController: "Throw Exception"
    - KegiatanController → View: "redirect()->back()->withInput() with error"
    - View → Mahasiswa HIMA: "Error: Gagal menyimpan data"

16. [ELSE] Jika create berhasil:
    - Model Kegiatan → KegiatanController: "Return Kegiatan object"
    - KegiatanController → View: "redirect()->route('kegiatan.index') with success"
    - View → Mahasiswa HIMA: "Success: Usulan kegiatan berhasil dibuat. Silakan submit untuk proses persetujuan."

17. Final Note: "Usulan tersimpan dengan status 'draft'"

STYLE REQUIREMENTS:
- Gunakan solid arrows (→) untuk request/call
- Gunakan dashed arrows (- - >) untuk response/return
- Highlight nested ALT-ELSE conditions dengan indentation
- Tambahkan activation bars pada partisipan saat aktif
```

---

## 🎨 Customization Tips

Setelah AI generate diagram:

1. **Adjust Layout:**
   - Perbesar jarak antar lifeline jika terlalu rapat
   - Sesuaikan tinggi activation bars

2. **Add Colors:**
   - Actor: Biru (#2196F3)
   - Boundary (View): Hijau (#4CAF50)
   - Control (Controller): Orange (#FF9800)
   - Entity (Model): Ungu (#9C27B0)

3. **Enhance Notes:**
   - Add background color untuk notes (kuning muda)
   - Bold untuk text penting dalam notes

4. **Error Flows:**
   - Warna merah untuk error returns
   - Warna hijau untuk success returns

---

## 📋 Verification Checklist

- [ ] 4 partisipan berurutan (Actor → Boundary → Control → Entity)
- [ ] Judul diagram ada
- [ ] Flow dimulai dari user action
- [ ] Alt-else untuk authorization check
- [ ] Alt-else untuk validation
- [ ] Alt-else untuk error handling
- [ ] Final note untuk result

---

## 🔗 Related Files

- **Mermaid Code:** [`../code/05-sequence-kelola-usulan.mmd`](../code/05-sequence-kelola-usulan.mmd)
- **Documentation:** [`../code/05-sequence-kelola-usulan.md`](../code/05-sequence-kelola-usulan.md)
- **Standards:** [`../SEQUENCE-STANDARDS.md`](../SEQUENCE-STANDARDS.md)

---

**Version:** 1.0  
**Last Updated:** May 21, 2026
