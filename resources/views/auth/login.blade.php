@extends('layouts.layout')

@section('title', 'Войти')

@section('description', 'Войдите в аккаунт на бирже занятий.')

@section('content')

    @include('layouts.nav')

    <main class="min-h-screen bg-orange-50 px-5 py-12 sm:py-16">
        <div class="mx-auto max-w-5xl">

            <nav aria-label="Навигационная цепочка" class="mb-8 text-sm">
                <ol class="flex items-center gap-2">
                    <li>
                        <a
                            href="{{ route('home') }}"
                            class="text-stone-500 transition hover:text-orange-700"
                        >
                            Главная
                        </a>
                    </li>

                    <li class="text-stone-400" aria-hidden="true">/</li>

                    <li class="font-medium text-orange-700" aria-current="page">
                        Войти
                    </li>
                </ol>
            </nav>

            <div class="grid overflow-hidden rounded-3xl border border-orange-100 bg-white shadow-xl shadow-orange-900/5 lg:grid-cols-[0.85fr_1.15fr]">

                {{-- Декоративная панель --}}
                <aside class="relative hidden overflow-hidden bg-orange-600 p-10 text-white lg:block">
                    <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-orange-500"></div>
                    <div class="absolute -bottom-16 -left-12 h-56 w-56 rounded-full border-[30px] border-orange-500"></div>

                    <div class="relative flex h-full flex-col">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-xl font-bold">
                            б
                        </span>

                        <div class="mt-16">
                            <p class="text-sm font-bold uppercase tracking-widest text-orange-100">
                                Биржа занятий
                            </p>

                            <h1 class="mt-4 text-4xl font-bold leading-tight">
                                Рады видеть вас снова
                            </h1>

                            <p class="mt-5 leading-7 text-orange-100">
                                Войдите, чтобы продолжить работу с профилем,
                                занятиями и расписанием.
                            </p>
                        </div>

                        <div class="mt-auto rounded-2xl bg-white/10 p-5">
                            <p class="text-sm leading-6 text-orange-50">
                                Здесь будет ваш личный кабинет ученика
                                или преподавателя.
                            </p>
                        </div>
                    </div>
                </aside>

                {{-- Форма входа --}}
                <section class="p-6 sm:p-10">
                    <div class="mx-auto max-w-md">

                        <span class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                            Вход в аккаунт
                        </span>

                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-stone-900">
                            С возвращением
                        </h2>

                        <p class="mt-3 text-sm leading-6 text-stone-600">
                            Введите почту или логин и пароль.
                        </p>

                        {{-- Форма пока демонстрационная: серверный маршрут авторизации ещё не подключён --}}
                        <form class="mt-8 space-y-5">

                            <div>
                                <label for="login" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Почта или логин
                                </label>

                                <input
                                    id="login"
                                    name="login"
                                    type="text"
                                    autocomplete="username"
                                    placeholder="name@example.com или ваш логин"
                                    required
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label for="password" class="text-sm font-semibold text-stone-800">
                                        Пароль
                                    </label>

                                    <a
                                        href="#forgot-password"
                                        class="text-xs font-semibold text-orange-700 transition hover:text-orange-800"
                                    >
                                        Забыли пароль?
                                    </a>
                                </div>

                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    placeholder="Введите пароль"
                                    required
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                            </div>

                            <label class="flex cursor-pointer items-center gap-3 text-sm text-stone-600">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded border-stone-300 accent-orange-600"
                                >
                                Запомнить меня
                            </label>

                            <button
                                type="button"
                                disabled
                                class="w-full cursor-not-allowed rounded-xl bg-orange-600 px-5 py-3.5 text-sm font-semibold text-white opacity-60"
                            >
                                Войти
                            </button>

                            <p class="text-center text-xs leading-5 text-stone-500">
                                Форма пока демонстрационная и не выполняет вход.
                            </p>
                        </form>

                        <div class="mt-7 border-t border-stone-100 pt-6 text-center">
                            <p class="text-sm text-stone-600">
                                Ещё нет аккаунта?
                                <a
                                    href="{{ route('register') }}"
                                    class="font-semibold text-orange-700 transition hover:text-orange-800"
                                >
                                    Зарегистрироваться
                                </a>
                            </p>
                        </div>

                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('layouts.footer')

@endsection