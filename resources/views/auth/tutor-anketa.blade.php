@extends('layouts.layout')

@section('title', 'Анкета преподавателя')

@section('description', 'Отправьте анкету кандидата на рассмотрение.')

@section('content')

    @include('layouts.nav')

    <main class="min-h-screen bg-orange-50 px-5 py-10 sm:py-14">
        <div class="mx-auto max-w-5xl">

            <x-breadcrumbs current="Анкета преподавателя" class="mb-8" />

            <div class="overflow-hidden rounded-3xl border border-orange-100 bg-white shadow-xl shadow-orange-900/5">

                {{-- Информационная панель над формой --}}
                <aside class="relative overflow-hidden bg-orange-600 p-6 text-white sm:p-8 lg:p-10">
                    <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-orange-500/80"></div>
                    <div class="absolute -bottom-24 right-1/3 h-48 w-48 rounded-full border-[26px] border-orange-500/70">
                    </div>

                    <div class="relative">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 text-xl font-bold">
                            б
                        </span>

                        <p class="mt-6 text-xs font-bold uppercase tracking-widest text-orange-100 sm:mt-7">
                            Биржа занятий
                        </p>

                        <h1 class="mt-3 max-w-3xl text-3xl font-bold leading-tight sm:text-4xl">
                            Анкета кандидата на позицию преподавателя
                        </h1>

                        <p class="mt-4 max-w-3xl text-sm leading-6 text-orange-100 sm:text-base sm:leading-7">
                            Расскажите о себе, образовании и опыте преподавания.
                            Мы рассмотрим анкету и свяжемся с вами, если решим пригласить
                            на собеседование.
                        </p>

                        <div class="mt-6 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
                            <div class="rounded-xl bg-white/10 px-4 py-3">
                                <span class="font-bold text-white">1.</span>
                                <span class="ml-1 text-orange-50">Отправка анкеты</span>
                            </div>

                            <div class="rounded-xl bg-white/10 px-4 py-3">
                                <span class="font-bold text-white">2.</span>
                                <span class="ml-1 text-orange-50">Рассмотрение</span>
                            </div>

                            <div class="rounded-xl bg-white/10 px-4 py-3">
                                <span class="font-bold text-white">3.</span>
                                <span class="ml-1 text-orange-50">Собеседование</span>
                            </div>

                            <div class="rounded-xl bg-white/10 px-4 py-3">
                                <span class="font-bold text-white">4.</span>
                                <span class="ml-1 text-orange-50">Оформление профиля</span>
                            </div>
                        </div>
                    </div>
                </aside>

                {{-- Форма анкеты --}}
                <section class="p-6 sm:p-8 lg:p-10">
                    <div class="mx-auto max-w-4xl">

                        <span
                            class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                            Анкета преподавателя
                        </span>

                        <h2 class="mt-4 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                            Расскажите о себе
                        </h2>

                        <p class="mt-3 text-sm leading-6 text-stone-600">
                            Заполните обязательные поля, чтобы отправить анкету на рассмотрение.
                        </p>

                        @if ($errors->any())
                            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4">
                                <p class="text-sm font-semibold text-red-800">
                                    Проверьте заполнение анкеты
                                </p>

                                <ul class="mt-2 space-y-1 text-sm text-red-700">
                                    @foreach ($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('tutor.candidates.store') }}" enctype="multipart/form-data"
                            class="mt-8 space-y-8">
                            @csrf

                            {{-- Личные данные --}}
                            <section>
                                <h3 class="text-lg font-bold text-stone-900">
                                    Личные данные
                                </h3>

                                <p class="mt-1 text-sm text-stone-500">
                                    Укажите полное ФИО для рассмотрения анкеты.
                                </p>

                                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                                    <div>
                                        <label for="first_name" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Имя <span class="text-orange-600">*</span>
                                        </label>

                                        <input id="first_name" name="first_name" type="text"
                                            value="{{ old('first_name') }}" autocomplete="given-name" placeholder="Иван"
                                            required
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="last_name" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Фамилия <span class="text-orange-600">*</span>
                                        </label>

                                        <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}"
                                            autocomplete="family-name" placeholder="Иванов" required
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="middle_name" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Отчество
                                        </label>

                                        <input id="middle_name" name="middle_name" type="text"
                                            value="{{ old('middle_name') }}" autocomplete="additional-name"
                                            placeholder="Иванович"
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="birth_date" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Дата рождения <span class="text-orange-600">*</span>
                                        </label>

                                        <input id="birth_date" name="birth_date" type="date"
                                            value="{{ old('birth_date') }}" autocomplete="bday" required
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>
                                </div>
                            </section>

                            {{-- Контакты --}}
                            <section class="border-t border-stone-100 pt-7">
                                <h3 class="text-lg font-bold text-stone-900">
                                    Контактные данные
                                </h3>

                                <p class="mt-1 text-sm text-stone-500">
                                    Используем их, чтобы сообщить результат рассмотрения.
                                </p>

                                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="email" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Электронная почта <span class="text-orange-600">*</span>
                                        </label>

                                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                                            autocomplete="email" placeholder="name@example.com" required
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="phone" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Телефон
                                        </label>

                                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                                            autocomplete="tel" placeholder="+7 900 000-00-00"
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>
                                </div>
                            </section>

                            {{-- Местоположение --}}
                            <section class="border-t border-stone-100 pt-7">
                                <h3 class="text-lg font-bold text-stone-900">
                                    Местоположение
                                </h3>

                                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="city" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Город
                                        </label>

                                        <input id="city" name="city" type="text" value="{{ old('city') }}"
                                            autocomplete="address-level2" placeholder="Например, Казань"
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="timezone" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Часовой пояс
                                        </label>

                                        <select id="timezone" name="timezone"
                                            class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                            <option value="">Выберите пояс</option>
                                            <option value="Europe/Kaliningrad" @selected(old('timezone') === 'Europe/Kaliningrad')>Калининградское
                                                время</option>
                                            <option value="Europe/Moscow" @selected(old('timezone') === 'Europe/Moscow')>Московское время
                                            </option>
                                            <option value="Europe/Samara" @selected(old('timezone') === 'Europe/Samara')>Самарское время
                                            </option>
                                            <option value="Asia/Yekaterinburg" @selected(old('timezone') === 'Asia/Yekaterinburg')>
                                                Екатеринбургское время</option>
                                            <option value="Asia/Omsk" @selected(old('timezone') === 'Asia/Omsk')>Омское время</option>
                                            <option value="Asia/Krasnoyarsk" @selected(old('timezone') === 'Asia/Krasnoyarsk')>Красноярское
                                                время</option>
                                            <option value="Asia/Irkutsk" @selected(old('timezone') === 'Asia/Irkutsk')>Иркутское время
                                            </option>
                                            <option value="Asia/Yakutsk" @selected(old('timezone') === 'Asia/Yakutsk')>Якутское время
                                            </option>
                                            <option value="Asia/Vladivostok" @selected(old('timezone') === 'Asia/Vladivostok')>Владивостокское
                                                время</option>
                                            <option value="Asia/Magadan" @selected(old('timezone') === 'Asia/Magadan')>Магаданское время
                                            </option>
                                            <option value="Asia/Kamchatka" @selected(old('timezone') === 'Asia/Kamchatka')>Камчатское время
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </section>

                            {{-- Опыт и образование --}}
                            <section class="border-t border-stone-100 pt-7">
                                <h3 class="text-lg font-bold text-stone-900">
                                    Опыт и образование
                                </h3>

                                <div class="mt-5 space-y-5">
                                    <div>
                                        <label for="education" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Образование
                                        </label>

                                        <textarea id="education" name="education" rows="4" maxlength="1500"
                                            placeholder="Учебное заведение, специальность, год окончания"
                                            class="w-full resize-y rounded-xl border border-stone-200 px-4 py-3 text-sm leading-6 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">{{ old('education') }}</textarea>
                                    </div>

                                    <div>
                                        <label for="experience_years"
                                            class="mb-2 block text-sm font-semibold text-stone-800">
                                            Опыт преподавания
                                        </label>

                                        <select id="experience_years" name="experience_years"
                                            class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                            <option value="">Выберите вариант</option>
                                            <option value="0" @selected(old('experience_years') === '0')>Без опыта</option>
                                            <option value="1" @selected(old('experience_years') === '1')>До 1 года</option>
                                            <option value="2" @selected(old('experience_years') === '2')>1–3 года</option>
                                            <option value="4" @selected(old('experience_years') === '4')>4–6 лет</option>
                                            <option value="7" @selected(old('experience_years') === '7')>7 лет и более</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="bio" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Расскажите о себе
                                        </label>

                                        <textarea id="bio" name="bio" rows="6" maxlength="3000"
                                            placeholder="Опишите опыт, методику преподавания, возраст учеников и предметы, которые вы преподаёте."
                                            class="w-full resize-y rounded-xl border border-stone-200 px-4 py-3 text-sm leading-6 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">{{ old('bio') }}</textarea>
                                    </div>
                                </div>
                            </section>

                            {{-- Условия занятий --}}
                            <section class="border-t border-stone-100 pt-7">
                                <h3 class="text-lg font-bold text-stone-900">
                                    Условия занятий
                                </h3>

                                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="desired_price"
                                            class="mb-2 block text-sm font-semibold text-stone-800">
                                            Желаемая стоимость занятия
                                        </label>

                                        <div class="relative">
                                            <input id="desired_price" name="desired_price" type="number" min="0"
                                                step="100" value="{{ old('desired_price') }}" placeholder="1200"
                                                class="w-full rounded-xl border border-stone-200 px-4 py-3 pr-10 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-stone-500">
                                                ₽
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="lesson_duration"
                                            class="mb-2 block text-sm font-semibold text-stone-800">
                                            Длительность занятия
                                        </label>

                                        <select id="lesson_duration" name="lesson_duration"
                                            class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">
                                            <option value="">Выберите длительность</option>
                                            <option value="30" @selected(old('lesson_duration') === '30')>30 минут</option>
                                            <option value="45" @selected(old('lesson_duration') === '45')>45 минут</option>
                                            <option value="60" @selected(old('lesson_duration') === '60')>60 минут</option>
                                            <option value="90" @selected(old('lesson_duration') === '90')>90 минут</option>
                                        </select>
                                    </div>
                                </div>
                            </section>

                            {{-- Резюме и документы --}}
                            <section class="border-t border-stone-100 pt-7">
                                <h3 class="text-lg font-bold text-stone-900">
                                    Резюме и документы
                                </h3>

                                <div class="mt-5 space-y-5">
                                    <div>
                                        <label for="resume_url" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Ссылка на резюме
                                        </label>

                                        <input id="resume_url" name="resume_url" type="url"
                                            value="{{ old('resume_url') }}" placeholder="https://..."
                                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                                        <p class="mt-2 text-xs leading-5 text-stone-500">
                                            Проверьте, что у получателей ссылки будет доступ к просмотру.
                                        </p>
                                    </div>

                                    <div>
                                        <label for="documents" class="mb-2 block text-sm font-semibold text-stone-800">
                                            Документы об образовании
                                        </label>

                                        <input id="documents" name="documents[]" type="file" multiple
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            class="block w-full rounded-xl border border-stone-200 bg-white text-sm text-stone-600 file:mr-4 file:rounded-l-xl file:border-0 file:bg-orange-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-orange-800 hover:file:bg-orange-100">

                                        <p class="mt-2 text-xs leading-5 text-stone-500">
                                            До 5 файлов в формате PDF, JPG или PNG, размер каждого — до 10 МБ.
                                        </p>
                                    </div>
                                </div>
                            </section>

                            {{-- Согласие --}}
                            <div class="rounded-2xl bg-orange-50 p-4">
                                <label class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-stone-600">
                                    <input type="checkbox" name="legal_consent" value="1"
                                        @checked(old('legal_consent')) required
                                        class="mt-1 h-4 w-4 shrink-0 rounded border-stone-300 accent-orange-600">

                                    <span>
                                        Я согласен(-на) на обработку персональных данных
                                        и рассмотрение анкеты.
                                        <span class="text-orange-600">*</span>
                                    </span>
                                </label>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-orange-600 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-700">
                                Отправить анкету
                            </button>
                        </form>

                        <p class="mt-6 text-center text-xs leading-5 text-stone-500">
                            Отправка анкеты не означает автоматическое принятие на работу.
                            Если мы решим пригласить вас на собеседование, то свяжемся
                            по указанным контактам.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('layouts.footer')

@endsection

@if (session('success'))
    <div id="success-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 px-5"
        role="dialog" aria-modal="true" aria-labelledby="success-modal-title">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-2xl text-green-700">
                ✓
            </div>

            <h2 id="success-modal-title" class="mt-5 text-2xl font-bold text-stone-900">
                Анкета отправлена
            </h2>

            <p class="mt-3 text-sm leading-6 text-stone-600">
                {{ session('success') }}
            </p>

            <button type="button" onclick="document.getElementById('success-modal').remove()"
                class="mt-6 w-full rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-700">
                Понятно
            </button>
        </div>
    </div>
@endif
