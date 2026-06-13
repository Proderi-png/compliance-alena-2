<?php
// tests/Feature/Profile/SignatureUploadTest.php
namespace Tests\Feature\Profile;

use App\Models\ProfileModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SignatureUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_model_accepts_signature_path(): void
    {
        $user = User::factory()->create();

        $profile = ProfileModel::create([
            'user_id'        => $user->id,
            'signature_path' => 'signatures/' . $user->id . '/signature.png',
        ]);

        $this->assertSame('signatures/' . $user->id . '/signature.png', $profile->signature_path);

        $this->assertDatabaseHas('profiles', [
            'user_id'        => $user->id,
            'signature_path' => 'signatures/' . $user->id . '/signature.png',
        ]);
    }

    public function test_operator_can_upload_signature(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('firma.png', 200, 80);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'      => $user->name,
                'signature' => $file,
            ])
            ->assertRedirect(route('profile.index'));

        Storage::disk('public')->assertExists('signatures/' . $user->id . '/signature.png');

        $this->assertDatabaseHas('profiles', [
            'user_id'        => $user->id,
            'signature_path' => 'signatures/' . $user->id . '/signature.png',
        ]);
    }

    public function test_operator_can_remove_signature(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Storage::disk('public')->put('signatures/' . $user->id . '/signature.png', 'fake-data');
        ProfileModel::updateOrCreate(
            ['user_id' => $user->id],
            ['signature_path' => 'signatures/' . $user->id . '/signature.png']
        );

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'             => $user->name,
                'remove_signature' => '1',
            ])
            ->assertRedirect(route('profile.index'));

        Storage::disk('public')->assertMissing('signatures/' . $user->id . '/signature.png');

        $profile = ProfileModel::where('user_id', $user->id)->first();
        $this->assertNull($profile->signature_path);
    }

    public function test_non_image_file_is_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'      => $user->name,
                'signature' => $file,
            ])
            ->assertSessionHasErrors('signature');

        Storage::disk('public')->assertMissing('signatures/' . $user->id . '/signature.pdf');
    }

    public function test_existing_signature_unchanged_when_no_file_submitted(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Storage::disk('public')->put('signatures/' . $user->id . '/signature.png', 'fake-data');
        ProfileModel::updateOrCreate(
            ['user_id' => $user->id],
            ['signature_path' => 'signatures/' . $user->id . '/signature.png']
        );

        $this->actingAs($user)
            ->put(route('profile.update'), ['name' => 'Nuevo Nombre'])
            ->assertRedirect(route('profile.index'));

        $this->assertDatabaseHas('profiles', [
            'user_id'        => $user->id,
            'signature_path' => 'signatures/' . $user->id . '/signature.png',
        ]);
    }
}
