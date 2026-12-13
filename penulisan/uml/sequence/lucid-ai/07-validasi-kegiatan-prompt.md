# Lucid AI Prompt - Sequence Diagram: Validasi Kegiatan

## 📝 Copy Prompt Ini ke Lucidchart AI:

```
Create a UML Sequence Diagram dengan judul "Sequence Diagram - Validasi Kegiatan" dengan partisipan dan flow berikut:

PARTISIPAN (kiri ke kanan):
1. Actor: "Approver (Pembina/Kaprodi/Wadek)"
2. Boundary: "View Detail Kegiatan"
3. Control: "KegiatanController"
4. Entity 1: "Model Kegiatan"
5. Entity 2: "Model ApprovalHistory"

FLOW DIAGRAM:

1. Approver → View: "Buka detail kegiatan"
2. View → KegiatanController: "GET /kegiatan/{id}"
3. KegiatanController → KegiatanController: "Auth::user()"
4. KegiatanController → Model Kegiatan: "find(id)"
5. Model Kegiatan → Model Kegiatan: "load(['user', 'prodi', 'jenisKegiatan', 'approvalHistories'])"
6. Model Kegiatan → KegiatanController: "Return Kegiatan dengan relasi"
7. KegiatanController → View: "return view('kegiatan.show')"
8. View → Approver: "Tampilkan detail + tombol Approve/Reject"

9. Note: "Approver review kegiatan dan klik 'Setujui'"

10. Approver → View: "Klik tombol 'Setujui'"
11. View → KegiatanController: "POST /kegiatan/{id}/approve (comment optional)"
12. KegiatanController → KegiatanController: "Auth::user()"
13. KegiatanController → KegiatanController: "userRole = user->role->name"
14. KegiatanController → KegiatanController: "isSuperAdminOrAdmin = user->isSuperAdmin() || user->isRegularAdmin()"
15. KegiatanController → Model Kegiatan: "find(id)"
16. Model Kegiatan → KegiatanController: "Return Kegiatan object"

17. Note: "Check wewenang approver"
18. KegiatanController → KegiatanController: "kegiatan->current_approver_role !== userRole"

19. [ALT] Jika bukan approver yang tepat (non-admin):
    - KegiatanController → View: "redirect()->back() with error"
    - View → Approver: "Error: Anda tidak memiliki wewenang untuk menyetujui kegiatan ini saat ini"

20. [ELSE] Jika approver sesuai atau Admin:
    - Note: "Check prodi access (kecuali Wadek & Admin)"

21. [ALT] Jika beda prodi (non-Wadek & non-Admin):
    - KegiatanController → View: "redirect()->back() with error"
    - View → Approver: "Error: Anda tidak memiliki akses ke kegiatan prodi ini"

22. [ELSE] Jika akses prodi valid:
    - Note: "Tentukan effective role"
    - KegiatanController → KegiatanController: "effectiveRole = userRole"

23. [ALT] Jika Super Admin:
    - KegiatanController → KegiatanController: "effectiveRole = 'wadek_iii'"

24. [ELSE] Jika Regular Admin:
    - KegiatanController → KegiatanController: "effectiveRole = kegiatan->current_approver_role ?? 'pembina_hima'"

25. KegiatanController → Model ApprovalHistory: "ApprovalHistory::create(approval_data)"
    - Note: "INSERT ke approval_histories: kegiatan_id, approver_user_id=user->id, approver_role=effectiveRole, tahap=kegiatan->tahap, action='disetujui', comment, approved_at=now()"
26. Model ApprovalHistory → KegiatanController: "Return ApprovalHistory object"

27. Note: "Tentukan next approver"
28. KegiatanController → KegiatanController: "nextApprover = match(effectiveRole)"
    - Note: "pembina_hima → kaprodi, kaprodi → wadek_iii, wadek_iii → completed"

29. [ALT] Jika nextApprover = 'completed':
    - Note: "Approval selesai, pindah tahap"
    - KegiatanController → KegiatanController: "currentTahap = kegiatan->tahap"
    - KegiatanController → KegiatanController: "nextTahap = match(currentTahap)"
    - Note: "usulan → proposal, proposal → pendanaan, pendanaan → laporan, laporan → laporan (tetap)"

30. [ALT] Jika tahap laporan selesai:
    - KegiatanController → Model Kegiatan: "update(tahap, status='disetujui', current_approver_role='completed')"
    - Model Kegiatan → KegiatanController: "Updated"
    - KegiatanController → View: "redirect() with success"
    - View → Approver: "Success: Kegiatan telah selesai dan disetujui sepenuhnya!"

31. [ELSE] Jika pindah ke tahap berikutnya:
    - KegiatanController → Model Kegiatan: "update(tahap=nextTahap, status='draft', current_approver_role=null)"
    - Model Kegiatan → KegiatanController: "Updated"
    - KegiatanController → View: "redirect() with success"
    - View → Approver: "Success: {Tahap} telah disetujui! Kegiatan otomatis pindah ke tahap {NextTahap}"

32. [ELSE] Jika nextApprover belum completed:
    - KegiatanController → Model Kegiatan: "update(current_approver_role=nextApprover)"
    - Model Kegiatan → KegiatanController: "Updated"
    - KegiatanController → View: "redirect() with success"
    - View → Approver: "Success: Kegiatan berhasil disetujui! Menunggu persetujuan {NextApprover}"

33. Final Note: "Approval history tercatat, status kegiatan diupdate"

STYLE REQUIREMENTS:
- Gunakan solid arrows (→) untuk request/call
- Gunakan dashed arrows (- - >) untuk response/return
- Multiple nested ALT-ELSE (authorization, prodi access, role determination, next approver)
- Highlight approval flow dengan warna hijau
```

---

## 🎨 Customization Tips

1. **Flow Highlighting:**
   - Authorization check: Background merah muda
   - Approval creation: Background hijau muda
   - Stage transition: Background biru muda

2. **Role Colors:**
   - Pembina HIMA: Orange
   - Kaprodi: Biru
   - Wadek III: Hijau
   - Super Admin: Merah

---

## 📋 Verification Checklist

- [ ] 5 partisipan (Actor, Boundary, Control, 2 Entity)
- [ ] Authorization check (current_approver_role)
- [ ] Prodi access check
- [ ] Effective role determination (Admin bypass)
- [ ] Insert approval_histories
- [ ] Next approver logic (3-level workflow)
- [ ] Stage transition logic (4 stages)

---

## 🔗 Related Files

- **Mermaid Code:** [`../code/07-sequence-validasi-kegiatan.mmd`](../code/07-sequence-validasi-kegiatan.mmd)
- **Documentation:** [`../code/07-sequence-validasi-kegiatan.md`](../code/07-sequence-validasi-kegiatan.md)

---

**Version:** 1.0  
**Last Updated:** May 21, 2026
