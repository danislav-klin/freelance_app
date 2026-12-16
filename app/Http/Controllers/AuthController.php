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
}
