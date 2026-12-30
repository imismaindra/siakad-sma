@if($pengumuman->acara_pada && $pengumuman->batas_respons_pada && $pengumuman->ditujukanKepada(auth()->user()))
    @php
        $respons = $pengumuman->respons->first();
        $ditutup = $pengumuman->konfirmasiDitutup();
        $dibuka = $pengumuman->konfirmasiDibuka();
        $acara = $pengumuman->acara_pada->copy()->setTimezone('Asia/Jakarta')->locale('id');
        $batas = $pengumuman->batas_respons_pada->copy()->setTimezone('Asia/Jakarta')->locale('id');
    @endphp
    <section class="rounded-xl border border-[#dce2d7] bg-[#eef3e8] p-4 sm:p-5" aria-labelledby="judul-konfirmasi">
        <h2 id="judul-konfirmasi" class="font-display text-lg font-bold text-[#173e32]">Konfirmasi kehadiran</h2>
        <dl class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-600">Waktu acara</dt><dd class="font-semibold">{{ $acara->isoFormat('D MMMM YYYY · HH:mm') }} WIB</dd></div>
            <div><dt class="text-slate-600">Batas konfirmasi</dt><dd class="font-semibold">{{ $batas->isoFormat('D MMMM YYYY · HH:mm') }} WIB</dd></div>
        </dl>
        @if($respons)
            <p class="mt-3 text-sm font-semibold text-[#173e32]">Pilihan Anda: {{ $respons->hadir ? 'Hadir' : 'Tidak hadir' }}.</p>
        @elseif($ditutup)
            <p class="mt-3 text-sm font-semibold text-[#173e32]">Tidak hadir otomatis karena belum ada tanggapan sebelum batas konfirmasi.</p>
        @else
            <p class="mt-3 text-sm text-slate-700">Belum ada tanggapan. Jika Anda tidak memilih sampai batas konfirmasi, Anda dianggap tidak hadir.</p>
        @endif

        @if($dibuka)
            <form action="{{ route('pengumuman.konfirmasi', $pengumuman) }}" method="POST" class="mt-3 flex flex-wrap gap-2" aria-label="Pilih kehadiran">
                @csrf
                <button type="submit" name="pilihan" value="hadir" class="dash-button @if($respons?->hadir !== false) dash-button-solid @endif">Hadir</button>
                <button type="submit" name="pilihan" value="tidak_hadir" class="dash-button @if($respons?->hadir === false) dash-button-solid @endif">Tidak hadir</button>
                <button type="submit" name="pilihan" value="abaikan" class="dash-button">{{ $respons ? 'Batalkan pilihan' : 'Abaikan dulu' }}</button>
            </form>
        @elseif($ditutup)
            <p class="mt-2 text-sm text-slate-600">Konfirmasi sudah ditutup.</p>
        @else
            <p class="mt-2 text-sm text-slate-600">Konfirmasi belum dibuka.</p>
        @endif

        @error('pilihan') <p class="mt-2 text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror
    </section>
@endif
