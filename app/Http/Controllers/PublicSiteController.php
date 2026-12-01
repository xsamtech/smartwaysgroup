<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicSiteController
{
    public function show(Request $request): View
    {
        $locale = $request->route('locale');
        $section = $request->route('section');
        $routeFamily = $request->route('routeFamily');
        app()->setLocale($locale);

        $services = Product::query()->where('type', 'service')->orderBy('id')->get(['id', 'product_name', 'product_description']);
        $service = $section === 'service'
            ? $services->firstWhere('id', (int) $request->route('service'))
            : null;
        abort_if($section === 'service' && ! $service, 404);

        $categories = collect();
        $category = null;
        $products = collect();
        if (in_array($section, ['home', 'products', 'category'], true)) {
            $categories = Category::query()->where('for_type', 'product')->orderBy('id')->get();
        }
        if ($section === 'category') {
            $category = $categories->firstWhere('id', (int) $request->route('category'));
            abort_unless($category, 404);
            $products = Product::query()->where('type', 'product')->where('category_id', $category->id)
                ->orderBy('id')->get(['id', 'product_name', 'product_description']);
        }

        $copy = __('public_site');
        $page = $copy['pages'][$section === 'service' ? 'services' : ($section === 'category' ? 'products' : $section)];
        if ($service) {
            $page = [$service->product_name, $service->product_description ?: $page[1]];
        }
        if ($category) {
            $page = [$category->category_name, $category->category_description ?: $page[1]];
        }

        $parameters = $request->route()->originalParameters();
        $translationParameters = array_intersect_key($parameters, array_flip(['service', 'category']));
        $alternateLocale = $locale === 'fr' ? 'en' : 'fr';
        // Keep the language switch in the current design; index only the main copy.
        $alternate = route($routeFamily.'.'.$alternateLocale.'.'.$section, $translationParameters + $request->query());
        $canonical = route('public.'.$locale.'.'.$section, $translationParameters);
        $link = fn (string $name, array $parameters = []): string => route($routeFamily.'.'.$locale.'.'.$name, $parameters);
        $isBackup = $routeFamily === 'public.backup';

        return view('public.site', compact('locale', 'section', 'services', 'service', 'categories', 'category', 'products', 'copy', 'page', 'alternate', 'canonical', 'link', 'isBackup'));
    }
}
