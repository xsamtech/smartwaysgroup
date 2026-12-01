<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PasswordResetCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const LOGIN = '/brdkfy6de4ijz1/login';

    public function test_first_registration_creates_an_administrator_and_closes_the_form(): void
    {
        $this->withoutVite();
        $this->get(self::LOGIN)->assertOk()->assertViewHas('registrationOpen', true);
        $this->get('/register')->assertOk()->assertSee('Créer un compte');

        $this->post('/register', [
            'firstname' => 'Jeanne',
            'lastname' => 'Mbuyi',
            'surname' => 'Kabeya',
            'email' => 'jeanne@example.com',
            'password' => 'Test1234',
            'password_confirmation' => 'Test1234',
        ])->assertRedirect('/brdkfy6de4ijz1');

        $user = User::query()->sole();
        $role = $user->roles()->sole();
        $this->assertSame('Jeanne', $user->firstname);
        $this->assertSame('Mbuyi', $user->lastname);
        $this->assertSame('Kabeya', $user->surname);
        $this->assertArrayNotHasKey('name', $user->getAttributes());
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->can('manage-admin'));
        $this->assertTrue(Hash::check('Test1234', $user->password));
        $this->assertSame('Administrateur', $role->getTranslation('role_name', 'fr'));
        $this->assertSame('Administrator', $role->getTranslation('role_name', 'en'));
        $this->assertSame("Gestion complète des données de l'application.", $role->getTranslation('role_description', 'fr'));

        $reset = DB::table('password_resets')->where('email', $user->email)->sole();
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $reset->token);
        $this->assertNull($reset->former_password);

        $this->post('/brdkfy6de4ijz1/logout')->assertRedirect(self::LOGIN);
        $this->get(self::LOGIN)->assertOk()->assertViewHas('registrationOpen', false);
        $this->get('/register')->assertForbidden()->assertSee('page-misc-error-light.png');
        $this->post('/register', [])->assertForbidden();

        $user->delete();
        $this->get('/register')->assertForbidden();
    }

    public function test_an_existing_user_closes_registration_even_if_soft_deleted(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $this->withoutVite()->get(self::LOGIN)->assertOk()->assertViewHas('registrationOpen', false);
        $this->get('/register')->assertForbidden();
        $this->post('/register', [])->assertForbidden();
    }

    public function test_registration_errors_are_available_to_the_react_form(): void
    {
        $this->withoutVite()->followingRedirects()
            ->from('/register')->post('/register', [])
            ->assertOk()
            ->assertSee('window.smartwaysAuth', false)
            ->assertSee('obligatoire');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_password_recovery_sends_a_single_use_code(): void
    {
        Notification::fake();
        $user = User::factory()->create(['status' => 'activated']);

        $this->withoutVite()->get('/forgot-password')->assertOk()->assertSee('Mot de passe oublié');
        $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect(route('password.reset', ['email' => $user->email]))->assertSessionHas('status');

        $message = Notification::sent($user, PasswordResetCode::class)->sole();
        $this->get(route('password.reset', ['email' => $user->email]))->assertOk();
        $data = [
            'email' => $user->email,
            'token' => $message->code,
            'password' => 'new-long-password',
            'password_confirmation' => 'new-long-password',
        ];
        $this->post('/reset-password', $data)->assertRedirect(self::LOGIN);
        $this->assertTrue(Hash::check('new-long-password', $user->fresh()->password));
        $this->assertDatabaseMissing('password_resets', ['email' => $user->email]);
        $this->post('/reset-password', $data)->assertSessionHasErrors('token');
    }

    public function test_missing_pages_use_the_error_template_and_keep_their_status(): void
    {
        $this->get('/page-qui-n-existe-pas')->assertNotFound()->assertSee('page-misc-error-light.png');
    }
}
