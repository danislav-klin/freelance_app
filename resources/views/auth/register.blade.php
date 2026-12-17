@extends('layouts.layout')

@section('title', 'Регистрация')

@section('description', 'Создайте аккаунт на бирже занятий.')

@section('content')

    @include('layouts.nav')

    <main class="min-h-screen bg-orange-50 px-5 py-12 sm:py-16">
        <div class="mx-auto max-w-5xl">

            {{-- Хлебные крошки --}}
            <x-breadcrumbs current="Регистрация" class="mb-8" />

            <div
                class="grid overflow-hidden rounded-3xl border border-orange-100 bg-white shadow-xl shadow-orange-900/5 lg:grid-cols-[0.85fr_1.15fr]">

                {{-- Левая декоративная панель --}}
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
                                Ваш следующий шаг к знаниям
                            </h1>

                            <p class="mt-5 leading-7 text-orange-100">
                                Создайте аккаунт, чтобы находить преподавателей,
                                записываться на занятия и управлять своим расписанием.
                            </p>
                        </div>

                        <div class="mt-auto rounded-2xl bg-white/10 p-5">
                            <p class="text-sm font-semibold">
                                После регистрации вы сможете:
                            </p>

                            <ul class="mt-4 space-y-3 text-sm text-orange-50">
                                <li>✓ сохранять подходящих репетиторов</li>
                                <li>✓ записываться на индивидуальные занятия</li>
                                <li>✓ выбирать групповые занятия</li>
                            </ul>
                        </div>
                    </div>
                </aside>

                {{-- Форма регистрации --}}
                <section class="p-6 sm:p-10">
                    <div class="mx-auto max-w-xl">

                        <div>
                            <span
                                class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                                Создание аккаунта
                            </span>

                            <h2 class="mt-4 text-3xl font-bold tracking-tight text-stone-900">
                                Регистрация ученика
                            </h2>

                            <p class="mt-3 text-sm leading-6 text-stone-600">
                                Заполните данные, чтобы создать аккаунт.
                                Поля со звёздочкой обязательны.
                            </p>
                        </div>

                        {{-- Статичная форма: пока не отправляет данные --}}
                        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
                            @csrf

                            @if ($errors->any())
                                <div class="rounded-2xl border border-red-200 bg-red-50 p-4">
                                    <p class="text-sm font-semibold text-red-800">
                                        Проверьте заполнение формы
                                    </p>

                                    <ul class="mt-2 space-y-1 text-sm text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>• {{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- ФИО --}}
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="first_name" class="mb-2 block text-sm font-semibold text-stone-800">
                                        Имя <span class="text-orange-600">*</span>
                                    </label>

                                    <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}"
                                        autocomplete="given-name" required
                                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                    @error('first_name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="last_name" class="mb-2 block text-sm font-semibold text-stone-800">
                                        Фамилия <span class="text-orange-600">*</span>
                                    </label>

                                    <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}"
                                        autocomplete="family-name" required
                                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                    @error('last_name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="middle_name" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Отчество
                                </label>

                                <input id="middle_name" name="middle_name" type="text" value="{{ old('middle_name') }}"
                                    autocomplete="additional-name"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                @error('middle_name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- Электронная почта --}}
                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Электронная почта <span class="text-orange-600">*</span>
                                </label>

                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    autocomplete="email" placeholder="name@example.com" required
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                            </div>

                            {{-- Логин --}}
                            <div>
                                <label for="login" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Логин <span class="text-orange-600">*</span>
                                </label>

                                <input id="login" name="login" type="text" value="{{ old('login') }}"
                                    autocomplete="username" placeholder="Придумайте логин" required
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                <p class="mt-2 text-xs leading-5 text-stone-500">
                                    Логин можно будет использовать для входа в аккаунт.
                                </p>

                                @error('login')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- Дата рождения и класс --}}
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="birth_date" class="mb-2 block text-sm font-semibold text-stone-800">
                                        Дата рождения <span class="text-orange-600">*</span>
                                    </label>

                                    <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}"
                                        autocomplete="bday" required
                                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                </div>

                                <div>
                                    <label for="school_class" class="mb-2 block text-sm font-semibold text-stone-800">
                                        Класс
                                    </label>

                                    <select id="school_class" name="school_class"
                                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                        <option value="">Выберите класс</option>
                                        <option value="1" @selected(old('school_class') === '1')>1 класс</option>
                                        <option value="2" @selected(old('school_class') === '2')>2 класс</option>
                                        <option value="3" @selected(old('school_class') === '3')>3 класс</option>
                                        <option value="4" @selected(old('school_class') === '4')>4 класс</option>
                                        <option value="5" @selected(old('school_class') === '5')>5 класс</option>
                                        <option value="6" @selected(old('school_class') === '6')>6 класс</option>
                                        <option value="7" @selected(old('school_class') === '7')>7 класс</option>
                                        <option value="8" @selected(old('school_class') === '8')>8 класс</option>
                                        <option value="9" @selected(old('school_class') === '9')>9 класс</option>
                                        <option value="10" @selected(old('school_class') === '10')>10 класс</option>
                                        <option value="11" @selected(old('school_class') === '11')>11 класс</option>
                                        <option value="other" @selected(old('school_class') === 'other')>
                                            Не учусь в школе
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- часовой пояс --}}
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="city" class="mb-2 block text-sm font-semibold text-stone-800">
                                        Город
                                    </label>

                                    <input id="city" name="city" type="text" value="{{ old('city') }}"
                                        autocomplete="address-level2" placeholder="Например, Казань"
                                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                    @error('city')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="timezone" class="mb-2 block text-sm font-semibold text-stone-800">
                                        Часовой пояс
                                    </label>

                                    <select id="timezone" name="timezone"
                                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                        <option value="">Выберите часовой пояс</option>
                                        <option value="Europe/Kaliningrad" @selected(old('timezone') === 'Europe/Kaliningrad')>
                                            Калининградское время
                                        </option>
                                        <option value="Europe/Moscow" @selected(old('timezone') === 'Europe/Moscow')>
                                            Московское время
                                        </option>
                                        <option value="Europe/Samara" @selected(old('timezone') === 'Europe/Samara')>
                                            Самарское время
                                        </option>
                                        <option value="Asia/Yekaterinburg" @selected(old('timezone') === 'Asia/Yekaterinburg')>
                                            Екатеринбургское время
                                        </option>
                                        <option value="Asia/Omsk" @selected(old('timezone') === 'Asia/Omsk')>
                                            Омское время
                                        </option>
                                        <option value="Asia/Krasnoyarsk" @selected(old('timezone') === 'Asia/Krasnoyarsk')>
                                            Красноярское время
                                        </option>
                                        <option value="Asia/Irkutsk" @selected(old('timezone') === 'Asia/Irkutsk')>
                                            Иркутское время
                                        </option>
                                        <option value="Asia/Yakutsk" @selected(old('timezone') === 'Asia/Yakutsk')>
                                            Якутское время
                                        </option>
                                        <option value="Asia/Vladivostok" @selected(old('timezone') === 'Asia/Vladivostok')>
                                            Владивостокское время
                                        </option>
                                        <option value="Asia/Magadan" @selected(old('timezone') === 'Asia/Magadan')>
                                            Магаданское время
                                        </option>
                                        <option value="Asia/Kamchatka" @selected(old('timezone') === 'Asia/Kamchatka')>
                                            Камчатское время
                                        </option>
                                    </select>

                                    @error('timezone')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Пароль --}}
                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Пароль <span class="text-orange-600">*</span>
                                </label>

                                <input id="password" name="password" type="password" autocomplete="new-password"
                                    placeholder="Не менее 8 символов" minlength="8" required
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                            </div>

                            {{-- Подтверждение пароля --}}
                            <div>
                                <label for="password_confirmation"
                                    class="mb-2 block text-sm font-semibold text-stone-800">
                                    Повторите пароль <span class="text-orange-600">*</span>
                                </label>

                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    autocomplete="new-password" placeholder="Введите пароль ещё раз" minlength="8"
                                    required
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                            </div>

                            {{-- Согласие с документами --}}
                            <div class="rounded-2xl bg-orange-50 p-4">
                                <label class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-stone-600">
                                    <input type="checkbox" name="legal_consent" @checked(old('legal_consent')) required
                                        class="mt-1 h-4 w-4 shrink-0 rounded border-stone-300 accent-orange-600">

                                    <span>
                                        Я ознакомился(-ась) с
                                        <a href="#offer"
                                            class="font-semibold text-orange-700 underline decoration-orange-300 underline-offset-4">
                                            публичной офертой
                                        </a>
                                        и
                                        <a href="#personal-data"
                                            class="font-semibold text-orange-700 underline decoration-orange-300 underline-offset-4">
                                            условиями обработки персональных данных
                                        </a>.
                                        <span class="text-orange-600">*</span>
                                    </span>
                                </label>
                            </div>

                            {{-- Кнопка пока отключена, так как нет backend-маршрута --}}
                            <button type="submit"
                                class="w-full rounded-xl bg-orange-600 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-700">
                                Создать аккаунт
                            </button>


                        </form>

                        <div class="mt-7 border-t border-stone-100 pt-6 text-center">
                            <p class="text-sm text-stone-600">
                                Уже есть аккаунт?
                                <a href="{{ route('login') }}"
                                    class="font-semibold text-orange-700 transition hover:text-orange-800">
                                    Войти
                                </a>

                            </p>
                            <p class="text-sm text-stone-600 mt-2">
                                
                                <a href="{{ route('tutor.register') }}"
                                class="font-semibold text-orange-700 hover:text-orange-800">
                                заполнить анкету репетитора
                            </a>
                            </p>
                            
                        </div>

                        {{-- Ссылки на документы --}}
                        <div class="mt-6 flex flex-wrap justify-center gap-x-5 gap-y-2 text-xs text-stone-500">
                            <a href="#offer" class="transition hover:text-orange-700">
                                Публичная оферта
                            </a>

                            <a href="#personal-data" class="transition hover:text-orange-700">
                                Персональные данные
                            </a>

                            <a href="#privacy" class="transition hover:text-orange-700">
                                Политика конфиденциальности
                            </a>
                        </div>

                    </div>
                </section>
            </div>

            <p class="mx-auto mt-6 max-w-3xl text-center text-xs leading-5 text-stone-500">
                Если пользователь младше возраста, при котором он может самостоятельно
                дать соответствующее согласие, порядок регистрации и согласия на обработку
                персональных данных нужно отдельно предусмотреть для родителя или законного представителя.
            </p>
        </div>
    </main>

    @include('layouts.footer')

@endsection
