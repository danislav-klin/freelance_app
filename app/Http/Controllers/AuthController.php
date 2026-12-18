<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],

            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'login' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[A-Za-z0-9_.-]+$/',
                'unique:users,login',
            ],

            'birth_date' => ['required', 'date', 'before:today'],
            'school_class' => ['nullable', 'in:1,2,3,4,5,6,7,8,9,10,11,other'],

            'city' => ['nullable', 'string', 'max:150'],
            'timezone' => [
                'nullable',
                'in:Europe/Kaliningrad,Europe/Moscow,Europe/Samara,Asia/Yekaterinburg,Asia/Omsk,Asia/Krasnoyarsk,Asia/Irkutsk,Asia/Yakutsk,Asia/Vladivostok,Asia/Magadan,Asia/Kamchatka',
            ],

            'password' => ['required', 'confirmed', 'min:8'],
            'legal_consent' => ['accepted'],
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'email' => mb_strtolower($validated['email']),
            'login' => mb_strtolower($validated['login']),
            'birth_date' => $validated['birth_date'],
            'school_class' => $validated['school_class'] ?? null,
            'city' => $validated['city'] ?? null,
            'timezone' => $validated['timezone'] ?? null,
            'role' => 'student',
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('student')
            ->with('success', 'Аккаунт успешно создан.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => [
                'required',
                'string',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
            ],

            'remember' => [
                'nullable',
                'boolean',
            ],
        ]);

        $key = Str::transliterate(
            Str::lower($validated['login']) . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()
                ->withErrors([
                    'login' => "Слишком много попыток входа. Повторите через {$seconds} сек.",
                ])
                ->onlyInput('login');
        }

        $login = Str::lower(trim($validated['login']));

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'login';

        $authenticated = Auth::attempt(
            [
                $field => $login,
                'password' => $validated['password'],
            ],
            $request->boolean('remember')
        );

        if (! $authenticated) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'login' => 'Неверный логин, электронная почта или пароль.',
                ])
                ->onlyInput('login');
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        $user = $request->user();

        if ($user->isTutor()) {
            return redirect()->intended(route('tutor'));
        }

        return redirect()->intended(route('student'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function studentDashboard(Request $request): View
    {
        abort_unless($request->user()->isStudent(), 403);

        return view('students.dashboard');
    }

    public function tutorDashboard(Request $request): View
    {
        abort_unless($request->user()->isTutor(), 403);

        return view('tutors.dashboard');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'login' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[A-Za-z0-9_.-]+$/',
                Rule::unique('users', 'login')->ignore($user->id),
            ],
            'city' => ['nullable', 'string', 'max:150'],
            'timezone' => ['nullable', 'timezone'],
            'school_class' => [
                Rule::requiredIf($user->role === 'student'),
                'nullable',
                'in:1,2,3,4,5,6,7,8,9,10,11,other',
            ],
        ]);

        $emailChanged = mb_strtolower($user->email) !== mb_strtolower($validated['email']);

        $user->first_name = $validated['first_name'];
        $user->middle_name = $validated['middle_name'] ?? null;
        $user->last_name = $validated['last_name'];
        $user->birth_date = $validated['birth_date'] ?? null;
        $user->email = mb_strtolower($validated['email']);
        $user->login = mb_strtolower($validated['login']);
        $user->city = $validated['city'] ?? null;
        $user->timezone = $validated['timezone'] ?? null;

        if ($user->role === 'student') {
            $user->school_class = $validated['school_class'] ?? null;
        }

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        return back()->with('status', $emailChanged
            ? 'Профиль сохранён. Подтвердите новый адрес электронной почты.'
            : 'Личные данные сохранены.');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $request->user()->update([
            'email_notifications' => $request->boolean('email_notifications'),
        ]);

        return back()->with('status', 'Настройки уведомлений сохранены.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return back()->with('status', 'Пароль успешно изменён.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $newPath = $validated['avatar']->store("avatars/{$user->id}", 'public');

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->update(['avatar_path' => $newPath]);

        return back()->with('status', 'Фотография профиля обновлена.');
    }

    public function deleteAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return back()->with('status', 'Фотография профиля удалена.');
    }
}
