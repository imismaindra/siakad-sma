<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KalenderAkademik;
use App\Models\Pengumuman;
use App\Models\TahunAjaran;
use App\Services\KalenderAkademikService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KalenderAkademikController extends Controller
{
    /**
     * Tampilkan kalender akademik untuk Admin (F5-04, F5-05).
     */
    public function index(Request $request, KalenderAkademikService $kalender)
    {
        $tahunAjaranAktif = TahunAjaran::aktif()->first();
        $tahunAjarans = TahunAjaran::orderByDesc('nama')->get();
        $dataKalender = $kalender->dataBulanan(
            $request,
            KalenderAkademik::with(['tahunAjaran', 'pembuat']),
            Pengumuman::aktif(),
            'admin.pengumuman.edit',
        );

        // Summary Stats
        $stats = [
            'total_agenda' => KalenderAkademik::aktif()->count() + Pengumuman::aktif()->acaraTerbit()->count(),
            'total_libur' => KalenderAkademik::aktif()->where('kategori', 'libur')->count(),
            'total_ujian' => KalenderAkademik::aktif()->where('kategori', 'ujian')->count(),
            'total_rapor' => KalenderAkademik::aktif()->where('kategori', 'rapor')->count(),
        ];

        return view('admin.kalender.index', $dataKalender + compact('stats', 'tahunAjaranAktif', 'tahunAjarans'));
    }

    /**
     * Simpan agenda kalender baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:libur,ujian,rapor,kegiatan,lainnya'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['nullable', 'string', 'max:10'],
            'jam_selesai' => ['nullable', 'string', 'max:10'],
            'deskripsi' => ['nullable', 'string'],
            'warna' => ['nullable', 'string', 'max:20'],
            'target' => ['required', 'in:semua,guru,siswa,orang_tua'],
            'is_libur' => ['boolean'],
            'is_aktif' => ['boolean'],
            'lewati_akhir_pekan' => ['boolean'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajarans,id'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,zip', 'max:10240'],
        ]);

        $isLibur = $request->boolean('is_libur', $validated['kategori'] === 'libur');
        $isAktif = $request->boolean('is_aktif', true);
        $lewatiAkhirPekan = $request->boolean('lewati_akhir_pekan', false);

        $dokumenPath = null;
        $dokumenNama = null;
        if ($request->hasFile('dokumen')) {
            $file = $request->file('dokumen');
            $dokumenNama = $file->getClientOriginalName();
            $dokumenPath = $file->store('kalender_dokumen', 'public');
        }

        $agenda = KalenderAkademik::create([
            'tahun_ajaran_id' => $validated['tahun_ajaran_id'] ?? TahunAjaran::aktif()->value('id'),
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'dokumen' => $dokumenPath,
            'dokumen_nama' => $dokumenNama,
            'kategori' => $validated['kategori'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? $validated['tanggal_mulai'],
            'jam_mulai' => ! empty($validated['jam_mulai']) ? $validated['jam_mulai'] : null,
            'jam_selesai' => ! empty($validated['jam_selesai']) ? $validated['jam_selesai'] : null,
            'warna' => $validated['warna'] ?? $this->defaultColorForCategory($validated['kategori']),
            'target' => $validated['target'],
            'is_libur' => $isLibur,
            'is_aktif' => $isAktif,
            'lewati_akhir_pekan' => $lewatiAkhirPekan,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', "Agenda '{$agenda->judul}' berhasil ditambahkan ke kalender.");
    }

    /**
     * Update agenda kalender.
     */
    public function update(Request $request, KalenderAkademik $kalender)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:libur,ujian,rapor,kegiatan,lainnya'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['nullable', 'string', 'max:10'],
            'jam_selesai' => ['nullable', 'string', 'max:10'],
            'deskripsi' => ['nullable', 'string'],
            'warna' => ['nullable', 'string', 'max:20'],
            'target' => ['required', 'in:semua,guru,siswa,orang_tua'],
            'is_libur' => ['boolean'],
            'is_aktif' => ['boolean'],
            'lewati_akhir_pekan' => ['boolean'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajarans,id'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,zip', 'max:10240'],
            'hapus_dokumen' => ['boolean'],
        ]);

        $isLibur = $request->boolean('is_libur', $validated['kategori'] === 'libur');
        $isAktif = $request->boolean('is_aktif', true);
        $lewatiAkhirPekan = $request->boolean('lewati_akhir_pekan', false);

        $dokumenPath = $kalender->dokumen;
        $dokumenNama = $kalender->dokumen_nama;

        if ($request->boolean('hapus_dokumen')) {
            if ($dokumenPath && Storage::disk('public')->exists($dokumenPath)) {
                Storage::disk('public')->delete($dokumenPath);
            }
            $dokumenPath = null;
            $dokumenNama = null;
        }

        if ($request->hasFile('dokumen')) {
            if ($kalender->dokumen && Storage::disk('public')->exists($kalender->dokumen)) {
                Storage::disk('public')->delete($kalender->dokumen);
            }
            $file = $request->file('dokumen');
            $dokumenNama = $file->getClientOriginalName();
            $dokumenPath = $file->store('kalender_dokumen', 'public');
        }

        $kalender->update([
            'tahun_ajaran_id' => $validated['tahun_ajaran_id'] ?? $kalender->tahun_ajaran_id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'dokumen' => $dokumenPath,
            'dokumen_nama' => $dokumenNama,
            'kategori' => $validated['kategori'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? $validated['tanggal_mulai'],
            'jam_mulai' => ! empty($validated['jam_mulai']) ? $validated['jam_mulai'] : null,
            'jam_selesai' => ! empty($validated['jam_selesai']) ? $validated['jam_selesai'] : null,
            'warna' => $validated['warna'] ?? $this->defaultColorForCategory($validated['kategori']),
            'target' => $validated['target'],
            'is_libur' => $isLibur,
            'is_aktif' => $isAktif,
            'lewati_akhir_pekan' => $lewatiAkhirPekan,
        ]);

        return back()->with('success', "Agenda '{$kalender->judul}' berhasil diperbarui.");
    }

    /**
     * Hapus agenda kalender (Soft Delete).
     */
    public function destroy(KalenderAkademik $kalender)
    {
        $judul = $kalender->judul;
        $kalender->delete();

        return back()->with('success', "Agenda '{$judul}' berhasil dihapus dari kalender.");
    }

    private function defaultColorForCategory(string $category): string
    {
        return match ($category) {
            'libur' => 'rose',
            'ujian' => 'amber',
            'rapor' => 'purple',
            'kegiatan' => 'blue',
            default => 'slate',
        };
    }
}
