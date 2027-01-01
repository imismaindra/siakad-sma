@extends('layouts.' . auth()->user()->role)

@section('title', 'Profil Saya')

@section('breadcrumb-parent', 'Pengaturan')
@section('breadcrumb-current', 'Profil Saya')

@section(auth()->user()->role . '-content')
<div class="space-y-6 animate-fade-in-up">
    
    {{-- Page Header --}}
    <div class="{{ auth()->user()->role === 'admin' ? 'admin-heading' : 'page-header' }}">
        <div>
            <h1 class="{{ auth()->user()->role === 'admin' ? 'admin-heading-title' : 'page-title font-display' }}">Profil Saya</h1>
            <p class="page-subtitle">Ubah pengaturan nama tampilan, password akun, dan tinjau data pribadi Anda.</p>
        </div>
    </div>

    {{-- Layout Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- Left: Edit Account & Password --}}
        <div class="lg:col-span-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold font-display text-slate-800 uppercase tracking-wider">Pengaturan Akun</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        {{-- Upload Profile Photo --}}
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-4 border-b border-slate-100">
                            <div class="shrink-0">
                                <img src="{{ auth()->user()->getFotoUrl() ?? '' }}" alt="Pratinjau Foto Profil"
                                    class="w-16 h-16 rounded-full object-cover border-2 border-slate-200 shadow-sm {{ auth()->user()->getFotoUrl() ? '' : 'hidden' }}"
                                    id="avatar-preview">
                                @if(!auth()->user()->getFotoUrl())
                                    <div class="avatar-placeholder w-16 h-16 text-lg flex items-center justify-center bg-navy-600 text-white font-bold rounded-full border-2 border-slate-200 shadow-sm" id="avatar-preview-placeholder">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <label for="foto" class="form-label mb-1">Ganti Foto Profil</label>
                                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif"
                                    class="form-input text-xs py-1.5 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-navy-50 file:text-navy-700 hover:file:bg-navy-100 cursor-pointer">
                                @error('foto')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p id="foto-client-error" class="hidden text-red-500 text-xs mt-1" role="alert"></p>
                                <div id="foto-staged-bar" class="hidden mt-2 flex flex-wrap items-center gap-2 text-xs">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-emerald-700 border border-emerald-200">
                                        Foto siap diunggah
                                    </span>
                                    <button type="button" id="foto-reopen-crop" class="font-semibold text-navy-700 hover:underline cursor-pointer">
                                        Sesuaikan ulang
                                    </button>
                                    <span class="text-slate-300">·</span>
                                    <button type="button" id="foto-clear-staged" class="font-semibold text-rose-600 hover:underline cursor-pointer">
                                        Batalkan
                                    </button>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 italic">Format: JPG, PNG, WEBP. Pilih foto untuk mengatur posisi &amp; ukuran sebelum disimpan.</p>
                            </div>
                        </div>

                        <div>
                            <label for="name" class="form-label">Nama Tampilan</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="form-input @error('name') error @enderror">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Alamat Email (Login)</label>
                            <input type="email" class="form-input bg-slate-50 text-slate-500 cursor-not-allowed" 
                                value="{{ $user->email }}" disabled readonly>
                            <p class="text-[10px] text-slate-400 mt-1 italic">Email login hanya dapat diubah oleh Administrator Sistem.</p>
                        </div>

                        <div class="border-t border-slate-100 pt-4 space-y-4">
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Ganti Password</h4>
                            <p class="text-xs text-slate-400">Kosongkan kolom di bawah ini jika Anda tidak berniat merubah password akun saat ini.</p>
                            
                            <div>
                                <label for="password_lama" class="form-label">Password Lama</label>
                                <input type="password" id="password_lama" name="password_lama"
                                    class="form-input @error('password_lama') error @enderror" placeholder="Masukkan password saat ini">
                                @error('password_lama')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="form-label">Password Baru</label>
                                    <input type="password" id="password" name="password"
                                        class="form-input @error('password') error @enderror" placeholder="Minimal 8 karakter">
                                    @error('password')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-input" placeholder="Ulangi password baru">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                            <button type="submit" class="btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right: Biodata Detail based on Role --}}
        <div class="lg:col-span-5">
            @if($user->isGuru())
                @php $guru = $user->guru; @endphp
                @if($guru)
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-bold font-display text-slate-800 uppercase tracking-wider">Detail Profil Guru</h3>
                        </div>
                        <div class="card-body space-y-4">
                            @if($guru->foto)
                                <div class="flex justify-center pb-4">
                                    <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto Guru" class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 shadow-md">
                                </div>
                            @endif

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">NIP</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block font-mono">{{ $guru->nip ?? '—' }}</span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Jenis Kelamin</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Tempat, Tanggal Lahir</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block">
                                    {{ $guru->tempat_lahir ?? '—' }}{{ $guru->tanggal_lahir ? ', ' . $guru->tanggal_lahir->locale('id')->isoFormat('D MMMM YYYY') : '' }}
                                </span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">No. Telepon</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $guru->no_telepon ?? '—' }}</span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Alamat Lengkap</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block leading-relaxed">{{ $guru->alamat ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                @endif

            @elseif($user->isSiswa())
                @php $siswa = $user->siswa; @endphp
                @if($siswa)
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-bold font-display text-slate-800 uppercase tracking-wider">Detail Profil Siswa</h3>
                        </div>
                        <div class="card-body space-y-4">
                            @if($siswa->foto)
                                <div class="flex justify-center pb-4">
                                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto Siswa" class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 shadow-md">
                                </div>
                            @endif

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">NIS / NISN</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block font-mono">{{ $siswa->nis }} / {{ $siswa->nisn ?? '—' }}</span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Kelas &amp; Jurusan</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block">
                                    @if($siswa->kelas)
                                        Kelas {{ $siswa->kelas->nama_kelas }} <span class="text-xs text-slate-400">({{ $siswa->kelas->jurusan?->nama ?? 'Umum' }})</span>
                                    @else
                                        <span class="text-slate-400 italic font-normal">Belum ditentukan</span>
                                    @endif
                                </span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Jenis Kelamin</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Orang Tua / Wali</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $siswa->nama_ortu ?? '—' }}</span>
                            </div>

                            <div>
                                <span class="text-xs text-slate-400 block font-semibold uppercase tracking-wider">Alamat Lengkap</span>
                                <span class="font-bold text-slate-800 text-sm mt-0.5 block leading-relaxed">{{ $siswa->alamat ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-bold font-display text-slate-800 uppercase tracking-wider">Informasi Pengguna</h3>
                    </div>
                    <div class="card-body space-y-4">
                        @if(auth()->user()->getFotoUrl())
                            <div class="flex justify-center pb-4">
                                <img src="{{ auth()->user()->getFotoUrl() }}" alt="Foto Profile" class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 shadow-md">
                            </div>
                        @endif
                        <div class="p-4 bg-navy-50/50 rounded-xl border border-navy-100 text-navy-800 text-xs leading-relaxed space-y-2">
                            <p class="font-bold">Hak Akses: Administrator</p>
                            <p>Akun Administrator memiliki hak akses penuh ke seluruh pengelolaan master data, konfigurasi periode akademik tahun ajaran, plot jadwal pelajaran, finalisasi nilai, manajemen user serta kontrol keaktifan sistem.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>

</div>

{{-- Modal Penyesuaian & Pratinjau Foto Profil --}}
<div id="avatar-crop-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="avatar-crop-title">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 id="avatar-crop-title" class="text-base font-bold font-display text-slate-900">Sesuaikan Foto Profil</h3>
                <p class="text-xs text-slate-500 mt-0.5">Geser foto untuk mengatur posisi dan gunakan zoom agar pas di bingkai.</p>
            </div>
            <button type="button" id="avatar-crop-close" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-[280px_1fr] gap-5 items-center">
            {{-- Crop Viewport --}}
            <div class="mx-auto relative w-[280px] h-[280px] rounded-xl overflow-hidden bg-slate-900 select-none touch-none cursor-grab active:cursor-grabbing border border-slate-200" id="avatar-crop-stage">
                <canvas id="avatar-crop-canvas" class="block w-[280px] h-[280px]"></canvas>
                {{-- Circular Guide Overlay --}}
                <div class="pointer-events-none absolute inset-0" aria-hidden="true"
                    style="background: radial-gradient(circle 126px at center, transparent 125px, rgba(15, 23, 42, 0.55) 126px);">
                    <div class="absolute inset-0 m-auto w-[252px] h-[252px] rounded-full border-2 border-white/85 shadow-sm"></div>
                </div>
            </div>

            {{-- Preview & Controls --}}
            <div class="space-y-4">
                <div class="flex flex-col items-center text-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2">Pratinjau</span>
                    <canvas id="avatar-live-preview" width="160" height="160" class="w-20 h-20 rounded-full border-2 border-white shadow-md bg-white"></canvas>
                    <span class="text-[11px] text-slate-500 mt-2">Tampilan di profil &amp; sidebar</span>
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-700 mb-1.5">
                        <label for="avatar-zoom-range">Zoom</label>
                        <span id="avatar-zoom-label" class="tabular-nums text-slate-500">100%</span>
                    </div>
                    <input type="range" id="avatar-zoom-range" min="1" max="3" step="0.02" value="1"
                        class="w-full accent-navy-700 cursor-pointer">
                </div>

                <button type="button" id="avatar-crop-reset" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                    Reset Posisi &amp; Zoom
                </button>
            </div>
        </div>

        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
            <button type="button" id="avatar-crop-cancel" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" id="avatar-crop-apply" class="btn-primary text-xs">
                Terapkan Foto
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('foto');
    const avatarPreview = document.getElementById('avatar-preview');
    const avatarPlaceholder = document.getElementById('avatar-preview-placeholder');
    const clientError = document.getElementById('foto-client-error');
    const stagedBar = document.getElementById('foto-staged-bar');
    const reopenBtn = document.getElementById('foto-reopen-crop');
    const clearBtn = document.getElementById('foto-clear-staged');

    const modal = document.getElementById('avatar-crop-modal');
    const stage = document.getElementById('avatar-crop-stage');
    const cropCanvas = document.getElementById('avatar-crop-canvas');
    const livePreview = document.getElementById('avatar-live-preview');
    const zoomRange = document.getElementById('avatar-zoom-range');
    const zoomLabel = document.getElementById('avatar-zoom-label');
    const resetBtn = document.getElementById('avatar-crop-reset');
    const cancelBtn = document.getElementById('avatar-crop-cancel');
    const closeBtn = document.getElementById('avatar-crop-close');
    const applyBtn = document.getElementById('avatar-crop-apply');

    if (!fileInput || !modal || !cropCanvas || !livePreview) return;

    const STAGE_SIZE = 280;
    const OUTPUT_SIZE = 400;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    cropCanvas.width = STAGE_SIZE * dpr;
    cropCanvas.height = STAGE_SIZE * dpr;

    const cropCtx = cropCanvas.getContext('2d');
    const previewCtx = livePreview.getContext('2d');

    const initialAvatarSrc = avatarPreview?.getAttribute('src') || '';
    let stagedPreviewUrl = null;
    let stagedFile = null;
    let sourceImg = null;
    let sourceType = 'image/png';
    let sourceName = 'foto-profil.png';
    let committedSource = null;
    let zoom = 1;
    let offsetX = 0;
    let offsetY = 0;
    let dragging = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let dragOriginX = 0;
    let dragOriginY = 0;

    const showError = (msg) => {
        if (!clientError) return;
        clientError.textContent = msg || '';
        clientError.classList.toggle('hidden', !msg);
    };

    const getDrawMetrics = (targetSize) => {
        const baseScale = Math.max(STAGE_SIZE / sourceImg.naturalWidth, STAGE_SIZE / sourceImg.naturalHeight);
        const scale = baseScale * zoom;
        const dispW = sourceImg.naturalWidth * scale;
        const dispH = sourceImg.naturalHeight * scale;
        const maxX = Math.max(0, (dispW - STAGE_SIZE) / 2);
        const maxY = Math.max(0, (dispH - STAGE_SIZE) / 2);
        offsetX = Math.max(-maxX, Math.min(maxX, offsetX));
        offsetY = Math.max(-maxY, Math.min(maxY, offsetY));

        const factor = targetSize / STAGE_SIZE;
        return {
            x: ((STAGE_SIZE - dispW) / 2 + offsetX) * factor,
            y: ((STAGE_SIZE - dispH) / 2 + offsetY) * factor,
            w: dispW * factor,
            h: dispH * factor,
        };
    };

    const render = () => {
        if (!sourceImg) return;
        const m = getDrawMetrics(STAGE_SIZE * dpr);
        cropCtx.clearRect(0, 0, cropCanvas.width, cropCanvas.height);
        cropCtx.drawImage(sourceImg, m.x, m.y, m.w, m.h);

        const pm = getDrawMetrics(livePreview.width);
        previewCtx.clearRect(0, 0, livePreview.width, livePreview.height);
        previewCtx.drawImage(sourceImg, pm.x, pm.y, pm.w, pm.h);

        zoomLabel.textContent = Math.round(zoom * 100) + '%';
    };

    const resetTransform = () => {
        zoom = 1;
        offsetX = 0;
        offsetY = 0;
        zoomRange.value = '1';
        render();
    };

    const openModal = () => {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        render();
    };

    const closeModal = (keepExistingStaged) => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        if (!keepExistingStaged) {
            if (stagedFile && committedSource) {
                const dt = new DataTransfer();
                dt.items.add(stagedFile);
                fileInput.files = dt.files;
                sourceImg = committedSource.img;
                sourceType = committedSource.type;
                sourceName = committedSource.name;
                zoom = committedSource.zoom;
                offsetX = committedSource.offsetX;
                offsetY = committedSource.offsetY;
                zoomRange.value = String(zoom);
            } else {
                fileInput.value = '';
                sourceImg = null;
            }
        }
    };

    const clearStaged = () => {
        stagedFile = null;
        committedSource = null;
        sourceImg = null;
        fileInput.value = '';
        if (stagedPreviewUrl) {
            URL.revokeObjectURL(stagedPreviewUrl);
            stagedPreviewUrl = null;
        }
        stagedBar?.classList.add('hidden');
        if (initialAvatarSrc) {
            avatarPreview.src = initialAvatarSrc;
            avatarPreview.classList.remove('hidden');
            avatarPlaceholder?.classList.add('hidden');
        } else {
            avatarPreview.src = '';
            avatarPreview.classList.add('hidden');
            avatarPlaceholder?.classList.remove('hidden');
        }
    };

    fileInput.addEventListener('change', (e) => {
        showError('');
        const file = e.target.files?.[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            showError('Silakan pilih berkas gambar (JPG, PNG, WEBP, atau GIF).');
            fileInput.value = '';
            return;
        }

        const readerUrl = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(readerUrl);
            sourceImg = img;
            sourceType = file.type === 'image/png' || file.type === 'image/webp' ? file.type : 'image/jpeg';
            sourceName = file.name.replace(/\.[^.]+$/, '') + (sourceType === 'image/png' ? '.png' : sourceType === 'image/webp' ? '.webp' : '.jpg');
            resetTransform();
            openModal();
        };
        img.onerror = () => {
            URL.revokeObjectURL(readerUrl);
            showError('Gambar tidak dapat dibaca. Coba pilih gambar lain.');
            fileInput.value = '';
        };
        img.src = readerUrl;
    });

    zoomRange.addEventListener('input', () => {
        zoom = parseFloat(zoomRange.value) || 1;
        render();
    });

    stage.addEventListener('wheel', (e) => {
        e.preventDefault();
        const delta = e.deltaY < 0 ? 0.1 : -0.1;
        zoom = Math.max(1, Math.min(3, zoom + delta));
        zoomRange.value = zoom.toFixed(2);
        render();
    }, { passive: false });

    stage.addEventListener('pointerdown', (e) => {
        dragging = true;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        dragOriginX = offsetX;
        dragOriginY = offsetY;
        stage.setPointerCapture(e.pointerId);
    });

    stage.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        offsetX = dragOriginX + (e.clientX - dragStartX);
        offsetY = dragOriginY + (e.clientY - dragStartY);
        render();
    });

    const stopDrag = () => { dragging = false; };
    stage.addEventListener('pointerup', stopDrag);
    stage.addEventListener('pointercancel', stopDrag);

    resetBtn.addEventListener('click', resetTransform);
    cancelBtn.addEventListener('click', () => closeModal(false));
    closeBtn.addEventListener('click', () => closeModal(false));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal(false);
        }
    });

    reopenBtn?.addEventListener('click', () => {
        if (sourceImg) openModal();
    });
    clearBtn?.addEventListener('click', clearStaged);

    applyBtn.addEventListener('click', () => {
        if (!sourceImg) return;
        const outCanvas = document.createElement('canvas');
        outCanvas.width = OUTPUT_SIZE;
        outCanvas.height = OUTPUT_SIZE;
        const outCtx = outCanvas.getContext('2d');
        const m = getDrawMetrics(OUTPUT_SIZE);
        outCtx.drawImage(sourceImg, m.x, m.y, m.w, m.h);

        const finishBlob = (blob, mime, name) => {
            if (!blob) {
                showError('Gagal memproses foto. Coba ulangi.');
                closeModal(false);
                return;
            }
            const croppedFile = new File([blob], name, { type: mime });
            const dt = new DataTransfer();
            dt.items.add(croppedFile);
            fileInput.files = dt.files;
            stagedFile = croppedFile;
            committedSource = { img: sourceImg, type: sourceType, name: sourceName, zoom, offsetX, offsetY };

            if (stagedPreviewUrl) URL.revokeObjectURL(stagedPreviewUrl);
            stagedPreviewUrl = URL.createObjectURL(blob);
            avatarPreview.src = stagedPreviewUrl;
            avatarPreview.classList.remove('hidden');
            avatarPlaceholder?.classList.add('hidden');
            stagedBar?.classList.remove('hidden');
            closeModal(true);
        };

        outCanvas.toBlob((blob) => {
            if (blob && blob.size <= 1.8 * 1024 * 1024) {
                finishBlob(blob, sourceType, sourceName);
            } else {
                outCanvas.toBlob((jpgBlob) => {
                    finishBlob(jpgBlob, 'image/jpeg', sourceName.replace(/\.[^.]+$/, '.jpg'));
                }, 'image/jpeg', 0.9);
            }
        }, sourceType, 0.92);
    });
});
</script>
@endpush
