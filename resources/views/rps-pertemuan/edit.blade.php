@extends('layouts.app')

@section('content')

<h1 class="page-header">
    Edit Pertemuan RPS
</h1>

<form action="{{ route('rps.pertemuan.update', [$rps->id, $pertemuan->id]) }}"
      method="POST"
      enctype="multipart/form-data"
      class="card">

    @csrf
    @method('PUT')

    <div class="form-group">

        <label class="form-label">Minggu</label>

        <input type="number"
               name="minggu"
               class="form-input w-full"
               value="{{ old('minggu', $pertemuan->minggu) }}">

    </div>

    <div class="form-group">

        <label class="form-label" for="rps-pertemuan-cpmk">CPMK Induk</label>

        <x-searchable-select
            id="rps-pertemuan-cpmk"
            name="cpmk_induk"
            :options="$cpmks->map(fn ($cpmk) => ['value' => $cpmk->kode_cpmk, 'label' => $cpmk->kode_cpmk.($cpmk->deskripsi ? ' - '.\Illuminate\Support\Str::limit($cpmk->deskripsi, 80) : '')])"
            :value="old('cpmk_induk', $pertemuan->cpmk_induk)"
            placeholder="Ketik kode atau deskripsi CPMK"
            input-class="form-select w-full" />

        @if($cpmks->isEmpty())
            <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">
                Belum ada CPMK. <a href="{{ route('kurikulum.mk-cpmk.index', $rps->mataKuliah->kurikulum_id) }}" style="text-decoration: underline;">Kelola CPMK</a>.
            </div>
        @endif

    </div>

    <div class="form-group">

        <label class="form-label" for="rps-pertemuan-sub-cpmk">Sub CPMK</label>

        @php
            $selectedSubCpmk = old('sub_cpmk', $pertemuan->sub_cpmk);
            $opsiSubCpmk = $subCpmks;
            if ($selectedSubCpmk && ! in_array($selectedSubCpmk, $opsiSubCpmk, true)) {
                array_unshift($opsiSubCpmk, $selectedSubCpmk);
            }
        @endphp

        <select id="rps-pertemuan-sub-cpmk" name="sub_cpmk" class="form-select w-full" required>
            <option value="">-- Pilih Sub-CPMK --</option>
            @foreach($opsiSubCpmk as $opsi)
                <option value="{{ $opsi }}" @selected($selectedSubCpmk === $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>

        @if(empty($subCpmks))
            <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">
                Belum ada Sub-CPMK. <a href="{{ route('rps.sub-cpmk.index', $rps) }}" style="text-decoration: underline;">Tambah Sub-CPMK</a>.
            </div>
        @endif

        @error('sub_cpmk')
            <span class="form-error">{{ $message }}</span>
        @enderror

    </div>


    <div class="form-group">

        <label class="form-label">Materi Pembelajaran</label>

        <textarea name="materi"
                  class="form-textarea w-full"
                  rows="4">{{ old('materi', $pertemuan->materi) }}</textarea>

    </div>

    <div class="form-group">

        <label class="form-label">Metode Pembelajaran</label>

        <input type="text"
               name="metode"
               class="form-input w-full"
               value="{{ old('metode', $pertemuan->metode) }}">

    </div>

    <div class="form-group">

        <label class="form-label">Pengalaman Belajar</label>

        <textarea name="pengalaman_belajar"
                  class="form-textarea w-full"
                  rows="4">{{ old('pengalaman_belajar', $pertemuan->pengalaman_belajar) }}</textarea>

    </div>
    <div class="form-group">

        <label class="form-label">Indikator</label>

        <textarea name="indikator"
                  class="form-textarea w-full"
                  rows="4">{{ old('indikator', $pertemuan->indikator) }}</textarea>

    </div>

    <div class="form-group">

        <label class="form-label">Penilaian - Teknik &amp; Kriteria</label>

        <textarea name="teknik_kriteria"
                  class="form-textarea w-full"
                  rows="3">{{ old('teknik_kriteria', $pertemuan->teknik_kriteria) }}</textarea>

    </div>

    <div class="form-group">

        <label class="form-label">Metode Pembelajaran Daring (Online)</label>

        <textarea name="metode_daring"
                  class="form-textarea w-full"
                  rows="3">{{ old('metode_daring', $pertemuan->metode_daring) }}</textarea>

    </div>

    <div class="form-group">

        <label class="form-label">Metode Pembelajaran Luring (Offline)</label>

        <textarea name="metode_luring"
                  class="form-textarea w-full"
                  rows="3">{{ old('metode_luring', $pertemuan->metode_luring) }}</textarea>

    </div>

    <div class="form-group">

        <label class="form-label">Bobot (%)</label>

        <input type="number"
               name="bobot"
               class="form-input w-full"
               value="{{ old('bobot', $pertemuan->bobot) }}">

    </div>

    <div class="form-group">

        <label class="form-label">File Materi (Lampiran)</label>

        @if($pertemuan->file_materi)
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 0.85rem 1rem; margin-bottom: 0.75rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.6rem; min-width: 0;">
                    <div style="width: 2rem; height: 2rem; border-radius: 6px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 0.82rem; font-weight: 600; color: #166534; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 380px;">
                            {{ $pertemuan->file_materi_nama ?: 'File Materi Terunggah' }}
                        </div>
                        <span style="font-size: 0.72rem; color: #15803d;">Tersimpan & tersinkron ke LMS</span>
                    </div>
                </div>
                <a href="{{ route('rps.pertemuan.file', [$rps->id, $pertemuan->id]) }}" target="_blank" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.25rem 0.65rem;">
                    Buka / Unduh File
                </a>
            </div>
            <label class="form-label" style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Unggah file baru untuk mengganti file di atas (kosongkan jika tetap):</label>
        @endif

        <input type="file"
               name="file"
               class="form-input w-full">
        @if(! $pertemuan->file_materi)
            <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">Format PDF, DOC, XLS, PPT, ZIP, gambar (maks 50 MB)</div>
        @endif

    </div>

    <div class="form-group">

        <label class="form-label">Catatan / Link Pembelajaran Tambahan</label>

        <textarea name="link_materi"
                  class="form-textarea w-full"
                  rows="3"
                  placeholder="Contoh: https://www.youtube.com/watch?v=... atau tautan referensi tambahan">{{ old('link_materi', $pertemuan->link_materi) }}</textarea>
        <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">Opsional. Tautan video kuliah atau materi daring pelengkap pertemuan.</div>

    </div>

    <div class="btn-group">

        <button class="btn btn-primary">

            Perbarui

        </button>

        <a href="{{ route('rps.pertemuan.index', $rps->id) }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </div>

</form>

@endsection
