<?php

namespace Tests\Feature;

use App\Mail\PublicQuoteRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_available_in_both_languages(): void
    {
        $this->withoutVite();

        foreach ([
            '/' => '/en', '/produits' => '/en/products', '/secteurs' => '/en/sectors',
            '/services' => '/en/services', '/mining-solutions' => '/en/mining-solutions',
            '/sourcing' => '/en/sourcing', '/projets' => '/en/projects', '/a-propos' => '/en/about',
            '/contact' => '/en/contact', '/devis' => '/en/quote',
        ] as $french => $english) {
            $this->get($french)->assertOk()->assertSee('lang="fr"', false)
                ->assertSee('href="'.url($english).'"', false);
            $this->get($english)->assertOk()->assertSee('lang="en"', false);
        }
    }

    public function test_service_navigation_excludes_products_and_links_to_translated_details(): void
    {
        $service = Product::factory()->create([
            'type' => 'service',
            'product_name' => ['fr' => 'Transport spécialisé', 'en' => 'Specialist transport'],
            'product_description' => ['fr' => 'Transport sur site.', 'en' => 'Delivery to site.'],
        ]);
        $product = Product::factory()->create([
            'type' => 'product', 'product_name' => ['fr' => 'Pompe MX-56', 'en' => 'MX-56 pump'],
        ]);

        $this->get('/')->assertOk()->assertSee('Transport spécialisé')->assertDontSee('Pompe MX-56');
        $this->get('/en/services/'.$service->id)->assertOk()->assertSee('Specialist transport')->assertSee('Delivery to site.');
        $this->get('/services/'.$product->id)->assertNotFound();
    }

    public function test_backup_preserves_navigation_and_language_without_loading_the_main_design(): void
    {
        $this->withoutVite();

        // Both designs render the same headline, but navigation must stay within its own prefix.
        $this->get('/')->assertOk()->assertSee('editorial.css')->assertSee('Approvisionnement industriel et opérations intégrées en RDC');
        $this->get('/backup')->assertOk()->assertDontSee('editorial.css')
            ->assertSee('Approvisionnement industriel et opérations intégrées en RDC')
            ->assertSee('href="'.url('/backup/services').'"', false);
        $this->get('/backup/mining-solutions')->assertOk()
            ->assertSee('href="'.url('/backup/en/mining-solutions').'"', false);
        $this->get('/backup/en/services')->assertOk()->assertSee('lang="en"', false);
    }

    public function test_backup_quote_returns_to_the_backup_form(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $this->post('/backup/en/quote', [
            'company' => 'Example Industries',
            'name' => 'Alex Test',
            'email' => 'buyer@example.com',
            'location' => 'Kolwezi',
            'details' => 'Replacement pump',
        ])->assertRedirect('/backup/en/quote')->assertSessionHas('public_quote_status');

        Mail::assertSent(PublicQuoteRequest::class);
    }

    public function test_product_category_lists_its_products_only(): void
    {
        $category = Category::factory()->create(['category_name' => ['fr' => 'Pompes', 'en' => 'Pumps']]);
        Product::factory()->create([
            'type' => 'product', 'category_id' => $category->id,
            'product_name' => ['fr' => 'Pompe MX-56', 'en' => 'MX-56 pump'],
        ]);

        $this->get('/produits/'.$category->id)->assertOk()->assertSee('Pompe MX-56');
        $this->get('/en/products/'.$category->id)->assertOk()->assertSee('MX-56 pump');
    }

    public function test_quote_validation_and_delivery_with_an_attachment(): void
    {
        Mail::fake();

        $this->from('/devis')->post('/devis', [])->assertSessionHasErrors(['company', 'location', 'details']);
        Mail::assertNothingSent();

        config(['mail.default' => 'smtp']);

        $this->post('/en/quote', [
            'company' => 'Example Industries',
            'name' => 'Alex Test',
            'email' => 'buyer@example.com',
            'location' => 'Kolwezi',
            'details' => 'Replacement pump',
            'attachments' => [UploadedFile::fake()->image('specification.jpg')],
        ])->assertRedirect('/en/quote')->assertSessionHas('public_quote_status');

        Mail::assertSent(PublicQuoteRequest::class, function (PublicQuoteRequest $mail): bool {
            return $mail->hasTo(config('services.smartways.quote_to'))
                && $mail->quote['location'] === 'Kolwezi'
                && count($mail->attachments()) === 1
                && str_contains($mail->render(), 'Replacement pump');
        });
    }
}
