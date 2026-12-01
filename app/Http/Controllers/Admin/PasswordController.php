<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Notifications\PasswordResetCode;
use App\Support\PasswordResetCodes;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordController
{
    public function requestLink(): View
    {
        return view('admin.login', ['screen' => 'forgot', 'action' => route('password.email')]);
    }

    public function sendLink(Request $request, PasswordResetCodes $codes): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']], [], __('admin.fields'));

        $code = DB::transaction(function () use ($data, $codes): ?array {
            $user = User::query()->where($data + ['status' => 'activated'])->lockForUpdate()->first();
            if (! $user || ! RateLimiter::attempt('reset-issue:'.$user->id, 1, fn () => true, 60)) {
                return null;
            }

            return [$user, $codes->issue($user)];
        });

        if ($code !== null) {
            [$user, $value] = $code;
            $user->notify(new PasswordResetCode($value));
        }

        return redirect()->route('password.reset', ['email' => $data['email']])->with('status', __('auth_ui.link_sent'));
    }

    public function edit(Request $request): View
    {
        return view('admin.login', [
            'screen' => 'reset', 'action' => route('password.update'),
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request, PasswordResetCodes $codes): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'regex:/\A[0-9]{6}\z/'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [], __('admin.fields') + ['token' => __('auth_ui.token')]);

        $user = DB::transaction(function () use ($data, $codes): ?User {
            $user = User::query()->where(['email' => $data['email'], 'status' => 'activated'])->lockForUpdate()->first();
            if (! $user) {
                return null;
            }

            $key = 'reset-verify:'.$user->id;
            if (RateLimiter::tooManyAttempts($key, 5)) {
                return null;
            }

            RateLimiter::hit($key, PasswordResetCodes::VALID_MINUTES * 60);
            if (! $codes->consume($user, $data['token'])) {
                return null;
            }

            $user->password = $data['password'];
            $user->setRememberToken(Str::random(60));
            $user->save();

            return $user;
        });

        if (! $user) {
            throw ValidationException::withMessages(['token' => __('auth_ui.invalid_token')]);
        }

        RateLimiter::clear('reset-verify:'.$user->id);
        event(new PasswordReset($user));

        return redirect()->route('admin.login')->with('status', __('auth_ui.password_updated'));
    }
}
