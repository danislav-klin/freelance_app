@extends('layouts.layout')

@section('title', 'Репетиторы')

@section(
    'description',
    'Найдите репетитора по школьным предметам, для подготовки к ОГЭ и ЕГЭ.'
)

@section('content')

    @include('layouts.nav')

    {{-- Примеры данных для статичного макета --}}
    @php
        $tutors = [
            [
                'initials' => 'АК',
                'name' => 'Анна Кузнецова',
                'subject' => 'Математика',
                'rating' => '4.9',
                'reviews' => 36,
                'experience' => '7 лет',
                'price' => '1 200 ₽',
                'description' => 'Помогаю разобраться в алгебре и геометрии, подготовиться к экзаменам и уверенно решать задачи.',
                'tags' => ['ОГЭ', 'ЕГЭ', '5–11 классы'],
                'formats' => 'Индивидуально и в группе',
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'initials' => 'МП',
                'name' => 'Максим Петров',
                'subject' => 'Физика',
                'rating' => '5.0',
                'reviews' => 24,
                'experience' => '5 лет',
                'price' => '1 500 ₽',
                'description' => 'Объясняю физику на понятных примерах. Вместе разберём школьную программу и задачи ЕГЭ.',
                'tags' => ['ЕГЭ', '7–11 классы', 'Олимпиады'],
                'formats' => 'Индивидуально',
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
            [
                'initials' => 'ЕС',
                'name' => 'Елена Смирнова',
                'subject' => 'Русский язык',
                'rating' => '4.8',
                'reviews' => 41,
                'experience' => '9 лет',
                'price' => '1 000 ₽',
                'description' => 'Помогаю улучшить грамотность, разобраться в правилах и научиться писать сочинения.',
                'tags' => ['ОГЭ', 'ЕГЭ', 'Сочинение'],
                'formats' => 'Индивидуально и в группе',
                'avatar' => 'bg-orange-200 text-orange-900',
            ],
            [
                'initials' => 'ДВ',
                'name' => 'Дарья Волкова',
                'subject' => 'Английский язык',
                'rating' => '4.9',
                'reviews' => 18,
                'experience' => '6 лет',
                'price' => '1 300 ₽',
                'description' => 'Занимаемся грамматикой, пополняем словарный запас и учимся говорить на английском увереннее.',
                'tags' => ['ОГЭ', 'ЕГЭ', 'Разговорный'],
                'formats' => 'Индивидуально',
                'avatar' => 'bg-amber-200 text-amber-900',
            ],
            [
                'initials' => 'ИС',
                'name' => 'Илья Соколов',
                'subject' => 'Информатика',
                'rating' => '4.8',
                'reviews' => 29,
                'experience' => '4 года',
                'price' => '1 400 ₽',
                'description' => 'Учим программирование с нуля и разбираем задания по информатике в комфортном темпе.',
                'tags' => ['ЕГЭ', 'Python', '8–11 классы'],
                'formats' => 'Индивидуально и в группе',
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'initials' => 'ОН',
                'name' => 'Ольга Новикова',
                'subject' => 'Обществознание',
                'rating' => '5.0',
                'reviews' => 32,
                'experience' => '8 лет',
                'price' => '1 100 ₽',
                'description' => 'Помогаю систематизировать знания, разбирать задания и аргументированно отвечать на вопросы.',
                'tags' => ['ОГЭ', 'ЕГЭ', '9–11 классы'],
                'formats' => 'Индивидуально и в группе',
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
        ];
    @endphp

    <main class="min-h-screen bg-stone-50">

        {{-- Заголовок страницы --}}
        <section class="border-b border-orange-100 bg-orange-50">
            <div class="mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-14">

                {{-- Хлебные крошки --}}
                <nav aria-label="Навигационная цепочка" class="text-sm">
                    <ol class="flex flex-wrap items-center gap-2">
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
                            Репетиторы
                        </li>
                    </ol>
                </nav>

                <div class="mt-7 max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                        Найдите своего преподавателя
                    </span>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl lg:text-5xl">
                        Репетиторы для ваших целей
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-7 text-stone-600 sm:text-lg">
                        Выберите предмет, познакомьтесь с преподавателями
                        и найдите удобный формат занятий.
                    </p>
                </div>

            </div>
        </section>

        {{-- Фильтры и список репетиторов --}}
        <section class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-12">
            <div class="grid items-start gap-8 lg:grid-cols-[280px_minmax(0,1fr)]">

                {{-- Боковая панель --}}
                <aside aria-label="Фильтры репетиторов">

                    {{-- На телефоне фильтры сворачиваются; на больших экранах открыты --}}
                    <details open class="group rounded-3xl border border-stone-200 bg-white shadow-sm">

                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-6 py-5 marker:content-none">
                            <span>
                                <span class="block text-lg font-bold text-stone-900">
                                    Фильтры
                                </span>

                                <span class="mt-1 block text-xs text-stone-500">
                                    Подберите подходящие условия
                                </span>
                            </span>

                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-700 transition group-open:rotate-180"
                                aria-hidden="true"
                            >
                                ⌄
                            </span>
                        </summary>

                        {{-- Элементы пока не отправляются на сервер --}}
                        <form class="space-y-6 border-t border-stone-100 px-6 py-6">

                            {{-- Поиск --}}
                            <div>
                                <label for="search" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Поиск
                                </label>

                                <input
                                    id="search"
                                    name="search"
                                    type="search"
                                    placeholder="Имя репетитора"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                            </div>

                            {{-- Предмет --}}
                            <div>
                                <label for="subject" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Предмет
                                </label>

                                <select
                                    id="subject"
                                    name="subject"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                                    <option value="">Все предметы</option>
                                    <option value="math">Математика</option>
                                    <option value="russian">Русский язык</option>
                                    <option value="english">Английский язык</option>
                                    <option value="physics">Физика</option>
                                    <option value="informatics">Информатика</option>
                                    <option value="social-studies">Обществознание</option>
                                </select>
                            </div>

                            {{-- Цель --}}
                            <fieldset>
                                <legend class="mb-3 text-sm font-semibold text-stone-800">
                                    Цель занятий
                                </legend>

                                <div class="space-y-3 text-sm text-stone-600">
                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="checkbox"
                                            name="goals[]"
                                            value="school"
                                            class="h-4 w-4 rounded border-stone-300 accent-orange-600"
                                        >
                                        Школьная программа
                                    </label>

                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="checkbox"
                                            name="goals[]"
                                            value="oge"
                                            class="h-4 w-4 rounded border-stone-300 accent-orange-600"
                                        >
                                        Подготовка к ОГЭ
                                    </label>

                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="checkbox"
                                            name="goals[]"
                                            value="ege"
                                            class="h-4 w-4 rounded border-stone-300 accent-orange-600"
                                        >
                                        Подготовка к ЕГЭ
                                    </label>
                                </div>
                            </fieldset>

                            {{-- Стоимость --}}
                            <fieldset>
                                <legend class="mb-2 text-sm font-semibold text-stone-800">
                                    Стоимость за занятие
                                </legend>

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="price-from" class="sr-only">
                                            Цена от
                                        </label>

                                        <input
                                            id="price-from"
                                            name="price_from"
                                            type="number"
                                            min="0"
                                            inputmode="numeric"
                                            placeholder="От, ₽"
                                            class="w-full rounded-xl border border-stone-200 px-3 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                        >
                                    </div>

                                    <div>
                                        <label for="price-to" class="sr-only">
                                            Цена до
                                        </label>

                                        <input
                                            id="price-to"
                                            name="price_to"
                                            type="number"
                                            min="0"
                                            inputmode="numeric"
                                            placeholder="До, ₽"
                                            class="w-full rounded-xl border border-stone-200 px-3 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                        >
                                    </div>
                                </div>
                            </fieldset>

                            {{-- Формат --}}
                            <fieldset>
                                <legend class="mb-3 text-sm font-semibold text-stone-800">
                                    Формат занятий
                                </legend>

                                <div class="space-y-3 text-sm text-stone-600">
                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="checkbox"
                                            name="formats[]"
                                            value="individual"
                                            class="h-4 w-4 rounded border-stone-300 accent-orange-600"
                                        >
                                        Индивидуально
                                    </label>

                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="checkbox"
                                            name="formats[]"
                                            value="group"
                                            class="h-4 w-4 rounded border-stone-300 accent-orange-600"
                                        >
                                        В группе
                                    </label>
                                </div>
                            </fieldset>

                            {{-- Опыт --}}
                            <div>
                                <label for="experience" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Опыт преподавания
                                </label>

                                <select
                                    id="experience"
                                    name="experience"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                                    <option value="">Любой опыт</option>
                                    <option value="1">От 1 года</option>
                                    <option value="3">От 3 лет</option>
                                    <option value="5">От 5 лет</option>
                                    <option value="10">От 10 лет</option>
                                </select>
                            </div>

                            <div class="space-y-3 border-t border-stone-100 pt-5">
                                <button
                                    type="button"
                                    disabled
                                    class="w-full cursor-not-allowed rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white opacity-60"
                                >
                                    Применить фильтры
                                </button>

                                <button
                                    type="reset"
                                    class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm font-semibold text-stone-600 transition hover:border-orange-200 hover:text-orange-700"
                                >
                                    Сбросить
                                </button>

                                <p class="text-center text-xs leading-5 text-stone-500">
                                    Фильтрация появится после подключения данных.
                                </p>
                            </div>

                        </form>
                    </details>

                    {{-- Дополнительная подсказка --}}
                    <div class="mt-5 rounded-3xl bg-orange-100 p-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg text-orange-700" aria-hidden="true">
                            ✦
                        </div>

                        <h2 class="mt-4 font-bold text-stone-900">
                            Не знаете, кого выбрать?
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Начните с предмета и цели занятий, а затем
                            сравните профили преподавателей.
                        </p>
                    </div>

                </aside>

                {{-- Правая часть --}}
                <div class="min-w-0">

                    {{-- Строка над карточками --}}
                    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-stone-900">
                                Все репетиторы
                            </h2>

                            <p class="mt-1 text-sm text-stone-500">
                                Показано примеров: {{ count($tutors) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <label for="sort" class="shrink-0 text-sm text-stone-500">
                                Сортировка:
                            </label>

                            <select
                                id="sort"
                                disabled
                                class="w-full cursor-not-allowed rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm text-stone-500 sm:w-auto"
                            >
                                <option>По умолчанию</option>
                                <option>По рейтингу</option>
                                <option>Сначала дешевле</option>
                                <option>По опыту</option>
                            </select>
                        </div>
                    </div>

                    {{-- Карточки --}}
                    <div class="space-y-4">
                        @foreach ($tutors as $tutor)
                            <article class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm transition hover:border-orange-200 hover:shadow-md sm:p-6">
                                <div class="flex flex-col gap-5 sm:flex-row">

                                    {{-- Заглушка вместо фотографии --}}
                                    <div
                                        class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl text-xl font-bold sm:h-24 sm:w-24 {{ $tutor['avatar'] }}"
                                        aria-hidden="true"
                                    >
                                        {{ $tutor['initials'] }}
                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                                            {{-- Основная информация --}}
                                            <div>
                                                <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                                                    {{ $tutor['subject'] }}
                                                </p>

                                                <h3 class="mt-2 text-xl font-bold tracking-tight text-stone-900">
                                                    {{ $tutor['name'] }}
                                                </h3>

                                                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                                                    <span class="font-semibold text-amber-700">
                                                        <span aria-hidden="true">★</span>
                                                        {{ $tutor['rating'] }}
                                                    </span>

                                                    <span class="text-stone-500">
                                                        Отзывов: {{ $tutor['reviews'] }}
                                                    </span>

                                                    <span class="text-stone-500">
                                                        Опыт: {{ $tutor['experience'] }}
                                                    </span>
                                                </div>
                                            </div>

                                            {{-- Цена --}}
                                            <div class="rounded-2xl bg-orange-50 px-4 py-3 sm:min-w-36 sm:text-right">
                                                <p class="text-xs text-stone-500">
                                                    Стоимость
                                                </p>

                                                <p class="mt-1 text-lg font-bold text-stone-900">
                                                    от {{ $tutor['price'] }}
                                                </p>

                                                <p class="text-xs text-stone-500">
                                                    за занятие
                                                </p>
                                            </div>
                                        </div>

                                        <p class="mt-4 max-w-2xl text-sm leading-6 text-stone-600">
                                            {{ $tutor['description'] }}
                                        </p>

                                        <div class="mt-4 flex flex-wrap gap-2">
                                            @foreach ($tutor['tags'] as $tag)
                                                <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-semibold text-stone-600">
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                        </div>

                                        <div class="mt-5 flex flex-col gap-4 border-t border-stone-100 pt-5 sm:flex-row sm:items-center sm:justify-between">

                                            <p class="flex items-center gap-2 text-sm text-stone-500">
                                                <span class="h-2 w-2 shrink-0 rounded-full bg-orange-400" aria-hidden="true"></span>
                                                {{ $tutor['formats'] }}
                                            </p>

                                            {{-- Пока профиль и запись не созданы --}}
                                            <div class="flex flex-wrap gap-2">
                                                <button
                                                    type="button"
                                                    disabled
                                                    class="cursor-not-allowed rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold text-stone-400"
                                                >
                                                    Подробнее
                                                </button>

                                                <button
                                                    type="button"
                                                    disabled
                                                    class="cursor-not-allowed rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white opacity-60"
                                                >
                                                    Записаться
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <p class="mt-5 text-center text-xs leading-5 text-stone-500">
                        Имена, оценки, отзывы и цены приведены для примера.
                    </p>

                    {{-- Статичная пагинация --}}
                    <nav
                        class="mt-8 flex flex-wrap items-center justify-center gap-2"
                        aria-label="Страницы каталога"
                    >
                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-medium text-stone-400"
                        >
                            ← Назад
                        </button>

                        <span
                            aria-current="page"
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-600 text-sm font-semibold text-white"
                        >
                            1
                        </span>

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-400">
                            2
                        </span>

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-400">
                            3
                        </span>

                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-medium text-stone-400"
                        >
                            Вперёд →
                        </button>
                    </nav>

                    <p class="mt-3 text-center text-xs text-stone-500">
                        Навигация по страницам — пример интерфейса.
                    </p>

                </div>
            </div>
        </section>

    </main>

    @include('layouts.footer')

@endsection