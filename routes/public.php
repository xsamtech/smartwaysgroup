<?php

use App\Http\Controllers\PublicQuoteController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

$sections = [
    'home' => ['', ''],
    'products' => ['produits', 'products'],
    'category' => ['produits/{category}', 'products/{category}'],
    'sectors' => ['secteurs', 'sectors'],
    'services' => ['services', 'services'],
    'service' => ['services/{service}', 'services/{service}'],
    'mining' => ['mining-solutions', 'mining-solutions'],
    'sourcing' => ['sourcing', 'sourcing'],
    'projects' => ['projets', 'projects'],
    'about' => ['a-propos', 'about'],
    'contact' => ['contact', 'contact'],
    'quote' => ['devis', 'quote'],
];

// Both designs share the same localized slugs, controllers and form actions.
foreach (['public' => '', 'public.backup' => 'backup'] as $routeFamily => $basePath) {
    foreach (['fr', 'en'] as $index => $locale) {
        $prefix = trim($basePath.'/'.($locale === 'en' ? 'en' : ''), '/');

        Route::prefix($prefix)->name($routeFamily.'.'.$locale.'.')->group(function () use ($locale, $index, $sections, $routeFamily): void {
            foreach ($sections as $section => $slugs) {
                Route::get('/'.$slugs[$index], [PublicSiteController::class, 'show'])
                    ->whereNumber(['service', 'category'])
                    ->defaults('routeFamily', $routeFamily)
                    ->defaults('locale', $locale)
                    ->defaults('section', $section)
                    ->name($section);
            }

            Route::post('/'.$sections['quote'][$index], PublicQuoteController::class)
                ->defaults('routeFamily', $routeFamily)
                ->defaults('locale', $locale)
                ->middleware('throttle:5,1')
                ->name('quote.send');
        });
    }
}
