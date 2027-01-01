<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Notifications\PengumumanBaruNotification;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengumumanLampiranDanKehadiranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        Notification::fake();
        $this->travelTo(now()->setDate(2027, 1, 10)->setTime(1, 0));
    }

    public function test_admin_can_use_cover_add_multiple_private_attachments_and_remove_one(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $admin = $this->akun('admin');
        $guru = $this->akun('guru');
        $siswa = $this->akun('siswa');

        $this->actingAs($admin)->get(route('admin.pengumuman.create'))
            ->assertOk()
            ->assertSee('name="lampiran[]" multiple', false)
            ->assertDontSee('name="batas_respons_pada"', false)
            ->assertDontSee('name="published_at"', false);

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'judul' => 'Rapat Guru',
            'konten' => 'Rapat persiapan semester.',
            'target' => 'guru',
            'gambar' => UploadedFile::fake()->image('cover.png'),
            'lampiran' => [
                UploadedFile::fake()->create('Undangan.pdf', 10, 'application/pdf'),
                UploadedFile::fake()->create('Agenda.pdf', 8, 'application/pdf'),
            ],
        ])->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Pengumuman::where('judul', 'Rapat Guru')->sole();
        [$undangan, $agenda] = $pengumuman->lampiran()->orderBy('id')->get()->all();
        Storage::disk('public')->assertExists($pengumuman->gambar);
        Storage::disk('local')->assertExists([$undangan->path, $agenda->path]);
        Storage::disk('public')->assertMissing($undangan->path);

        $download = route('pengumuman.lampiran', [$pengumuman, $undangan]);
        $this->actingAs($siswa)->get($download)->assertNotFound();
        $this->actingAs($guru)->get($download)->assertDownload('Undangan.pdf');
        $this->actingAs($guru)->get(route('guru.pengumuman.show', $pengumuman))
            ->assertOk()->assertSeeText('Undangan.pdf')->assertSeeText('Agenda.pdf')->assertSee($pengumuman->gambar_url);

        $this->actingAs($admin)->get(route('admin.pengumuman.edit', $pengumuman))
            ->assertOk()->assertSeeText('Agenda.pdf');
        $this->actingAs($admin)->put(route('admin.pengumuman.update', $pengumuman), [
            'judul' => 'Rapat Guru',
            'konten' => 'Rapat persiapan semester.',
            'target' => 'guru',
            'hapus_lampiran' => [$undangan->id],
            'lampiran' => [UploadedFile::fake()->create('Bahan.pdf', 5, 'application/pdf')],
        ])->assertRedirect(route('admin.pengumuman.index'));

        Storage::disk('local')->assertMissing($undangan->path);
        Storage::disk('local')->assertExists($agenda->path);
        $this->assertEqualsCanonicalizing(['Bahan.pdf', 'Agenda.pdf'], $pengumuman->lampiran()->pluck('nama')->all());
        $this->actingAs($guru)->get($download)->assertNotFound();
    }

    public function test_expired_unanswered_invite_is_counted_as_not_attending_and_cannot_be_changed(): void
    {
        $admin = $this->akun('admin');
        $hadir = $this->akun('guru', 'Hadir Contoh');
        $menolak = $this->akun('guru', 'Menolak Contoh');
        $abaikan = $this->akun('guru', 'Belum Jawab Contoh');
        $diLuarTarget = $this->akun('siswa');

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'judul' => 'Pertemuan Guru',
            'konten' => 'Mohon memberi tanggapan.',
            'target' => 'guru',
            'acara_pada' => '2027-01-12T09:00',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Pengumuman::where('judul', 'Pertemuan Guru')->sole();
        $this->assertSame('2027-01-12 02:00:00', $pengumuman->acara_pada->toDateTimeString());
        $this->assertSame('2027-01-11 02:00:00', $pengumuman->batas_respons_pada->toDateTimeString());
        Notification::assertSentTo($hadir, PengumumanBaruNotification::class);
        Notification::assertNotSentTo($diLuarTarget, PengumumanBaruNotification::class);

        $detail = route('guru.pengumuman.show', $pengumuman);
        $url = route('pengumuman.konfirmasi', $pengumuman);
        $this->actingAs($diLuarTarget)->post($url, ['pilihan' => 'hadir'])->assertNotFound();
        $this->actingAs($hadir)->get($detail)->assertOk()->assertSeeText('Abaikan dulu');
        $this->actingAs($hadir)->from($detail)->post($url, ['pilihan' => 'hadir'])->assertRedirect($detail);
        $this->actingAs($menolak)->post($url, ['pilihan' => 'hadir'])->assertSessionHasNoErrors();
        $this->actingAs($menolak)->post($url, ['pilihan' => 'tidak_hadir'])->assertSessionHasNoErrors();
        $this->actingAs($abaikan)->post($url, ['pilihan' => 'hadir'])->assertSessionHasNoErrors();
        $this->actingAs($abaikan)->post($url, ['pilihan' => 'abaikan'])->assertSessionHasNoErrors();

        $rekap = route('admin.pengumuman.kehadiran', $pengumuman);
        $this->actingAs($admin)->get($rekap)->assertOk()
            ->assertViewHas('ringkasan', ['hadir' => 1, 'tidak_hadir' => 1, 'belum' => 1]);

        $this->travelTo($pengumuman->batas_respons_pada);
        $this->actingAs($abaikan)->get($detail)->assertOk()->assertSeeText('Tidak hadir otomatis');
        $this->actingAs($abaikan)->from($detail)->post($url, ['pilihan' => 'hadir'])
            ->assertRedirect($detail)->assertSessionHasErrors('pilihan');
        $this->actingAs($admin)->get($rekap . '?status=tidak_hadir')
            ->assertOk()->assertViewHas('ringkasan', ['hadir' => 1, 'tidak_hadir' => 2, 'belum' => 0])
            ->assertSeeText('Tidak hadir otomatis')->assertSeeText($abaikan->name)->assertSeeText($menolak->name)
            ->assertDontSeeText($hadir->name);
        $this->assertDatabaseCount('pengumuman_respons', 2);
    }

    public function test_class_rsvp_includes_students_and_their_guardians_once(): void
    {
        $admin = $this->akun('admin');
        $student = $this->akun('siswa');
        $outside = $this->akun('siswa');
        $guardian = $this->akun('orang_tua');
        $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => '2',
            'tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-06-30']);
        $kelas = Kelas::create(['tahun_ajaran_id' => $tahun->id, 'tingkat' => 'X', 'nomor' => 1]);
        $otherClass = Kelas::create(['tahun_ajaran_id' => $tahun->id, 'tingkat' => 'X', 'nomor' => 2]);
        $anak = Siswa::create(['user_id' => $student->id, 'kelas_id' => $kelas->id,
            'nis' => '001', 'nama_lengkap' => 'Anak Pertama', 'jenis_kelamin' => 'L']);
        $anakKedua = Siswa::create(['user_id' => $outside->id, 'kelas_id' => $otherClass->id,
            'nis' => '002', 'nama_lengkap' => 'Anak Kedua', 'jenis_kelamin' => 'P']);
        $guardian->orangTua()->create(['nama_lengkap' => $guardian->name, 'jenis_kelamin' => 'L'])
            ->siswas()->attach([$anak->id => ['hubungan' => 'wali'], $anakKedua->id => ['hubungan' => 'wali']]);

        $pengumuman = Pengumuman::create([
            'user_id' => $admin->id, 'judul' => 'Rapat kelas', 'konten' => 'Konfirmasi rapat.',
            'target' => 'kelas', 'kelas_id' => $kelas->id, 'is_aktif' => true, 'published_at' => now(),
            'acara_pada' => now()->addDays(2), 'batas_respons_pada' => now()->addDay(),
        ]);
        $this->assertEqualsCanonicalizing(
            [$student->id, $guardian->id],
            $pengumuman->penerimaKonfirmasi()->pluck('id')->all()
        );

        $url = route('pengumuman.konfirmasi', $pengumuman);
        $this->actingAs($outside)->post($url, ['pilihan' => 'hadir'])->assertNotFound();
        $this->actingAs($guardian)->withSession(['active_anak_id' => $anakKedua->id])
            ->get(route('orang-tua.pengumuman.show', $pengumuman))->assertOk()->assertSeeText('Konfirmasi kehadiran');
        $this->actingAs($guardian)->post($url, ['pilihan' => 'hadir'])->assertSessionHasNoErrors();
        $this->actingAs($student)->post($url, ['pilihan' => 'hadir'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('pengumuman_respons', 2);

        $pengumuman->update(['kelas_id' => null]);
        $this->assertFalse($pengumuman->penerimaKonfirmasi()->exists());
        $this->actingAs($student)->post($url, ['pilihan' => 'tidak_hadir'])->assertNotFound();
    }

    public function test_event_deadline_is_calculated_automatically_from_event_time(): void
    {
        $admin = $this->akun('admin');
        $data = [
            'judul' => 'Pertemuan',
            'konten' => 'Konfirmasi kehadiran.',
            'target' => 'semua',
            'acara_pada' => '2027-01-10T12:00',
        ];

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), $data)
            ->assertSessionHasErrors('acara_pada');

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), array_merge($data, [
            'acara_pada' => '2027-01-11T10:00',
            'batas_respons_pada' => '2027-01-11T09:00',
        ]))->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Pengumuman::where('judul', 'Pertemuan')->sole();
        $this->assertSame('2027-01-11 03:00:00', $pengumuman->acara_pada->toDateTimeString());
        $this->assertSame('2027-01-10 03:00:00', $pengumuman->batas_respons_pada->toDateTimeString());
        $this->assertSame('2027-01-10 01:00:00', $pengumuman->published_at->toDateTimeString());
        $this->assertTrue($pengumuman->konfirmasiDibuka());
    }

    public function test_expired_draft_stays_inactive_until_event_is_rescheduled(): void
    {
        $admin = $this->akun('admin');
        $guru = $this->akun('guru');
        $data = [
            'judul' => 'Draf rapat',
            'konten' => 'Konfirmasi kehadiran.',
            'target' => 'guru',
            'acara_pada' => '2027-01-12T09:00',
            'is_aktif' => 0,
        ];

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), $data)
            ->assertRedirect(route('admin.pengumuman.index'));
        $draf = Pengumuman::where('judul', $data['judul'])->sole();
        $this->travelTo($draf->batas_respons_pada);

        $toggle = route('admin.pengumuman.toggle-aktif', $draf);
        $edit = route('admin.pengumuman.edit', $draf);
        $update = route('admin.pengumuman.update', $draf);

        $this->patchJson($toggle)->assertUnprocessable()->assertJsonValidationErrors('acara_pada');
        $this->from($edit)->put($update, array_replace($data, ['is_aktif' => 1]))
            ->assertRedirect($edit)->assertSessionHasErrors('acara_pada');
        $this->assertFalse($draf->fresh()->is_aktif);
        $this->assertNull($draf->fresh()->published_at);
        Notification::assertNothingSent();

        $this->put($update, array_replace($data, ['acara_pada' => '2027-01-13T09:00']))
            ->assertRedirect(route('admin.pengumuman.index'))->assertSessionHasNoErrors();
        $this->patchJson($toggle)->assertOk()->assertJsonPath('is_aktif', true);
        $this->assertTrue($draf->fresh()->konfirmasiDibuka());
        Notification::assertSentTo($guru, PengumumanBaruNotification::class);
    }

    public function test_edit_keeps_legacy_deadline_when_event_time_is_unchanged(): void
    {
        $admin = $this->akun('admin');
        $pengumuman = Pengumuman::create([
            'user_id' => $admin->id,
            'judul' => 'Rapat lama',
            'konten' => 'Konfirmasi kehadiran.',
            'target' => 'guru',
            'is_aktif' => true,
            'published_at' => now(),
            'acara_pada' => '2027-01-12 02:00:35',
            'batas_respons_pada' => '2027-01-12 01:00:00',
        ]);
        $this->travelTo(now()->addDay()->addHours(9));
        $data = [
            'judul' => 'Judul rapat diperbaiki',
            'konten' => $pengumuman->konten,
            'target' => $pengumuman->target,
            'acara_pada' => '2027-01-12T09:00',
        ];
        $update = route('admin.pengumuman.update', $pengumuman);

        $this->actingAs($admin)->put($update, $data)->assertRedirect(route('admin.pengumuman.index'));
        $pengumuman->refresh();
        $this->assertSame($data['judul'], $pengumuman->judul);
        $this->assertSame('2027-01-12 02:00:35', $pengumuman->acara_pada->toDateTimeString());
        $this->assertSame('2027-01-12 01:00:00', $pengumuman->batas_respons_pada->toDateTimeString());
        $this->assertTrue($pengumuman->konfirmasiDibuka());

        $this->put($update, array_replace($data, ['acara_pada' => '2027-01-13T09:00']))
            ->assertRedirect(route('admin.pengumuman.index'))->assertSessionHasNoErrors();
        $this->assertSame('2027-01-12 02:00:00', $pengumuman->fresh()->batas_respons_pada->toDateTimeString());
    }

    private function akun(string $role, ?string $name = null): User
    {
        $user = User::factory()->create(array_filter(['role' => $role, 'name' => $name, 'is_active' => true]));
        $user->assignRole($role);

        return $user;
    }
}
