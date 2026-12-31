<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_profile_edit_renders_cropper_and_preview_controls_and_uploads_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'guru',
            'is_active' => true,
        ]);
        $user->assignRole('guru');

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('id="avatar-preview"', false)
            ->assertSee('id="avatar-crop-modal"', false)
            ->assertSee('id="avatar-crop-canvas"', false)
            ->assertSee('id="avatar-live-preview"', false)
            ->assertSee('id="avatar-zoom-range"', false);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Budi Santoso',
                'foto' => UploadedFile::fake()->image('cropped-avatar.png', 400, 400),
            ])
            ->assertRedirect();

        $user->refresh();
        $this->assertNotNull($user->foto);
        Storage::disk('public')->assertExists($user->foto);
    }
}
