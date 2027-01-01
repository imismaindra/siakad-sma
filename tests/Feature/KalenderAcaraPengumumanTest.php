<?php

namespace Tests\Feature;

use App\Models\KalenderAkademik;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class KalenderAcaraPengumumanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        Notification::fake();
        $this->travelTo(CarbonImmutable::parse('2027-05-25 01:00:00', 'UTC'));
    }

    public function test_calendar_shows_published_announcements_only_to_their_audience_in_grid_and_list(): void
    {
        $admin = $this->akun('admin');
        $guru = $this->akun('guru');
        $siswa = $this->akun('siswa');
        $siswaLain = $this->akun('siswa');
        $wali = $this->akun('orang_tua');
        $waliLain = $this->akun('orang_tua');
        $tahun = TahunAjaran::create([
            'nama' => '2026/2027', 'semester' => '2',
            'tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-06-30',
        ]);
        $kelas = Kelas::create(['tahun_ajaran_id' => $tahun->id, 'tingkat' => 'X', 'nomor' => 1]);
        $kelasLain = Kelas::create(['tahun_ajaran_id' => $tahun->id, 'tingkat' => 'X', 'nomor' => 2]);
        $anak = Siswa::create([
            'user_id' => $siswa->id, 'kelas_id' => $kelas->id, 'nis' => '101',
            'nama_lengkap' => 'Siswa Kelas A', 'jenis_kelamin' => 'L',
        ]);
        $anakLain = Siswa::create([
            'user_id' => $siswaLain->id, 'kelas_id' => $kelasLain->id, 'nis' => '102',
            'nama_lengkap' => 'Siswa Kelas B', 'jenis_kelamin' => 'P',
        ]);
        $wali->orangTua()->create(['nama_lengkap' => $wali->name, 'jenis_kelamin' => 'L'])
            ->siswas()->attach([$anak->id => ['hubungan' => 'wali'], $anakLain->id => ['hubungan' => 'wali']]);
        $waliLain->orangTua()->create(['nama_lengkap' => $waliLain->name, 'jenis_kelamin' => 'L'])
            ->siswas()->attach($anakLain->id, ['hubungan' => 'wali']);

        $kelasTarget = $this->acara($admin, 'Pertemuan kelas tertentu', ['target' => 'kelas', 'kelas_id' => $kelas->id]);
        $this->acara($admin, 'Acara sekolah terbuka');
        $this->acara($admin, 'Khusus dewan guru', ['target' => 'guru']);
        $this->acara($admin, 'Khusus peserta didik', ['target' => 'siswa']);
        $this->acara($admin, 'Khusus wali murid', ['target' => 'orang_tua']);
        $this->acara($admin, 'Draf acara privat', ['is_aktif' => false, 'published_at' => null]);
        $this->acara($admin, 'Belum waktunya terbit', ['published_at' => now()->addDay()]);
        $this->acara($admin, 'Pengumuman tanpa acara', ['acara_pada' => null]);

        foreach (['grid', 'list'] as $mode) {
            $params = ['bulan' => 6, 'tahun' => 2027, 'mode' => $mode];

            $this->actingAs($guru)->get(route('guru.kalender', $params))->assertOk()
                ->assertSeeText('Acara sekolah terbuka')->assertSeeText('Khusus dewan guru')
                ->assertDontSeeText('Pertemuan kelas tertentu')->assertDontSeeText('Khusus peserta didik')
                ->assertDontSeeText('Khusus wali murid')->assertDontSeeText('Draf acara privat')
                ->assertDontSeeText('Belum waktunya terbit')->assertDontSeeText('Pengumuman tanpa acara');

            $this->actingAs($siswa)->get(route('siswa.kalender', $params))->assertOk()
                ->assertSeeText('Pertemuan kelas tertentu')->assertSeeText('Khusus peserta didik')
                ->assertDontSeeText('Khusus wali murid');
            $this->actingAs($siswaLain)->get(route('siswa.kalender', $params))->assertOk()
                ->assertDontSeeText('Pertemuan kelas tertentu');

            $this->actingAs($wali)->withSession(['active_anak_id' => $anakLain->id])
                ->get(route('orang-tua.kalender', $params))->assertOk()
                ->assertSeeText('Pertemuan kelas tertentu')->assertSeeText('Khusus wali murid')
                ->assertDontSeeText('Khusus peserta didik');
            $this->actingAs($waliLain)->get(route('orang-tua.kalender', $params))->assertOk()
                ->assertDontSeeText('Pertemuan kelas tertentu');

            $response = $this->actingAs($admin)->get(route('admin.kalender.index', $params + ['kategori' => 'pengumuman']))
                ->assertOk()->assertSeeText('Pertemuan kelas tertentu')->assertDontSeeText('Draf acara privat')
                ->assertDontSeeText('Belum waktunya terbit')
                ->assertSee(route('admin.pengumuman.edit', $kelasTarget), false);
            $this->actingAs($wali)->get(route('orang-tua.kalender', $params))
                ->assertSee(route('orang-tua.pengumuman.show', $kelasTarget), false);

            if ($mode === 'grid') {
                $response->assertViewHas('calendarData', function (array $weeks) {
                    $hari = collect($weeks)->collapse()->first(fn (array $day) => $day['date']->toDateString() === '2027-06-01');

                    return $hari['events']->contains('judul', 'Pertemuan kelas tertentu');
                });
            } else {
                $response->assertDontSee('title="Hapus Agenda"', false);
            }
        }
    }

    public function test_calendar_uses_the_latest_announcement_schedule_and_activation(): void
    {
        $admin = $this->akun('admin');
        $guru = $this->akun('guru');
        $data = [
            'judul' => 'Rapat yang akan dipindah', 'konten' => 'Agenda rapat guru.',
            'target' => 'guru', 'acara_pada' => '2027-06-15T10:00',
        ];

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), $data)
            ->assertRedirect(route('admin.pengumuman.index'));
        $pengumuman = Pengumuman::where('judul', $data['judul'])->sole();
        $juni = route('guru.kalender', ['bulan' => 6, 'tahun' => 2027, 'mode' => 'list']);
        $juli = route('guru.kalender', ['bulan' => 7, 'tahun' => 2027, 'mode' => 'list']);
        $tidakAdaDiKalender = fn ($events) => ! collect($events->items())->contains('judul', $data['judul']);
        $this->actingAs($guru)->get($juni)->assertOk()->assertSeeText($data['judul']);

        $this->actingAs($admin)->put(route('admin.pengumuman.update', $pengumuman), array_replace($data, [
            'acara_pada' => '2027-07-01T09:30',
        ]))->assertRedirect(route('admin.pengumuman.index'))->assertSessionHasNoErrors();
        $this->actingAs($guru)->get($juni)->assertOk()->assertViewHas('events', $tidakAdaDiKalender);
        $this->get($juli)->assertOk()->assertSeeText($data['judul'])->assertSeeText('09:30 WIB');

        $this->actingAs($admin)->patchJson(route('admin.pengumuman.toggle-aktif', $pengumuman))->assertOk();
        $this->actingAs($guru)->get($juli)->assertOk()->assertViewHas('events', $tidakAdaDiKalender);
        $this->actingAs($admin)->patchJson(route('admin.pengumuman.toggle-aktif', $pengumuman))->assertOk();
        $this->actingAs($guru)->get($juli)->assertOk()->assertSeeText($data['judul']);

        $this->actingAs($admin)->delete(route('admin.pengumuman.destroy', $pengumuman))
            ->assertRedirect(route('admin.pengumuman.index'));
        $this->actingAs($guru)->get($juli)->assertOk()->assertViewHas('events', $tidakAdaDiKalender);
        $this->assertDatabaseCount('kalender_akademiks', 0);
    }

    public function test_calendar_paginates_announcements_and_standard_agendas_together(): void
    {
        $admin = $this->akun('admin');
        $guru = $this->akun('guru');

        foreach (range(1, 15) as $day) {
            KalenderAkademik::create([
                'judul' => "Kegiatan akademik hari {$day}", 'kategori' => 'kegiatan', 'target' => 'semua',
                'is_aktif' => true, 'tanggal_mulai' => sprintf('2027-06-%02d', $day), 'created_by' => $admin->id,
            ]);
        }
        $this->acara($admin, 'Acara di awal bulan');

        $params = ['bulan' => 6, 'tahun' => 2027, 'mode' => 'list'];
        $this->actingAs($guru)->get(route('guru.kalender', $params))->assertOk()
            ->assertSeeText('Acara di awal bulan')->assertDontSeeText('Kegiatan akademik hari 15');
        $this->get(route('guru.kalender', $params + ['page' => 2]))->assertOk()
            ->assertSeeText('Kegiatan akademik hari 15')->assertDontSeeText('Acara di awal bulan');
        $this->get(route('guru.kalender', $params + ['kategori' => 'kegiatan']))->assertOk()
            ->assertSeeText('Kegiatan akademik hari 15')->assertDontSeeText('Acara di awal bulan');
    }

    private function akun(string $role): User
    {
        $user = User::factory()->create(['role' => $role, 'is_active' => true]);
        $user->assignRole($role);

        return $user;
    }

    private function acara(User $admin, string $judul, array $attributes = []): Pengumuman
    {
        return Pengumuman::create($attributes + [
            'user_id' => $admin->id, 'judul' => $judul, 'konten' => 'Informasi acara.',
            'target' => 'semua', 'is_aktif' => true, 'published_at' => now(),
            'acara_pada' => '2027-05-31 18:30:00', 'batas_respons_pada' => '2027-05-30 18:30:00',
        ]);
    }
}
