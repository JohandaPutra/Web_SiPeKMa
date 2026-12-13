<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\KegiatanFile;
use App\Models\ApprovalHistory;
use App\Exports\KegiatanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Rap2hpoutre\FastExcel\FastExcel;

class KegiatanController extends Controller
{
    /**
     * Display riwayat kegiatan (all stages).
     */
    public function riwayat()
    {
        $user = Auth::user();

        // Base query dengan eager loading
        $query = Kegiatan::with(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver', 'files']);

        // Filter berdasarkan role
        if ($user->isSuperAdmin() || $user->isRegularAdmin()) {
            // Super Admin dan Admin melihat SEMUA kegiatan dari SEMUA prodi
            // Tidak ada filter prodi_id
        } elseif ($user->isHima() || $user->isPembina() || $user->isKaprodi()) {
            // Hima, Pembina, dan Kaprodi melihat semua kegiatan di prodi mereka
            $query->where('prodi_id', $user->prodi_id);
        } elseif ($user->isWadek()) {
            // Wadek III melihat semua kegiatan dari semua prodi
            // Tidak ada filter prodi_id
        } else {
            $kegiatans = collect();
            $prodis = collect();
            return view('kegiatan.riwayat.index', compact('kegiatans', 'prodis'));
        }

        // Filter berdasarkan request
        if (request('search')) {
            $query->where('nama_kegiatan', 'like', '%' . request('search') . '%');
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('tahap')) {
            $query->where('tahap', request('tahap'));
        }

        // Urutkan berdasarkan terbaru
        $query->latest();

        // Handle pagination
        $perPage = request('per_page', 10);
        if ($perPage === 'all') {
            $kegiatans = $query->get();
        } else {
            $kegiatans = $query->paginate((int)$perPage)->appends(request()->query());
        }

        return view('kegiatan.riwayat.index', compact('kegiatans'));
    }

    /**
     * Display detail riwayat kegiatan.
     */
    public function showRiwayat(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Validasi akses - Hima, Pembina, Kaprodi hanya bisa lihat kegiatan di prodi mereka
        if ($user->isHima() || $user->isPembina() || $user->isKaprodi()) {
            if ($kegiatan->prodi_id !== $user->prodi_id) {
                abort(403, 'Unauthorized');
            }
        }
        // Wadek III bisa lihat semua

        // Load semua relasi
        $kegiatan->load(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver', 'files']);

        // Group approval histories by tahap
        $approvalsByTahap = $kegiatan->approvalHistories->groupBy('tahap');

        // Get files by tahap (gunakan field 'tahap' bukan 'file_type')
        $proposalFile = $kegiatan->files->where('tahap', 'proposal')->first();
        $rabFile = $kegiatan->files->where('tahap', 'pendanaan')->first();
        $laporanFile = $kegiatan->files->where('tahap', 'laporan')->first();

        return view('kegiatan.riwayat.show', compact('kegiatan', 'approvalsByTahap', 'proposalFile', 'rabFile', 'laporanFile'));
    }

    /**
     * Display a listing of the resource (Usulan only).
     * PENTING: Hanya tampilkan usulan yang BELUM selesai disetujui
     * Usulan yang sudah disetujui penuh akan pindah ke tahap proposal (otomatis)
     */
    public function index()
    {
        $user = Auth::user();

        // Base query - HANYA usulan yang belum selesai
        // Exclude: ditolak DAN disetujui (sudah pindah ke proposal)
        $query = Kegiatan::with(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver'])
            ->where('tahap', 'usulan')
            ->whereNotIn('status', ['ditolak', 'disetujui']) // Yang disetujui sudah pindah tahap
            ->whereDoesntHave('approvalHistories', function($q) {
                $q->where('action', 'ditolak');
            });

        // Filter kegiatan tahap usulan saja
        if ($user->isSuperAdmin() || $user->isRegularAdmin()) {
            // Super Admin dan Admin melihat SEMUA usulan dari SEMUA prodi yang masih dalam proses
            // No additional filter needed
        } elseif ($user->isHima()) {
            // Hima melihat usulan yang dia buat (draft, dikirim, revisi)
            $query->where('user_id', $user->id);
        } elseif ($user->isPembina()) {
            // Pembina melihat usulan prodi mereka yang sudah disubmit (tidak termasuk draft)
            $query->where('prodi_id', $user->prodi_id)
                ->whereIn('status', ['dikirim', 'revisi']);
        } elseif ($user->isKaprodi()) {
            // Kaprodi melihat usulan prodi mereka yang sudah disetujui pembina (menunggu approval kaprodi)
            $query->where('prodi_id', $user->prodi_id)
                ->where('status', 'dikirim')
                ->whereHas('approvalHistories', function($q) {
                    $q->where('approver_role', 'pembina_hima')
                      ->where('tahap', 'usulan')
                      ->where('action', 'disetujui');
                });
        } elseif ($user->isWadek()) {
            // Wadek melihat usulan yang sudah disetujui kaprodi (menunggu approval wadek)
            $query->where('status', 'dikirim')
                ->whereHas('approvalHistories', function($q) {
                    $q->where('approver_role', 'kaprodi')
                      ->where('tahap', 'usulan')
                      ->where('action', 'disetujui');
                });
        } else {
            $kegiatans = collect();
            return view('kegiatan.index', compact('kegiatans'));
        }

        // Apply ordering
        $query->latest();

        // Handle pagination
        $perPage = request('per_page', 10);
        if ($perPage === 'all') {
            $kegiatans = $query->get();
        } else {
            $kegiatans = $query->paginate((int)$perPage)->appends(request()->query());
        }

        return view('kegiatan.index', compact('kegiatans'));
    }

    /**
     * Display a listing of proposals only.
     * PENTING: Hanya tampilkan proposal yang BELUM selesai disetujui
     * Proposal yang sudah disetujui penuh akan pindah ke tahap pendanaan (otomatis)
     */
    public function indexProposal()
    {
        $user = Auth::user();

        // Base query - HANYA proposal yang belum selesai
        // Exclude: ditolak DAN disetujui (sudah pindah ke pendanaan)
        $query = Kegiatan::with(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver', 'files'])
            ->where('tahap', 'proposal')
            ->whereNotIn('status', ['ditolak', 'disetujui']) // Yang disetujui sudah pindah tahap
            ->whereDoesntHave('approvalHistories', function($q) {
                $q->where('action', 'ditolak');
            });

        // Filter kegiatan tahap proposal berdasarkan role dan visibility
        if ($user->isSuperAdmin() || $user->isRegularAdmin()) {
            // Super Admin dan Admin melihat SEMUA proposal dari SEMUA prodi yang masih dalam proses
            // No additional filter needed
        } elseif ($user->isHima()) {
            // Hima melihat semua proposal yang dia buat (draft, dikirim, revisi)
            $query->where('user_id', $user->id);
        } elseif ($user->isPembina()) {
            // Pembina melihat proposal prodi mereka yang sudah disubmit (tidak termasuk draft)
            $query->where('prodi_id', $user->prodi_id)
                ->whereIn('status', ['dikirim', 'revisi']);
        } elseif ($user->isKaprodi()) {
            // Kaprodi melihat proposal yang sudah disetujui Pembina (menunggu approval kaprodi)
            $query->where('prodi_id', $user->prodi_id)
                ->where('status', 'dikirim')
                ->whereHas('approvalHistories', function($q) {
                    $q->where('approver_role', 'pembina_hima')
                      ->where('tahap', 'proposal')
                      ->where('action', 'disetujui');
                });
        } elseif ($user->isWadek()) {
            // Wadek melihat proposal yang sudah disetujui Kaprodi (menunggu approval wadek)
            $query->where('status', 'dikirim')
                ->whereHas('approvalHistories', function($q) {
                    $q->where('approver_role', 'kaprodi')
                      ->where('tahap', 'proposal')
                      ->where('action', 'disetujui');
                });
        } else {
            $kegiatans = collect();
            return view('kegiatan.proposal.index', compact('kegiatans'));
        }

        // Apply ordering
        $query->latest();

        // Handle pagination
        $perPage = request('per_page', 10);
        if ($perPage === 'all') {
            $kegiatans = $query->get();
        } else {
            $kegiatans = $query->paginate((int)$perPage)->appends(request()->query());
        }

        return view('kegiatan.proposal.index', compact('kegiatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Hanya Hima yang bisa create
        if (!Auth::user()->isHima()) {
            abort(403, 'Hanya Hima yang dapat membuat usulan kegiatan.');
        }

        $jenisKegiatans = \App\Models\JenisKegiatan::where('is_active', true)->get();
        $jenisPendanaans = \App\Models\JenisPendanaan::where('is_active', true)->get();

        return view('kegiatan.create', compact('jenisKegiatans', 'jenisPendanaans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->isHima()) {
            return redirect()->back()->with('error', 'Hanya Hima yang dapat membuat usulan kegiatan.');
        }

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi_kegiatan' => 'required|string',
            'jenis_kegiatan_id' => 'required|exists:jenis_kegiatans,id',
            'tempat_kegiatan' => 'required|string|max:255',
            'jenis_pendanaan_id' => 'required|exists:jenis_pendanaans,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        try {
            $kegiatan = Kegiatan::create([
                'user_id' => $user->id,
                'prodi_id' => $user->prodi_id,
                'nama_kegiatan' => $request->nama_kegiatan,
                'deskripsi_kegiatan' => $request->deskripsi_kegiatan,
                'jenis_kegiatan_id' => $request->jenis_kegiatan_id,
                'tempat_kegiatan' => $request->tempat_kegiatan,
                'jenis_pendanaan_id' => $request->jenis_pendanaan_id,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_akhir' => $request->tanggal_akhir,
                'tahap' => 'usulan',
                'status' => 'draft',
                'current_approver_role' => null,
            ]);

            // Upload file SK
            if ($request->hasFile('file_sk')) {
                $file = $request->file('file_sk');
                $originalName = $file->getClientOriginalName();
                $fileName = $kegiatan->id . '_sk_' . time() . '.pdf';
                $filePath = $file->storeAs('sk_usulan', $fileName, 'public');

                KegiatanFile::create([
                    'kegiatan_id' => $kegiatan->id,
                    'tahap' => 'sk_usulan',
                    'file_name' => $originalName,
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getClientMimeType(),
                    'uploaded_by' => $user->id,
                    'uploaded_at' => now(),
                ]);
            }

            return redirect()->route('kegiatan.index')
                ->with('success', 'Usulan kegiatan berhasil dibuat. Silakan submit untuk proses persetujuan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Super Admin dan Admin memiliki akses penuh
        if (!$user->isSuperAdmin() && !$user->isRegularAdmin()) {
            // Check permission untuk role lain
            if ($user->isHima() && $kegiatan->user_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses ke kegiatan ini.');
            }

            if (($user->isPembina() || $user->isKaprodi()) && $kegiatan->prodi_id !== $user->prodi_id) {
                abort(403, 'Anda tidak memiliki akses ke kegiatan ini.');
            }
        }

        $kegiatan->load(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver.role']);

        return view('kegiatan.show', compact('kegiatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Hanya Hima pemilik yang bisa edit, dan hanya saat draft atau revision
        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit kegiatan ini.');
        }

        if (!in_array($kegiatan->status, ['draft', 'revisi'])) {
            return redirect()->route('kegiatan.show', $kegiatan)
                ->with('error', 'Kegiatan tidak dapat diedit karena sudah dalam proses persetujuan.');
        }

        $jenisKegiatans = \App\Models\JenisKegiatan::where('is_active', true)->get();
        $jenisPendanaans = \App\Models\JenisPendanaan::where('is_active', true)->get();

        return view('kegiatan.edit', compact('kegiatan', 'jenisKegiatans', 'jenisPendanaans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $user = Auth::user();

        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit kegiatan ini.');
        }

        if (!in_array($kegiatan->status, ['draft', 'revisi'])) {
            return redirect()->route('kegiatan.show', $kegiatan)
                ->with('error', 'Kegiatan tidak dapat diedit karena sudah dalam proses persetujuan.');
        }

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi_kegiatan' => 'required|string',
            'jenis_kegiatan_id' => 'required|exists:jenis_kegiatans,id',
            'tempat_kegiatan' => 'required|string|max:255',
            'jenis_pendanaan_id' => 'required|exists:jenis_pendanaans,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'file_sk' => 'nullable|mimes:pdf|max:5120', // Opsional untuk replace
        ], [
            'file_sk.mimes' => 'SK harus berformat PDF',
            'file_sk.max' => 'Ukuran SK maksimal 5MB',
        ]);

        try {
            // Cek jika ada file SK baru untuk replace
            if ($request->hasFile('file_sk')) {
                // Hanya bisa update SK di tahap usulan
                if ($kegiatan->tahap !== 'usulan') {
                    return redirect()->back()->with('error', 'SK hanya dapat diubah pada tahap usulan.');
                }

                // Hapus file lama jika ada
                $oldSkFile = $kegiatan->getSkUsulanFile();
                if ($oldSkFile) {
                    if (Storage::disk('public')->exists($oldSkFile->file_path)) {
                        Storage::disk('public')->delete($oldSkFile->file_path);
                    }
                    $oldSkFile->delete();
                }

                // Upload file baru
                $file = $request->file('file_sk');
                $originalName = $file->getClientOriginalName();
                $fileName = $kegiatan->id . '_sk_' . time() . '.pdf';
                $filePath = $file->storeAs('sk_usulan', $fileName, 'public');

                KegiatanFile::create([
                    'kegiatan_id' => $kegiatan->id,
                    'tahap' => 'sk_usulan',
                    'file_name' => $originalName,
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getClientMimeType(),
                    'uploaded_by' => $user->id,
                    'uploaded_at' => now(),
                ]);
            }

            $kegiatan->update([
                'nama_kegiatan' => $request->nama_kegiatan,
                'deskripsi_kegiatan' => $request->deskripsi_kegiatan,
                'jenis_kegiatan_id' => $request->jenis_kegiatan_id,
                'tempat_kegiatan' => $request->tempat_kegiatan,
                'jenis_pendanaan_id' => $request->jenis_pendanaan_id,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_akhir' => $request->tanggal_akhir,
            ]);

            return redirect()->route('kegiatan.show', $kegiatan)
                ->with('success', 'Usulan kegiatan berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengupdate data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Hanya Hima pemilik yang bisa delete, dan hanya saat draft
        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus kegiatan ini.');
        }

        if ($kegiatan->status !== 'draft') {
            return redirect()->back()->with('error', 'Kegiatan tidak dapat dihapus karena sudah dalam proses persetujuan.');
        }

        try {
            $kegiatan->delete();
            return redirect()->route('kegiatan.index')
                ->with('success', 'Usulan kegiatan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Submit kegiatan untuk proses approval
     */
    public function submit(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        if (!in_array($kegiatan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Kegiatan sudah disubmit.');
        }

        // Jika status revision, current_approver_role sudah di-set (tetap ke yang request revision)
        // Jika draft baru, mulai dari pembina_hima
        $updateData = ['status' => 'dikirim'];

        if ($kegiatan->status === 'draft') {
            // Submit pertama kali, mulai dari pembina
            $updateData['current_approver_role'] = 'pembina_hima';
            $message = 'Usulan kegiatan berhasil disubmit. Menunggu persetujuan Pembina Hima.';
        } else {
            // Re-submit setelah revisi, kembali ke approver yang meminta revisi
            $approverName = match($kegiatan->current_approver_role) {
                'pembina_hima' => 'Pembina Hima',
                'kaprodi' => 'Kaprodi',
                'wadek_iii' => 'Wadek III',
                default => 'Approver',
            };
            $message = "Usulan kegiatan berhasil disubmit ulang. Menunggu persetujuan {$approverName}.";
        }

        $kegiatan->update($updateData);

        return redirect()->route('kegiatan.show', $kegiatan)->with('success', $message);
    }

    /**
     * Menyetujui kegiatan dan memajukan workflow approval
     * 
     * Workflow approval bertahap:
     * 1. Pembina Hima → approve first (setelah Hima submit)
     * 2. Kaprodi → approve second (setelah Pembina approve)
     * 3. Wadek III → approve final (setelah Kaprodi approve)
     * 
     * Setelah approval terakhir (Wadek III):
     * - Usulan approved → pindah ke tahap Proposal (status: draft)
     * - Proposal approved → pindah ke tahap Pendanaan (status: draft)
     * - Pendanaan approved → pindah ke tahap Laporan (status: draft)
     * - Laporan approved → workflow selesai (status: disetujui)
     * 
     * Special access:
     * - Super Admin: dapat approve as Wadek III (bypass hierarchy)
     * - Regular Admin: dapat approve as current_approver_role
     * - Wadek III: dapat approve semua prodi
     * 
     * @param Request $request - Optional comment untuk approval
     * @param Kegiatan $kegiatan - Kegiatan yang akan disetujui
     * @return RedirectResponse
     */
    public function approve(Request $request, Kegiatan $kegiatan)
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        // Super Admin dan Regular Admin memiliki akses full tanpa pembatasan prodi/role
        $isSuperAdminOrAdmin = $user->isSuperAdmin() || $user->isRegularAdmin();

        // Check if user has permission to approve
        if (!$isSuperAdminOrAdmin && $kegiatan->current_approver_role !== $userRole) {
            return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk menyetujui kegiatan ini saat ini.');
        }

        // Check prodi access (except Wadek, Super Admin, and Admin)
        if (!$isSuperAdminOrAdmin && !$user->isWadek() && $kegiatan->prodi_id !== $user->prodi_id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke kegiatan prodi ini.');
        }

        try {
            // Tentukan effective role untuk approval
            // Super Admin bypass sebagai 'wadek_iii' (langsung completed)
            // Admin biasa mengikuti current_approver_role atau role mereka
            $effectiveRole = $userRole;
            
            if ($user->isSuperAdmin()) {
                // Super Admin selalu bertindak sebagai Wadek III (approval terakhir)
                $effectiveRole = 'wadek_iii';
            } elseif ($user->isRegularAdmin()) {
                // Admin menggunakan current_approver_role yang sedang menunggu
                // Jika tidak ada current_approver_role, gunakan pembina_hima sebagai default
                $effectiveRole = $kegiatan->current_approver_role ?? 'pembina_hima';
            }
            
            // Record approval history
            ApprovalHistory::create([
                'kegiatan_id' => $kegiatan->id,
                'approver_user_id' => $user->id,
                'approver_role' => $effectiveRole,
                'tahap' => $kegiatan->tahap,
                'action' => 'disetujui',
                'comment' => $request->comment,
                'approved_at' => now(),
            ]);

            // Determine next approver berdasarkan effective role
            $nextApprover = match($effectiveRole) {
                'pembina_hima' => 'kaprodi',
                'kaprodi' => 'wadek_iii',
                'wadek_iii' => 'completed',
                default => null,
            };

            // Update kegiatan status
            if ($nextApprover === 'completed') {
                // Wadek III approve = approval selesai, LANGSUNG pindah ke tahap berikutnya
                $currentTahap = $kegiatan->tahap;

                $nextTahap = match($currentTahap) {
                    'usulan' => 'proposal',
                    'proposal' => 'pendanaan',
                    'pendanaan' => 'laporan',
                    'laporan' => 'laporan', // Tahap terakhir tetap di laporan
                    default => $currentTahap,
                };

                // Status: 'disetujui' jika laporan selesai, 'draft' untuk tahap lainnya pindah
                $newStatus = ($currentTahap === 'laporan') ? 'disetujui' : 'draft';

                // current_approver_role: 'completed' jika laporan selesai, null untuk tahap lainnya
                $newApproverRole = ($currentTahap === 'laporan') ? 'completed' : null;

                $kegiatan->update([
                    'tahap' => $nextTahap,
                    'status' => $newStatus,
                    'current_approver_role' => $newApproverRole,
                ]);

                $tahapName = match($currentTahap) {
                    'usulan' => 'Usulan',
                    'proposal' => 'Proposal',
                    'pendanaan' => 'Pendanaan',
                    'laporan' => 'Laporan',
                    default => 'Kegiatan',
                };

                $nextTahapName = match($nextTahap) {
                    'proposal' => 'Proposal',
                    'pendanaan' => 'Pendanaan',
                    'laporan' => 'Laporan',
                    default => '',
                };

                if ($currentTahap === 'laporan') {
                    $message = "Kegiatan telah selesai dan disetujui sepenuhnya!";
                } else {
                    $message = "{$tahapName} telah disetujui! Kegiatan otomatis pindah ke tahap {$nextTahapName}. Silakan lengkapi dokumen tahap {$nextTahapName}.";
                }
            } else {
                $kegiatan->update([
                    'current_approver_role' => $nextApprover,
                ]);
                $nextApproverName = match($nextApprover) {
                    'kaprodi' => 'Kaprodi',
                    'wadek_iii' => 'Wadek III',
                    default => 'Unknown',
                };

                $tahapName = match($kegiatan->tahap) {
                    'usulan' => 'Usulan',
                    'proposal' => 'Proposal',
                    'pendanaan' => 'Pendanaan',
                    'laporan' => 'Laporan',
                    default => 'Kegiatan',
                };

                $message = "{$tahapName} berhasil disetujui. Menunggu persetujuan {$nextApproverName}.";
            }

            // Redirect berdasarkan tahap - kembali ke index untuk Wadek/Admin/Super Admin, show untuk approver lain
            if ($userRole === 'wadek_iii' || $isSuperAdminOrAdmin) {
                // Wadek III, Admin, Super Admin kembali ke index tahap yang baru saja disetujui (SEBELUM pindah tahap)
                $redirectTahap = match($currentTahap ?? $kegiatan->tahap) {
                    'usulan' => 'kegiatan.index',
                    'proposal' => 'kegiatan.proposal.index',
                    'pendanaan' => 'kegiatan.proposal.index',
                    'laporan' => 'kegiatan.index',
                    default => 'kegiatan.index',
                };
                return redirect()->route($redirectTahap)->with('success', $message);
            } else {
                // Pembina/Kaprodi tetap ke show page sesuai tahap
                $redirectRoute = match($kegiatan->tahap) {
                    'usulan' => 'kegiatan.show',
                    'proposal' => 'kegiatan.proposal.show',
                    'pendanaan' => 'kegiatan.proposal.show',
                    'laporan' => 'kegiatan.laporan.show',
                    default => 'kegiatan.show',
                };
                return redirect()->route($redirectRoute, $kegiatan)->with('success', $message);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyetujui kegiatan: ' . $e->getMessage());
        }
    }

    /**
     * Meminta revisi kegiatan dan mengembalikan ke Hima untuk perbaikan
     * 
     * Workflow revisi:
     * 1. Approver (Pembina/Kaprodi/Wadek) minta revisi dengan comment wajib
     * 2. Status kegiatan berubah menjadi 'revisi'
     * 3. current_approver_role tetap sama (akan kembali ke approver yang sama setelah re-submit)
     * 4. Hima dapat edit dan re-submit usulan/upload ulang file
     * 
     * Setelah Hima re-submit:
     * - Status berubah ke 'dikirim'
     * - Approval kembali ke approver yang minta revisi
     * - History approval tersimpan dengan action 'revisi'
     * 
     * Special access: Super Admin dan Regular Admin dapat request revisi tanpa pembatasan
     * 
     * @param Request $request - Wajib ada 'comment' field untuk alasan revisi
     * @param Kegiatan $kegiatan - Kegiatan yang diminta revisi
     * @return RedirectResponse
     */
    public function revisi(Request $request, Kegiatan $kegiatan)
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        // Validasi: terima 'komentar_revisi' (dari proposal/laporan) atau 'comment' (dari usulan)
        $request->validate([
            'komentar_revisi' => 'nullable|string',
            'comment' => 'nullable|string',
        ]);

        // Pastikan minimal salah satu field ada
        if (empty($request->komentar_revisi) && empty($request->comment)) {
            return redirect()->back()->with('error', 'Komentar revisi wajib diisi.');
        }

        // Super Admin dan Admin dapat meminta revisi tanpa pembatasan
        $isSuperAdminOrAdmin = $user->isSuperAdmin() || $user->isRegularAdmin();

        // Check if user has permission
        if (!$isSuperAdminOrAdmin && $kegiatan->current_approver_role !== $userRole) {
            return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk meminta revisi saat ini.');
        }

        // Check prodi access (except Wadek, Super Admin, and Admin)
        if (!$isSuperAdminOrAdmin && !$user->isWadek() && $kegiatan->prodi_id !== $user->prodi_id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke kegiatan prodi ini.');
        }

        try {
            // Tentukan effective role untuk revisi
            $effectiveRole = $userRole;
            
            if ($user->isSuperAdmin()) {
                // Super Admin selalu bertindak sebagai Wadek III
                $effectiveRole = 'wadek_iii';
            } elseif ($user->isRegularAdmin()) {
                // Admin menggunakan current_approver_role yang sedang menunggu
                $effectiveRole = $kegiatan->current_approver_role ?? 'pembina_hima';
            }
            
            // Prioritaskan komentar_revisi (untuk proposal/laporan), fallback ke comment (untuk usulan)
            $komentarRevisi = $request->komentar_revisi ?? $request->comment;
            
            // Record approval history
            ApprovalHistory::create([
                'kegiatan_id' => $kegiatan->id,
                'approver_user_id' => $user->id,
                'approver_role' => $effectiveRole,
                'tahap' => $kegiatan->tahap,
                'action' => 'revisi',
                'comment' => $komentarRevisi,
                'komentar_revisi' => $komentarRevisi,
                'approved_at' => now(),
            ]);

            // Update kegiatan status - kembali ke Hima untuk revisi
            // current_approver_role tetap sama (akan kembali ke role yang request revision)
            $kegiatan->update([
                'status' => 'revisi',
            ]);

            // Redirect ke halaman sesuai tahap kegiatan
            $redirectRoute = match($kegiatan->tahap) {
                'usulan' => 'kegiatan.show',
                'proposal' => 'kegiatan.proposal.show',
                'pendanaan' => 'kegiatan.proposal.show',
                'laporan' => 'kegiatan.laporan.show',
                default => 'kegiatan.show',
            };

            return redirect()->route($redirectRoute, $kegiatan)
                ->with('success', 'Permintaan revisi berhasil dikirim ke Hima.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal meminta revisi: ' . $e->getMessage());
        }
    }

    /**
     * Menolak kegiatan secara permanen (tidak dapat dilanjutkan)
     * 
     * Workflow penolakan:
     * 1. Approver (Pembina/Kaprodi/Wadek) tolak dengan comment wajib
     * 2. Status kegiatan berubah menjadi 'ditolak' (final state)
     * 3. Kegiatan tidak dapat di-edit atau di-submit ulang
     * 4. History tersimpan dengan action 'ditolak' dan alasan penolakan
     * 
     * Perbedaan dengan revisi:
     * - Tolak: Final rejection, tidak bisa dilanjutkan
     * - Revisi: Request perbaikan, masih bisa diperbaiki dan di-submit ulang
     * 
     * Use case penolakan:
     * - Kegiatan tidak sesuai dengan kebijakan kampus
     * - Anggaran terlalu besar dan tidak realistis
     * - Kegiatan melanggar peraturan
     * 
     * Special access: Super Admin dan Regular Admin dapat tolak tanpa pembatasan
     * 
     * @param Request $request - Wajib ada 'comment' field untuk alasan penolakan
     * @param Kegiatan $kegiatan - Kegiatan yang ditolak
     * @return RedirectResponse
     */
    public function tolak(Request $request, Kegiatan $kegiatan)
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        $request->validate([
            'comment' => 'required|string',
        ]);

        // Super Admin dan Admin dapat menolak tanpa pembatasan
        $isSuperAdminOrAdmin = $user->isSuperAdmin() || $user->isRegularAdmin();

        // Check if user has permission
        if (!$isSuperAdminOrAdmin && $kegiatan->current_approver_role !== $userRole) {
            return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk menolak kegiatan ini saat ini.');
        }

        // Check prodi access (except Wadek, Super Admin, and Admin)
        if (!$isSuperAdminOrAdmin && !$user->isWadek() && $kegiatan->prodi_id !== $user->prodi_id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke kegiatan prodi ini.');
        }

        try {
            // Tentukan effective role untuk penolakan
            $effectiveRole = $userRole;
            
            if ($user->isSuperAdmin()) {
                // Super Admin selalu bertindak sebagai Wadek III
                $effectiveRole = 'wadek_iii';
            } elseif ($user->isRegularAdmin()) {
                // Admin menggunakan current_approver_role yang sedang menunggu
                $effectiveRole = $kegiatan->current_approver_role ?? 'pembina_hima';
            }
            
            // Record approval history
            ApprovalHistory::create([
                'kegiatan_id' => $kegiatan->id,
                'approver_user_id' => $user->id,
                'approver_role' => $effectiveRole,
                'tahap' => $kegiatan->tahap,
                'action' => 'ditolak',
                'comment' => $request->comment,
                'approved_at' => now(),
            ]);

            // Update kegiatan status
            $kegiatan->update([
                'status' => 'ditolak',
            ]);

            // Redirect ke halaman sesuai tahap kegiatan
            $redirectRoute = match($kegiatan->tahap) {
                'usulan' => 'kegiatan.show',
                'proposal' => 'kegiatan.proposal.show',
                'pendanaan' => 'kegiatan.proposal.show',
                'laporan' => 'kegiatan.laporan.show',
                default => 'kegiatan.show',
            };

            return redirect()->route($redirectRoute, $kegiatan)
                ->with('success', 'Kegiatan telah ditolak.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menolak kegiatan: ' . $e->getMessage());
        }
    }

    /**
     * Show unified proposal & RAB detail page with file viewer
     * 
     * Halaman unified yang menggabungkan proposal dan RAB:
     * - Informasi Kegiatan (readonly)
     * - Rencana Anggaran (input form untuk total_dana_diajukan & catatan_anggaran)
     * - Dokumen Proposal (file upload/display)
     * - Dokumen RAB (file upload/display)
     * - Komentar & Revisi (jika ada revisi)
     * - Riwayat Persetujuan
     */
    public function showProposal(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Check access - Super Admin dan Admin memiliki akses penuh
        if (!$user->isSuperAdmin() && !$user->isRegularAdmin()) {
            if ($user->isHima() && $kegiatan->user_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses ke kegiatan ini.');
            }

            if (!$user->isWadek() && !$user->isHima() && $kegiatan->prodi_id !== $user->prodi_id) {
                abort(403, 'Anda tidak memiliki akses ke kegiatan prodi ini.');
            }
        }

        // Load relationships
        $kegiatan->load(['jenisKegiatan', 'jenisPendanaan', 'user', 'prodi', 'approvalHistories.approver']);

        // Get proposal file
        $proposalFile = $kegiatan->getProposalFile();
        
        // Get RAB file
        $rabFile = $kegiatan->getRabFile();
        
        // Get SK Usulan file
        $skUsulanFile = $kegiatan->getSkUsulanFile();
        
        // Get latest revision if any
        $latestRevision = $kegiatan->getLatestRevision();

        return view('kegiatan.proposal.show', compact('kegiatan', 'proposalFile', 'rabFile', 'skUsulanFile', 'latestRevision'));
    }

    /**
     * Store/update proposal and RAB data (unified)
     * 
     * Handles:
     * 1. Budget input (total_dana_diajukan, catatan_anggaran)
     * 2. Proposal file upload (PDF, max 10MB)
     * 3. RAB file upload (PDF/Excel, max 10MB)
     * 4. Tanggapan Hima untuk revisi (jika ada)
     * 
     * Workflow:
     * - Hima upload file PDF proposal (max 10MB)
     * - Hima upload file PDF/Excel RAB (max 10MB)
     * - File disimpan ke storage/app/public/proposals/ dan storage/app/public/rab/
     * - Nama file: {kegiatan_id}_{type}_{timestamp}.{ext}
     * - Record disimpan ke kegiatan_files table
     * 
     * Security checks:
     * - Hanya Hima pemilik kegiatan yang bisa upload
     * - Status harus 'draft' atau 'revisi'
     * - File type restricted to PDF (proposal) dan PDF/Excel (RAB)
     * 
     * Re-upload scenario (revisi):
     * - File lama dihapus dari storage
     * - Record lama dihapus dari database
     * - File baru disimpan dengan nama baru
     * 
     * Catatan: Status TIDAK berubah saat save draft
     * - Save draft = simpan saja, belum submit
     * - Hima harus klik tombol 'Submit' untuk mulai approval
     */
    public function storeProposal(Request $request, Kegiatan $kegiatan)
    {
        $user = Auth::user();

        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Validasi input
        $rules = [
            'total_dana_diajukan' => 'nullable|numeric|min:0',
            'catatan_anggaran' => 'nullable|string',
            'file_proposal' => 'nullable|mimes:pdf|max:10240', // 10MB max
            'file_rab' => 'nullable|mimes:pdf,xlsx,xls|max:10240', // 10MB max
            'tanggapan_hima' => 'nullable|string', // Tanggapan untuk revisi
        ];

        $messages = [
            'total_dana_diajukan.numeric' => 'Total dana harus berupa angka.',
            'total_dana_diajukan.min' => 'Total dana tidak boleh negatif.',
            'file_proposal.mimes' => 'File proposal harus berformat PDF.',
            'file_proposal.max' => 'Ukuran file proposal maksimal 10MB.',
            'file_rab.mimes' => 'File RAB harus berformat PDF, Excel (.xlsx/.xls).',
            'file_rab.max' => 'Ukuran file RAB maksimal 10MB.',
        ];

        $request->validate($rules, $messages);

        try {
            // Update budget fields
            $kegiatan->update([
                'total_dana_diajukan' => $request->total_dana_diajukan,
                'catatan_anggaran' => $request->catatan_anggaran,
            ]);

            // Handle Proposal file upload
            if ($request->hasFile('file_proposal')) {
                $file = $request->file('file_proposal');
                $originalName = $file->getClientOriginalName();
                $fileName = $kegiatan->id . '_proposal_' . time() . '.pdf';
                $filePath = $file->storeAs('proposals', $fileName, 'public');

                // Jika revisi, hapus file lama
                if ($kegiatan->tahap === 'proposal' && $kegiatan->status === 'revisi') {
                    $oldFile = $kegiatan->getProposalFile();
                    if ($oldFile && Storage::disk('public')->exists($oldFile->file_path)) {
                        Storage::disk('public')->delete($oldFile->file_path);
                        $oldFile->delete();
                    }
                }

                // Create file record
                KegiatanFile::create([
                    'kegiatan_id' => $kegiatan->id,
                    'tahap' => 'proposal',
                    'file_name' => $originalName,
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getClientMimeType(),
                    'uploaded_by' => $user->id,
                    'uploaded_at' => now(),
                ]);
            }

            // Handle RAB file upload
            if ($request->hasFile('file_rab')) {
                $file = $request->file('file_rab');
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName = $kegiatan->id . '_rab_' . time() . '.' . $extension;
                $filePath = $file->storeAs('rab', $fileName, 'public');

                // Jika revisi, hapus file lama
                if ($kegiatan->tahap === 'proposal' && $kegiatan->status === 'revisi') {
                    $oldFile = $kegiatan->getRabFile();
                    if ($oldFile && Storage::disk('public')->exists($oldFile->file_path)) {
                        Storage::disk('public')->delete($oldFile->file_path);
                        $oldFile->delete();
                    }
                }

                // Create file record (note: tahap='pendanaan' untuk backward compatibility dengan existing data)
                KegiatanFile::create([
                    'kegiatan_id' => $kegiatan->id,
                    'tahap' => 'pendanaan',
                    'file_name' => $originalName,
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getClientMimeType(),
                    'uploaded_by' => $user->id,
                    'uploaded_at' => now(),
                ]);
            }

            // Handle tanggapan hima untuk revisi
            if ($request->filled('tanggapan_hima')) {
                $latestRevision = $kegiatan->getLatestRevision();
                if ($latestRevision) {
                    $latestRevision->update([
                        'tanggapan_hima' => $request->tanggapan_hima,
                    ]);
                }
            }

            // Check if user wants to submit after saving
            if ($request->has('submit_proposal') && $request->submit_proposal == '1') {
                // Validate that both files exist
                $proposalFile = $kegiatan->getProposalFile();
                $rabFile = $kegiatan->getRabFile();
                
                if (!$proposalFile || !$rabFile) {
                    return redirect()->route('kegiatan.proposal.show', $kegiatan)
                        ->with('error', 'Data berhasil disimpan, namun kedua file (Proposal dan RAB) harus diupload sebelum dapat diajukan.');
                }
                
                // Submit proposal
                $updateData = ['status' => 'dikirim'];

                if ($kegiatan->status === 'draft') {
                    $updateData['current_approver_role'] = 'pembina_hima';
                    $message = 'Data berhasil disimpan dan proposal telah diajukan. Menunggu persetujuan Pembina Hima.';
                } else {
                    // Re-submit setelah revisi
                    $approverName = match ($kegiatan->current_approver_role) {
                        'pembina_hima' => 'Pembina Hima',
                        'kaprodi' => 'Kaprodi',
                        'wadek_iii' => 'Wadek III',
                        default => 'Approver',
                    };
                    $message = "Data berhasil disimpan dan proposal telah diajukan ulang. Menunggu persetujuan {$approverName}.";
                }

                $kegiatan->update($updateData);

                return redirect()->route('kegiatan.proposal.show', $kegiatan)
                    ->with('success', $message);
            }

            return redirect()->route('kegiatan.proposal.show', $kegiatan)
                ->with('success', 'Data proposal dan RAB berhasil disimpan! Silakan upload file jika belum, kemudian ajukan untuk proses persetujuan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Submit proposal and RAB for approval
     * 
     * Validates that both proposal and RAB files have been uploaded before allowing submission.
     * Once submitted, status changes to 'dikirim' and enters approval workflow.
     */
    public function submitProposal(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        if ($kegiatan->tahap !== 'proposal' || !in_array($kegiatan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Proposal tidak dapat disubmit.');
        }

        // Check if both proposal and RAB files exist
        $proposalFile = $kegiatan->getProposalFile();
        $rabFile = $kegiatan->getRabFile();
        
        if (!$proposalFile) {
            return redirect()->back()->with('error', 'Harap upload file proposal terlebih dahulu.');
        }
        
        if (!$rabFile) {
            return redirect()->back()->with('error', 'Harap upload file RAB (Rencana Anggaran Biaya) terlebih dahulu.');
        }

        // Logic sama seperti submit usulan
        $updateData = ['status' => 'dikirim'];

        if ($kegiatan->status === 'draft') {
            $updateData['current_approver_role'] = 'pembina_hima';
            $message = 'Proposal dan RAB berhasil disubmit. Menunggu persetujuan Pembina Hima.';
        } else {
            // Re-submit setelah revisi
            $approverName = match ($kegiatan->current_approver_role) {
                'pembina_hima' => 'Pembina Hima',
                'kaprodi' => 'Kaprodi',
                'wadek_iii' => 'Wadek III',
                default => 'Approver',
            };
            $message = "Proposal dan RAB berhasil disubmit ulang. Menunggu persetujuan {$approverName}.";
        }

        $kegiatan->update($updateData);

        return redirect()->route('kegiatan.proposal.show', $kegiatan)->with('success', $message);
    }

    /**
     * Delete proposal file
     */
    public function deleteProposal(Kegiatan $kegiatan, KegiatanFile $file)
    {
        $user = Auth::user();

        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        if ($kegiatan->tahap !== 'proposal' || $kegiatan->status !== 'draft') {
            return redirect()->back()->with('error', 'File tidak dapat dihapus karena sudah dalam proses persetujuan.');
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }

            // Delete record
            $file->delete();

            // Tidak reset tahap, tetap di proposal dengan status draft
            // User bisa upload lagi atau kegiatan tetap di tahap proposal

            return redirect()->route('kegiatan.proposal.show', $kegiatan)
                ->with('success', 'File proposal berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }

    /**
     * Delete RAB file
     */
    public function deleteRab(Kegiatan $kegiatan, KegiatanFile $file)
    {
        $user = Auth::user();

        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        if ($kegiatan->tahap !== 'proposal' || $kegiatan->status !== 'draft') {
            return redirect()->back()->with('error', 'File tidak dapat dihapus karena sudah dalam proses persetujuan.');
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }

            // Delete record
            $file->delete();

            return redirect()->route('kegiatan.proposal.show', $kegiatan)
                ->with('success', 'File RAB berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }

    /**
     * Download RAB file
     */
    public function downloadRab(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Preview RAB file (PDF only)
     */
    public function previewRab(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        // Only PDF can be previewed inline, Excel files should be downloaded
        if ($file->file_type === 'application/pdf') {
            return Storage::disk('public')->response($file->file_path);
        }

        // For non-PDF (Excel), redirect to download
        return $this->downloadRab($file);
    }

    // ==================== PENDANAAN KEGIATAN ====================
    // NOTE: Pendanaan (RAB) telah digabung dengan Proposal dalam satu halaman unified.
    // Lihat methods: showProposal(), storeProposal(), submitProposal()
    // RAB file operations: deleteRab(), downloadRab(), previewRab()
    // Semua method pendanaan yang lama (index, show, upload, store, submit, delete) telah dihapus.

    /**
     * Display a listing of laporan only.
     * PENTING: Hanya tampilkan laporan yang BELUM selesai disetujui
     * Laporan yang sudah disetujui penuh (status=disetujui) tidak ditampilkan di list, hanya di riwayat
     */
    public function indexLaporan()
    {
        $user = Auth::user();

        // Base query - HANYA laporan yang belum selesai
        // Exclude: ditolak DAN disetujui (completed)
        $query = Kegiatan::with(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver', 'files'])
            ->where('tahap', 'laporan')
            ->whereNotIn('status', ['ditolak', 'disetujui']) // Yang disetujui sudah completed
            ->whereDoesntHave('approvalHistories', function($q) {
                $q->where('action', 'ditolak');
            });

        // Filter kegiatan tahap laporan berdasarkan role dan visibility
        if ($user->isSuperAdmin() || $user->isRegularAdmin()) {
            // Super Admin dan Admin melihat SEMUA laporan dari SEMUA prodi yang masih dalam proses
            // No additional filter needed
        } elseif ($user->isHima()) {
            // Hima melihat laporan yang dia buat (draft, dikirim, revisi)
            $query->where('user_id', $user->id);
        } elseif ($user->isPembina()) {
            // Pembina melihat laporan prodi mereka yang sudah disubmit (tidak termasuk draft)
            $query->where('prodi_id', $user->prodi_id)
                ->whereIn('status', ['dikirim', 'revisi']);
        } elseif ($user->isKaprodi()) {
            // Kaprodi melihat laporan yang sudah disetujui Pembina (menunggu approval kaprodi)
            $query->where('prodi_id', $user->prodi_id)
                ->where('status', 'dikirim')
                ->whereHas('approvalHistories', function($q) {
                    $q->where('approver_role', 'pembina_hima')
                      ->where('tahap', 'laporan')
                      ->where('action', 'disetujui');
                });
        } elseif ($user->isWadek()) {
            // Wadek melihat laporan yang sudah disetujui Kaprodi (menunggu approval wadek)
            $query->where('status', 'dikirim')
                ->whereHas('approvalHistories', function($q) {
                    $q->where('approver_role', 'kaprodi')
                      ->where('tahap', 'laporan')
                      ->where('action', 'disetujui');
                });
        } else {
            $kegiatans = collect();
            return view('kegiatan.laporan.index', compact('kegiatans'));
        }

        // Apply ordering
        $query->latest();

        // Handle pagination
        $perPage = request('per_page', 10);
        if ($perPage === 'all') {
            $kegiatans = $query->get();
        } else {
            $kegiatans = $query->paginate((int)$perPage)->appends(request()->query());
        }

        return view('kegiatan.laporan.index', compact('kegiatans'));
    }

    /**
     * Display the specified laporan.
     */
    public function showLaporan(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Check access - Super Admin dan Admin memiliki akses penuh
        if (!$user->isSuperAdmin() && !$user->isRegularAdmin()) {
            if ($user->isHima() && $kegiatan->user_id !== $user->id) {
                return redirect()->route('kegiatan.laporan.index')->with('error', 'Anda tidak memiliki akses ke laporan ini.');
            }

            if (!$user->isWadek() && !$user->isHima() && $kegiatan->prodi_id !== $user->prodi_id) {
                return redirect()->route('kegiatan.laporan.index')->with('error', 'Anda tidak memiliki akses ke laporan prodi ini.');
            }
        }

        // Load relationships
        $kegiatan->load(['user', 'prodi', 'jenisKegiatan', 'jenisPendanaan', 'approvalHistories.approver.role', 'files']);

        // Get laporan file
        $laporanFile = $kegiatan->getFileByTahap('laporan');

        return view('kegiatan.laporan.show', compact('kegiatan', 'laporanFile'));
    }

    /**
     * Show form to upload laporan.
     */
    /**
     * Upload laporan form (deprecated, redirect to show)
     */
    public function uploadLaporanForm(Kegiatan $kegiatan)
    {
        // Redirect to show page (upload form is now integrated in show page)
        return redirect()->route('kegiatan.laporan.show', $kegiatan)
            ->with('info', 'Upload file LPJ langsung di halaman detail.');
    }

    /**
     * Store laporan file.
     */
    public function storeLaporan(Request $request, Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Validate ownership
        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Validate status
        if (!in_array($kegiatan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Laporan tidak dapat diupload karena sudah dalam proses persetujuan.');
        }

        // Check if file is being uploaded
        $hasFile = $request->hasFile('file');
        $existingFile = $kegiatan->getFileByTahap('laporan');

        // Validate file only if provided
        if ($hasFile) {
            $request->validate([
                'file' => 'required|file|mimes:pdf|max:10240', // 10MB max
            ], [
                'file.required' => 'File LPJ wajib diupload.',
                'file.mimes' => 'File harus berformat PDF.',
                'file.max' => 'Ukuran file maksimal 10MB.',
            ]);
        }

        try {
            // Only process file if uploaded
            if ($hasFile) {
                // Delete old file if exists
                $oldFile = $existingFile;
                if ($oldFile) {
                    if (Storage::disk('public')->exists($oldFile->file_path)) {
                        Storage::disk('public')->delete($oldFile->file_path);
                    }
                    $oldFile->delete();
                }

                // Store new file
                $file = $request->file('file');
                $filename = 'LPJ_' . $kegiatan->id . '_' . time() . '.pdf';
                $path = $file->storeAs('laporan', $filename, 'public');

                // Save to database
                KegiatanFile::create([
                    'kegiatan_id' => $kegiatan->id,
                    'tahap' => 'laporan',
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'uploaded_by' => $user->id,
                ]);
            }

            // Check if user wants to submit after saving
            if ($request->has('submit_laporan') && $request->submit_laporan == '1') {
                // Validate that file exists
                $laporanFile = $kegiatan->getFileByTahap('laporan');
                
                if (!$laporanFile) {
                    return redirect()->route('kegiatan.laporan.show', $kegiatan)
                        ->with('error', 'Data berhasil disimpan, namun file LPJ harus diupload sebelum dapat diajukan.');
                }
                
                // Submit laporan
                $updateData = ['status' => 'dikirim'];

                if ($kegiatan->status === 'draft') {
                    $updateData['current_approver_role'] = 'pembina_hima';
                    $message = 'File LPJ berhasil disimpan dan laporan telah diajukan. Menunggu persetujuan Pembina Hima.';
                } else {
                    // Re-submit setelah revisi
                    $approverName = match ($kegiatan->current_approver_role) {
                        'pembina_hima' => 'Pembina Hima',
                        'kaprodi' => 'Kaprodi',
                        'wadek_iii' => 'Wadek III',
                        default => 'Approver',
                    };
                    $message = "File LPJ berhasil disimpan dan laporan telah diajukan ulang. Menunggu persetujuan {$approverName}.";
                }

                $kegiatan->update($updateData);

                return redirect()->route('kegiatan.laporan.show', $kegiatan)
                    ->with('success', $message);
            }

            // Status tidak perlu diubah saat upload
            // Status tetap 'draft' atau 'revisi' sampai user klik Submit

            return redirect()->route('kegiatan.laporan.show', $kegiatan)
                ->with('success', 'File LPJ berhasil diupload. Silakan ajukan untuk proses persetujuan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupload file: ' . $e->getMessage());
        }
    }

    /**
     * Submit laporan for approval.
     */
    public function submitLaporan(Kegiatan $kegiatan)
    {
        $user = Auth::user();

        // Validate ownership
        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Check if file exists
        $laporanFile = $kegiatan->getFileByTahap('laporan');
        if (!$laporanFile) {
            return redirect()->back()->with('error', 'Silakan upload file LPJ terlebih dahulu.');
        }

        // Validate status - allow draft or revision
        if (!in_array($kegiatan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Laporan sudah disubmit.');
        }

        try {
            $updateData = ['status' => 'dikirim'];

            if ($kegiatan->status === 'draft') {
                $updateData['current_approver_role'] = 'pembina_hima';
                $message = 'Laporan berhasil disubmit untuk persetujuan Pembina Hima.';
            } else {
                // Re-submit setelah revisi, current_approver_role tetap sama
                $approverName = match ($kegiatan->current_approver_role) {
                    'pembina_hima' => 'Pembina Hima',
                    'kaprodi' => 'Kaprodi',
                    'wadek_iii' => 'Wadek III',
                    default => 'Approver',
                };
                $message = "Laporan berhasil disubmit ulang. Menunggu persetujuan {$approverName}.";
            }

            $kegiatan->update($updateData);

            return redirect()->route('kegiatan.laporan.show', $kegiatan)
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal submit laporan: ' . $e->getMessage());
        }
    }

    /**
     * Delete laporan file.
     */
    public function deleteLaporan(Kegiatan $kegiatan, KegiatanFile $file)
    {
        $user = Auth::user();

        // Validate ownership
        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Validate file belongs to kegiatan
        if ($file->kegiatan_id !== $kegiatan->id || $file->tahap !== 'laporan') {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        if ($kegiatan->tahap !== 'laporan' || $kegiatan->status !== 'draft') {
            return redirect()->back()->with('error', 'File tidak dapat dihapus karena sudah dalam proses persetujuan.');
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }

            // Delete record
            $file->delete();

            return redirect()->route('kegiatan.laporan.show', $kegiatan)
                ->with('success', 'File LPJ berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }

    /**
     * Export data kegiatan ke Excel (.xlsx) atau CSV
     * 
     * Features:
     * - Filter by: search, status, tahap, prodi, jenis kegiatan, jenis pendanaan, date range
     * - Format: XLSX (default) atau CSV
     * - Filename: kegiatan_YYYY-MM-DD_HHmmss.xlsx/csv
     * 
     * Data yang di-export:
     * - No urut
     * - Nama kegiatan
     * - Status & Tahap
     * - Prodi
     * - Jenis kegiatan & pendanaan
     * - Tanggal kegiatan
     * - Total anggaran
     * - Pengaju (Hima)
     * 
     * Access control:
     * - Handled by KegiatanExport class (filter by user role & prodi)
     * - Super Admin/Wadek: semua data
     * - Pembina/Kaprodi: data prodi mereka
     * - Hima: data mereka sendiri
     * 
     * @param Request $request - Query params untuk filtering + export_type (xlsx/csv)
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request)
    {
        // Cek ZipArchive availability untuk Excel export
        $type = $request->get('export_type', 'xlsx');
        if ($type === 'xlsx' && !class_exists('ZipArchive')) {
            return back()->with('error', 'Extension ZIP tidak aktif. Gunakan export CSV atau aktifkan extension zip di php.ini');
        }

        $filters = $request->only([
            'search',
            'status',
            'tahap',
            'prodi_id',
            'jenis_kegiatan_id',
            'jenis_pendanaan_id',
            'date_from',
            'date_to'
        ]);

        $filename = 'kegiatan_' . date('Y-m-d_His');

        // Get filtered data dengan chunk untuk performance
        $exporter = new KegiatanExport($filters);
        
        // Map data dengan generator untuk memory efficiency
        $data = function() use ($exporter) {
            $kegiatans = $exporter->collection();
            $index = 0;
            foreach ($kegiatans as $kegiatan) {
                yield $exporter->map($kegiatan, $index);
                $index++;
            }
        };

        // Determine extension
        $extension = $type === 'csv' ? 'csv' : 'xlsx';

        // Export using FastExcel dengan generator
        return (new FastExcel($data()))->download($filename . '.' . $extension);
    }

    /**
     * Download file proposal sebagai attachment
     * 
     * Security:
     * - Route menggunakan route model binding untuk KegiatanFile
     * - File existence check menggunakan Storage facade
     * - Access control handled by middleware (authenticate)
     * 
     * File path: storage/app/public/proposals/{kegiatan_id}_proposal_{timestamp}.pdf
     * 
     * Response headers:
     * - Content-Disposition: attachment; filename="{original_filename}"
     * - Content-Type: application/pdf
     * 
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function downloadProposal(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Preview file proposal di browser (inline view)
     * 
     * Perbedaan dengan download:
     * - download(): Content-Disposition: attachment (trigger download dialog)
     * - preview(): Content-Disposition: inline (display in browser)
     * 
     * Browser support:
     * - Chrome/Edge: Built-in PDF viewer
     * - Firefox: Built-in PDF viewer
     * - Safari: Built-in PDF viewer
     * - Mobile browsers: May trigger download (depends on device)
     * 
     * Use case:
     * - Quick preview sebelum download
     * - Review proposal content tanpa download file
     * - Desktop view di modal/iframe
     * 
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function previewProposal(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->response($file->file_path);
    }

    /**
     * Download file RAB (Rencana Anggaran Biaya) sebagai attachment
     * 
     * File path: storage/app/public/pendanaan/{timestamp}_{original_name}.pdf
     * 
     * Security & Access:
     * - Route menggunakan route model binding untuk KegiatanFile
     * - File existence validation menggunakan Storage facade
     * - Access control via middleware (authenticate)
     * 
     * @see downloadProposal() - Logic dan security pattern sama dengan proposal download
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function downloadPendanaan(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Preview file RAB di browser (inline view)
     * 
     * Menampilkan file PDF RAB di browser tanpa trigger download.
     * Berguna untuk quick review total anggaran dan rincian biaya.
     * 
     * @see previewProposal() - Logic dan security pattern sama dengan proposal preview
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function previewPendanaan(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->response($file->file_path);
    }

    /**
     * Download file LPJ (Laporan Pertanggungjawaban) sebagai attachment
     * 
     * File path: storage/app/public/laporan/LPJ_{kegiatan_id}_{timestamp}.pdf
     * 
     * Security & Access:
     * - Route menggunakan route model binding untuk KegiatanFile
     * - File existence validation menggunakan Storage facade
     * - Access control via middleware (authenticate)
     * 
     * @see downloadProposal() - Logic dan security pattern sama dengan proposal download
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function downloadLaporan(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Preview file LPJ di browser (inline view)
     * 
     * Menampilkan file PDF Laporan Pertanggungjawaban di browser.
     * Berguna untuk review hasil kegiatan dan penggunaan anggaran.
     * 
     * @see previewProposal() - Logic dan security pattern sama dengan proposal preview
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function previewLaporan(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->response($file->file_path);
    }

    /**
     * Download file SK Usulan sebagai attachment
     * 
     * File path: storage/app/public/sk_usulan/{kegiatan_id}_sk_{timestamp}.pdf
     * 
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function downloadSkUsulan(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Preview file SK Usulan di browser (inline view atau new tab)
     * 
     * Menampilkan file PDF SK di browser.
     * Desktop: Inline embed viewer
     * Mobile: May trigger download (browser default)
     * 
     * @param KegiatanFile $file - Model binding dari route parameter
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException jika file tidak ada
     */
    public function previewSkUsulan(KegiatanFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->response($file->file_path);
    }

    /**
     * Delete file SK Usulan (hanya jika status draft dan tahap usulan)
     * 
     * Security checks:
     * - Hanya Hima pemilik yang bisa delete
     * - Kegiatan harus di tahap usulan dengan status draft
     * - File harus milik kegiatan tersebut
     * 
     * @param Kegiatan $kegiatan - Kegiatan yang memiliki SK
     * @param KegiatanFile $file - File SK yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteSkUsulan(Kegiatan $kegiatan, KegiatanFile $file)
    {
        $user = Auth::user();

        // Validate ownership
        if (!$user->isHima() || $kegiatan->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Validate file belongs to kegiatan
        if ($file->kegiatan_id !== $kegiatan->id || $file->tahap !== 'sk_usulan') {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        // Hanya bisa delete jika di tahap usulan dengan status draft
        if ($kegiatan->tahap !== 'usulan' || $kegiatan->status !== 'draft') {
            return redirect()->back()->with('error', 'SK tidak dapat dihapus karena sudah dalam proses persetujuan.');
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }

            // Delete record
            $file->delete();

            return redirect()->route('kegiatan.edit', $kegiatan)
                ->with('success', 'File SK berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }
}
