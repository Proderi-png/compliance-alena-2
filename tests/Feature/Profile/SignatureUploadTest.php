<?php
// tests/Feature/Profile/SignatureUploadTest.php
namespace Tests\Feature\Profile;

use App\Models\ProfileModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
