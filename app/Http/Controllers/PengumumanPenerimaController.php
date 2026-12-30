<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\PengumumanLampiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;

class PengumumanPenerimaController extends Controller
{
    public function download(Request $request, Pengumuman $pengumuman, PengumumanLampiran $lampiran)
    {
        $user = $request->user();

        abort_unless($user->is_active && ($user->isAdmin() || (
            $pengumuman->is_aktif && $pengumuman->published_at?->lte(now())
            && $pengumuman->ditujukanKepada($user)
        )), 404);
        abort_unless((int) $lampiran->pengumuman_id === $pengumuman->id, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($lampiran->path), 404);

        $name = str_replace(['/', chr(92)], '-', $lampiran->nama);
        $fallback = trim(str_replace('%', '', Str::ascii($name)));
        if ($fallback === '') {
            $fallback = 'lampiran.' . pathinfo($lampiran->path, PATHINFO_EXTENSION);
        }

        return $disk->download($lampiran->path, null, [
            'Content-Disposition' => HeaderUtils::makeDisposition('attachment', $name, $fallback),
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function konfirmasi(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate(['pilihan' => ['required', 'in:hadir,tidak_hadir,abaikan']]);
        $user = $request->user();

        return DB::transaction(function () use ($pengumuman, $user, $validated) {
            $pengumuman = Pengumuman::query()->lockForUpdate()->findOrFail($pengumuman->id);
            abort_unless($pengumuman->acara_pada && $pengumuman->is_aktif && $pengumuman->published_at?->lte(now())
                && $pengumuman->ditujukanKepada($user), 404);

            if (! $pengumuman->konfirmasiDibuka()) {
                return back()->withErrors(['pilihan' => 'Batas konfirmasi kehadiran sudah lewat.']);
            }

            if ($validated['pilihan'] === 'abaikan') {
                $pengumuman->respons()->where('user_id', $user->id)->delete();
            } else {
                $pengumuman->respons()->updateOrCreate(
                    ['user_id' => $user->id],
                    ['hadir' => $validated['pilihan'] === 'hadir']
                );
            }

            return back()->with('success', $validated['pilihan'] === 'abaikan'
                ? 'Tanggapan dihapus. Anda masih dapat memilih sebelum batas konfirmasi.'
                : 'Konfirmasi kehadiran disimpan.');
        });
    }
}
