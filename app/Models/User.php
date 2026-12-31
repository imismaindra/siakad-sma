<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'role', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('user')
            ->setDescriptionForEvent(fn (string $eventName) => "Akun {$this->name} telah di-{$eventName}");
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',       // Denormalized primary role string (kept for backward compat)
        'foto',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ─────────────────────────────────────────────
    //  Scopes
    // ─────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * @deprecated Gunakan hasRole() dari Spatie.
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    // ─────────────────────────────────────────────
    //  Role Helpers (backward-compatible)
    // ─────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin->value) || $this->role === UserRole::Admin->value;
    }

    public function isGuru(): bool
    {
        return $this->hasRole(UserRole::Guru->value) || $this->role === UserRole::Guru->value;
    }

    public function isSiswa(): bool
    {
        return $this->hasRole(UserRole::Siswa->value) || $this->role === UserRole::Siswa->value;
    }

    public function isOrangTua(): bool
    {
        return $this->hasRole(UserRole::OrangTua->value) || $this->role === UserRole::OrangTua->value;
    }

    /**
     * Primary role enum (dari kolom `role`).
     * Digunakan untuk redirect dashboard & layout selection.
     */
    public function primaryRole(): ?UserRole
    {
        return UserRole::tryFrom($this->role);
    }

    // ─────────────────────────────────────────────
    //  Relationships
    // ─────────────────────────────────────────────

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }

    public function orangTua(): HasOne
    {
        return $this->hasOne(OrangTua::class);
    }

    public function kelasWali(): HasOne
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id');
    }

    public function notificationSetting(): HasOne
    {
        return $this->hasOne(UserNotificationSetting::class);
    }

    public function getOrCreateNotificationSetting(): UserNotificationSetting
    {
        return $this->notificationSetting()->firstOrCreate(
            ['user_id' => $this->id],
            [
                'channel_in_app' => true,
                'channel_mail' => true,
                'channel_telegram' => false,
                'channel_whatsapp' => false,
                'notify_alpa' => true,
                'notify_nilai' => true,
                'notify_pengumuman' => true,
                'notify_qr_sesi' => true,
            ]
        );
    }

    public function routeNotificationForTelegram(): ?string
    {
        return $this->notificationSetting?->telegram_chat_id;
    }

    public function routeNotificationForWhatsApp(): ?string
    {
        if ($this->notificationSetting?->whatsapp_number) {
            return $this->notificationSetting->whatsapp_number;
        }

        if ($this->isSiswa() && $this->siswa?->no_telepon) {
            return $this->siswa->no_telepon;
        }

        if ($this->isGuru() && $this->guru?->no_telepon) {
            return $this->guru->no_telepon;
        }

        if ($this->isOrangTua() && $this->orangTua?->no_telepon) {
            return $this->orangTua->no_telepon;
        }

        return null;
    }

    public function getFotoUrl(): ?string
    {
        $path = $this->foto;
        if (! $path && $this->isGuru() && $this->guru) {
            $path = $this->guru->foto;
        }
        if (! $path && $this->isSiswa() && $this->siswa) {
            $path = $this->siswa->foto;
        }

        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }
}

