<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pengumuman extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('pengumuman')
            ->setDescriptionForEvent(fn (string $eventName) => "Pengumuman '{$this->judul}' telah di-{$eventName}");
    }

    protected $table = 'pengumumans';

    protected $fillable = [
        'user_id',
        'judul',
        'konten',
        'gambar',
        'dokumen',
        'dokumen_nama',
        'target',
        'kelas_id',
        'is_aktif',
        'kirim_email',
        'published_at',
        'acara_pada',
        'batas_respons_pada',
    ];

    protected $appends = [
        'gambar_url',
        'dokumen_url',
        'published_at_formatted',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
            'kirim_email' => 'boolean',
            'published_at' => 'datetime',
            'acara_pada' => 'datetime',
            'batas_respons_pada' => 'datetime',
        ];
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->whereNotNull('published_at');
    }

    public function scopeAcaraTerbit(Builder $query): Builder
    {
        return $query->whereNotNull('acara_pada')->where('published_at', '<=', now());
    }

    public function scopeFilterPencarian(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
                ->orWhere('konten', 'like', "%{$search}%");
        });
    }

    public function scopeUntukAktifDanMendatang(Builder $query): Builder
    {
        $sekarang = now();
        $batasBerjalan = $sekarang->copy()->subHours(3);

        return $query
            ->where(function (Builder $q) use ($batasBerjalan) {
                $q->whereNull('acara_pada')
                    ->orWhere('acara_pada', '>=', $batasBerjalan);
            })
            ->orderByRaw(
                'CASE WHEN acara_pada IS NOT NULL AND acara_pada <= ? THEN 0 WHEN acara_pada IS NOT NULL THEN 1 ELSE 2 END ASC',
                [$sekarang]
            )
            ->orderByRaw('CASE WHEN acara_pada IS NOT NULL THEN acara_pada END ASC')
            ->latest('published_at');
    }

    public function scopeAcaraSudahLewat(Builder $query): Builder
    {
        return $query
            ->whereNotNull('acara_pada')
            ->where('acara_pada', '<', now()->subHours(3))
            ->latest('acara_pada');
    }

    public function statusAcara(): ?string
    {
        if (! $this->acara_pada) {
            return null;
        }

        $sekarang = now();
        if ($this->acara_pada->gt($sekarang)) {
            return 'akan_datang';
        }

        if ($this->acara_pada->gte($sekarang->copy()->subHours(3))) {
            return 'sedang_berjalan';
        }

        return 'sudah_lewat';
    }

    public function scopeForUser($query, User $user)
    {
        return $query->aktif()->where(function ($q) use ($user) {
            $q->where('target', 'semua');

            if ($user->isGuru()) {
                $q->orWhere('target', 'guru');
            } elseif ($user->isSiswa() && $user->siswa) {
                $q->orWhere('target', 'siswa');
                if ($user->siswa->kelas_id) {
                    $q->orWhere(function ($sub) use ($user) {
                        $sub->where('target', 'kelas')->where('kelas_id', $user->siswa->kelas_id);
                    });
                }
            } elseif ($user->isOrangTua() && $user->orangTua) {
                $q->orWhere('target', 'orang_tua');
                $kelasIds = $user->orangTua->siswas()->pluck('kelas_id')->filter()->unique();
                if ($kelasIds->isNotEmpty()) {
                    $q->orWhere(function ($sub) use ($kelasIds) {
                        $sub->where('target', 'kelas')->whereIn('kelas_id', $kelasIds);
                    });
                }
            }
        });
    }

    public function muatDetail(User $user): void
    {
        $this->load(['lampiran', 'pembuat', 'respons' => fn ($query) => $query->where('user_id', $user->id)]);

        $user->unreadNotifications()
            ->where('data->type', 'pengumuman_baru')
            ->where('data->pengumuman_id', $this->id)
            ->update(['read_at' => now()]);
    }

    public function ditujukanKepada(User $user): bool
    {
        return $user->hasRole($user->role)
            && ($user->role !== 'orang_tua' || $user->can('lihat-data-anak'))
            && $this->penerimaKonfirmasi()->whereKey($user->id)->exists();
    }

    public function penerimaKonfirmasi(): Builder
    {
        $kelasId = $this->kelas_id;

        if ($this->target === 'kelas' && ! $kelasId) {
            return User::query()->whereKey([]);
        }

        return User::query()->aktif()
            ->where(function (Builder $query) use ($kelasId) {
                if (in_array($this->target, ['semua', 'guru'], true)) {
                    $query->orWhere('role', 'guru');
                }

                if (in_array($this->target, ['semua', 'siswa', 'kelas'], true)) {
                    $query->orWhere(function (Builder $siswa) use ($kelasId) {
                        $siswa->where('role', 'siswa')->whereHas('siswa', function (Builder $profil) use ($kelasId) {
                            if ($this->target === 'kelas') {
                                $profil->where('kelas_id', $kelasId);
                            }
                        });
                    });
                }

                if (in_array($this->target, ['semua', 'orang_tua', 'kelas'], true)) {
                    $query->orWhere(function (Builder $wali) use ($kelasId) {
                        $wali->where('role', 'orang_tua')->whereHas('orangTua.siswas', function (Builder $anak) use ($kelasId) {
                            if ($this->target === 'kelas') {
                                $anak->where('kelas_id', $kelasId);
                            }
                        });
                    });
                }
            });
    }

    public function konfirmasiDitutup(): bool
    {
        return $this->batas_respons_pada !== null && now()->gte($this->batas_respons_pada);
    }

    public function konfirmasiDibuka(): bool
    {
        return $this->acara_pada !== null
            && $this->batas_respons_pada !== null
            && $this->is_aktif
            && $this->published_at?->lte(now())
            && ! $this->konfirmasiDitutup();
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(PengumumanLampiran::class);
    }

    public function respons(): HasMany
    {
        return $this->hasMany(PengumumanRespons::class);
    }

    // Accessors
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        $cleanPath = ltrim($this->gambar, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }

    public function getDokumenUrlAttribute(): ?string
    {
        if (! $this->dokumen) {
            return null;
        }

        if (str_starts_with($this->dokumen, 'http://') || str_starts_with($this->dokumen, 'https://')) {
            return $this->dokumen;
        }

        $cleanPath = ltrim($this->dokumen, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }

    public function getPublishedAtFormattedAttribute(): ?string
    {
        return $this->published_at ? $this->published_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY · HH:mm') . ' WIB' : null;
    }

    // Relationships
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }
}
