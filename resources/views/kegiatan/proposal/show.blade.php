@extends('layouts/contentNavbarLayout')

@section('title', 'Proposal & Pendanaan Kegiatan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
    <div class="mb-3 mb-md-0">
        <h4 class="fw-bold text-primary mb-1">
            Proposal & Pendanaan Kegiatan
        </h4>
        <p class="text-muted mb-0">Lengkapi proposal dan rencana anggaran biaya (RAB)</p>
    </div>
    <nav aria-label="breadcrumb" class="d-none d-md-block">
        <ol class="breadcrumb breadcrumb-style1 mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard-analytics') }}" class="text-muted">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('kegiatan.proposal.index') }}" class="text-muted">Proposal & Pendanaan</a>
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

<form action="{{ route('kegiatan.proposal.store', $kegiatan) }}" method="POST" enctype="multipart/form-data" id="proposalForm">
    @csrf
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            
            {{-- ========== SECTION 1: INFORMASI KEGIATAN ========== --}}
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-info-circle me-2"></i>Informasi Kegiatan
                        </h5>
                        <div class="d-flex gap-1">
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
                            <span class="badge bg-label-warning">{{ $kegiatan->jenisPendanaan->nama ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4"><strong>Program Studi:</strong></div>
                        <div class="col-sm-8">
                            <span class="badge bg-label-primary">{{ $kegiatan->prodi->nama_prodi }}</span>
                        </div>
                    </div>
                    
                    {{-- SK (preview inline hanya di tahap usulan) --}}
                    @if($skUsulanFile)
                    <div class="row">
                        <div class="col-sm-4"><strong>SK:</strong></div>
                        <div class="col-sm-8">
                            <div class="d-flex flex-column gap-2">
                                <span>{{ $skUsulanFile->file_name }}</span>
                                <div class="btn-group w-100 w-sm-auto">
                                    <a href="{{ route('kegiatan.sk.preview', $skUsulanFile) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bx bx-show me-1"></i> Preview
                                    </a>
                                    <a href="{{ route('kegiatan.sk.download', $skUsulanFile) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="bx bx-download me-1"></i> Download
                                    </a>
                                </div>
                            </div>
                            
                            {{-- Desktop Inline Preview (hanya tahap usulan) --}}
                            @if($kegiatan->tahap === 'usulan')
                            <div class="mt-3 d-none d-md-block">
                                <embed src="{{ route('kegiatan.sk.preview', $skUsulanFile) }}" 
                                       type="application/pdf" 
                                       width="100%" 
                                       height="400">
                            </div>
                            @endif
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

            {{-- ========== SECTION 2: RENCANA ANGGARAN ========== --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-money me-2"></i>Rencana Anggaran
                    </h5>
                </div>
                <div class="card-body">
                    @if($canEdit)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_dana_diajukan" class="form-label">
                                Total Dana Diajukan <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" 
                                       class="form-control @error('total_dana_diajukan') is-invalid @enderror" 
                                       id="total_dana_diajukan_display" 
                                       value="{{ old('total_dana_diajukan', $kegiatan->total_dana_diajukan ? number_format($kegiatan->total_dana_diajukan, 0, ',', '.') : '') }}"
                                       placeholder="0">
                                <input type="hidden" 
                                       name="total_dana_diajukan" 
                                       id="total_dana_diajukan">
                            </div>
                            @error('total_dana_diajukan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Masukkan total dana yang diajukan sesuai RAB</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="catatan_anggaran" class="form-label">Catatan Anggaran</label>
                        <textarea class="form-control @error('catatan_anggaran') is-invalid @enderror" 
                                  id="catatan_anggaran" 
                                  name="catatan_anggaran" 
                                  rows="4"
                                  placeholder="Tambahkan catatan atau penjelasan terkait rencana anggaran (opsional)">{{ old('catatan_anggaran', $kegiatan->catatan_anggaran) }}</textarea>
                        @error('catatan_anggaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @else
                    {{-- Read-only view untuk non-editor --}}
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td width="200"><strong>Total Dana Diajukan</strong></td>
                                    <td>
                                        @if($kegiatan->total_dana_diajukan)
                                            <span class="badge bg-label-success fs-6">
                                                Rp {{ number_format($kegiatan->total_dana_diajukan, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-muted">Belum diisi</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($kegiatan->catatan_anggaran)
                                <tr>
                                    <td><strong>Catatan Anggaran</strong></td>
                                    <td>{{ $kegiatan->catatan_anggaran }}</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ========== SECTION 3: DOKUMEN PROPOSAL ========== --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-file me-2"></i>Dokumen Proposal
                    </h5>
                </div>
                <div class="card-body">
                    @if($proposalFile)
                    {{-- File sudah ada --}}
                    <div class="alert alert-success d-flex align-items-center mb-3">
                        <i class="bx bx-check-circle fs-4 me-2"></i>
                        <div class="flex-grow-1">
                            <strong>File Proposal Ter-upload</strong>
                            <p class="mb-0 small">{{ $proposalFile->file_name }} 
                                ({{ number_format($proposalFile->file_size / 1024, 2) }} KB)</p>
                        </div>
                    </div>
                    
                    <div class="btn-group btn-group-sm mb-3">
                        <a href="{{ route('kegiatan.proposal.preview', $proposalFile) }}" 
                           target="_blank" 
                           class="btn btn-primary">
                            <i class="bx bx-show"></i> Preview
                        </a>
                        <a href="{{ route('kegiatan.proposal.download', $proposalFile) }}" 
                           class="btn btn-info">
                            <i class="bx bx-download"></i> Download
                        </a>
                        @if($canEdit && $kegiatan->status === 'draft')
                        <button type="button" 
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteProposalModal">
                            <i class="bx bx-trash"></i> Hapus
                        </button>
                        @endif
                    </div>
                    
                    {{-- Desktop Inline Preview --}}
                    <div class="d-none d-md-block">
                        <embed src="{{ route('kegiatan.proposal.preview', $proposalFile) }}" 
                               type="application/pdf" 
                               width="100%" 
                               height="600">
                    </div>
                    
                    @if($canEdit)
                    {{-- Option to replace file --}}
                    <div class="mt-3">
                        <hr>
                        <label class="form-label">Ganti File Proposal</label>
                        <input type="file" 
                               class="form-control @error('file_proposal') is-invalid @enderror" 
                               name="file_proposal"
                               accept=".pdf">
                        @error('file_proposal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">PDF, max 10MB. Kosongkan jika tidak ingin mengganti.</small>
                    </div>
                    @endif
                    
                    @else
                    {{-- Belum ada file --}}
                    @if($canEdit)
                    <div class="alert alert-warning">
                        <i class="bx bx-info-circle me-1"></i>
                        File proposal belum di-upload. Silakan upload file PDF proposal kegiatan.
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_proposal" class="form-label">
                            Upload File Proposal <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control @error('file_proposal') is-invalid @enderror" 
                               id="file_proposal"
                               name="file_proposal"
                               accept=".pdf">
                        @error('file_proposal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: PDF, Ukuran max: 10MB</small>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-1"></i>
                        File proposal belum tersedia.
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            {{-- ========== SECTION 4: DOKUMEN RAB ========== --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-spreadsheet me-2"></i>Dokumen RAB (Rencana Anggaran Biaya)
                    </h5>
                </div>
                <div class="card-body">
                    @if($rabFile)
                    {{-- File sudah ada --}}
                    <div class="alert alert-success d-flex align-items-center mb-3">
                        <i class="bx bx-check-circle fs-4 me-2"></i>
                        <div class="flex-grow-1">
                            <strong>File RAB Ter-upload</strong>
                            <p class="mb-0 small">{{ $rabFile->file_name }} 
                                ({{ number_format($rabFile->file_size / 1024, 2) }} KB)</p>
                        </div>
                    </div>
                    
                    <div class="btn-group btn-group-sm mb-3">
                        @if($rabFile->file_type === 'application/pdf')
                        <a href="{{ route('kegiatan.rab.preview', $rabFile) }}" 
                           target="_blank" 
                           class="btn btn-primary">
                            <i class="bx bx-show"></i> Preview
                        </a>
                        @endif
                        <a href="{{ route('kegiatan.rab.download', $rabFile) }}" 
                           class="btn btn-info">
                            <i class="bx bx-download"></i> Download
                        </a>
                        @if($canEdit && $kegiatan->status === 'draft')
                        <button type="button" 
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteRabModal">
                            <i class="bx bx-trash"></i> Hapus
                        </button>
                        @endif
                    </div>
                    
                    {{-- Preview untuk PDF, info untuk Excel --}}
                    @if($rabFile->file_type === 'application/pdf')
                    <div class="d-none d-md-block">
                        <embed src="{{ route('kegiatan.rab.preview', $rabFile) }}" 
                               type="application/pdf" 
                               width="100%" 
                               height="600">
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-1"></i>
                        File Excel tidak dapat ditampilkan preview. Silakan download untuk melihat isinya.
                    </div>
                    @endif
                    
                    @if($canEdit)
                    {{-- Option to replace file --}}
                    <div class="mt-3">
                        <hr>
                        <label class="form-label">Ganti File RAB</label>
                        <input type="file" 
                               class="form-control @error('file_rab') is-invalid @enderror" 
                               name="file_rab"
                               accept=".pdf,.xlsx,.xls">
                        @error('file_rab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">PDF atau Excel (.xlsx/.xls), max 10MB. Kosongkan jika tidak ingin mengganti.</small>
                    </div>
                    @endif
                    
                    @else
                    {{-- Belum ada file --}}
                    @if($canEdit)
                    <div class="alert alert-warning">
                        <i class="bx bx-info-circle me-1"></i>
                        File RAB belum di-upload. Silakan upload file RAB dalam format PDF atau Excel.
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_rab" class="form-label">
                            Upload File RAB <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control @error('file_rab') is-invalid @enderror" 
                               id="file_rab"
                               name="file_rab"
                               accept=".pdf,.xlsx,.xls">
                        @error('file_rab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: PDF atau Excel (.xlsx/.xls), Ukuran max: 10MB</small>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-1"></i>
                        File RAB belum tersedia.
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            {{-- ========== SECTION 5: RIWAYAT PERSETUJUAN ========== --}}
            @php
                $proposalHistories = $kegiatan->approvalHistories->where('tahap', 'proposal');
            @endphp
            
            @if($proposalHistories->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-history"></i> Riwayat Persetujuan Proposal
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($proposalHistories->sortByDesc('approved_at') as $history)
                        <div class="timeline-item mb-4">
                            <div class="d-flex align-items-start">
                                <div class="timeline-indicator timeline-indicator-{{ $history->actionBadge }}">
                                    <i class='bx bx-{{ $history->action == "disetujui" ? "check" : ($history->action == "revisi" ? "edit" : "x") }}'></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="mb-0">{{ $history->approver->name }}</h6>
                                        <small class="text-muted">{{ $history->approved_at->format('d M Y H:i') }}</small>
                                    </div>
                                    <span class="badge bg-{{ $history->actionBadge }} mb-2">
                                        {{ ucfirst($history->action) }}
                                    </span>
                                    @php
                                        $comment = trim($history->komentar_revisi ?? $history->comment ?? '');
                                    @endphp
                                    @if(!empty($comment) && strlen($comment) > 1)
                                    <div class="alert alert-secondary mb-0 mt-2">
                                        <small><strong>Komentar:</strong> {{ $comment }}</small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-history"></i> Riwayat Persetujuan Proposal
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center text-muted py-4">
                        <i class="bx bx-info-circle bx-lg mb-2"></i>
                        <p class="text-muted mb-0">Belum ada riwayat persetujuan proposal</p>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ========== RIGHT SIDEBAR: STATUS & ACTIONS ========== --}}
        <div class="col-lg-4">
            {{-- Status Approval Card --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Status Approval</h5>
                </div>
                <div class="card-body">
                    @php
                    $proposalApprovals = $kegiatan->approvalHistories->where('tahap', 'proposal');
                    $proposalDisetujuiCount = $proposalApprovals->where('action', 'disetujui')->count();
                    $proposalCompleted = $proposalDisetujuiCount >= 3 || $kegiatan->tahap !== 'proposal';
                    $proposalDitolak = $proposalApprovals->where('action', 'ditolak')->count() > 0;
                    $proposalDitolakHistory = $proposalDitolak ? $proposalApprovals->where('action', 'ditolak')->first() : null;
                    $proposalRevisi = $proposalApprovals->where('action', 'revisi')->count() > 0 &&
                                      $kegiatan->tahap === 'proposal' &&
                                      $kegiatan->status === 'revisi';
                    $proposalRevisiHistory = $proposalRevisi ? $proposalApprovals->where('action', 'revisi')->sortByDesc('approved_at')->first() : null;
                    @endphp
                    
                    @if($proposalCompleted && $kegiatan->tahap !== 'proposal')
                    <div class="alert alert-success">
                        <i class="bx bx-check-circle me-2"></i>
                        <strong>Proposal Disetujui!</strong>
                        <p class="mb-0 mt-2">Semua tahap persetujuan proposal telah selesai. Kegiatan telah masuk tahap {{ ucfirst($kegiatan->tahap) }}.</p>
                    </div>
                    @elseif($kegiatan->current_approver_role === 'completed' && $kegiatan->tahap === 'proposal')
                    <div class="alert alert-success">
                        <i class="bx bx-check-circle me-2"></i>
                        <strong>Proposal Disetujui!</strong>
                        <p class="mb-0 mt-2">Semua tahap persetujuan proposal telah selesai.</p>
                    </div>
                    @elseif($proposalDitolak)
                    <div class="alert alert-danger">
                        <i class="bx bx-x-circle me-2"></i>
                        <strong>Proposal Ditolak</strong>
                        @if($proposalDitolakHistory)
                        <p class="mb-0 mt-2">
                            Ditolak oleh <strong>{{ $proposalDitolakHistory->approver->role->display_name }}</strong>
                            pada {{ $proposalDitolakHistory->approved_at->format('d M Y H:i') }}
                        </p>
                        @if($proposalDitolakHistory->comment)
                        <div class="alert alert-light mt-2 mb-0">
                            <small><strong>Alasan:</strong> {{ $proposalDitolakHistory->comment }}</small>
                        </div>
                        @endif
                        @endif
                    </div>
                    @elseif($proposalRevisi)
                    <div class="alert alert-warning">
                        <i class="bx bx-error me-2"></i>
                        <strong>Perlu Revisi</strong>
                        <p class="mb-0 mt-2">Silakan cek komentar dan perbaiki proposal.</p>
                    </div>
                    @elseif($kegiatan->status === 'draft' && $kegiatan->tahap === 'proposal')
                    <div class="alert alert-secondary">
                        <i class="bx bx-info-circle me-2"></i>
                        <strong>Draft</strong>
                        <p class="mb-0 mt-2">Proposal belum disubmit.</p>
                    </div>
                    @elseif($kegiatan->status === 'dikirim' && $kegiatan->tahap === 'proposal')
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
                    @else
                    <div class="alert alert-info">
                        <i class="bx bx-time me-2"></i>
                        <strong>Sedang Diproses</strong>
                        <p class="mb-0 mt-2">Proposal sedang dalam proses persetujuan.</p>
                    </div>
                    @endif
                    
                    {{-- Progress Bar --}}
                    <div class="mt-3">
                        <label class="form-label mb-2">Progress Approval Proposal:</label>
                        @php
                        // Hitung progress berdasarkan approval yang sudah ada untuk tahap proposal
                        $proposalApprovals = $kegiatan->approvalHistories->where('tahap', 'proposal')->where('action', 'disetujui');
                        $disetujuiCount = $proposalApprovals->count();

                        if ($disetujuiCount >= 3 || $kegiatan->tahap !== 'proposal') {
                            $progress = 100; // Semua approval selesai atau sudah pindah tahap
                        } elseif ($disetujuiCount == 2) {
                            $progress = 66; // Pembina + Kaprodi approved, menunggu Wadek
                        } elseif ($disetujuiCount == 1) {
                            $progress = 33; // Pembina approved, menunggu Kaprodi
                        } elseif ($kegiatan->status === 'dikirim') {
                            $progress = 10; // Sudah submit, menunggu Pembina
                        } else {
                            $progress = 0; // Draft
                        }
                        @endphp
                        <div class="progress">
                            <div class="progress-bar bg-success" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $progress }}%">
                                {{ $progress }}%
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            Pembina → Kaprodi → Wadek III
                            @if($disetujuiCount > 0)
                            ({{ $disetujuiCount }}/3 Disetujui)
                            @endif
                        </small>
                    </div>
                </div>
            </div>
            
            {{-- Actions untuk Hima --}}
            @if($canEdit)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    @if($proposalFile && $rabFile)
                    {{-- Simpan & Ajukan Button --}}
                    <button type="button" 
                            class="btn btn-success w-100 mb-2"
                            onclick="submitProposal()">
                        <i class="bx bx-send me-1"></i> Simpan & Ajukan Proposal
                    </button>
                    @else
                    {{-- Simpan Button (jika file belum lengkap) --}}
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bx bx-save me-1"></i> Simpan Perubahan
                    </button>
                    <div class="alert alert-info small mb-2">
                        <i class="bx bx-info-circle me-1"></i>
                        Upload file Proposal dan RAB terlebih dahulu untuk mengajukan.
                    </div>
                    @endif
                    
                    {{-- Kembali Button --}}
                    <a href="{{ route('kegiatan.proposal.index') }}" class="btn btn-label-secondary w-100">
                        <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
            @endif
            
            {{-- Actions untuk Approver --}}
            @php
                $isSuperAdmin = Auth::user()->isSuperAdmin();
                $isRegularAdmin = Auth::user()->isRegularAdmin();
                $isSuperAdminOrAdmin = $isSuperAdmin || $isRegularAdmin;
                
                $canApprove = (
                    (!Auth::user()->isHima() && $kegiatan->current_approver_role === Auth::user()->role->name) ||
                    $isSuperAdminOrAdmin
                ) && $kegiatan->status === 'dikirim' && $kegiatan->tahap === 'proposal';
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
                    <!-- Approve Button -->
                    <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="bx bx-check me-1"></i> Setujui
                    </button>

                    <!-- Revisi Button -->
                    <button type="button" class="btn btn-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#revisiModal">
                        <i class="bx bx-edit me-1"></i> Minta Revisi
                    </button>

                    <!-- Reject Button -->
                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bx bx-x me-1"></i> Tolak
                    </button>

                    <hr class="my-3">

                    <a href=\"{{ route('kegiatan.proposal.index') }}\" class=\"btn btn-label-secondary w-100\">
                        <i class=\"bx bx-arrow-back me-1\"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
            @endif
            
            {{-- Tombol Kembali untuk role lain yang hanya view --}}
            @if(!$canEdit && !$canApprove)
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('kegiatan.proposal.index') }}" class="btn btn-label-secondary w-100">
                        <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</form>

{{-- ========== MODALS ========== --}}

{{-- Modal: Submit Proposal Confirmation --}}
<div class="modal fade" id="submitProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Submit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>mengajukan Proposal dan RAB</strong> ini?</p>
                <p class="text-muted small">Data Anda akan disimpan dan proposal akan diajukan untuk proses persetujuan.</p>
                <p class="text-warning small"><strong>Perhatian:</strong> Setelah diajukan, proposal tidak dapat diubah sampai ada permintaan revisi.</p>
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

{{-- Modal: Delete Proposal Confirmation --}}
@if($proposalFile && $canEdit)
<div class="modal fade" id="deleteProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menghapus file Proposal</strong>?</p>
                <p class="text-danger small">File yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('kegiatan.proposal.delete', [$kegiatan, $proposalFile]) }}" method="POST" class="d-inline">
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

{{-- Modal: Delete RAB Confirmation --}}
@if($rabFile && $canEdit)
<div class="modal fade" id="deleteRabModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menghapus file RAB</strong>?</p>
                <p class="text-danger small">File yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('kegiatan.rab.delete', [$kegiatan, $rabFile]) }}" method="POST" class="d-inline">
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

{{-- ========== APPROVAL MODALS ========== --}}

{{-- Modal: Approve Proposal --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('kegiatan.approve', $kegiatan) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Setujui Proposal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin ingin menyetujui proposal kegiatan ini?</p>
                    <div class="mb-3">
                        <label class="form-label">Komentar (Opsional)</label>
                        <textarea class="form-control" name="comment" rows="3"
                                  placeholder="Tambahkan komentar jika diperlukan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Ya, Setujui</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Revisi Proposal --}}
<div class="modal fade" id="revisiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('kegiatan.revisi', $kegiatan) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Minta Revisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Komentar Revisi <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="komentar_revisi" rows="4" required
                                  placeholder="Jelaskan bagian yang perlu direvisi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Kirim Revisi</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Reject Proposal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('kegiatan.tolak', $kegiatan) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Tolak Proposal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>Perhatian!</strong> Tindakan ini akan menolak proposal kegiatan secara permanen.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="comment" rows="4" required
                                  placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Tolak Proposal</button>
                </div>
            </div>
        </form>
    </div>
</div>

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

@section('page-script')
<script>
// Submit proposal function
function submitProposal() {
    // Show modal
    var modal = new bootstrap.Modal(document.getElementById('submitProposalModal'));
    modal.show();
}

function confirmSubmit() {
    // Add hidden input to indicate submission
    const form = document.getElementById('proposalForm');
    
    // Remove any existing submit indicator
    const existingInput = form.querySelector('input[name="submit_proposal"]');
    if (existingInput) {
        existingInput.remove();
    }
    
    // Add submit indicator
    const submitInput = document.createElement('input');
    submitInput.type = 'hidden';
    submitInput.name = 'submit_proposal';
    submitInput.value = '1';
    form.appendChild(submitInput);
    
    // Close modal and submit form
    var modal = bootstrap.Modal.getInstance(document.getElementById('submitProposalModal'));
    modal.hide();
    
    // Submit form
    form.submit();
}

document.addEventListener('DOMContentLoaded', function() {
    const displayInput = document.getElementById('total_dana_diajukan_display');
    const hiddenInput = document.getElementById('total_dana_diajukan');
    
    if (displayInput && hiddenInput) {
        // Format angka dengan pemisah ribuan (titik)
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        // Hapus format dan ambil angka murni
        function unformatNumber(str) {
            return str.replace(/\./g, '');
        }
        
        // Set initial value untuk hidden input
        if (displayInput.value) {
            hiddenInput.value = unformatNumber(displayInput.value);
        }
        
        // Format saat user mengetik
        displayInput.addEventListener('input', function(e) {
            let value = e.target.value;
            
            // Hapus karakter non-digit
            value = value.replace(/[^\d]/g, '');
            
            // Update hidden input dengan nilai asli (tanpa format)
            hiddenInput.value = value;
            
            // Format display dengan pemisah ribuan
            if (value) {
                e.target.value = formatNumber(value);
            } else {
                e.target.value = '';
            }
        });
        
        // Validasi hanya angka
        displayInput.addEventListener('keypress', function(e) {
            if (!/[\d]/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete' && e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') {
                e.preventDefault();
            }
        });
    }
});
</script>
@endsection
