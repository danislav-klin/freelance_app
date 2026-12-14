@extends('layouts.layout')

@section('title', 'Предметы')

@section(
    'description',
    'Выберите школьный предмет или направление подготовки и найдите репетитора.'
)

@section('content')

    @include('layouts.nav')

    @php
        $subjects = [
            [
                'name' => 'Математика',
                'category' => 'Точные науки',
                'description' => 'Алгебра, геометрия и решение задач школьной программы.',
                'levels' => ['5–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => '∑',
                'tone' => 'bg-orange-100 text-orange-800',
                'count' => 24,
            ],
            [
                'name' => 'Русский язык',
                'category' => 'Языки',
                'description' => 'Грамматика, орфография, пунктуация и написание сочинений.',
                'levels' => ['5–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => 'А',
                'tone' => 'bg-amber-100 text-amber-800',
                'count' => 19,
            ],
            [
                'name' => 'Английский язык',
                'category' => 'Языки',
                'description' => 'Грамматика, словарный запас и разговорная практика.',
                'levels' => ['Начальный уровень', 'Школьная программа'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => 'EN',
                'tone' => 'bg-orange-200 text-orange-900',
                'count' => 17,
            ],
            [
                'name' => 'Физика',
                'category' => 'Точные науки',
                'description' => 'Механика, электричество, оптика и решение задач.',
                'levels' => ['7–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => '⚛',
                'tone' => 'bg-amber-100 text-amber-800',
                'count' => 12,
            ],
            [
                'name' => 'Информатика',
                'category' => 'Точные науки',
                'description' => 'Алгоритмы, программирование и подготовка к экзаменам.',
                'levels' => ['8–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => '</>',
                'tone' => 'bg-orange-100 text-orange-800',
                'count' => 14,
            ],
            [
                'name' => 'Обществознание',
                'category' => 'Гуманитарные науки',
                'description' => 'Общество, право, экономика и разбор экзаменационных заданий.',
                'levels' => ['8–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => '§',
                'tone' => 'bg-amber-200 text-amber-900',
                'count' => 16,
            ],
            [
                'name' => 'Химия',
                'category' => 'Естественные науки',
                'description' => 'Химические реакции, формулы, задачи и лабораторная теория.',
                'levels' => ['8–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => 'H₂',
                'tone' => 'bg-orange-100 text-orange-800',
                'count' => 9,
            ],
            [
                'name' => 'Биология',
                'category' => 'Естественные науки',
                'description' => 'Ботаника, зоология, анатомия и подготовка к экзаменам.',
                'levels' => ['5–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => '✿',
                'tone' => 'bg-amber-100 text-amber-800',
                'count' => 11,
            ],
            [
                'name' => 'История',
                'category' => 'Гуманитарные науки',
                'description' => 'Исторические периоды, даты, события и работа с источниками.',
                'levels' => ['5–9 классы', '10–11 классы'],
                'exams' => ['ОГЭ', 'ЕГЭ'],
                'icon' => '⌛',
                'tone' => 'bg-orange-200 text-orange-900',
                'count' => 8,
            ],
        ];
    @endphp

    <main class="min-h-screen bg-stone-50">

        {{-- Заголовок страницы --}}
        <section class="border-b border-orange-100 bg-orange-50">
            <div class="mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-14">

                <nav aria-label="Навигационная цепочка" class="text-sm">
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
                            Предметы
                        </li>
                    </ol>
                </nav>

                <div class="mt-7 max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                        Каталог направлений
                    </span>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl lg:text-5xl">
                        Выберите предмет
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-7 text-stone-600 sm:text-lg">
                        Найдите направление, которое хотите подтянуть,
                        и подберите преподавателя для занятий.
                    </p>
                </div>

                {{-- Статичное поле поиска --}}
                <form class="mt-8 max-w-2xl">
                    <label for="subject-search" class="sr-only">
                        Поиск предмета
                    </label>

                    <div class="flex flex-col gap-3 rounded-2xl border border-orange-100 bg-white p-2 shadow-sm sm:flex-row">
                        <input
                            id="subject-search"
                            type="search"
                            placeholder="Например, математика или химия"
                            class="min-w-0 flex-1 rounded-xl px-4 py-3 text-sm text-stone-800 outline-none placeholder:text-stone-400"
                        >

                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl bg-orange-600 px-6 py-3 text-sm font-semibold text-white opacity-60"
                        >
                            Найти предмет
                        </button>
                    </div>
                </form>

            </div>
        </section>

        {{-- Основной каталог --}}
        <section class="mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-14">

            {{-- Фильтры категорий --}}
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-stone-900">
                        Все направления
                    </h2>

                    <p class="mt-2 text-sm text-stone-500">
                        {{ count($subjects) }} предметов в каталоге
                    </p>
                </div>

                <div class="flex flex-wrap gap-2" aria-label="Категории предметов">
                    <span class="rounded-full bg-orange-600 px-4 py-2 text-sm font-semibold text-white">
                        Все
                    </span>

                    <span class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-500">
                        Точные науки
                    </span>

                    <span class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-500">
                        Языки
                    </span>

                    <span class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-500">
                        Естественные
                    </span>

                    <span class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-500">
                        Гуманитарные
                    </span>
                </div>
            </div>

            {{-- Карточки предметов --}}
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($subjects as $subject)
                    <article class="group flex flex-col rounded-3xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-lg hover:shadow-orange-900/5">

                        <div class="flex items-start justify-between gap-4">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl text-lg font-bold {{ $subject['tone'] }}">
                                {{ $subject['icon'] }}
                            </span>

                            <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-500">
                                {{ $subject['category'] }}
                            </span>
                        </div>

                        <h3 class="mt-5 text-xl font-bold text-stone-900">
                            {{ $subject['name'] }}
                        </h3>

                        <p class="mt-2 min-h-12 text-sm leading-6 text-stone-600">
                            {{ $subject['description'] }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($subject['levels'] as $level)
                                <span class="rounded-full bg-orange-50 px-3 py-1.5 text-xs font-medium text-orange-800">
                                    {{ $level }}
                                </span>
                            @endforeach

                            @foreach ($subject['exams'] as $exam)
                                <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-800">
                                    {{ $exam }}
                                </span>
                            @endforeach
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-stone-100 pt-5">
                            <p class="text-sm text-stone-500">
                                Преподавателей
                                <span class="font-semibold text-stone-700">{{ $subject['count'] }}</span>
                            </p>

                            {{-- Ссылка станет рабочей после подключения фильтра каталога --}}
                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-orange-700 transition group-hover:text-orange-800">
                                Найти репетитора
                                <span aria-hidden="true">→</span>
                            </span>
                        </div>

                    </article>
                @endforeach
            </div>

            <p class="mt-6 text-center text-xs leading-5 text-stone-500">
                Количество преподавателей приведено для примера.
                Поиск и фильтры пока не подключены.
            </p>

        </section>

        {{-- Подготовка к экзаменам --}}
        <section class="border-y border-orange-100 bg-orange-50">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-12 lg:grid-cols-2 lg:px-8 lg:py-16">

                <div class="rounded-3xl bg-white p-7 shadow-sm sm:p-9">
                    <span class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                        ОГЭ
                    </span>

                    <h2 class="mt-5 text-2xl font-bold text-stone-900">
                        Подготовка к ОГЭ
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-600">
                        Найдите преподавателя для повторения школьной программы,
                        разбора заданий и подготовки к экзамену.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-600">
                            Математика
                        </span>

                        <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-600">
                            Русский язык
                        </span>

                        <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-600">
                            Физика
                        </span>
                    </div>

                    <span class="mt-7 inline-flex rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white opacity-60">
                        Смотреть направления
                    </span>
                </div>

                <div class="rounded-3xl bg-stone-900 p-7 text-white shadow-sm sm:p-9">
                    <span class="inline-flex rounded-full bg-orange-500/20 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-300">
                        ЕГЭ
                    </span>

                    <h2 class="mt-5 text-2xl font-bold">
                        Подготовка к ЕГЭ
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-300">
                        Подберите репетитора для углублённого изучения предмета,
                        подготовки к экзаменам и проработки сложных тем.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium text-stone-200">
                            Математика
                        </span>

                        <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium text-stone-200">
                            Информатика
                        </span>

                        <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium text-stone-200">
                            Обществознание
                        </span>
                    </div>

                    <span class="mt-7 inline-flex rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white opacity-80">
                        Смотреть направления
                    </span>
                </div>

            </div>
        </section>

        {{-- Призыв к каталогу репетиторов --}}
        <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
            <div class="flex flex-col gap-6 rounded-3xl bg-orange-100 p-7 sm:p-9 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-bold uppercase tracking-widest text-orange-700">
                        Следующий шаг
                    </p>

                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                        Уже выбрали предмет?
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-600">
                        Перейдите к каталогу преподавателей и сравните профили,
                        опыт и стоимость занятий.
                    </p>
                </div>

                <a
                    href="{{ route('tutors') }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-orange-600 px-6 py-4 text-sm font-semibold text-white transition hover:bg-orange-700"
                >
                    Смотреть репетиторов
                    <span class="ml-3" aria-hidden="true">→</span>
                </a>
            </div>
        </section>

    </main>

    @include('layouts.footer')

@endsection