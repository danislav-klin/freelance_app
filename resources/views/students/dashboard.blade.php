@extends('layouts.layout')

@section('title', 'Кабинет ученика')

@section('description', 'Личный кабинет ученика: занятия, расписание и сообщения.')

@section('content')

    @include('layouts.nav')

    @php
        /*
         * Демонстрационные данные.
         * Позже их можно передавать из контроллера.
         */
        $studentName = auth('web')->user()?->name ?? 'Ученик';

        $upcomingLessons = [
            [
                'day' => '18',
                'month' => 'дек',
                'weekday' => 'Понедельник',
                'time' => '18:00',
                'subject' => 'Математика',
                'topic' => 'Подготовка к ЕГЭ',
                'tutor' => 'Анна Кузнецова',
                'initials' => 'АК',
                'format' => 'Индивидуально',
                'duration' => '60 минут',
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'day' => '20',
                'month' => 'дек',
                'weekday' => 'Среда',
                'time' => '17:30',
                'subject' => 'Английский язык',
                'topic' => 'Разговорная практика',
                'tutor' => 'Дарья Волкова',
                'initials' => 'ДВ',
                'format' => 'В группе',
                'duration' => '75 минут',
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
            [
                'day' => '22',
                'month' => 'дек',
                'weekday' => 'Пятница',
                'time' => '19:00',
                'subject' => 'Физика',
                'topic' => 'Решение задач',
                'tutor' => 'Максим Петров',
                'initials' => 'МП',
                'format' => 'Индивидуально',
                'duration' => '60 минут',
                'avatar' => 'bg-orange-200 text-orange-900',
            ],
        ];

        $messages = [
            [
                'initials' => 'АК',
                'name' => 'Анна Кузнецова',
                'text' => 'Посмотри задания перед следующим уроком.',
                'time' => '10:35',
                'unread' => 2,
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'initials' => 'ДВ',
                'name' => 'Дарья Волкова',
                'text' => 'Материалы к занятию уже готовы.',
                'time' => 'Вчера',
                'unread' => 1,
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
        ];

        $homework = [
            [
                'subject' => 'Математика',
                'title' => 'Решить задания по тригонометрии',
                'deadline' => 'До 18 декабря',
                'status' => 'Новое',
                'status_style' => 'bg-orange-100 text-orange-800',
            ],
            [
                'subject' => 'Английский язык',
                'title' => 'Повторить слова и прочитать текст',
                'deadline' => 'До 20 декабря',
                'status' => 'В работе',
                'status_style' => 'bg-amber-100 text-amber-800',
            ],
        ];

        $week = [
            ['day' => 'ПН', 'date' => '18', 'lesson' => true],
            ['day' => 'ВТ', 'date' => '19', 'lesson' => false],
            ['day' => 'СР', 'date' => '20', 'lesson' => true],
            ['day' => 'ЧТ', 'date' => '21', 'lesson' => false],
            ['day' => 'ПТ', 'date' => '22', 'lesson' => true],
            ['day' => 'СБ', 'date' => '23', 'lesson' => false],
            ['day' => 'ВС', 'date' => '24', 'lesson' => false],
        ];
    @endphp

    <main class="min-h-screen bg-stone-50">

        {{-- Верхняя полоса кабинета --}}
        <section class="border-b border-orange-100 bg-orange-50">
            <div class="mx-auto max-w-7xl px-5 py-8 lg:px-8">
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
                            Кабинет ученика
                        </li>
                    </ol>
                </nav>

                <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                            <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                            Личный кабинет
                        </span>

                        <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                            Привет, {{ $studentName }}!
                        </h1>

                        <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                            Здесь собраны ваши занятия, учебные планы и сообщения.
                        </p>
                    </div>

                    <a
                        href="{{ route('catalog') }}"
                        class="inline-flex shrink-0 items-center justify-center rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-700"
                    >
                        <span class="mr-2 text-lg leading-none" aria-hidden="true">+</span>
                        Найти занятие
                    </a>
                </div>
            </div>
        </section>

        <div class="mx-auto grid max-w-7xl items-start gap-6 px-5 py-8 lg:grid-cols-[240px_minmax(0,1fr)] lg:px-8 lg:py-10">

            {{-- Sidebar --}}
            <aside aria-label="Разделы кабинета">
                <details open class="group rounded-3xl border border-stone-200 bg-white shadow-sm">

                    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 lg:cursor-default [&::-webkit-details-marker]:hidden">
                        <span class="text-sm font-bold text-stone-900">
                            Кабинет ученика
                        </span>

                        <span class="text-orange-700 transition group-open:rotate-180 lg:hidden" aria-hidden="true">
                            ⌄
                        </span>
                    </summary>

                    <nav class="border-t border-stone-100 p-2" aria-label="Навигация кабинета ученика">

                        <a
                            href="#overview"
                            aria-current="page"
                            class="flex items-center gap-3 rounded-xl bg-orange-50 px-4 py-3 text-sm font-semibold text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">⌂</span>
                            Обзор
                        </a>

                        <a
                            href="#lessons"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">▣</span>
                            Мои занятия
                        </a>

                        <a
                            href="#schedule"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">▦</span>
                            Расписание
                        </a>

                        <a
                            href="#messages"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">✉</span>
                            <span class="flex-1">Сообщения</span>
                            <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-bold text-orange-700">
                                3
                            </span>
                        </a>

                        <a
                            href="#homework"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">✓</span>
                            Домашние задания
                        </a>

                        <a
                            href="#learning-plan"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">▤</span>
                            Учебный план
                        </a>

                        <a
                            href="#my-tutors"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center" aria-hidden="true">♙</span>
                            Мои репетиторы
                        </a>

                        <div class="my-2 border-t border-stone-100"></div>

                        {{-- Разделы появятся после подключения данных --}}
                        <span class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-stone-400">
                            <span class="w-5 text-center" aria-hidden="true">♡</span>
                            Избранное
                        </span>

                        <span class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-stone-400">
                            <span class="w-5 text-center" aria-hidden="true">▧</span>
                            Платежи
                        </span>

                    </nav>
                </details>

                <div class="mt-5 rounded-3xl bg-orange-100 p-5">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg text-orange-700"
                        aria-hidden="true"
                    >
                        ✦
                    </span>

                    <h2 class="mt-4 font-bold text-stone-900">
                        Хотите изучить что-то новое?
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Выберите предмет и найдите подходящего преподавателя.
                    </p>

                    <a
                        href="{{ route('tutors') }}"
                        class="mt-4 inline-flex text-sm font-semibold text-orange-800 transition hover:text-orange-900"
                    >
                        Найти репетитора
                        <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                </div>
            </aside>

            {{-- Содержимое дашборда --}}
            <div id="overview" class="min-w-0 space-y-6">

                {{-- Предупреждение о статичных данных --}}
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm leading-6 text-amber-900">
                    Это демонстрационный кабинет. Занятия, сообщения и статистика
                    приведены для примера и пока не связаны с вашим аккаунтом.
                </div>

                {{-- Карточки статистики --}}
                <section aria-labelledby="stats-title">
                    <div class="mb-4">
                        <h2 id="stats-title" class="text-xl font-bold text-stone-900">
                            Ваш обзор
                        </h2>

                        <p class="mt-1 text-sm text-stone-500">
                            Краткая информация об обучении
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <p class="text-sm text-stone-500">Пройдено занятий</p>
                            <p class="mt-3 text-2xl font-bold text-stone-900">18</p>
                        </div>

                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <p class="text-sm text-stone-500">Часов обучения</p>
                            <p class="mt-3 text-2xl font-bold text-stone-900">24 ч</p>
                        </div>

                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <p class="text-sm text-stone-500">Предметов</p>
                            <p class="mt-3 text-2xl font-bold text-stone-900">3</p>
                        </div>

                        <div class="rounded-2xl border border-orange-200 bg-orange-50 p-4 sm:p-5">
                            <p class="text-sm text-orange-800">Занятий впереди</p>
                            <p class="mt-3 text-2xl font-bold text-orange-800">3</p>
                        </div>
                    </div>
                </section>

                {{-- Ближайшее занятие и расписание --}}
                <div class="grid gap-6 xl:grid-cols-[1.2fr_1fr]">

                    <section
                        id="lessons"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                        aria-labelledby="next-lesson-title"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                                    Ближайшее занятие
                                </p>

                                <h2 id="next-lesson-title" class="mt-2 text-xl font-bold text-stone-900">
                                    Математика
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Подготовка к ЕГЭ
                                </p>
                            </div>

                            <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-800">
                                Индивидуально
                            </span>
                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 font-bold text-orange-800"
                                aria-hidden="true"
                            >
                                АК
                            </span>

                            <div>
                                <p class="text-sm font-semibold text-stone-900">
                                    Анна Кузнецова
                                </p>

                                <p class="mt-1 text-xs text-stone-500">
                                    Ваш преподаватель
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-orange-50 p-4">
                                <p class="text-xs text-stone-500">Дата</p>
                                <p class="mt-1 text-sm font-bold text-stone-900">
                                    18 декабря
                                </p>
                            </div>

                            <div class="rounded-2xl bg-amber-50 p-4">
                                <p class="text-xs text-stone-500">Время</p>
                                <p class="mt-1 text-sm font-bold text-stone-900">
                                    18:00 · 60 минут
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <button
                                type="button"
                                disabled
                                class="cursor-not-allowed rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white opacity-60"
                            >
                                Перейти к занятию
                            </button>

                            <a
                                href="#messages"
                                class="rounded-xl border border-stone-200 px-4 py-3 text-sm font-semibold text-stone-700 transition hover:border-orange-200 hover:text-orange-700"
                            >
                                Сообщения
                            </a>
                        </div>
                    </section>

                    <section
                        id="schedule"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                        aria-labelledby="schedule-title"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 id="schedule-title" class="text-xl font-bold text-stone-900">
                                    Расписание
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Пример учебной недели
                                </p>
                            </div>

                            <span class="rounded-xl bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-800">
                                Декабрь
                            </span>
                        </div>

                        <div class="mt-6 grid grid-cols-7 gap-1 text-center sm:gap-2">
                            @foreach ($week as $day)
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-stone-400">
                                        {{ $day['day'] }}
                                    </p>

                                    <div class="mt-2 rounded-xl py-2 {{ $day['lesson'] ? 'bg-orange-100' : 'bg-stone-50' }}">
                                        <p class="text-sm font-semibold {{ $day['lesson'] ? 'text-orange-800' : 'text-stone-600' }}">
                                            {{ $day['date'] }}
                                        </p>

                                        <span
                                            class="mx-auto mt-2 block h-1.5 w-1.5 rounded-full {{ $day['lesson'] ? 'bg-orange-600' : 'bg-transparent' }}"
                                            aria-hidden="true"
                                        ></span>

                                        @if ($day['lesson'])
                                            <span class="sr-only">Есть занятие</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <p class="mt-5 text-sm leading-6 text-stone-600">
                            На этой неделе запланировано
                            <span class="font-semibold text-stone-900">3 занятия</span>.
                        </p>

                        <a
                            href="#upcoming-list"
                            class="mt-4 inline-flex text-sm font-semibold text-orange-700 transition hover:text-orange-800"
                        >
                            Посмотреть список занятий
                            <span class="ml-2" aria-hidden="true">→</span>
                        </a>
                    </section>

                </div>

                {{-- Список ближайших занятий --}}
                <section
                    id="upcoming-list"
                    class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    aria-labelledby="upcoming-title"
                >
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 id="upcoming-title" class="text-xl font-bold text-stone-900">
                                Ближайшие занятия
                            </h2>

                            <p class="mt-1 text-sm text-stone-500">
                                Ваши запланированные встречи
                            </p>
                        </div>

                        <span class="text-sm font-semibold text-orange-700">
                            Всего: {{ count($upcomingLessons) }}
                        </span>
                    </div>

                    <div class="mt-5 divide-y divide-stone-100">
                        @foreach ($upcomingLessons as $lesson)
                            <article class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">

                                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-2xl bg-orange-50">
                                    <span class="text-lg font-bold leading-none text-orange-800">
                                        {{ $lesson['day'] }}
                                    </span>

                                    <span class="mt-1 text-xs font-medium text-orange-700">
                                        {{ $lesson['month'] }}
                                    </span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-stone-900">
                                        {{ $lesson['subject'] }}
                                    </h3>

                                    <p class="mt-1 text-sm text-stone-500">
                                        {{ $lesson['topic'] }} · {{ $lesson['tutor'] }}
                                    </p>

                                    <p class="mt-1 text-xs text-stone-500">
                                        {{ $lesson['format'] }} · {{ $lesson['duration'] }}
                                    </p>
                                </div>

                                <div class="sm:text-right">
                                    <p class="text-sm font-semibold text-stone-900">
                                        {{ $lesson['time'] }}
                                    </p>

                                    <p class="mt-1 text-xs text-stone-500">
                                        {{ $lesson['weekday'] }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                {{-- Учебный план и сообщения --}}
                <div class="grid gap-6 xl:grid-cols-2">

                    <section
                        id="learning-plan"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                        aria-labelledby="plan-title"
                    >
                        <h2 id="plan-title" class="text-xl font-bold text-stone-900">
                            Учебный план
                        </h2>

                        <p class="mt-1 text-sm text-stone-500">
                            Пример плана по предмету
                        </p>

                        <div class="mt-5 rounded-2xl bg-orange-50 p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-orange-700">
                                        Математика
                                    </p>

                                    <h3 class="mt-2 font-bold text-stone-900">
                                        Подготовка к ЕГЭ
                                    </h3>
                                </div>

                                <span class="rounded-xl bg-white px-3 py-2 text-sm font-bold text-orange-700">
                                    40%
                                </span>
                            </div>

                            <div
                                class="mt-4 h-2 overflow-hidden rounded-full bg-orange-200"
                                role="progressbar"
                                aria-label="Прогресс учебного плана"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="40"
                            >
                                <div class="h-full w-2/5 rounded-full bg-orange-600"></div>
                            </div>

                            <p class="mt-2 text-xs text-stone-600">
                                Изучено 2 из 5 тем
                            </p>
                        </div>

                        <ul class="mt-5 space-y-3 text-sm">
                            <li class="flex items-center gap-3 text-stone-600">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-orange-100 font-bold text-orange-700">✓</span>
                                Квадратные уравнения
                            </li>

                            <li class="flex items-center gap-3 text-stone-600">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-orange-100 font-bold text-orange-700">✓</span>
                                Производная
                            </li>

                            <li class="flex items-center gap-3 font-semibold text-stone-800">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-amber-800">→</span>
                                Тригонометрия
                            </li>

                            <li class="flex items-center gap-3 text-stone-500">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-stone-100">○</span>
                                Стереометрия
                            </li>

                            <li class="flex items-center gap-3 text-stone-500">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-stone-100">○</span>
                                Параметры
                            </li>
                        </ul>
                    </section>

                    <section
                        id="messages"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                        aria-labelledby="messages-title"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 id="messages-title" class="text-xl font-bold text-stone-900">
                                    Сообщения
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Последние диалоги
                                </p>
                            </div>

                            <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-800">
                                3 новых
                            </span>
                        </div>

                        <div class="mt-5 divide-y divide-stone-100">
                            @foreach ($messages as $message)
                                <article class="flex items-start gap-3 py-4 first:pt-0">
                                    <span
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $message['avatar'] }}"
                                        aria-hidden="true"
                                    >
                                        {{ $message['initials'] }}
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-3">
                                            <h3 class="truncate text-sm font-bold text-stone-900">
                                                {{ $message['name'] }}
                                            </h3>

                                            <span class="shrink-0 text-xs text-stone-400">
                                                {{ $message['time'] }}
                                            </span>
                                        </div>

                                        <div class="mt-1 flex items-center gap-2">
                                            <p class="flex-1 truncate text-sm text-stone-500">
                                                {{ $message['text'] }}
                                            </p>

                                            <span class="flex h-6 min-w-6 items-center justify-center rounded-full bg-orange-600 px-1 text-xs font-bold text-white">
                                                {{ $message['unread'] }}
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <p class="mt-3 text-xs leading-5 text-stone-500">
                            Чаты появятся после подключения сообщений.
                        </p>
                    </section>

                </div>

                {{-- Домашние задания --}}
                <section
                    id="homework"
                    class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    aria-labelledby="homework-title"
                >
                    <div>
                        <h2 id="homework-title" class="text-xl font-bold text-stone-900">
                            Домашние задания
                        </h2>

                        <p class="mt-1 text-sm text-stone-500">
                            Задания, на которые стоит обратить внимание
                        </p>
                    </div>

                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        @foreach ($homework as $task)
                            <article class="rounded-2xl border border-stone-200 p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                                        {{ $task['subject'] }}
                                    </p>

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $task['status_style'] }}">
                                        {{ $task['status'] }}
                                    </span>
                                </div>

                                <h3 class="mt-3 font-bold leading-6 text-stone-900">
                                    {{ $task['title'] }}
                                </h3>

                                <p class="mt-3 text-sm text-stone-500">
                                    {{ $task['deadline'] }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>

                {{-- Мои репетиторы --}}
                <section
                    id="my-tutors"
                    class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    aria-labelledby="my-tutors-title"
                >
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 id="my-tutors-title" class="text-xl font-bold text-stone-900">
                                Мои репетиторы
                            </h2>

                            <p class="mt-1 text-sm text-stone-500">
                                Преподаватели, с которыми вы занимаетесь
                            </p>
                        </div>

                        <a
                            href="{{ route('tutors') }}"
                            class="text-sm font-semibold text-orange-700 transition hover:text-orange-800"
                        >
                            Найти репетитора →
                        </a>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($upcomingLessons as $lesson)
                            <article class="flex items-center gap-3 rounded-2xl bg-stone-50 p-4">
                                <span
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $lesson['avatar'] }}"
                                    aria-hidden="true"
                                >
                                    {{ $lesson['initials'] }}
                                </span>

                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-bold text-stone-900">
                                        {{ $lesson['tutor'] }}
                                    </h3>

                                    <p class="mt-1 truncate text-xs text-stone-500">
                                        {{ $lesson['subject'] }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

            </div>
        </div>
    </main>

    @include('layouts.footer')

@endsection