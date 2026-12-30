@php($pengumuman = $pengumuman ?? null)

<div class="grid min-w-0 gap-4 md:grid-cols-2">
    <section class="min-w-0 space-y-2 rounded-xl border border-[#dce2d7] bg-[#f8f8f2] p-4">
        <label for="gambar" class="form-label">Cover pengumuman</label>
        <p id="gambar-help" class="text-sm text-slate-600">JPG, PNG, WebP, atau GIF hingga 5 MB.</p>
        <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,.gif" aria-describedby="gambar-help"
            @change="previewImage($event)" class="form-input w-full min-w-0 text-sm">
        <template x-if="imagePreview">
            <img :src="imagePreview" alt="Pratinjau cover" class="max-h-44 w-full rounded-lg object-cover">
        </template>
        @if($pengumuman?->gambar)
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="hapus_gambar" value="1" @checked(old('hapus_gambar'))>
                Hapus cover saat disimpan
            </label>
        @endif
        @error('gambar') <p class="text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror
    </section>

    <section class="min-w-0 space-y-2 rounded-xl border border-[#dce2d7] bg-[#f8f8f2] p-4">
        <label for="lampiran" class="form-label">Lampiran pengumuman</label>
        <p id="lampiran-help" class="text-sm text-slate-600">Pilih hingga 5 file sekali simpan. PDF, Word, Excel, PowerPoint, ZIP, atau gambar, maks. 10 MB per file.</p>
        <input id="lampiran" type="file" name="lampiran[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.jpg,.jpeg,.png,.webp"
            aria-describedby="lampiran-help" class="form-input w-full min-w-0 text-sm">
        @foreach($errors->get('lampiran.*') as $messages)
            <p class="text-sm text-rose-700" role="alert">{{ $messages[0] }}</p>
        @endforeach
        @error('lampiran') <p class="text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror

        @if($pengumuman?->lampiran->isNotEmpty() || $pengumuman?->dokumen_url)
            <ul class="divide-y divide-[#dce2d7] border-t border-[#dce2d7]">
                @foreach($pengumuman->lampiran as $file)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-2 text-sm">
                        <a class="min-w-0 break-words font-semibold text-[#28543e] underline" href="{{ route('pengumuman.lampiran', [$pengumuman, $file]) }}">{{ $file->nama }}</a>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="hapus_lampiran[]" value="{{ $file->id }}" @checked(in_array($file->id, (array) old('hapus_lampiran', [])))>
                            Hapus
                        </label>
                    </li>
                @endforeach
                @if($pengumuman->dokumen_url)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-2 text-sm">
                        <a class="min-w-0 break-words font-semibold text-[#28543e] underline" href="{{ $pengumuman->dokumen_url }}" download>{{ $pengumuman->dokumen_nama ?? 'Lampiran sebelumnya' }}</a>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="hapus_dokumen" value="1" @checked(old('hapus_dokumen'))>
                            Hapus
                        </label>
                    </li>
                @endif
            </ul>
        @endif
    </section>
</div>

<fieldset class="rounded-xl border border-[#dce2d7] p-4">
    <legend class="px-2 font-display text-base font-bold text-[#173e32]">Konfirmasi kehadiran</legend>
    <p id="acara-help" class="mb-3 text-sm text-slate-600">Isi waktu acara untuk mengaktifkan konfirmasi. Jika batas dikosongkan, sistem menutup respons 24 jam sebelum acara. Penerima tanpa respons akan dianggap tidak hadir.</p>
    <div class="grid gap-3 sm:grid-cols-2">
        <div class="min-w-0">
            <label for="acara_pada" class="form-label">Waktu acara (WIB)</label>
            <input id="acara_pada" name="acara_pada" type="datetime-local" class="form-input w-full min-w-0" aria-describedby="acara-help"
                value="{{ old('acara_pada', $pengumuman?->acara_pada?->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}">
            @error('acara_pada') <p class="text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="min-w-0">
            <label for="batas_respons_pada" class="form-label">Batas konfirmasi (WIB)</label>
            <input id="batas_respons_pada" name="batas_respons_pada" type="datetime-local" class="form-input w-full min-w-0" aria-describedby="acara-help"
                value="{{ old('batas_respons_pada', $pengumuman?->batas_respons_pada?->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}">
            @error('batas_respons_pada') <p class="text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror
        </div>
    </div>
</fieldset>
