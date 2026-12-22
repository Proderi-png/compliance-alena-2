<?php

namespace Tests\Feature\Help;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * Instructivo en video para clientes.
 *
 * Debe ejecutarse con una base de datos de pruebas aislada.
 */
class InstructiveGuideTest extends TestCase
{
    use RefreshDatabase;

    private const ROUTES = ['help.guide.index', 'help.guide.video'];

    private function clientUser(): User
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permission = Permission::firstOrCreate(
            ['name' => 'service.requests', 'guard_name' => 'web'],
            ['title' => 'Solicitudes de servicio']
        );
        $user = User::factory()->create();
        $user->givePermissionTo($permission);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        foreach (self::ROUTES as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_user_without_permission_gets_403(): void
    {
        $user = User::factory()->create();

        foreach (self::ROUTES as $route) {
            $this->actingAs($user)->get(route($route))->assertForbidden();
        }
    }

    public function test_client_sees_the_video_page(): void
    {
        $this->withoutVite();

        $this->actingAs($this->clientUser())
            ->get(route('help.guide.index'))
            ->assertOk()
            ->assertSee('Instructivo de Debidas Diligencias')
            ->assertSee(route('help.guide.video'), false);
    }

    public function test_client_can_open_the_video_file(): void
    {
        $this->actingAs($this->clientUser())
            ->get(route('help.guide.video'))
            ->assertOk()
            ->assertHeader('Content-Type', 'video/mp4');
    }
}
