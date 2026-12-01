<?php

namespace App\Providers;

use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-admin', function (User $user): bool {
            return $user->status === 'activated' && $user->roles()->get()->contains(
                fn ($role) => in_array(mb_strtolower(trim($role->getTranslation('role_name', 'en', false) ?? '')), ['admin', 'administrator'], true)
                    || in_array(mb_strtolower(trim($role->getTranslation('role_name', 'fr', false) ?? '')), ['admin', 'administrateur'], true),
            );
        });

        Gate::define('viewApiDocs', fn (User $user): bool => $user->can('manage-admin'));

        Scramble::configure()->withDocumentTransformers(function (OpenApi $document): void {
            $document->secure(SecurityScheme::apiKey('cookie', config('session.cookie'))->as('adminSession'));
        });

    }
}
