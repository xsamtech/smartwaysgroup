<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use App\Support\PasswordResetCodes;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController
{
    public static function isOpen(): bool
    {
        return User::withTrashed()->doesntExist();
    }

    public function create(): View
    {
        abort_unless(self::isOpen(), 403);

        return view('admin.login', ['screen' => 'register', 'action' => route('register.store')]);
    }

    public function store(Request $request, PasswordResetCodes $codes): RedirectResponse
    {
        abort_unless(self::isOpen(), 403);

        $data = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'surname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [], __('admin.fields'));

        try {
            $user = Cache::store('database')->lock('first-admin-registration', 60)->block(
                5,
                fn (): User => DB::transaction(fn (): User => $this->createAdministrator($data, $codes)),
            );
        } catch (LockTimeoutException) {
            abort_unless(self::isOpen(), 403);

            abort(429);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    private function createAdministrator(array $data, PasswordResetCodes $codes): User
    {
        abort_unless(self::isOpen(), 403);

        $user = User::create($data + ['status' => 'activated']);

        $role = Role::query()->where('role_name->fr', 'Administrateur')->first() ?? new Role;
        $role->fill([
            'role_name' => ['fr' => 'Administrateur', 'en' => 'Administrator'],
            'role_description' => [
                'fr' => "Gestion complète des données de l'application.",
                'en' => 'Full management of application data.',
            ],
        ])->save();
        $user->roles()->attach($role, ['is_selected' => true]);

        $codes->issue($user);

        return $user;
    }
}
