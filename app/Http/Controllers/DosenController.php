<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Pengampu;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\User;
use App\Services\CsvImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cari = trim((string) $request->input('cari'));

        $dosens = Dosen::with([
            'user',
            'programStudi',
        ])
            ->when($cari !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('nidn', 'like', "%{$cari}%")
                ->orWhere('nuptk', 'like', "%{$cari}%")
                ->orWhereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%"))))
            ->when($request->program_studi_id, function ($q) use ($request) {
                $q->where('program_studi_id', $request->program_studi_id);
            })
            ->when($request->jabatan, function ($q) use ($request) {
                $jabatan = strtolower($request->jabatan);
                $q->where(function ($sub) use ($jabatan) {
                    $sub->whereRaw('LOWER(jabatan) = ?', [$jabatan])
                        ->orWhereHas('user', function ($uq) use ($jabatan) {
                            $uq->whereJsonContains('roles', $jabatan);
                        });
                });
            })
            ->latest()->paginate(10)->withQueryString();

        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('dosen.index', compact('dosens', 'programStudis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('dosen.create', compact('programStudis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'nidn' => 'required|unique:dosens,nidn',
            'nuptk' => 'nullable|string|max:20|unique:dosens,nuptk',
            'program_studi_id' => 'required|exists:program_studis,id',
            'roles' => 'nullable|array',
            'roles.*' => 'string|max:50',
            'jabatan' => 'nullable|string|max:50',
        ]);

        $roles = $request->roles ?? [];
        if ($request->filled('jabatan')) {
            $roles[] = strtolower($request->jabatan);
        }
        if (! in_array('dosen', $roles)) {
            $roles[] = 'dosen';
        }
        $roles = array_values(array_unique(array_map('strtolower', $roles)));

        $jabatan = 'Dosen';
        foreach ($roles as $r) {
            if ($r !== 'dosen' && $r !== 'admin' && $r !== 'mahasiswa') {
                $roleModel = Role::where('kode', $r)->first();
                $jabatan = $roleModel ? $roleModel->nama : ucfirst($r);
                break;
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'dosen',
            'roles' => $roles,
            'password' => 'polsa123',
            'harus_ganti_password' => true,
        ]);

        Dosen::create([
            'user_id' => $user->id,
            'program_studi_id' => $request->program_studi_id,
            'nidn' => $request->nidn,
            'nuptk' => $request->nuptk ?: null,
            'jabatan' => $jabatan,
        ]);

        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil ditambahkan. Password default: polsa123.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function self()
    {
        $dosen = auth()->user()->dosen;

        if (! $dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        $dosen->load(['user', 'programStudi']);

        return view('dosen.show', compact('dosen'));
    }

    public function riwayatSelf()
    {
        $dosen = auth()->user()->dosen;

        if (! $dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        return $this->riwayat($dosen);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('dosen.edit', compact('dosen', 'programStudis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$dosen->user_id,
            'nidn' => 'required|unique:dosens,nidn,'.$dosen->id,
            'nuptk' => 'nullable|string|max:20|unique:dosens,nuptk,'.$dosen->id,
            'program_studi_id' => 'required|exists:program_studis,id',
            'roles' => 'nullable|array',
            'roles.*' => 'string|max:50',
            'jabatan' => 'nullable|string|max:50',
        ]);

        $roles = $request->roles ?? [];
        if ($request->filled('jabatan')) {
            $roles[] = strtolower($request->jabatan);
        }
        if (! in_array('dosen', $roles)) {
            $roles[] = 'dosen';
        }
        if ($dosen->user && in_array('admin', $dosen->user->getRolesList())) {
            $roles[] = 'admin';
        }
        $roles = array_values(array_unique(array_map('strtolower', $roles)));

        $jabatan = 'Dosen';
        foreach ($roles as $r) {
            if ($r !== 'dosen' && $r !== 'admin' && $r !== 'mahasiswa') {
                $roleModel = Role::where('kode', $r)->first();
                $jabatan = $roleModel ? $roleModel->nama : ucfirst($r);
                break;
            }
        }

        $dosen->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'roles' => $roles,
            'role' => in_array('admin', $roles) ? 'admin' : 'dosen',
        ]);

        $dosen->update([
            'program_studi_id' => $request->program_studi_id,
            'nidn' => $request->nidn,
            'nuptk' => $request->nuptk ?: null,
            'jabatan' => $jabatan,
        ]);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        $dosen->user->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus');
    }

    public function riwayat(Dosen $dosen)
    {
        $riwayat = Pengampu::with([
            'mataKuliah.rps',
            'tahunAkademik',
        ])
            ->where('dosen_id', $dosen->id)
            ->orderByDesc('tahun_akademik_id')
            ->orderBy('semester_akademik')
            ->get();

        return view(
            'dosen.riwayat',
            compact(
                'dosen',
                'riwayat'
            )
        );
    }

    public function downloadTemplate(CsvImportService $csvService)
    {
        $headers = ['nama', 'nidn', 'nuptk', 'email', 'kode_prodi', 'jabatan'];
        $samples = [
            ['Bambang Sudarsono, M.Kom', '0612345678', '1234567890123456', 'bambang@polsa.ac.id', '14', 'Dosen'],
            ['Dr. Siti Aminah, M.T.', '0623456789', '', 'siti@polsa.ac.id', '11', 'Dosen'],
        ];

        return $csvService->downloadTemplate('template_import_dosen.csv', $headers, $samples);
    }

    public function import(Request $request, CsvImportService $csvService)
    {
        $request->validate([
            'file' => 'required|file|max:5120|mimes:csv,txt',
        ]);

        $rows = $csvService->parseCsv($request->file('file')->getRealPath());

        if (empty($rows)) {
            return back()->with('error', 'File CSV kosong atau format baris tidak dapat dibaca.');
        }

        $missing = array_diff(['nama', 'nidn', 'email', 'kode_prodi'], array_keys($rows[0]));
        if ($missing) {
            return back()->with('error', 'Header file tidak sesuai. Kolom wajib tidak ditemukan: '.implode(', ', $missing).'. Gunakan template resmi.');
        }

        $imported = 0;
        $skipped = [];
        $programStudis = ProgramStudi::all()->keyBy(fn ($p) => strtoupper(trim($p->kode_prodi)));

        foreach ($rows as $row) {
            $rowNum = $row['_row_number'] ?? '?';
            $nama = trim($row['nama'] ?? '');
            $nidn = trim($row['nidn'] ?? '');
            $nuptk = trim($row['nuptk'] ?? '');
            $email = trim($row['email'] ?? '');
            $kodeProdi = strtoupper(trim($row['kode_prodi'] ?? ''));
            $jabatan = trim($row['jabatan'] ?? '') ?: 'Dosen';

            if ($nama === '' || $nidn === '' || $email === '' || $kodeProdi === '') {
                $skipped[] = "Baris {$rowNum}: Data tidak lengkap (nama, nidn, email, dan kode_prodi wajib diisi).";

                continue;
            }

            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped[] = "Baris {$rowNum}: Format email ({$email}) tidak valid.";

                continue;
            }

            if (Dosen::where('nidn', $nidn)->exists()) {
                $skipped[] = "Baris {$rowNum}: NIDN {$nidn} sudah terdaftar.";

                continue;
            }

            if ($nuptk !== '' && Dosen::where('nuptk', $nuptk)->exists()) {
                $skipped[] = "Baris {$rowNum}: NUPTK {$nuptk} sudah terdaftar.";

                continue;
            }

            if (User::where('email', $email)->exists()) {
                $skipped[] = "Baris {$rowNum}: Email {$email} sudah digunakan akun lain.";

                continue;
            }

            $prodi = $programStudis->get($kodeProdi);
            if (! $prodi) {
                $prodi = ProgramStudi::whereRaw('UPPER(nama_prodi) = ?', [$kodeProdi])->first();
                if (! $prodi) {
                    $skipped[] = "Baris {$rowNum}: Kode program studi '{$kodeProdi}' tidak ditemukan.";

                    continue;
                }
            }

            try {
                DB::transaction(function () use ($nama, $email, $prodi, $nuptk, $nidn, $jabatan) {
                    $user = User::create([
                        'name' => $nama,
                        'email' => $email,
                        'password' => 'polsa123',
                        'role' => 'dosen',
                        'roles' => ['dosen'],
                        'harus_ganti_password' => true,
                        'email_verified_at' => now(),
                    ]);

                    Dosen::create([
                        'user_id' => $user->id,
                        'program_studi_id' => $prodi->id,
                        'nidn' => $nidn,
                        'nuptk' => $nuptk ?: null,
                        'jabatan' => $jabatan,
                    ]);
                });
            } catch (\Throwable $e) {
                $skipped[] = "Baris {$rowNum}: Gagal disimpan ({$e->getMessage()}).";

                continue;
            }

            $imported++;
        }

        $msg = "Berhasil mengimpor {$imported} data dosen.";
        if (! empty($skipped)) {
            $msg .= ' '.count($skipped).' baris dilewati.';

            return back()->with('success', $msg)->with('import_warnings', $skipped);
        }

        return back()->with('success', $msg);
    }
}
