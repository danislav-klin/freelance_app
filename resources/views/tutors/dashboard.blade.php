@extends('layouts.layout')

@section('title', 'Кабинет репетитора')

@section(
    'description',
    'Личный кабинет репетитора: занятия, расписание, ученики, заявки и сообщения.'
)

@section('content')

    @include('layouts.nav')

    @php
        /*
         * Демонстрационные данные.
         * Позже лучше передавать их из контроллера.
         */

        $tutorName = auth('web')->user()?->name ?? 'Преподаватель';

        $lessons = [
            [
                'time' => '15:00',
                'subject' => 'Математика',
                'topic' => 'Подготовка к ЕГЭ',
                'student' => 'Алексей Иванов',
                'initials' => 'АИ',
                'format' => 'Индивидуально',
                'duration' => '60 минут',
                'status' => 'Подтверждено',
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'time' => '17:30',
                'subject' => 'Математика',
                'topic' => 'Алгебра · 8 класс',
                'student' => 'Мария Петрова',
                'initials' => 'МП',
                'format' => 'Индивидуально',
                'duration' => '60 минут',
                'status' => 'Подтверждено',
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
            [
                'time' => '19:00',
                'subject' => 'Математика',
                'topic' => 'Группа подготовки к ОГЭ',
                'student' => '5 учеников',
                'initials' => '5',
                'format' => 'Группа',
                'duration' => '90 минут',
                'status' => '1 место свободно',
                'avatar' => 'bg-orange-200 text-orange-900',
            ],
        ];

        $requests = [
            [
                'name' => 'Илья Соколов',
                'initials' => 'ИС',
                'subject' => 'Математика',
                'goal' => 'Подготовка к ЕГЭ',
                'date' => '18 декабря',
                'time' => '18:00',
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'name' => 'София Орлова',
                'initials' => 'СО',
                'subject' => 'Математика',
                'goal' => 'Повысить успеваемость · 7 класс',
                'date' => '20 декабря',
                'time' => '16:30',
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
        ];

        $messages = [
            [
                'name' => 'Алексей Иванов',
                'initials' => 'АИ',
                'message' => 'Здравствуйте! Можно уточнить задание к следующему уроку?',
                'time' => '10:35',
                'unread' => 2,
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'name' => 'Мария Петрова',
                'initials' => 'МП',
                'message' => 'Я отправила домашнее задание на проверку.',
                'time' => 'Вчера',
                'unread' => 1,
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
        ];

        $students = [
            [
                'name' => 'Алексей Иванов',
                'initials' => 'АИ',
                'subject' => 'Математика · ЕГЭ',
                'next' => 'Сегодня, 15:00',
                'avatar' => 'bg-orange-100 text-orange-800',
            ],
            [
                'name' => 'Мария Петрова',
                'initials' => 'МП',
                'subject' => 'Математика · 8 класс',
                'next' => 'Сегодня, 17:30',
                'avatar' => 'bg-amber-100 text-amber-800',
            ],
            [
                'name' => 'Дмитрий Волков',
                'initials' => 'ДВ',
                'subject' => 'Математика · ОГЭ',
                'next' => '19 декабря, 18:00',
                'avatar' => 'bg-orange-200 text-orange-900',
            ],
        ];

        $homework = [
            [
                'student' => 'Мария Петрова',
                'subject' => 'Математика',
                'title' => 'Квадратные уравнения',
                'date' => 'Отправлено сегодня',
            ],
            [
                'student' => 'Алексей Иванов',
                'subject' => 'Математика',
                'title' => 'Тригонометрия',
                'date' => 'Отправлено вчера',
            ],
        ];

        $week = [
            ['day' => 'ПН', 'date' => '15', 'count' => 3],
            ['day' => 'ВТ', 'date' => '16', 'count' => 1],
            ['day' => 'СР', 'date' => '17', 'count' => 2],
            ['day' => 'ЧТ', 'date' => '18', 'count' => 3],
            ['day' => 'ПТ', 'date' => '19', 'count' => 2],
            ['day' => 'СБ', 'date' => '20', 'count' => 1],
            ['day' => 'ВС', 'date' => '21', 'count' => 0],
        ];
    @endphp

    <main class="min-h-screen bg-stone-50">

        {{-- Верхняя часть --}}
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
                            Кабинет репетитора
                        </li>
                    </ol>
                </nav>

                <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                            <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                            Кабинет преподавателя
                        </span>

                        <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                            Здравствуйте, {{ $tutorName }}!
                        </h1>

                        <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                            Сегодня у вас 3 занятия и 2 новые заявки.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a
                            href="#schedule"
                            class="inline-flex items-center justify-center rounded-xl border border-orange-200 bg-white px-5 py-3 text-sm font-semibold text-orange-700 transition hover:bg-orange-50"
                        >
                            Расписание
                        </a>

                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white opacity-60"
                        >
                            + Добавить свободное время
                        </button>
                    </div>

                </div>
            </div>
        </section>

        <div class="mx-auto grid max-w-7xl items-start gap-6 px-5 py-8 lg:grid-cols-[240px_minmax(0,1fr)] lg:px-8 lg:py-10">

            {{-- Sidebar --}}
            <aside aria-label="Навигация кабинета репетитора">

                <details open class="group rounded-3xl border border-stone-200 bg-white shadow-sm">

                    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 lg:cursor-default [&::-webkit-details-marker]:hidden">
                        <span class="text-sm font-bold text-stone-900">
                            Кабинет репетитора
                        </span>

                        <span class="text-orange-700 transition group-open:rotate-180 lg:hidden">
                            ⌄
                        </span>
                    </summary>

                    <nav class="border-t border-stone-100 p-2">

                        <a
                            href="#overview"
                            class="flex items-center gap-3 rounded-xl bg-orange-50 px-4 py-3 text-sm font-semibold text-orange-800"
                        >
                            <span class="w-5 text-center">⌂</span>
                            Обзор
                        </a>

                        <a
                            href="#lessons"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">▣</span>
                            Мои занятия
                        </a>

                        <a
                            href="#schedule"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">▦</span>
                            Расписание
                        </a>

                        <a
                            href="#requests"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">✦</span>

                            <span class="flex-1">
                                Заявки
                            </span>

                            <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-bold text-orange-700">
                                2
                            </span>
                        </a>

                        <a
                            href="#messages"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">✉</span>

                            <span class="flex-1">
                                Сообщения
                            </span>

                            <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-bold text-orange-700">
                                3
                            </span>
                        </a>

                        <a
                            href="#students"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">♙</span>
                            Мои ученики
                        </a>

                        <a
                            href="#homework"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">✓</span>
                            Домашние задания
                        </a>

                        <div class="my-2 border-t border-stone-100"></div>

                        <a
                            href="#offers"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-800"
                        >
                            <span class="w-5 text-center">▤</span>
                            Мои направления
                        </a>

                        <span class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-stone-400">
                            <span class="w-5 text-center">₽</span>
                            Финансы
                        </span>

                    </nav>
                </details>

                {{-- Подсказка --}}
                <div class="mt-5 rounded-3xl bg-orange-100 p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg text-orange-700">
                        ✦
                    </span>

                    <h2 class="mt-4 font-bold text-stone-900">
                        Добавьте свободное время
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Ученики смогут записываться только на доступные слоты.
                    </p>

                    <button
                        type="button"
                        disabled
                        class="mt-4 text-sm font-semibold text-orange-800 opacity-60"
                    >
                        Настроить расписание →
                    </button>
                </div>

            </aside>

            {{-- Основной контент --}}
            <div id="overview" class="min-w-0 space-y-6">

                {{-- Статичный режим --}}
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm leading-6 text-amber-900">
                    Это демонстрационный кабинет. Занятия, заявки, ученики
                    и сообщения пока не связаны с базой данных.
                </div>

                {{-- Требует внимания --}}
                <section class="rounded-3xl border border-orange-200 bg-orange-50 p-5 sm:p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-orange-700">
                                Требует внимания
                            </p>

                            <h2 class="mt-2 text-xl font-bold text-stone-900">
                                У вас есть новые события
                            </h2>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a
                                href="#requests"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 shadow-sm transition hover:text-orange-700"
                            >
                                2 новые заявки
                            </a>

                            <a
                                href="#messages"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 shadow-sm transition hover:text-orange-700"
                            >
                                3 сообщения
                            </a>

                            <a
                                href="#homework"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 shadow-sm transition hover:text-orange-700"
                            >
                                2 задания
                            </a>
                        </div>

                    </div>
                </section>

                {{-- Статистика --}}
                <section aria-labelledby="stats-title">

                    <div class="mb-4">
                        <h2 id="stats-title" class="text-xl font-bold text-stone-900">
                            Обзор
                        </h2>

                        <p class="mt-1 text-sm text-stone-500">
                            Основные показатели
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">

                        <div class="rounded-2xl border border-orange-200 bg-orange-50 p-4 sm:p-5">
                            <p class="text-sm text-orange-800">
                                Занятий сегодня
                            </p>

                            <p class="mt-3 text-2xl font-bold text-orange-800">
                                3
                            </p>
                        </div>

                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <p class="text-sm text-stone-500">
                                Проведено за месяц
                            </p>

                            <p class="mt-3 text-2xl font-bold text-stone-900">
                                18
                            </p>
                        </div>

                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <p class="text-sm text-stone-500">
                                Активных учеников
                            </p>

                            <p class="mt-3 text-2xl font-bold text-stone-900">
                                7
                            </p>
                        </div>

                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <p class="text-sm text-stone-500">
                                Новых заявок
                            </p>

                            <p class="mt-3 text-2xl font-bold text-stone-900">
                                2
                            </p>
                        </div>

                    </div>
                </section>

                {{-- Ближайшее занятие + расписание --}}
                <div class="grid gap-6 xl:grid-cols-[1.15fr_1fr]">

                    {{-- Ближайшее занятие --}}
                    <section
                        id="lessons"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    >
                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                                    Ближайшее занятие
                                </p>

                                <h2 class="mt-2 text-xl font-bold text-stone-900">
                                    Подготовка к ЕГЭ
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Математика
                                </p>
                            </div>

                            <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-800">
                                Сегодня
                            </span>

                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 font-bold text-orange-800">
                                АИ
                            </span>

                            <div>
                                <p class="font-semibold text-stone-900">
                                    Алексей Иванов
                                </p>

                                <p class="mt-1 text-xs text-stone-500">
                                    Ученик
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3">

                            <div class="rounded-2xl bg-orange-50 p-4">
                                <p class="text-xs text-stone-500">
                                    Время
                                </p>

                                <p class="mt-1 text-sm font-bold text-stone-900">
                                    15:00–16:00
                                </p>
                            </div>

                            <div class="rounded-2xl bg-amber-50 p-4">
                                <p class="text-xs text-stone-500">
                                    Формат
                                </p>

                                <p class="mt-1 text-sm font-bold text-stone-900">
                                    Индивидуально
                                </p>
                            </div>

                        </div>

                        <div class="mt-5 flex flex-wrap gap-2">

                            <button
                                type="button"
                                disabled
                                class="cursor-not-allowed rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white opacity-60"
                            >
                                Открыть занятие
                            </button>

                            <a
                                href="#messages"
                                class="rounded-xl border border-stone-200 px-4 py-3 text-sm font-semibold text-stone-700 transition hover:border-orange-200 hover:text-orange-700"
                            >
                                Написать ученику
                            </a>

                        </div>
                    </section>

                    {{-- Расписание --}}
                    <section
                        id="schedule"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-xl font-bold text-stone-900">
                                    Расписание
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Текущая неделя
                                </p>
                            </div>

                            <span class="rounded-xl bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-800">
                                Декабрь
                            </span>
                        </div>

                        <div class="mt-6 grid grid-cols-7 gap-1 text-center sm:gap-2">

                            @foreach ($week as $day)
                                <div>
                                    <p class="text-xs font-semibold text-stone-400">
                                        {{ $day['day'] }}
                                    </p>

                                    <div class="mt-2 rounded-xl py-2 {{ $day['count'] > 0 ? 'bg-orange-50' : 'bg-stone-50' }}">
                                        <p class="text-sm font-semibold {{ $day['count'] > 0 ? 'text-orange-800' : 'text-stone-600' }}">
                                            {{ $day['date'] }}
                                        </p>

                                        @if ($day['count'] > 0)
                                            <span class="mt-1 block text-xs font-bold text-orange-600">
                                                {{ $day['count'] }}
                                            </span>
                                        @else
                                            <span class="mt-1 block text-xs text-stone-300">
                                                —
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="mt-5 flex items-center justify-between gap-3">
                            <p class="text-sm text-stone-600">
                                На неделе:
                                <span class="font-semibold text-stone-900">
                                    12 занятий
                                </span>
                            </p>

                            <button
                                type="button"
                                disabled
                                class="text-sm font-semibold text-orange-700 opacity-60"
                            >
                                Открыть →
                            </button>
                        </div>
                    </section>

                </div>

                {{-- Сегодняшние занятия --}}
                <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-stone-900">
                                Занятия сегодня
                            </h2>

                            <p class="mt-1 text-sm text-stone-500">
                                Ваше расписание на сегодня
                            </p>
                        </div>

                        <span class="text-sm font-semibold text-orange-700">
                            {{ count($lessons) }} занятия
                        </span>
                    </div>

                    <div class="mt-5 divide-y divide-stone-100">

                        @foreach ($lessons as $lesson)
                            <article class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">

                                <div class="w-16 shrink-0">
                                    <p class="text-lg font-bold text-stone-900">
                                        {{ $lesson['time'] }}
                                    </p>
                                </div>

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $lesson['avatar'] }}">
                                    {{ $lesson['initials'] }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-stone-900">
                                        {{ $lesson['subject'] }}
                                    </h3>

                                    <p class="mt-1 text-sm text-stone-500">
                                        {{ $lesson['topic'] }}
                                    </p>

                                    <p class="mt-1 text-xs text-stone-400">
                                        {{ $lesson['student'] }}
                                        · {{ $lesson['duration'] }}
                                    </p>
                                </div>

                                <div class="sm:text-right">
                                    <span class="inline-flex rounded-full bg-stone-100 px-3 py-1.5 text-xs font-semibold text-stone-600">
                                        {{ $lesson['format'] }}
                                    </span>

                                    <p class="mt-2 text-xs text-stone-500">
                                        {{ $lesson['status'] }}
                                    </p>
                                </div>

                            </article>
                        @endforeach

                    </div>
                </section>

                {{-- Заявки и сообщения --}}
                <div class="grid gap-6 xl:grid-cols-2">

                    {{-- Заявки --}}
                    <section
                        id="requests"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    >
                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h2 class="text-xl font-bold text-stone-900">
                                    Новые заявки
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Ученики хотят записаться
                                </p>
                            </div>

                            <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-bold text-orange-800">
                                2 новые
                            </span>

                        </div>

                        <div class="mt-5 divide-y divide-stone-100">

                            @foreach ($requests as $request)
                                <article class="py-4 first:pt-0">

                                    <div class="flex items-start gap-3">

                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $request['avatar'] }}">
                                            {{ $request['initials'] }}
                                        </span>

                                        <div class="min-w-0 flex-1">

                                            <h3 class="font-bold text-stone-900">
                                                {{ $request['name'] }}
                                            </h3>

                                            <p class="mt-1 text-sm text-stone-600">
                                                {{ $request['subject'] }}
                                                · {{ $request['goal'] }}
                                            </p>

                                            <p class="mt-2 text-xs text-stone-500">
                                                {{ $request['date'] }},
                                                {{ $request['time'] }}
                                            </p>

                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        disabled
                                        class="mt-3 rounded-xl border border-orange-200 px-4 py-2 text-sm font-semibold text-orange-700 opacity-60"
                                    >
                                        Открыть заявку
                                    </button>

                                </article>
                            @endforeach

                        </div>
                    </section>

                    {{-- Сообщения --}}
                    <section
                        id="messages"
                        class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    >
                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h2 class="text-xl font-bold text-stone-900">
                                    Сообщения
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    Последние диалоги
                                </p>
                            </div>

                            <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-bold text-orange-800">
                                3 новых
                            </span>

                        </div>

                        <div class="mt-5 divide-y divide-stone-100">

                            @foreach ($messages as $message)
                                <article class="flex items-start gap-3 py-4 first:pt-0">

                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $message['avatar'] }}">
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
                                                {{ $message['message'] }}
                                            </p>

                                            <span class="flex h-6 min-w-6 items-center justify-center rounded-full bg-orange-600 px-1 text-xs font-bold text-white">
                                                {{ $message['unread'] }}
                                            </span>
                                        </div>

                                    </div>
                                </article>
                            @endforeach

                        </div>

                        <p class="mt-3 text-xs text-stone-500">
                            Чаты станут доступны после подключения сообщений.
                        </p>
                    </section>

                </div>

                {{-- Ученики --}}
                <section
                    id="students"
                    class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                >
                    <div>
                        <h2 class="text-xl font-bold text-stone-900">
                            Мои ученики
                        </h2>

                        <p class="mt-1 text-sm text-stone-500">
                            Ученики, с которыми вы сейчас занимаетесь
                        </p>
                    </div>

                    <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-3">

                        @foreach ($students as $student)
                            <article class="rounded-2xl bg-stone-50 p-4">

                                <div class="flex items-center gap-3">

                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $student['avatar'] }}">
                                        {{ $student['initials'] }}
                                    </span>

                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-stone-900">
                                            {{ $student['name'] }}
                                        </h3>

                                        <p class="mt-1 truncate text-xs text-stone-500">
                                            {{ $student['subject'] }}
                                        </p>
                                    </div>

                                </div>

                                <div class="mt-4 border-t border-stone-200 pt-3">
                                    <p class="text-xs text-stone-500">
                                        Следующее занятие
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-stone-800">
                                        {{ $student['next'] }}
                                    </p>
                                </div>

                            </article>
                        @endforeach

                    </div>
                </section>

                {{-- Домашние задания --}}
                <section
                    id="homework"
                    class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                >
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">

                        <div>
                            <h2 class="text-xl font-bold text-stone-900">
                                Задания на проверку
                            </h2>

                            <p class="mt-1 text-sm text-stone-500">
                                Работы учеников, ожидающие проверки
                            </p>
                        </div>

                        <span class="text-sm font-semibold text-orange-700">
                            {{ count($homework) }} задания
                        </span>

                    </div>

                    <div class="mt-5 grid gap-4 md:grid-cols-2">

                        @foreach ($homework as $task)
                            <article class="rounded-2xl border border-stone-200 p-5">

                                <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                                    {{ $task['subject'] }}
                                </p>

                                <h3 class="mt-3 font-bold text-stone-900">
                                    {{ $task['title'] }}
                                </h3>

                                <p class="mt-2 text-sm text-stone-600">
                                    {{ $task['student'] }}
                                </p>

                                <p class="mt-2 text-xs text-stone-500">
                                    {{ $task['date'] }}
                                </p>

                                <button
                                    type="button"
                                    disabled
                                    class="mt-4 rounded-xl border border-orange-200 px-4 py-2 text-sm font-semibold text-orange-700 opacity-60"
                                >
                                    Проверить
                                </button>

                            </article>
                        @endforeach

                    </div>
                </section>

                {{-- Направления --}}
                <section
                    id="offers"
                    class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                >
                    <div>
                        <h2 class="text-xl font-bold text-stone-900">
                            Мои направления
                        </h2>

                        <p class="mt-1 text-sm text-stone-500">
                            Предложения, которые видят ученики в каталоге
                        </p>
                    </div>

                    <div class="mt-5 space-y-3">

                        <article class="flex flex-col gap-4 rounded-2xl border border-stone-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="font-bold text-stone-900">
                                        Подготовка к ЕГЭ по математике
                                    </h3>

                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">
                                        Опубликовано
                                    </span>

                                </div>

                                <p class="mt-2 text-sm text-stone-500">
                                    Индивидуально · 60 минут
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-lg font-bold text-stone-900">
                                    1 200 ₽
                                </p>

                                <p class="text-xs text-stone-500">
                                    за занятие
                                </p>
                            </div>

                        </article>

                        <article class="flex flex-col gap-4 rounded-2xl border border-stone-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="font-bold text-stone-900">
                                        Группа подготовки к ОГЭ
                                    </h3>

                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">
                                        Опубликовано
                                    </span>

                                </div>

                                <p class="mt-2 text-sm text-stone-500">
                                    Группа до 6 человек · 90 минут
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-lg font-bold text-stone-900">
                                    700 ₽
                                </p>

                                <p class="text-xs text-stone-500">
                                    с ученика
                                </p>
                            </div>

                        </article>

                    </div>

                    <p class="mt-4 text-xs leading-5 text-stone-500">
                        Управление предметами, ценой и публикацией можно будет
                        подключить отдельным разделом кабинета.
                    </p>
                </section>

            </div>
        </div>

    </main>

    @include('layouts.footer')

@endsection