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
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[A-Za-z0-9_.-]+$/',
                'unique:users,username',
            ],

            'birth_date' => [
                'required',
                'date',
                'before:today',
            ],

            'school_class' => [
                'nullable',
                'in:1,2,3,4,5,6,7,8,9,10,11,other',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],

            'legal_consent' => [
                'accepted',
            ],
        ], [
            'username.regex' => 'Логин может содержать латинские буквы, цифры, точку, дефис и подчёркивание.',
            'legal_consent.accepted' => 'Необходимо принять условия обработки данных.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'username' => Str::lower($validated['username']),
            'birth_date' => $validated['birth_date'],
            'school_class' => $validated['school_class'] ?? null,

            // Роль нельзя принимать из формы регистрации ученика.
            'role' => 'student',

            // Модель сама захеширует пароль благодаря cast password => hashed.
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
            Str::lower($validated['login']).'|'.$request->ip()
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
            : 'username';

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