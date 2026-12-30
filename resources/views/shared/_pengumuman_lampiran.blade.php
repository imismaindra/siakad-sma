@if($pengumuman->lampiran->isNotEmpty() || $pengumuman->dokumen_url)
    <section class="rounded-xl border border-[#dce2d7] p-4 sm:p-5" aria-labelledby="judul-lampiran">
        <h2 id="judul-lampiran" class="font-display text-lg font-bold text-[#173e32]">Lampiran</h2>
        <ul class="mt-2 divide-y divide-[#dce2d7]">
            @if($pengumuman->dokumen_url)
                <li>
                    <a href="{{ $pengumuman->dokumen_url }}" download class="flex min-h-11 items-center gap-3 py-2 text-sm font-semibold text-[#28543e] hover:underline">
                        <x-siakad-icon name="report" class="size-5 shrink-0" />
                        <span class="min-w-0 grow break-words">{{ $pengumuman->dokumen_nama ?? 'Unduh Dokumen' }}</span>
                        <x-siakad-icon name="down" class="size-4 shrink-0" />
                    </a>
                </li>
            @endif
            @foreach($pengumuman->lampiran as $file)
                <li>
                    <a href="{{ route('pengumuman.lampiran', [$pengumuman, $file]) }}" class="flex min-h-11 items-center gap-3 py-2 text-sm font-semibold text-[#28543e] hover:underline">
                        <x-siakad-icon name="report" class="size-5 shrink-0" />
                        <span class="min-w-0 grow break-words">{{ $file->nama }}</span>
                        <span class="shrink-0 text-xs text-slate-600">{{ \Illuminate\Support\Number::fileSize($file->ukuran, 0, 1) }}</span>
                        <x-siakad-icon name="down" class="size-4 shrink-0" />
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
