<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Services\Notification\NotificationDispatcherService;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PengumumanController extends Controller
{
    /**
     * Tampilkan daftar pengumuman untuk Admin (F5-01).
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $target = $request->get('target');
        $status = $request->get('status');

        $query = Pengumuman::with(['pembuat', 'kelas.jurusan'])->withCount('lampiran')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        if ($target) {
            $query->where('target', $target);
        }

        if ($status !== null && $status !== '') {
            $query->where('is_aktif', (bool) $status);
        }

        $pengumumans = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => Pengumuman::count(),
            'aktif' => Pengumuman::where('is_aktif', true)->count(),
            'non_aktif' => Pengumuman::where('is_aktif', false)->count(),
        ];

        return view('admin.pengumuman.index', compact('pengumumans', 'stats', 'search', 'target', 'status'));
    }

    /**
     * Tampilkan form pembuatan pengumuman baru.
     */
    public function create()
    {
        $kelasList = Kelas::with('jurusan')->orderBy('tingkat')->orderBy('nama')->get();

        return view('admin.pengumuman.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        [$pengumuman, $publish] = $this->simpan($request, new Pengumuman(['user_id' => Auth::id()]));

        if ($publish) {
            app(NotificationDispatcherService::class)->dispatchPengumuman($pengumuman);
        }

        return redirect()->route('admin.pengumuman.index')
            ->with('success', $pengumuman->is_aktif ? 'Pengumuman berhasil disimpan.' : 'Draf pengumuman berhasil disimpan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        $kelasList = Kelas::with('jurusan')->orderBy('tingkat')->orderBy('nama')->get();
        $pengumuman->load('lampiran');

        return view('admin.pengumuman.edit', compact('pengumuman', 'kelasList'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        [$pengumuman, $publish] = $this->simpan($request, $pengumuman);

        if ($publish) {
            app(NotificationDispatcherService::class)->dispatchPengumuman($pengumuman);
        }

        return redirect()->route('admin.pengumuman.index')
            ->with('success', "Pengumuman '{$pengumuman->judul}' berhasil diperbarui.");
    }

    private function simpan(Request $request, Pengumuman $pengumuman): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'target' => ['required', 'in:semua,guru,siswa,kelas,orang_tua'],
            'kelas_id' => ['nullable', 'required_if:target,kelas', 'exists:kelas,id'],
            'is_aktif' => ['boolean'],
            'kirim_email' => ['boolean'],
            'acara_pada' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip', 'max:10240'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,jpg,jpeg,png,webp', 'max:10240'],
            'hapus_gambar' => ['boolean'],
            'hapus_dokumen' => ['boolean'],
            'hapus_lampiran' => ['nullable', 'array'],
            'hapus_lampiran.*' => ['integer', 'distinct'],
        ]);

        $baru = ['public' => [], 'local' => []];
        $lama = ['public' => [], 'local' => []];

        try {
            [$pengumuman, $publish] = DB::transaction(function () use ($pengumuman, $validated, $request, &$baru, &$lama) {
                if ($pengumuman->exists) {
                    $pengumuman = Pengumuman::query()->lockForUpdate()->findOrFail($pengumuman->id);
                }

                $isAktif = $request->boolean('is_aktif', true);
                $publish = ! $pengumuman->is_aktif && $isAktif;
                $publishedAt = $isAktif ? ($pengumuman->published_at ?? now()) : $pengumuman->published_at;
                [$acara, $batas] = $this->jadwalKonfirmasi($validated, $publishedAt, $pengumuman);

                if ($publish) {
                    $this->pastikanKonfirmasiMasihTerbuka($batas);
                }

                if ($request->boolean('hapus_gambar') || $request->hasFile('gambar')) {
                    $lama['public'][] = $pengumuman->gambar;
                    $pengumuman->gambar = null;
                    if ($request->hasFile('gambar')) {
                        $path = ImageHelper::uploadAndOptimize($request->file('gambar'), 'pengumuman_gambar', 1600, 1200, 85);
                        if (! $path) {
                            throw ValidationException::withMessages(['gambar' => 'Cover tidak dapat disimpan. Coba unggah ulang.']);
                        }
                        $pengumuman->gambar = $path;
                        $baru['public'][] = $path;
                    }
                }

                if ($request->boolean('hapus_dokumen') || $request->hasFile('dokumen')) {
                    $lama['public'][] = $pengumuman->dokumen;
                    $pengumuman->dokumen = null;
                    $pengumuman->dokumen_nama = null;
                    if ($request->hasFile('dokumen')) {
                        $file = $request->file('dokumen');
                        $path = $file->store('pengumuman_dokumen', 'public');
                        if (! $path) {
                            throw ValidationException::withMessages(['dokumen' => 'Dokumen tidak dapat disimpan. Coba unggah ulang.']);
                        }
                        $pengumuman->dokumen = $path;
                        $pengumuman->dokumen_nama = Str::limit($file->getClientOriginalName(), 220, '');
                        $baru['public'][] = $path;
                    }
                }

                $pengumuman->fill([
                    'judul' => $validated['judul'],
                    'konten' => $validated['konten'],
                    'target' => $validated['target'],
                    'kelas_id' => $validated['target'] === 'kelas' ? $validated['kelas_id'] : null,
                    'is_aktif' => $isAktif,
                    'kirim_email' => $request->boolean('kirim_email', true),
                    'published_at' => $publishedAt,
                    'acara_pada' => $acara,
                    'batas_respons_pada' => $batas,
                ])->save();

                $hapus = $pengumuman->lampiran()->whereKey($validated['hapus_lampiran'] ?? []);
                $lama['local'] = $hapus->pluck('path')->all();
                $hapus->delete();

                foreach ($request->file('lampiran', []) as $file) {
                    $path = $file->store('pengumuman_lampiran', 'local');
                    if (! $path) {
                        throw ValidationException::withMessages(['lampiran' => 'Lampiran tidak dapat disimpan. Coba unggah ulang.']);
                    }
                    $baru['local'][] = $path;

                    $nama = preg_replace('/[[:cntrl:]]/', '', $file->getClientOriginalName());
                    $pengumuman->lampiran()->create([
                        'nama' => Str::limit($nama ?: basename($path), 220, ''),
                        'path' => $path,
                        'ukuran' => $file->getSize(),
                    ]);
                }

                return [$pengumuman, $publish];
            });
        } catch (Throwable $error) {
            $this->hapusBerkas($baru);
            throw $error;
        }

        $this->hapusBerkas($lama);

        return [$pengumuman, $publish];
    }

    private function jadwalKonfirmasi(array $validated, ?CarbonInterface $publishedAt, Pengumuman $pengumuman): array
    {
        if (! array_key_exists('acara_pada', $validated)) {
            return [$pengumuman->acara_pada, $pengumuman->batas_respons_pada];
        }

        if (! $validated['acara_pada']) {
            return [null, null];
        }

        $acara = CarbonImmutable::parse($validated['acara_pada'], 'Asia/Jakarta')->utc();
        // Form menampilkan waktu acara hingga menit.
        if ($pengumuman->acara_pada?->copy()->startOfMinute()->equalTo($acara)) {
            return [$pengumuman->acara_pada, $pengumuman->batas_respons_pada];
        }

        $batas = $acara->subDay();

        $awal = $publishedAt ? CarbonImmutable::parse($publishedAt) : now();
        if ($batas->lte($awal)) {
            throw ValidationException::withMessages(['acara_pada' => 'Waktu acara minimal 24 jam setelah waktu terbit pengumuman karena batas konfirmasi ditutup otomatis 24 jam sebelum acara.']);
        }

        return [$acara, $batas];
    }

    private function pastikanKonfirmasiMasihTerbuka(?CarbonInterface $batas): void
    {
        if ($batas?->lte(now())) {
            throw ValidationException::withMessages([
                'acara_pada' => 'Batas konfirmasi sudah lewat. Ubah waktu acara sebelum menayangkan pengumuman.',
            ]);
        }
    }

    public function kehadiran(Request $request, Pengumuman $pengumuman)
    {
        abort_unless($pengumuman->acara_pada, 404);
        $ditutup = $pengumuman->konfirmasiDitutup();
        $query = $pengumuman->penerimaKonfirmasi()->leftJoin('pengumuman_respons as respons', function ($join) use ($pengumuman) {
            $join->on('respons.user_id', '=', 'users.id')->where('respons.pengumuman_id', $pengumuman->id);
        });

        $hadir = (clone $query)->where('respons.hadir', true)->count();
        $menolak = (clone $query)->where('respons.hadir', false)->count();
        $belum = (clone $query)->whereNull('respons.id')->count();
        $status = $request->query('status');

        match ($status) {
            'hadir' => $query->where('respons.hadir', true),
            'tidak_hadir' => $query->where(function ($filter) use ($ditutup) {
                $filter->where('respons.hadir', false);
                if ($ditutup) {
                    $filter->orWhereNull('respons.id');
                }
            }),
            'belum' => $ditutup ? $query->whereRaw('1 = 0') : $query->whereNull('respons.id'),
            default => null,
        };

        $penerima = $query->orderBy('users.name')->orderBy('users.id')
            ->paginate(25, ['users.id', 'users.name', 'users.role', 'respons.hadir as pilihan', 'respons.updated_at as merespons_pada'])
            ->withQueryString();

        $ringkasan = [
            'hadir' => $hadir,
            'tidak_hadir' => $menolak + ($ditutup ? $belum : 0),
            'belum' => $ditutup ? 0 : $belum,
        ];

        return view('admin.pengumuman.kehadiran', compact('pengumuman', 'ditutup', 'penerima', 'ringkasan', 'status'));
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $berkas = DB::transaction(function () use ($pengumuman) {
            $pengumuman = Pengumuman::query()->lockForUpdate()->findOrFail($pengumuman->id);
            $berkas = [
                'public' => [$pengumuman->gambar, $pengumuman->dokumen],
                'local' => $pengumuman->lampiran()->pluck('path')->all(),
            ];
            $pengumuman->delete();

            return $berkas;
        });
        $this->hapusBerkas($berkas);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', "Pengumuman '{$pengumuman->judul}' berhasil dihapus.");
    }

    private function hapusBerkas(array $berkas): void
    {
        foreach ($berkas as $disk => $paths) {
            $paths = array_values(array_filter($paths, fn ($path) => $path && ! Str::startsWith($path, ['http://', 'https://'])));
            if ($paths) {
                Storage::disk($disk)->delete($paths);
            }
        }
    }

    /**
     * Toggle status aktif.
     */
    public function toggleAktif(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman = DB::transaction(function () use ($pengumuman) {
            $pengumuman = Pengumuman::query()->lockForUpdate()->findOrFail($pengumuman->id);
            $newStatus = ! $pengumuman->is_aktif;
            if ($newStatus) {
                $this->pastikanKonfirmasiMasihTerbuka($pengumuman->batas_respons_pada);
            }

            $pengumuman->update([
                'is_aktif' => $newStatus,
                'published_at' => $newStatus ? ($pengumuman->published_at ?? now()) : $pengumuman->published_at,
            ]);

            return $pengumuman;
        });
        $newStatus = $pengumuman->is_aktif;
        $msg = $newStatus ? "Pengumuman '{$pengumuman->judul}' berhasil diaktifkan." : "Pengumuman '{$pengumuman->judul}' dinonaktifkan.";

        if ($newStatus) {
            app(NotificationDispatcherService::class)->dispatchPengumuman($pengumuman);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_aktif' => $newStatus,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }
}
