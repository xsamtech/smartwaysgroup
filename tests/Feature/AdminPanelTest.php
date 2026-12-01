<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Pricing;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private const PREFIX = '/brdkfy6de4ijz1';

    public function test_administration_requires_an_activated_administrator(): void
    {
        $this->get(self::PREFIX)->assertRedirect(self::PREFIX.'/login');
        $this->withoutVite()->get(self::PREFIX.'/login')->assertOk()->assertSee('Connexion');

        $user = User::factory()->create(['status' => 'activated']);
        $this->actingAs($user)->get(self::PREFIX)->assertForbidden();
        $this->getJson('/api/v1/users')->assertForbidden();

        $this->actingAs($this->administrator())->withoutVite()
            ->get(self::PREFIX)->assertOk()->assertSee('Tableau de bord');
    }

    public function test_an_administrator_can_switch_the_panel_to_english(): void
    {
        $this->actingAs($this->administrator())->withoutVite();
        $this->from(self::PREFIX.'/user')->post(self::PREFIX.'/locale/en')->assertRedirect(self::PREFIX.'/user');

        $this->get(self::PREFIX.'/user')->assertOk()->assertSee('lang="en"', false)->assertSee('Users');
    }

    public function test_login_and_logout_use_the_administrator_session(): void
    {
        $admin = $this->administrator();

        $admin->update(['username' => 'ExampleAdmin', 'phone' => '+243812345678']);
        $this->post(self::PREFIX.'/login', ['identifier' => $admin->email, 'password' => 'incorrect'])
            ->assertSessionHasErrors('identifier');
        $this->assertGuest();

        foreach ([$admin->email, $admin->username, '+243 812 345 678'] as $identifier) {
            $this->post(self::PREFIX.'/login', ['identifier' => $identifier, 'password' => 'password'])
                ->assertRedirect(self::PREFIX);
            $this->assertAuthenticatedAs($admin);

            $this->post(self::PREFIX.'/logout')->assertRedirect(self::PREFIX.'/login');
            $this->assertGuest();
        }
    }

    public function test_pricing_saves_the_image_and_keeps_existing_description_identifiers(): void
    {
        Storage::fake('local');
        $this->actingAs($this->administrator());

        $this->post(self::PREFIX.'/pricing', [
            'pricing_name' => ['fr' => 'Essentiel', 'en' => 'Essential'],
            'pricing_cost' => '12.50',
            'color' => '#aabbcc',
            'image_url' => UploadedFile::fake()->image('pricing.png'),
            'descriptions' => [
                ['description_title' => ['fr' => 'Assistance', 'en' => 'Support']],
                ['description_title' => ['fr' => 'Stockage', 'en' => 'Storage']],
            ],
        ])->assertRedirect(self::PREFIX.'/pricing')->assertSessionHasNoErrors();

        $pricing = Pricing::query()->sole();
        $support = $pricing->descriptions()->orderBy('id')->firstOrFail();
        Storage::disk('local')->assertExists('admin-images/'.basename($pricing->image_url));
        $this->get($pricing->image_url)->assertOk();

        $this->patch(self::PREFIX.'/pricing/'.$pricing->id, [
            'pricing_name' => ['fr' => 'Essentiel', 'en' => 'Essential'],
            'descriptions' => [
                ['id' => $support->id, 'description_title' => ['fr' => 'Assistance prioritaire', 'en' => 'Priority support']],
            ],
        ])->assertRedirect(self::PREFIX.'/pricing')->assertSessionHasNoErrors();

        $this->assertSame($support->id, $pricing->descriptions()->sole()->id);
        $this->getJson('/api/v1/pricing-descriptions/'.$support->id)->assertOk()->assertJsonPath('data.description_title.en', 'Priority support');
    }

    public function test_required_translations_must_be_submitted_in_both_languages(): void
    {
        $this->actingAs($this->administrator())
            ->post(self::PREFIX.'/role', ['role_name' => ['fr' => 'Conseiller']])
            ->assertSessionHasErrors('role_name.en');
    }

    public function test_products_and_services_are_scoped_for_details_and_mutations(): void
    {
        $service = Product::factory()->create(['type' => 'service']);
        $this->actingAs($this->administrator());

        $this->get(self::PREFIX.'/product/'.$service->id)->assertNotFound();
        $this->delete(self::PREFIX.'/product/'.$service->id)->assertNotFound();
        $this->withoutVite()->get(self::PREFIX.'/service/'.$service->id)->assertOk();
    }

    public function test_notifications_are_scoped_to_the_recipient_and_link_to_the_right_section(): void
    {
        $admin = $this->administrator();
        $sender = User::factory()->create(['firstname' => 'Danielle', 'lastname' => 'Mbuyi']);
        $service = Product::factory()->create(['type' => 'service', 'product_name' => ['fr' => 'Assistance', 'en' => 'Support']]);
        Notification::factory()->create([
            'type' => 'product_ordered',
            'from_user_id' => $sender->id,
            'to_user_id' => $admin->id,
            'product_id' => $service->id,
        ]);
        Notification::factory()->create(['type' => 'payment_failed', 'to_user_id' => $sender->id]);

        $this->actingAs($admin)->withoutVite()->get(self::PREFIX.'/notifications')->assertOk()
            ->assertViewHas('data', fn (array $data): bool => count($data['rows']) === 1
                && $data['rows'][0]['message'] === 'Danielle Mbuyi a commandé le service « Assistance ».'
                && str_ends_with($data['rows'][0]['url'], self::PREFIX.'/service/'.$service->id));
    }

    public function test_an_administrator_can_update_their_own_avatar_and_see_it_in_the_header(): void
    {
        Storage::fake('local');
        $administrator = $this->administrator();
        $this->actingAs($administrator)->withoutVite();

        $this->post(self::PREFIX.'/account', [
            '_method' => 'PATCH',
            'avatar_url' => UploadedFile::fake()->image('avatar.jpg', 480, 480),
        ])->assertRedirect(self::PREFIX.'/account')->assertSessionHasNoErrors();

        $avatarUrl = $administrator->fresh()->avatar_url;
        $this->assertNotNull($avatarUrl);
        Storage::disk('local')->assertExists('admin-images/'.basename($avatarUrl));
        $this->get($avatarUrl)->assertOk();
        $this->get(self::PREFIX)->assertOk()->assertSee('src="'.$avatarUrl.'"', false);
    }

    public function test_user_creation_stores_the_selected_codes_a_prefixed_phone_and_an_avatar(): void
    {
        Http::fake([
            'https://xsamtech.com/open-resources/json/countries.json' => Http::response([
                'CD' => ['code' => 'CD', 'phone_code' => '+243', 'fr' => ['name' => 'Congo (RDC)']],
            ]),
            'https://xsamtech.com/open-resources/json/currencies.json' => Http::response([
                'CDF' => ['code' => 'CDF', 'name' => 'Congolese Franc'],
            ]),
        ]);
        Storage::fake('local');
        $this->actingAs($this->administrator())->withoutVite();
        $this->get(self::PREFIX.'/user')->assertOk()->assertViewHas('data', fn (array $data): bool => $data['fields']['phone']['prefixes']['CD'] === '+243' && $data['fields']['avatar_url']['type'] === 'crop');

        $this->post(self::PREFIX.'/user', [
            'gender' => 'F',
            'country' => 'CD',
            'currency' => 'CDF',
            'phone' => '0812 345 678',
            'username' => 'ExampleUser',
            'avatar_url' => UploadedFile::fake()->image('avatar.jpg', 480, 480),
        ])->assertRedirect(self::PREFIX.'/user')->assertSessionHasNoErrors();

        $user = User::query()->where('username', 'ExampleUser')->sole();
        $this->assertSame(['F', 'CD', 'CDF', '+243812345678'], [$user->gender, $user->country, $user->currency, $user->phone]);
        Storage::disk('local')->assertExists('admin-images/'.basename($user->avatar_url));

        $this->post(self::PREFIX.'/user', ['username' => 'ExampleUser'])->assertSessionHasErrors('username');
        $this->post(self::PREFIX.'/user', ['username' => 'Example_User', 'gender' => 'Femme'])->assertSessionHasErrors(['username', 'gender']);
    }

    public function test_category_types_are_limited_to_products_and_services(): void
    {
        $this->actingAs($this->administrator())->withoutVite();
        $this->get(self::PREFIX.'/category')->assertOk()->assertViewHas('data', fn (array $data): bool => $data['fields']['for_type']['options'] === ['product', 'service']);

        $category = ['category_name' => ['fr' => 'Entretien', 'en' => 'Maintenance']];
        $this->post(self::PREFIX.'/category', $category + ['for_type' => 'music'])->assertSessionHasErrors('for_type');
        $this->post(self::PREFIX.'/category', $category + ['for_type' => 'service'])->assertSessionHasNoErrors();
        $this->getJson('/api/v1/categories/'.Category::query()->sole()->id)->assertOk()->assertJsonPath('data.for_type', 'service');
    }

    private function administrator(): User
    {
        $role = Role::create(['role_name' => ['fr' => 'Administrateur', 'en' => 'Administrator']]);
        $user = User::factory()->create(['status' => 'activated']);
        $user->roles()->attach($role);

        return $user;
    }
}
