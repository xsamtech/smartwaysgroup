<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Support\UserFormCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SessionController
{
    public function create(): View|RedirectResponse
    {
        return Gate::allows('manage-admin')
            ? redirect()->route('admin.dashboard')
            : view('admin.login', [
                'screen' => 'login',
                'action' => route('admin.authenticate'),
                'registrationOpen' => RegistrationController::isOpen(),
            ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [], ['identifier' => __('auth_ui.login_identifier')]);

        $identifier = $credentials['identifier'];
        $phone = UserFormCatalog::compactPhone($identifier);
        $accountIds = User::query()->where('status', 'activated')
            ->where(function (Builder $query) use ($identifier, $phone): void {
                $query->where('email', $identifier)->orWhere('username', $identifier);
                if (preg_match('/\A\+?[0-9]+\z/', $phone)) {
                    $query->orWhereIn('phone', [$identifier, $phone]);
                }
            })->limit(2)->pluck('id');

        if ($accountIds->count() !== 1 || ! Auth::attempt([
            'id' => $accountIds->first(),
            'status' => 'activated',
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()->withErrors(['identifier' => __('admin.login_failed')])->onlyInput('identifier');
        }

        if (Gate::denies('manage-admin')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['identifier' => __('admin.login_failed')])->onlyInput('identifier');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function locale(Request $request, string $locale): RedirectResponse
    {
        $request->session()->put('admin_locale', $locale);

        return back();
    }
}
