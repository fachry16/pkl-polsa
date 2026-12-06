<?php

namespace App\Http\Controllers;

use App\Models\CoursePortfolio;
use App\Models\Pengampu;
use App\Models\TahunAkademik;
use App\Services\CoursePortfolioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoursePortfolioController extends Controller
{
    public function __construct(
        protected CoursePortfolioService $service
    ) {}

    public function index()
    {
        $tahunAkademik = TahunAkademik::where('is_active', true)->first();
        $user = Auth::user();
        $pengampus = collect();

        if ($user->isAdmin() || $user->isDirektur()) {
            $query = Pengampu::query()
                ->with(['mataKuliah', 'dosen.user', 'tahunAkademik', 'portfolio']);
            if ($tahunAkademik) {
                $query->where('tahun_akademik_id', $tahunAkademik->id);
            }
            $pengampus = $query->orderBy('kelas')->get();
        } elseif ($user->isKaprodi()) {
            $prodiId = $user->dosen?->program_studi_id;
            $query = Pengampu::query()
                ->whereHas('mataKuliah.kurikulum', function ($q) use ($prodiId) {
                    $q->where('program_studi_id', $prodiId);
                })
                ->with(['mataKuliah', 'dosen.user', 'tahunAkademik', 'portfolio']);
            if ($tahunAkademik) {
                $query->where('tahun_akademik_id', $tahunAkademik->id);
            }
            $pengampus = $query->orderBy('kelas')->get();
        } else {
            $dosen = $user->dosen;
            if ($dosen) {
                $query = $dosen->pengampus()
                    ->with(['mataKuliah', 'dosen.user', 'tahunAkademik', 'portfolio']);
                if ($tahunAkademik && $dosen->pengampus()->where('tahun_akademik_id', $tahunAkademik->id)->exists()) {
                    $query->where('tahun_akademik_id', $tahunAkademik->id);
                }
                $pengampus = $query->orderBy('kelas')->get();
            }
        }

        return view('lms.portofolio.index', compact('pengampus', 'tahunAkademik'));
    }

    public function show(Pengampu $pengampu)
    {
        $this->authorizeAccess($pengampu);

        $portfolio = $this->service->getOrInitializePortfolio($pengampu);
        $data = $this->service->calculatePortfolioData($pengampu, $portfolio);

        return view('lms.portofolio.show', array_merge($data, [
            'pengampu' => $pengampu,
            'isOwnerOrAdmin' => $this->isOwnerOrAdmin($pengampu),
            'isKaprodiOrAdmin' => $this->isKaprodiOrAdmin($pengampu),
        ]));
    }

    public function updateSettings(Request $request, Pengampu $pengampu)
    {
        $this->authorizeWrite($pengampu);

        $validated = $request->validate([
            'ambang_nilai' => 'required|numeric|min:0|max:100',
            'target_persen' => 'required|numeric|min:0|max:100',
        ]);

        $portfolio = $this->service->getOrInitializePortfolio($pengampu);
        $portfolio->update($validated);

        return back()->with('toast_success', 'Standar ambang kelulusan dan target kelas berhasil diperbarui.');
    }

    public function updateCqi(Request $request, Pengampu $pengampu)
    {
        $this->authorizeWrite($pengampu);

        $validated = $request->validate([
            'narasi_analisis' => 'nullable|string',
            'rencana_perbaikan' => 'nullable|string',
        ]);

        $portfolio = $this->service->getOrInitializePortfolio($pengampu);
        $portfolio->update($validated);

        return back()->with('toast_success', 'Rencana perbaikan pembelajaran (CQI) dan narasi analisis berhasil disimpan.');
    }

    public function toggleTtd(Request $request, Pengampu $pengampu)
    {
        $user = Auth::user();
        $type = $request->input('type'); // 'dosen' or 'kaprodi'

        $portfolio = $this->service->getOrInitializePortfolio($pengampu);

        if ($type === 'dosen') {
            abort_unless($this->isOwnerOrAdmin($pengampu), 403, 'Hanya dosen pengampu atau admin yang dapat menandatangani dokumen ini.');

            if ($portfolio->isSignedDosen()) {
                $portfolio->update([
                    'signed_dosen_at' => null,
                    'signed_dosen_id' => null,
                ]);
                $msg = 'Pengesahan Dosen Pengampu berhasil dibatalkan.';
            } else {
                $portfolio->update([
                    'signed_dosen_at' => now(),
                    'signed_dosen_id' => $user->id,
                ]);
                $msg = 'Pengesahan Dosen Pengampu berhasil ditandatangani.';
            }
        } elseif ($type === 'kaprodi') {
            abort_unless($this->isKaprodiOrAdmin($pengampu), 403, 'Hanya Kaprodi atau admin yang dapat menandatangani dokumen ini.');

            if ($portfolio->isSignedKaprodi()) {
                $portfolio->update([
                    'signed_kaprodi_at' => null,
                    'signed_kaprodi_id' => null,
                ]);
                $msg = 'Pengesahan Ketua Program Studi berhasil dibatalkan.';
            } else {
                $portfolio->update([
                    'signed_kaprodi_at' => now(),
                    'signed_kaprodi_id' => $user->id,
                ]);
                $msg = 'Pengesahan Ketua Program Studi berhasil ditandatangani.';
            }
        } else {
            abort(400, 'Tipe pengesahan tidak valid.');
        }

        // Perbarui status portofolio
        $status = 'draft';
        if ($portfolio->isSignedDosen() && $portfolio->isSignedKaprodi()) {
            $status = 'disahkan';
        } elseif ($portfolio->isSignedDosen() || $portfolio->isSignedKaprodi()) {
            $status = 'lengkap';
        }
        $portfolio->update(['status' => $status]);

        return back()->with('toast_success', $msg);
    }

    public function cetak(Pengampu $pengampu)
    {
        $this->authorizeAccess($pengampu);

        $portfolio = $this->service->getOrInitializePortfolio($pengampu);
        $data = $this->service->calculatePortfolioData($pengampu, $portfolio);

        return view('lms.portofolio.cetak', array_merge($data, [
            'pengampu' => $pengampu,
        ]));
    }

    protected function authorizeAccess(Pengampu $pengampu): void
    {
        $user = Auth::user();
        if ($user->isAdmin() || $user->isDirektur()) {
            return;
        }

        if ($user->dosen && $pengampu->dosen_id === $user->dosen->id) {
            return;
        }

        if ($user->isKaprodi()) {
            $prodiId = $pengampu->program_studi?->id;
            if ($prodiId && (int) $user->dosen?->program_studi_id === (int) $prodiId) {
                return;
            }
        }

        abort(403, 'Anda tidak memiliki hak akses melihat portofolio mata kuliah ini.');
    }

    protected function authorizeWrite(Pengampu $pengampu): void
    {
        abort_unless($this->isOwnerOrAdmin($pengampu) || $this->isKaprodiOrAdmin($pengampu), 403, 'Akses ditolak.');
    }

    protected function isOwnerOrAdmin(Pengampu $pengampu): bool
    {
        $user = Auth::user();
        return $user->isAdmin() || ($user->dosen && $pengampu->dosen_id === $user->dosen->id);
    }

    protected function isKaprodiOrAdmin(Pengampu $pengampu): bool
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isKaprodi()) {
            $prodiId = $pengampu->program_studi?->id;
            return $prodiId && (int) $user->dosen?->program_studi_id === (int) $prodiId;
        }

        return false;
    }
}
