@php
    $user = auth('web')->user();

    if (!$user) {
        abort(403);
    }
@endphp

<div class="mx-auto max-w-4xl">
    

    <div class="mt-6">
        <h1 class="text-3xl font-bold text-stone-900">
            Настройки профиля
        </h1>

        <p class="mt-2 text-sm leading-6 text-stone-600">
            Изменяйте личные данные, контакты и параметры аккаунта.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-semibold text-red-800">
                Не удалось сохранить изменения
            </p>

            <ul class="mt-2 space-y-1 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Аватар --}}
    <section class="mt-6 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-lg font-bold text-stone-900">
            Фотография профиля
        </h2>

        <p class="mt-1 text-sm text-stone-500">
            Загрузите изображение JPG, PNG или WebP размером до 2 МБ.
        </p>

        <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-center">
            @if ($user->avatar_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_path) }}"
                    alt="Аватар {{ $user->first_name }}" class="h-20 w-20 rounded-2xl object-cover">
            @else
                <div
                    class="flex h-20 w-20 items-center justify-center rounded-2xl bg-orange-100 text-2xl font-bold text-orange-800">
                    {{ mb_strtoupper(mb_substr($user->first_name ?? 'У', 0, 1, 'UTF-8'), 'UTF-8') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data"
                class="flex flex-col gap-3 sm:flex-row sm:items-center">
                @csrf

                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required
                    class="block w-full text-sm text-stone-600 file:mr-4 file:rounded-xl file:border-0 file:bg-orange-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-orange-800 hover:file:bg-orange-100">

                <button type="submit"
                    class="shrink-0 rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-700">
                    Загрузить
                </button>
            </form>
        </div>

        @if ($user->avatar_path)
            <form method="POST" action="{{ route('profile.avatar.delete') }}" class="mt-4">
                @csrf
                @method('DELETE')

                <button type="submit" class="text-sm font-semibold text-red-700 hover:text-red-800">
                    Удалить фотографию
                </button>
            </form>
        @endif
    </section>

    {{-- Личные данные и контакты --}}
    <form method="POST" action="{{ route('profile.update') }}" class="mt-6">
        @csrf
        @method('PUT')

        <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-stone-900">
                Личные данные
            </h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="first_name" class="mb-2 block text-sm font-semibold text-stone-800">
                        Имя
                    </label>
                    <input id="first_name" name="first_name" type="text"
                        value="{{ old('first_name', $user->first_name) }}" autocomplete="given-name" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="last_name" class="mb-2 block text-sm font-semibold text-stone-800">
                        Фамилия
                    </label>
                    <input id="last_name" name="last_name" type="text"
                        value="{{ old('last_name', $user->last_name) }}" autocomplete="family-name" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="middle_name" class="mb-2 block text-sm font-semibold text-stone-800">
                        Отчество
                    </label>
                    <input id="middle_name" name="middle_name" type="text"
                        value="{{ old('middle_name', $user->middle_name) }}" autocomplete="additional-name"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="birth_date" class="mb-2 block text-sm font-semibold text-stone-800">
                        Дата рождения
                    </label>
                    <input id="birth_date" name="birth_date" type="date"
                        value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" autocomplete="bday"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-stone-800">
                        Электронная почта
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                        autocomplete="email" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="login" class="mb-2 block text-sm font-semibold text-stone-800">
                        Логин
                    </label>
                    <input id="login" name="login" type="text" value="{{ old('login', $user->login) }}"
                        autocomplete="username" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="city" class="mb-2 block text-sm font-semibold text-stone-800">
                        Город
                    </label>
                    <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}"
                        autocomplete="address-level2"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="timezone" class="mb-2 block text-sm font-semibold text-stone-800">
                        Часовой пояс
                    </label>
                    <select id="timezone" name="timezone"
                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                        <option value="">Не выбран</option>
                        @foreach ([
        'Europe/Kaliningrad' => 'Калининградское время',
        'Europe/Moscow' => 'Московское время',
        'Europe/Samara' => 'Самарское время',
        'Asia/Yekaterinburg' => 'Екатеринбургское время',
        'Asia/Omsk' => 'Омское время',
        'Asia/Krasnoyarsk' => 'Красноярское время',
        'Asia/Irkutsk' => 'Иркутское время',
        'Asia/Yakutsk' => 'Якутское время',
        'Asia/Vladivostok' => 'Владивостокское время',
        'Asia/Magadan' => 'Магаданское время',
        'Asia/Kamchatka' => 'Камчатское время',
    ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('timezone', $user->timezone) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($user->role === 'student')
                    <div>
                        <label for="school_class" class="mb-2 block text-sm font-semibold text-stone-800">
                            Класс
                        </label>
                        <select id="school_class" name="school_class"
                            class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                            <option value="">Не указан</option>
                            @foreach (range(1, 11) as $class)
                                <option value="{{ $class }}" @selected((string) old('school_class', $user->school_class) === (string) $class)>
                                    {{ $class }} класс
                                </option>
                            @endforeach
                            <option value="other" @selected(old('school_class', $user->school_class) === 'other')>
                                Не учусь в школе
                            </option>
                        </select>
                    </div>
                @endif
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-700">
                    Сохранить личные данные
                </button>
            </div>
        </section>
    </form>

    {{-- Уведомления --}}
    <form method="POST" action="{{ route('profile.notifications') }}" class="mt-6">
        @csrf
        @method('PUT')

        <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-stone-900">
                Уведомления
            </h2>

            <label class="mt-5 flex cursor-pointer items-start gap-3">
                <input type="checkbox" name="email_notifications" value="1" @checked(old('email_notifications', $user->email_notifications))
                    class="mt-1 h-4 w-4 rounded border-stone-300 accent-orange-600">
                <span>
                    <span class="block text-sm font-semibold text-stone-800">
                        Получать уведомления по электронной почте
                    </span>
                    <span class="mt-1 block text-sm text-stone-500">
                        Например, напоминания о занятиях и важные сообщения аккаунта.
                    </span>
                </span>
            </label>

            <button type="submit"
                class="mt-5 rounded-xl border border-stone-200 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:border-orange-200 hover:text-orange-800">
                Сохранить настройки
            </button>
        </section>
    </form>

    {{-- Смена пароля --}}
    <form method="POST" action="{{ route('profile.password') }}" class="mt-6">
        @csrf
        @method('PUT')

        <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-stone-900">
                Изменить пароль
            </h2>

            <p class="mt-1 text-sm text-stone-500">
                Для смены пароля укажите текущий пароль.
            </p>

            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="current_password" class="mb-2 block text-sm font-semibold text-stone-800">
                        Текущий пароль
                    </label>
                    <input id="current_password" name="current_password" type="password"
                        autocomplete="current-password" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-stone-800">
                        Новый пароль
                    </label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-stone-800">
                        Повторите новый пароль
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                </div>
            </div>

            <button type="submit"
                class="mt-6 rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-700">
                Изменить пароль
            </button>
        </section>
    </form>
</div>
