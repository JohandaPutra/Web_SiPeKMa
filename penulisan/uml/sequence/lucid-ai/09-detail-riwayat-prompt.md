# Lucid AI Prompt - Detail Riwayat Kegiatan

Buatkan Sequence Diagram untuk fitur "Melihat Detail Riwayat Kegiatan" dengan spesifikasi berikut:

## PARTISIPAN (4 Lifeline - urut dari kiri ke kanan)

1. **Actor:** User HIMA
2. **Boundary:** View Detail Riwayat
3. **Control:** KegiatanController
4. **Entity:** Model Kegiatan

## ALUR PROSES

### 1. Request GET Detail Riwayat

1. User HIMA klik lihat detail riwayat
2. View mengirim GET /kegiatan/{id}/riwayat (showRiwayat method) ke KegiatanController
3. Controller melakukan Auth::user()
4. Controller check: user->isHima() || user->isPembina() || user->isKaprodi()

### 2. Validasi Akses Prodi (Alt-Else)

**Alt: beda prodi (non-wadek)**
5. Controller check: kegiatan->prodi_id !== user->prodi_id
6. Controller return abort(403, 'Unauthorized') ke View
7. View tampilkan error 403 ke User

**Else: akses valid atau wadek**
8. Controller request ke Model: kegiatan->load(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver', 'files'])
   - Note: "eager loading 6 relasi untuk detail lengkap"
9. Model return Kegiatan dengan relasi ke Controller

### 3. Processing Data

10. Controller: approvalsByTahap = approvalHistories->groupBy('tahap')
    - Note: "group approval: usulan, proposal, pendanaan, laporan"
11. Controller: proposalFile = files->where('tahap', 'proposal')->first()
12. Controller: rabFile = files->where('tahap', 'pendanaan')->first()
13. Controller: laporanFile = files->where('tahap', 'laporan')->first()

### 4. Return View

14. Controller return view('kegiatan.riwayat.show', compact('kegiatan', 'approvalsByTahap', 'proposalFile', 'rabFile', 'laporanFile')) ke View
15. View tampilkan detail riwayat dengan timeline approval dan file lampiran ke User

### 5. Note Akhir

- Note over User HIMA dan Model Kegiatan: "Timeline approval per tahap dan download file tersedia"

## STYLE REQUIREMENTS

- **Title:** "Sequence Diagram - Melihat Detail Riwayat Kegiatan"
- **Note awal:** "Lihat detail riwayat kegiatan dengan history approval"
- **Arrow style:** 
  - Solid arrow (->>) untuk request/pemanggilan
  - Dashed arrow (-->>) untuk return/response
- **Alt-Else labels:** lowercase ("beda prodi (non-wadek)", "akses valid atau wadek")
- **Response labels:** Bahasa Indonesia ("kembalikan", "tampilkan")
- **Method names:** Exact Laravel syntax (Auth::user(), ->load(), ->groupBy(), ->where(), ->first())

## CUSTOMIZATION TIPS

1. Pastikan **4 lifeline** berurutan dari kiri ke kanan
2. Gunakan **activation boxes** untuk menunjukkan proses aktif di Controller
3. Highlight **Note boxes** dengan warna kuning untuk business logic
4. Alt-Else block untuk authorization check
5. Eager loading dengan 6 relasi adalah key point - highlight di Note
6. Group by tahap penting untuk timeline approval

---

**Output Format:** UML Sequence Diagram dengan Mermaid syntax compatibility
**Academic Standard:** Sesuai untuk Skripsi Bab 4 (Implementasi)
**Framework:** Laravel 11 with Eloquent ORM
