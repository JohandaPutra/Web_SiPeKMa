# Changelog - UML Diagram Revisi

**Dokumentasi perubahan UML diagram untuk penulisan skripsi.**

---

## Format

```markdown
## [Versi X.Y] - YYYY-MM-DD

### Added
- Diagram baru yang ditambahkan

### Changed
- Diagram yang diubah/diperbarui

### Fixed
- Perbaikan error/kesalahan

### Feedback dari Dosen
- Catatan feedback dan status penyelesaian
```

---

## [Versi 1.0] - 2026-04-14

### Added
✅ **Use Case Diagram**
- 8 use cases (UC-01 hingga UC-08)
- 5 aktor (Administrator, Wadek III, Kaprodi, Pembina, Hima)
- Format: Mermaid (.mmd) + PlantUML (.puml)

✅ **Activity Diagram - Workflow Approval**
- Alur approval 3 tingkat (Pembina → Kaprodi → Wadek III)
- Decision points (Approve/Revisi/Tolak)
- Format: Mermaid (.mmd) + PlantUML (.puml)

✅ **Activity Diagram - Siklus 4 Tahapan**
- 4 tahapan kegiatan (Usulan → Proposal → Pendanaan → Laporan)
- Transitions antar tahap
- Format: Mermaid (.mmd) + PlantUML (.puml)

✅ **Class Diagram**
- 8 entities utama
- Relationships dengan cardinality
- Attributes & methods
- Format: Mermaid (.mmd) + PlantUML (.puml)

✅ **ERD (Entity Relationship Diagram)**
- 16 tables (8 core + 8 framework)
- Foreign keys & indexes
- Format: DBML untuk dbdiagram.io

✅ **Dokumentasi Lengkap**
- Markdown files untuk setiap diagram
- README utama dengan panduan tools
- File export guidelines

### Notes
- Semua diagram dibuat berdasarkan implementasi web actual
- Format ganda (Mermaid + PlantUML) untuk fleksibilitas
- Siap untuk export ke laporan skripsi

---

## [Template untuk Revisi Berikutnya]

**Contoh entry untuk revisi:**

```markdown
## [Versi 1.1] - 2026-04-20

### Changed
- **Use Case Diagram**: Tambah use case "UC-09: Mengelola Notifikasi"
  - Aktor: Hima, Pembina, Kaprodi, Wadek III
  - File updated: `01-use-case-diagram.mmd`, `01-use-case-diagram.puml`
  
- **Activity Diagram - Approval**: Perjelas decision logic untuk revisi
  - Tambah notes di decision node
  - File updated: `02-activity-approval.puml`

### Fixed
- **Class Diagram**: Perbaiki relationship cardinality User-Kegiatan
  - Before: 1-1
  - After: 1-many (one user creates many kegiatans)
  - File updated: `04-class-diagram.mmd`

### Feedback dari Dosen
- ✅ "Tambahkan use case untuk notifikasi" → **DONE** (UC-09 added)
- ✅ "Perjelas relasi User dengan Kegiatan" → **DONE** (cardinality fixed)
- ⏳ "Buat sequence diagram untuk flowchart approval" → **In Progress**
```

---

## Instruksi Update Changelog

1. **Sebelum Revisi**: Baca feedback di `revisi/feedback.md`
2. **Saat Revisi**: Edit diagram yang diperlukan
3. **Setelah Revisi**: Update CHANGELOG.md dengan format di atas
4. **Tandai Feedback**: Gunakan ✅ untuk done, ⏳ untuk in-progress

---

**Last Updated**: 2026-04-14  
**Current Version**: 1.0  
**Total Revisions**: 0 (baseline)
