# Lucid AI Prompt - Sequence Diagram: Unggah Dokumen Proposal

## 📝 Copy Prompt Ini ke Lucidchart AI:

```
Create a UML Sequence Diagram dengan judul "Sequence Diagram - Unggah Dokumen Proposal" dengan partisipan dan flow berikut:

PARTISIPAN (kiri ke kanan):
1. Actor: "Mahasiswa HIMA"
2. Boundary: "View Form Upload Proposal"
3. Control: "KegiatanController"
4. Entity 1: "Model Kegiatan"
5. Entity 2: "Model KegiatanFile"
6. Entity 3: "Storage"

FLOW DIAGRAM:

1. Mahasiswa HIMA → View: "Buka halaman upload proposal"
2. View → KegiatanController: "GET /kegiatan/{id}/proposal/upload"
3. KegiatanController → KegiatanController: "Auth::user()"
4. KegiatanController → Model Kegiatan: "find(id)"
5. Model Kegiatan → KegiatanController: "Return Kegiatan object"
6. KegiatanController → KegiatanController: "user->isHima() && kegiatan->user_id == user->id"

7. [ALT] Jika tidak punya akses:
   - KegiatanController → View: "redirect()->back() with error"
   - View → Mahasiswa HIMA: "Error: Anda tidak memiliki akses"

8. [ELSE] Jika punya akses:
   - KegiatanController → View: "return view('kegiatan.proposal.upload')"
   - View → Mahasiswa HIMA: "Tampilkan form upload"

9. Note: "Hima pilih file PDF proposal (max 5MB)"

10. Mahasiswa HIMA → View: "Upload file & submit"
11. View → KegiatanController: "POST /kegiatan/{id}/proposal/store (file)"
12. KegiatanController → KegiatanController: "Auth::user()"
13. KegiatanController → Model Kegiatan: "find(id)"
14. Model Kegiatan → KegiatanController: "Return Kegiatan object"
15. KegiatanController → KegiatanController: "user->isHima() && kegiatan->user_id == user->id"

16. [ALT] Jika tidak punya akses:
    - KegiatanController → View: "redirect()->back() with error"
    - View → Mahasiswa HIMA: "Error: Anda tidak memiliki akses"

17. [ELSE] Jika punya akses:
    - KegiatanController → KegiatanController: "validate(request)"
    - Note: "Validasi: file (required|mimes:pdf|max:5120) - 5MB max"

18. [ALT] Jika validasi gagal:
    - KegiatanController → View: "redirect()->back()->withInput() with errors"
    - View → Mahasiswa HIMA: "Error: File proposal wajib diupload / File harus berformat PDF / Ukuran file maksimal 5MB"

19. [ELSE] Jika validasi berhasil:
    - KegiatanController → KegiatanController: "request->file('file')"
    - KegiatanController → KegiatanController: "Generate filename: {kegiatan_id}_proposal_{timestamp}.pdf"
    - KegiatanController → Storage: "storeAs('proposals', filename, 'public')"

20. [ALT] Jika upload file gagal:
    - Storage → KegiatanController: "Throw Exception"
    - KegiatanController → View: "redirect()->back()->withInput() with error"
    - View → Mahasiswa HIMA: "Error: Gagal mengupload proposal"

21. [ELSE] Jika upload berhasil:
    - Storage → KegiatanController: "Return file path"
    - Note: "Jika status 'revisi', hapus file lama"

22. [ALT] Jika status revisi:
    - KegiatanController → Model Kegiatan: "getFileByTahap('proposal')"
    - Model Kegiatan → KegiatanController: "Return old file"
    - KegiatanController → Storage: "exists(old_file_path)"
    - Storage → KegiatanController: "Return true"
    - KegiatanController → Storage: "delete(old_file_path)"
    - Storage → KegiatanController: "Deleted"
    - KegiatanController → Model Kegiatan: "oldFile->delete()"

23. KegiatanController → Model KegiatanFile: "KegiatanFile::create(file_data)"
    - Note: "INSERT ke kegiatan_files: kegiatan_id, tahap='proposal', file_name, file_path, file_size, file_type='application/pdf', uploaded_by=user->id, uploaded_at=now()"
24. Model KegiatanFile → KegiatanController: "Return KegiatanFile object"
25. KegiatanController → View: "redirect()->route('kegiatan.proposal.show') with success"
26. View → Mahasiswa HIMA: "Success: Proposal berhasil diupload! Silakan submit untuk proses persetujuan."

27. Final Note: "File proposal tersimpan di storage/app/public/proposals/"

STYLE REQUIREMENTS:
- Gunakan solid arrows (→) untuk request/call
- Gunakan dashed arrows (- - >) untuk response/return
- Lebih dari 4 partisipan (tambah Model KegiatanFile & Storage)
- Highlight file upload flow dengan background color berbeda
```

---

## 🎨 Customization Tips

1. **Entity Colors:**
   - Model Kegiatan: Ungu (#9C27B0)
   - Model KegiatanFile: Ungu Muda (#BA68C8)
   - Storage: Abu-abu (#607D8B)

2. **Flow Grouping:**
   - Group validation flow dengan background kuning
   - Group file upload flow dengan background biru muda
   - Group delete old file flow dengan background merah muda

---

## 📋 Verification Checklist

- [ ] 6 partisipan (Actor, Boundary, Control, 3 Entity)
- [ ] Authorization check
- [ ] Validation untuk file (PDF, 5MB)
- [ ] File upload ke Storage
- [ ] Delete old file jika revisi
- [ ] Insert record ke kegiatan_files

---

## 🔗 Related Files

- **Mermaid Code:** [`../code/06-sequence-unggah-dokumen.mmd`](../code/06-sequence-unggah-dokumen.mmd)
- **Documentation:** [`../code/06-sequence-unggah-dokumen.md`](../code/06-sequence-unggah-dokumen.md)

---

**Version:** 1.0  
**Last Updated:** May 21, 2026
