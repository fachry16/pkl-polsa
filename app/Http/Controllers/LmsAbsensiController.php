<?php

namespace App\Http\Controllers;

use App\Models\LmsAbsensi;
use App\Models\LmsSesiAbsensi;
use App\Models\Pengampu;
use App\Models\RpsPertemuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LmsAbsensiController extends Controller
{
    private function authorizeRead(Pengampu $pengampu): void
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return;
        }

        $dosen = $user->dosen;

        abort_if(! $dosen || $pengampu->dosen_id !== $dosen->id, 403);
    }

    private function authorizeWrite(Pengampu $pengampu): void
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return;
        }

        $dosen = $user->dosen;

        abort_if(! $dosen || $pengampu->dosen_id !== $dosen->id, 403);
    }

    public function index(Pengampu $pengampu)
    {
        $this->authorizeRead($pengampu);

        return redirect()->route('lms.show', [$pengampu->id, 'tab' => 'presensi']);
    }

    public function bukaSesi(Request $request, Pengampu $pengampu)
    {
        $this->authorizeWrite($pengampu);

        $valid = $request->validate([
            'rps_pertemuan_id' => 'required|exists:rps_pertemuans,id',
            'tanggal_aktual' => 'nullable|date',
            'waktu_kuliah' => 'nullable|string|max:60',
            'ikhtisar_materi' => 'nullable|string',
        ]);

        $pertemuan = RpsPertemuan::findOrFail($valid['rps_pertemuan_id']);

        abort_if($pertemuan->rps_id !== $pengampu->mataKuliah?->rps?->id, 403);

        $sudahDibuka = LmsSesiAbsensi::where('pengampu_id', $pengampu->id)
            ->where('rps_pertemuan_id', $pertemuan->id)
            ->exists();

        if ($sudahDibuka) {
            return back()->with('toast_error', 'Sesi pertemuan ini sudah dibuka.');
        }

        $sesi = LmsSesiAbsensi::create([
            'pengampu_id' => $pengampu->id,
            'rps_pertemuan_id' => $pertemuan->id,
            'tanggal_aktual' => $request->input('tanggal_aktual') ?: now()->toDateString(),
            'waktu_kuliah' => $request->input('waktu_kuliah') ?: '08:00 - 09:40 WIB',
            'ikhtisar_materi' => $request->input('ikhtisar_materi') ?: $pertemuan->materi,
            'waktu_buka' => now(),
            'is_verified' => true,
        ]);

        return redirect()
            ->route('lms.absensi.show', [$pengampu->id, $sesi->id])
            ->with('toast_success', 'Sesi pertemuan berhasil ditambahkan.');
    }

    public function show(Pengampu $pengampu, LmsSesiAbsensi $sesi)
    {
        $this->authorizeRead($pengampu);
        abort_if($sesi->pengampu_id !== $pengampu->id, 404);

        $mahasiswas = $pengampu->mahasiswas()->orderBy('nim')->get();
        $absensis = $sesi->absensis()->get()->keyBy('mahasiswa_id');

        $editable = true;

        return view('lms.absensi.show', compact('pengampu', 'sesi', 'mahasiswas', 'absensis', 'editable'));
    }

    public function simpan(Request $request, Pengampu $pengampu, LmsSesiAbsensi $sesi)
    {
        $this->authorizeWrite($pengampu);
        abort_if($sesi->pengampu_id !== $pengampu->id, 404);

        $request->validate([
            'status' => 'required|array',
            'status.*' => 'required|in:hadir,sakit,izin,alpa',
            'ikhtisar_materi' => 'nullable|string',
            'waktu_kuliah' => 'nullable|string|max:60',
        ]);

        if ($request->has('ikhtisar_materi') || $request->has('waktu_kuliah')) {
            $sesi->update([
                'ikhtisar_materi' => $request->input('ikhtisar_materi', $sesi->ikhtisar_materi),
                'waktu_kuliah' => $request->input('waktu_kuliah', $sesi->waktu_kuliah),
                'is_verified' => true,
            ]);
        }

        $mahasiswaIds = $pengampu->mahasiswas()->pluck('mahasiswas.id');

        foreach ($request->input('status') as $mahasiswaId => $status) {
            if (! $mahasiswaIds->contains($mahasiswaId)) {
                continue;
            }

            LmsAbsensi::updateOrCreate(
                ['sesi_id' => $sesi->id, 'mahasiswa_id' => $mahasiswaId],
                ['status' => $status]
            );
        }

        return back()->with('toast_success', 'Presensi dan laporan pertemuan berhasil disimpan.');
    }

    public function hadirSemua(Request $request, Pengampu $pengampu, LmsSesiAbsensi $sesi)
    {
        $this->authorizeWrite($pengampu);
        abort_if($sesi->pengampu_id !== $pengampu->id, 404);

        $mahasiswaIds = $pengampu->mahasiswas()->pluck('mahasiswas.id');

        foreach ($mahasiswaIds as $mahasiswaId) {
            LmsAbsensi::updateOrCreate(
                ['sesi_id' => $sesi->id, 'mahasiswa_id' => $mahasiswaId],
                ['status' => 'hadir']
            );
        }

        return back()->with('toast_success', 'Semua mahasiswa berhasil ditandai Hadir.');
    }

    public function export(Pengampu $pengampu)
    {
        $this->authorizeRead($pengampu);

        $pengampu->load('mataKuliah', 'tahunAkademik', 'dosen.user');
        $mahasiswas = $pengampu->mahasiswas()->orderBy('nim')->get();
        $pertemuans = $pengampu->rpsPertemuans();
        $sesis = $pengampu->lmsSesiAbsensis()->with('absensis')->get()->keyBy('rps_pertemuan_id');

        return view('lms.absensi.export', compact('pengampu', 'mahasiswas', 'pertemuans', 'sesis'));
    }

    public function laporanMengajar(Pengampu $pengampu)
    {
        $this->authorizeRead($pengampu);

        $pengampu->load('mataKuliah.kurikulum.programStudi', 'krs.programStudi', 'tahunAkademik', 'dosen.user');
        $sesis = $pengampu->lmsSesiAbsensis()
            ->with(['rpsPertemuan', 'absensis'])
            ->get()
            ->sortBy(fn ($s) => $s->rpsPertemuan?->minggu ?? 99);

        return view('lms.absensi.laporan-mengajar', compact('pengampu', 'sesis'));
    }

    public function toggleVerifikasi(Pengampu $pengampu, LmsSesiAbsensi $sesi)
    {
        $this->authorizeWrite($pengampu);
        abort_if($sesi->pengampu_id !== $pengampu->id, 404);

        $sesi->update([
            'is_verified' => ! $sesi->is_verified,
        ]);

        $statusText = $sesi->is_verified ? 'berhasil diverifikasi & ditandatangani' : 'batal diverifikasi';

        return redirect()->route('lms.show', [$pengampu->id, 'tab' => 'laporan_mengajar'])
            ->with('toast_success', "Pertemuan {$statusText}.");
    }

    public function destroy(Pengampu $pengampu, LmsSesiAbsensi $sesi)
    {
        $this->authorizeWrite($pengampu);
        abort_if($sesi->pengampu_id !== $pengampu->id, 404);

        $sesi->absensis()->delete();
        $sesi->delete();

        return redirect()->route('lms.show', [$pengampu->id, 'tab' => 'presensi'])
            ->with('toast_success', 'Sesi pertemuan berhasil dihapus.');
    }
}
