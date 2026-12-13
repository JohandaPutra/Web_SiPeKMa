@extends('layouts/contentNavbarLayout')

@section('title', 'Detail Laporan Kegiatan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
    <div class="mb-3 mb-md-0">
        <h4 class="fw-bold text-primary mb-1">
            Detail Laporan Kegiatan
        </h4>
        <p class="text-muted mb-0">Informasi lengkap Laporan Pertanggungjawaban (LPJ) kegiatan</p>
    </div>
    <nav aria-label="breadcrumb" class="d-none d-md-block">
        <ol class="breadcrumb breadcrumb-style1 mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard-analytics') }}" class="text-muted">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('kegiatan.laporan.index') }}" class="text-muted">Laporan</a>
            </li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
</div>

@include('_partials/toast')

@php
    // Check edit permission
    $canEdit = auth()->user()->isHima() 
               && $kegiatan->user_id === auth()->id() 
               && in_array($kegiatan->status, ['draft', 'revisi']);
@endphp

<form action="{{ route('kegiatan.laporan.store', $kegiatan) }}" method="POST" enctype="multipart/form-data" id="laporanForm">
@csrf

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Informasi Kegiatan -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                    <h5 class="card-title mb-0">Informasi Kegiatan</h5>
                    <div class="d-flex gap-1 mt-2 mt-sm-0 ps-0 ps-sm-0">
                        <span class="badge bg-{{ $kegiatan->tahapBadge }}">{{ ucfirst($kegiatan->tahap) }}</span>
                        <span class="badge bg-{{ $kegiatan->statusBadge }}">{{ ucfirst($kegiatan->status) }}</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Nama Kegiatan:</strong></div>
                    <div class="col-12 col-sm-8">{{ $kegiatan->nama_kegiatan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Jenis Kegiatan:</strong></div>
                    <div class="col-12 col-sm-8">
                        <span class="badge bg-label-info">{{ $kegiatan->jenisKegiatan->nama ?? '-' }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Deskripsi:</strong></div>
                    <div class="col-12 col-sm-8">{{ $kegiatan->deskripsi_kegiatan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Tempat:</strong></div>
                    <div class="col-12 col-sm-8">{{ $kegiatan->tempat_kegiatan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Tanggal:</strong></div>
                    <div class="col-12 col-sm-8">
                        <span class="d-block d-sm-inline">{{ $kegiatan->tanggal_mulai->format('d M Y') }}</span>
                        <span class="d-block d-sm-inline">s/d {{ $kegiatan->tanggal_akhir->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Jenis Pendanaan:</strong></div>
                    <div class="col-12 col-sm-8">
                        <span class="badge bg-label-primary">{{ $kegiatan->jenisPendanaan->nama ?? '-' }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-4 mb-1 mb-sm-0"><strong>Total Anggaran:</strong></div>
                    <div class="col-12 col-sm-8">
                        @if($kegiatan->total_anggaran)
                        <h5 class="mb-0 text-success">Rp {{ number_format($kegiatan->total_anggaran, 0, ',', '.') }}</h5>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Prodi:</strong></div>
                    <div class="col-sm-8">
                        <span class="badge bg-label-secondary">{{ $kegiatan->prodi->nama_prodi }}</span>
                    </div>
                </div>

                <!-- SK Usulan -->
                @php
                    $skFile = $kegiatan->getSkUsulanFile();
                @endphp

                @if($skFile)
                <div class="row">
                    <div class="col-sm-4"><strong>SK:</strong></div>
                    <div class="col-sm-8">
                        <div class="d-flex flex-column gap-2">
                            <span>{{ $skFile->file_name }}</span>
                            <div class="btn-group w-100 w-sm-auto">
                                <a href="{{ route('kegiatan.sk.preview', $skFile) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bx bx-show me-1"></i> Preview
                                </a>
                                <a href="{{ route('kegiatan.sk.download', $skFile) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="bx bx-download me-1"></i> Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="row">
                    <div class="col-sm-4"><strong>SK:</strong></div>
                    <div class="col-sm-8">
                        <span class="badge bg-label-warning">Belum diunggah</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- File LPJ -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bx bx-file-blank"></i> Dokumen LPJ (Laporan Pertanggungjawaban)
                </h5>
            </div>
            <div class="card-body">
                {{-- Upload Form (hanya tampil jika canEdit) --}}
                @if($canEdit)
                <div class="mb-4">
                    <label for="file" class="form-label">
                        {{ $laporanFile ? 'Upload Ulang File LPJ' : 'Upload File LPJ' }}
                        @if(!$laporanFile)
                        <span class="text-danger">*</span>
                        @endif
                    </label>
                    <input
                        type="file"
                        class="form-control @error('file') is-invalid @enderror"
                        id="file"
                        name="file"
                        accept=".pdf">
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        <ul class="mb-0 ps-3">
                            <li>Format file harus PDF</li>
                            <li>Ukuran maksimal 10 MB</li>
                            <li>File baru akan menggantikan file lama (jika ada)</li>
                        </ul>
                    </div>
                </div>
                @endif

                {{-- Display File yang Sudah Diupload --}}
                @if($laporanFile)
                <div class="mb-3">
                    <label class="form-label fw-bold">File LPJ Saat Ini:</label>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success p-2">
                            <i class="bx bx-file-blank" style="font-size: 1.2rem;"></i>
                        </span>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $laporanFile->file_name }}</div>
                            <small class="text-muted">
                                {{ $laporanFile->fileSizeFormatted }} • 
                                {{ $laporanFile->uploaded_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="btn-group mb-3">
                        <a href="{{ route('kegiatan.laporan.preview', $laporanFile->id) }}" 
                           target="_blank"
                           class="btn btn-primary">
                            <i class="bx bx-show"></i> Preview
                        </a>
                        <a href="{{ route('kegiatan.laporan.download', $laporanFile->id) }}" 
                           class="btn btn-info">
                            <i class="bx bx-download"></i> Download
                        </a>
                        @if($canEdit && $kegiatan->status === 'draft')
                        <button type="button" 
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteLaporanModal">
                            <i class="bx bx-trash"></i> Hapus
                        </button>
                        @endif
                    </div>

                    {{-- Desktop Inline Preview --}}
                    <div class="d-none d-md-block">
                        <iframe
                            src="{{ route('kegiatan.laporan.preview', $laporanFile->id) }}"
                            width="100%"
                            height="600px"
                            style="border: 1px solid #ddd; border-radius: 0.375rem;">
                        </iframe>
                    </div>
                    <div class="alert alert-info d-md-none mb-0">
                        <i class="bx bx-info-circle me-1"></i>
                        Preview tidak tersedia di mobile. Gunakan tombol Preview atau Download.
                    </div>
                </div>
                @else
                <div class="alert alert-warning text-center py-4 mb-0">
                    <i class="bx bx-info-circle bx-lg mb-2"></i>
                    <p class="mb-0"><strong>Belum ada file LPJ yang diupload.</strong></p>
                    @if($canEdit)
                    <small class="text-muted">Gunakan form di atas untuk upload file LPJ.</small>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <!-- History Approval -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bx bx-history"></i> Riwayat Persetujuan Laporan
                </h5>
            </div>
            <div class="card-body">
                @php
                    $laporanHistories = $kegiatan->approvalHistories->where('tahap', 'laporan');
                @endphp

                @if($laporanHistories->count() > 0)
                <div class="timeline">
                    @foreach($laporanHistories->sortByDesc('approved_at') as $history)
                    <div class="timeline-item mb-4">
                        <div class="d-flex align-items-start">
                            <div class="timeline-indicator timeline-indicator-{{ $history->actionBadge }}">
                                <i class='bx bx-{{ $history->action == "disetujui" ? "check" : ($history->action == "revisi" ? "revisi" : "x") }}'></i>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="mb-0">{{ $history->approver->role->display_name }}</h6>
                                    <small class="text-muted">{{ $history->approved_at->format('d M Y H:i') }}</small>
                                </div>
                                <span class="badge bg-{{ $history->actionBadge }} mb-2">
                                    {{ ucfirst($history->action) }}
                                </span>
                                @if($history->comment)
                                <div class="alert alert-secondary mb-0 mt-2">
                                    <small><strong>Komentar:</strong> {{ $history->comment }}</small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="bx bx-info-circle bx-lg mb-2"></i>
                    <p class="text-muted mb-0">Belum ada riwayat persetujuan laporan</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Status Progress -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Status Approval Laporan</h5>
            </div>
            <div class="card-body">
                @php
                // Cek approval histories untuk tahap laporan
                $laporanApprovals = $kegiatan->approvalHistories->where('tahap', 'laporan');
                $laporanApprovedCount = $laporanApprovals->where('action', 'disetujui')->count();
                $laporanDitolak = $laporanApprovals->where('action', 'ditolak')->count() > 0;
                $laporanDitolakHistory = $laporanDitolak ? $laporanApprovals->where('action', 'ditolak')->first() : null;
                $laporanCompleted = $laporanApprovedCount >= 3 && !$laporanDitolak;
                $laporanRevisi = $kegiatan->tahap === 'laporan' && $kegiatan->status === 'revisi';
                $laporanDikirim = $kegiatan->tahap === 'laporan' && $kegiatan->status === 'dikirim';
                $laporanDraft = $kegiatan->tahap === 'laporan' && $kegiatan->status === 'draft';
                @endphp

                @if($laporanDitolak)
                <div class="alert alert-danger">
                    <i class="bx bx-x-circle me-2"></i>
                    <strong>Laporan Ditolak</strong>
                    @if($laporanDitolakHistory)
                    <p class="mb-0 mt-2">
                        Ditolak oleh <strong>{{ $laporanDitolakHistory->approver->role->display_name }}</strong>
                        pada {{ $laporanDitolakHistory->approved_at->format('d M Y H:i') }}
                    </p>
                    @if($laporanDitolakHistory->comment)
                    <div class="alert alert-light mt-2 mb-0">
                        <small><strong>Alasan:</strong> {{ $laporanDitolakHistory->comment }}</small>
                    </div>
                    @endif
                    @else
                    <p class="mb-0 mt-2">Silakan periksa riwayat persetujuan untuk informasi lebih lanjut.</p>
                    @endif
                </div>
                @elseif($laporanCompleted)
                <div class="alert alert-success">
                    <i class="bx bx-check-circle me-2"></i>
                    <strong>Laporan Disetujui!</strong>
                    <p class="mb-0 mt-2">Semua tahap persetujuan laporan telah selesai. Kegiatan telah selesai.</p>
                </div>
                @elseif($laporanRevisi)
                <div class="alert alert-warning">
                    <i class="bx bx-error me-2"></i>
                    <strong>Perlu Revisi</strong>
                    <p class="mb-0 mt-2">Silakan cek komentar dan perbaiki LPJ.</p>
                </div>
                @elseif($laporanDraft)
                <div class="alert alert-secondary">
                    <i class="bx bx-info-circle me-2"></i>
                    <strong>Draft</strong>
                    <p class="mb-0 mt-2">LPJ belum disubmit.</p>
                </div>
                @elseif($laporanDikirim)
                <div class="alert alert-info">
                    <i class="bx bx-time me-2"></i>
                    <strong>Menunggu Persetujuan</strong>
                    <p class="mb-0 mt-2">
                        {{ match($kegiatan->current_approver_role) {
                            'pembina_hima' => 'Pembina Hima',
                            'kaprodi' => 'Kepala Program Studi',
                            'wadek_iii' => 'Wakil Dekan III',
                            default => '-'
                        } }}
                    </p>
                </div>
                @endif

                <!-- Progress Bar -->
                <div class="mt-3">
                    <label class="form-label mb-2">Progress Approval Laporan:</label>
                    @php
                    // Hitung progress berdasarkan approval yang sudah ada untuk tahap laporan
                    if ($laporanDitolak) {
                        $progress = 0; // Ditolak, progress 0
                        $progressColor = 'danger';
                    } elseif ($laporanApprovedCount >= 3) {
                        $progress = 100; // Semua approval selesai
                        $progressColor = 'success';
                    } elseif ($laporanApprovedCount == 2) {
                        $progress = 66; // Pembina + Kaprodi approved, menunggu Wadek
                        $progressColor = 'success';
                    } elseif ($laporanApprovedCount == 1) {
                        $progress = 33; // Pembina approved, menunggu Kaprodi
                        $progressColor = 'success';
                    } elseif ($kegiatan->tahap === 'laporan' && $kegiatan->status === 'dikirim') {
                        $progress = 10; // Sudah submit, menunggu Pembina
                        $progressColor = 'info';
                    } else {
                        $progress = 0; // Draft
                        $progressColor = 'secondary';
                    }
                    @endphp
                    <div class="progress">
                        <div class="progress-bar bg-{{ $progressColor }}" role="progressbar" style="width: {{ $progress }}%"
                             aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $progress }}%
                        </div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        Pembina → Kaprodi → Wadek III
                        @if($laporanApprovedCount > 0)
                        ({{ $laporanApprovedCount }}/3 Approved)
                        @endif
                    </small>
                </div>
            </div>
        </div>

        <!-- Actions untuk Hima -->
        @if(Auth::user()->isHima() && $kegiatan->user_id === Auth::user()->id)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Aksi</h5>
            </div>
            <div class="card-body">
                <!-- Info jika laporan sudah selesai -->
                @if($laporanCompleted && !$laporanDitolak)
                <div class="alert alert-success mb-2">
                    <strong><i class="bx bx-check-circle me-1"></i> Laporan Disetujui!</strong>
                    <p class="mb-2 small">Kegiatan telah selesai. Terima kasih atas partisipasinya.</p>
                </div>
                @elseif($laporanDitolak)
                <div class="alert alert-danger mb-2">
                    <strong><i class="bx bx-x-circle me-1"></i> Laporan Ditolak</strong>
                    <p class="mb-2 small">Silakan periksa komentar reviewer untuk informasi lebih lanjut.</p>
                </div>
                @endif

                <!-- Tombol aksi hanya muncul jika laporan masih bisa diedit (draft/revisi) -->
                @if($canEdit && !$laporanCompleted && !$laporanDitolak)
                    @if($laporanFile)
                    {{-- Simpan & Ajukan Button --}}
                    <button type="button" 
                            class="btn btn-success w-100 mb-2"
                            onclick="submitLaporan()">
                        <i class="bx bx-send me-1"></i> Simpan & Ajukan Laporan
                    </button>
                    @else
                    {{-- Simpan Button (jika file belum diupload) --}}
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bx bx-save me-1"></i> Simpan Perubahan
                    </button>
                    <div class="alert alert-info small mb-2">
                        <i class="bx bx-info-circle me-1"></i>
                        Upload file LPJ terlebih dahulu untuk mengajukan.
                    </div>
                    @endif

                    <hr class="my-3">
                @endif

                <a href="{{ route('kegiatan.laporan.index') }}" class="btn btn-label-secondary w-100">
                    <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
        @endif

        <!-- Actions untuk Approver (Pembina, Kaprodi, Wadek, Super Admin, Admin) -->
        @php
            $isSuperAdmin = Auth::user()->isSuperAdmin();
            $isRegularAdmin = Auth::user()->isRegularAdmin();
            $isSuperAdminOrAdmin = $isSuperAdmin || $isRegularAdmin;
            
            $canApprove = (
                (!Auth::user()->isHima() && $kegiatan->current_approver_role === Auth::user()->role->name) ||
                $isSuperAdminOrAdmin
            ) && $kegiatan->tahap === 'laporan' && $kegiatan->status === 'dikirim';
        @endphp
        
        @if($canApprove)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tindakan Review</h5>
                @if($isSuperAdmin)
                    <small class="text-muted">Anda bertindak sebagai <strong>Wadek III</strong> (Approval Langsung)</small>
                @elseif($isRegularAdmin)
                    @php
                        $currentApproverDisplay = match($kegiatan->current_approver_role) {
                            'pembina_hima' => 'Pembina Hima',
                            'kaprodi' => 'Kaprodi',
                            'wadek_iii' => 'Wadek III',
                            default => 'Approver',
                        };
                    @endphp
                    <small class="text-muted">Anda bertindak sebagai <strong>{{ $currentApproverDisplay }}</strong></small>
                @endif
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                    <i class="bx bx-check me-1"></i> Setujui
                </button>
                <button type="button" class="btn btn-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#RevisiModal">
                    <i class="bx bx-Revisi me-1"></i> Minta Revisi
                </button>
                <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bx bx-x me-1"></i> Tolak
                </button>

                <hr class="my-3">

                <a href="{{ route('kegiatan.laporan.index') }}" class="btn btn-label-secondary w-100">
                    <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
        @endif

        <!-- Tombol Kembali untuk role lain yang hanya view -->
        @if(
            (Auth::user()->isHima() && $kegiatan->user_id !== Auth::user()->id) ||
            (!Auth::user()->isHima() && !$isSuperAdminOrAdmin && $kegiatan->current_approver_role !== Auth::user()->role->name)
        )
        <div class="card">
            <div class="card-body">
                <a href="{{ route('kegiatan.laporan.index') }}" class="btn btn-label-secondary w-100">
                    <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
</form>

<!-- Approval Modals (reuse from main kegiatan) -->
@include('kegiatan._partials.approval-modals')

{{-- Modal: Submit Laporan Confirmation --}}
<div class="modal fade" id="submitLaporanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Submit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>mengajukan Laporan Pertanggungjawaban (LPJ)</strong> ini?</p>
                <p class="text-muted small">Data Anda akan disimpan dan laporan akan diajukan untuk proses persetujuan.</p>
                <p class="text-warning small"><strong>Perhatian:</strong> Setelah diajukan, laporan tidak dapat diubah sampai ada permintaan revisi.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="confirmSubmit()">
                    <i class="bx bx-send me-1"></i> Ya, Simpan & Ajukan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Delete LPJ Confirmation --}}
@if($laporanFile && $canEdit)
<div class="modal fade" id="deleteLaporanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menghapus file LPJ</strong>?</p>
                <p class="text-danger small">File yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('kegiatan.laporan.delete', [$kegiatan, $laporanFile]) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@section('page-script')
<script>
// Submit laporan function
function submitLaporan() {
    // Show modal
    var modal = new bootstrap.Modal(document.getElementById('submitLaporanModal'));
    modal.show();
}

function confirmSubmit() {
    // Add hidden input to indicate submission
    const form = document.getElementById('laporanForm');
    
    // Remove any existing submit indicator
    const existingInput = form.querySelector('input[name="submit_laporan"]');
    if (existingInput) {
        existingInput.remove();
    }
    
    // Add submit indicator
    const submitInput = document.createElement('input');
    submitInput.type = 'hidden';
    submitInput.name = 'submit_laporan';
    submitInput.value = '1';
    form.appendChild(submitInput);
    
    // Close modal and submit form
    var modal = bootstrap.Modal.getInstance(document.getElementById('submitLaporanModal'));
    modal.hide();
    
    // Submit form
    form.submit();
}
</script>
@endsection

@section('page-style')
<style>
.timeline-item {
    position: relative;
    padding-left: 30px;
}
.timeline-indicator {
    position: absolute;
    left: 0;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
.timeline-indicator-success {
    background-color: #28a745;
}
.timeline-indicator-warning {
    background-color: #ffc107;
}
.timeline-indicator-danger {
    background-color: #dc3545;
}
</style>
@endsection
