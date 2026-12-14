@extends('layouts.layout')

@section('title', 'Каталог занятий')

@section(
    'description',
    'Найдите индивидуальные и групповые занятия с подходящим репетитором.'
)

@section('content')

    @include('layouts.nav')

    @php
        $lessons = [
            [
                'type' => 'Индивидуальное занятие',
                'type_style' => 'bg-orange-100 text-orange-800',
                'subject' => 'Математика',
                'title' => 'Подготовка к ЕГЭ по математике',
                'description' => 'Разбираем задания профильного уровня, составляем план подготовки и работаем над сложными темами.',
                'tutor' => 'Анна Кузнецова',
                'initials' => 'АК',
                'avatar' => 'bg-orange-200 text-orange-900',
                'rating' => '4.9',
                'reviews' => '36 отзывов',
                'experience' => '7 лет опыта',
                'price' => '1 200 ₽',
                'duration' => '60 минут',
                'next' => 'Сегодня, 18:00',
                'tags' => ['ЕГЭ', '10–11 класс'],
            ],
            [
                'type' => 'Групповое занятие',
                'type_style' => 'bg-amber-100 text-amber-800',
                'subject' => 'Русский язык',
                'title' => 'Группа подготовки к ОГЭ',
                'description' => 'Небольшая группа до 6 учеников. Практика заданий, повторение правил и подготовка к сочинению.',
                'tutor' => 'Елена Смирнова',
                'initials' => 'ЕС',
                'avatar' => 'bg-amber-200 text-amber-900',
                'rating' => '4.8',
                'reviews' => '41 отзыв',
                'experience' => '9 лет опыта',
                'price' => '700 ₽',
                'duration' => '90 минут',
                'next' => 'Завтра, 17:00',
                'tags' => ['ОГЭ', 'Группа 6 мест'],
            ],
            [
                'type' => 'Индивидуальное занятие',
                'type_style' => 'bg-orange-100 text-orange-800',
                'subject' => 'Физика',
                'title' => 'Физика для 9–11 классов',
                'description' => 'Понятное объяснение формул, решение задач и системная подготовка к экзаменам.',
                'tutor' => 'Максим Петров',
                'initials' => 'МП',
                'avatar' => 'bg-orange-100 text-orange-800',
                'rating' => '5.0',
                'reviews' => '24 отзыва',
                'experience' => '5 лет опыта',
                'price' => '1 500 ₽',
                'duration' => '60 минут',
                'next' => 'Сегодня, 19:30',
                'tags' => ['ОГЭ', 'ЕГЭ'],
            ],
            [
                'type' => 'Групповое занятие',
                'type_style' => 'bg-amber-100 text-amber-800',
                'subject' => 'Английский язык',
                'title' => 'Разговорный английский',
                'description' => 'Практикуем разговорную речь, расширяем словарный запас и учимся свободнее говорить.',
                'tutor' => 'Дарья Волкова',
                'initials' => 'ДВ',
                'avatar' => 'bg-amber-100 text-amber-800',
                'rating' => '4.9',
                'reviews' => '18 отзывов',
                'experience' => '6 лет опыта',
                'price' => '900 ₽',
                'duration' => '75 минут',
                'next' => 'Суббота, 12:00',
                'tags' => ['Разговорный', 'До 8 человек'],
            ],
            [
                'type' => 'Индивидуальное занятие',
                'type_style' => 'bg-orange-100 text-orange-800',
                'subject' => 'Информатика',
                'title' => 'Программирование с нуля',
                'description' => 'Изучаем алгоритмы, Python и решаем задачи для школьной программы и подготовки к ЕГЭ.',
                'tutor' => 'Илья Соколов',
                'initials' => 'ИС',
                'avatar' => 'bg-orange-200 text-orange-900',
                'rating' => '4.8',
                'reviews' => '29 отзывов',
                'experience' => '4 года опыта',
                'price' => '1 400 ₽',
                'duration' => '60 минут',
                'next' => 'Понедельник, 16:00',
                'tags' => ['Python', 'ЕГЭ'],
            ],
            [
                'type' => 'Индивидуальное занятие',
                'type_style' => 'bg-orange-100 text-orange-800',
                'subject' => 'Обществознание',
                'title' => 'Подготовка к ЕГЭ',
                'description' => 'Систематизируем теорию, разбираем задания и учимся аргументированно отвечать.',
                'tutor' => 'Ольга Новикова',
                'initials' => 'ОН',
                'avatar' => 'bg-amber-200 text-amber-900',
                'rating' => '5.0',
                'reviews' => '32 отзыва',
                'experience' => '8 лет опыта',
                'price' => '1 100 ₽',
                'duration' => '60 минут',
                'next' => 'Вторник, 18:30',
                'tags' => ['ЕГЭ', '10–11 класс'],
            ],
        ];
    @endphp

    <main class="min-h-screen bg-stone-50">

        {{-- Заголовок и поиск --}}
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
                            Каталог
                        </li>
                    </ol>
                </nav>

                <div class="mt-7 max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                        Каталог занятий
                    </span>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl lg:text-5xl">
                        Найдите занятие под свою цель
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-7 text-stone-600 sm:text-lg">
                        Выберите предмет, формат обучения и подходящее время.
                        Здесь собраны индивидуальные и групповые занятия.
                    </p>
                </div>

                {{-- Поиск --}}
                <form class="mt-8 max-w-4xl">
                    <label for="catalog-search" class="sr-only">
                        Поиск занятий
                    </label>

                    <div class="flex flex-col gap-3 rounded-2xl border border-orange-100 bg-white p-2 shadow-sm sm:flex-row">
                        <input
                            id="catalog-search"
                            name="search"
                            type="search"
                            placeholder="Например: математика, ЕГЭ, английский язык"
                            class="min-w-0 flex-1 rounded-xl px-4 py-3 text-sm text-stone-800 outline-none placeholder:text-stone-400"
                        >

                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl bg-orange-600 px-7 py-3 text-sm font-semibold text-white opacity-60"
                        >
                            Найти
                        </button>
                    </div>
                </form>

                {{-- Быстрые направления --}}
                <div class="mt-5 flex flex-wrap gap-2">
                    <a
                        href="{{ route('subjects') }}"
                        class="rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-medium text-orange-700 transition hover:bg-orange-100"
                    >
                        Математика
                    </a>

                    <a
                        href="{{ route('subjects') }}"
                        class="rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-medium text-orange-700 transition hover:bg-orange-100"
                    >
                        ОГЭ и ЕГЭ
                    </a>

                    <a
                        href="{{ route('subjects') }}"
                        class="rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-medium text-orange-700 transition hover:bg-orange-100"
                    >
                        Английский язык
                    </a>

                    <a
                        href="{{ route('subjects') }}"
                        class="rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-medium text-orange-700 transition hover:bg-orange-100"
                    >
                        Групповые занятия
                    </a>
                </div>

            </div>
        </section>

        {{-- Фильтры и карточки --}}
        <section class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-12">
            <div class="grid items-start gap-8 lg:grid-cols-[280px_minmax(0,1fr)]">

                {{-- Sidebar --}}
                <aside aria-label="Фильтры каталога">

                    <details open class="group rounded-3xl border border-stone-200 bg-white shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-6 py-5">
                            <span>
                                <span class="block text-lg font-bold text-stone-900">
                                    Фильтры
                                </span>

                                <span class="mt-1 block text-xs text-stone-500">
                                    Настройте поиск занятий
                                </span>
                            </span>

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50 text-orange-700 transition group-open:rotate-180">
                                ⌄
                            </span>
                        </summary>

                        <form class="space-y-6 border-t border-stone-100 px-6 py-6">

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

                            {{-- Формат --}}
                            <fieldset>
                                <legend class="mb-3 text-sm font-semibold text-stone-800">
                                    Формат занятия
                                </legend>

                                <div class="space-y-3 text-sm text-stone-600">
                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="radio"
                                            name="format"
                                            value="all"
                                            checked
                                            class="h-4 w-4 accent-orange-600"
                                        >
                                        Все форматы
                                    </label>

                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="radio"
                                            name="format"
                                            value="individual"
                                            class="h-4 w-4 accent-orange-600"
                                        >
                                        Индивидуально
                                    </label>

                                    <label class="flex cursor-pointer items-center gap-3">
                                        <input
                                            type="radio"
                                            name="format"
                                            value="group"
                                            class="h-4 w-4 accent-orange-600"
                                        >
                                        В группе
                                    </label>
                                </div>
                            </fieldset>

                            {{-- Класс --}}
                            <div>
                                <label for="school-class" class="mb-2 block text-sm font-semibold text-stone-800">
                                    Класс ученика
                                </label>

                                <select
                                    id="school-class"
                                    name="school_class"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                                    <option value="">Любой класс</option>
                                    <option value="1-4">1–4 класс</option>
                                    <option value="5-9">5–9 класс</option>
                                    <option value="10-11">10–11 класс</option>
                                    <option value="adult">Для взрослых</option>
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
                                    Стоимость занятия
                                </legend>

                                <div class="grid grid-cols-2 gap-2">
                                    <input
                                        type="number"
                                        name="price_from"
                                        min="0"
                                        placeholder="От, ₽"
                                        class="w-full rounded-xl border border-stone-200 px-3 py-3 text-sm outline-none placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                    >

                                    <input
                                        type="number"
                                        name="price_to"
                                        min="0"
                                        placeholder="До, ₽"
                                        class="w-full rounded-xl border border-stone-200 px-3 py-3 text-sm outline-none placeholder:text-stone-400 focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                    >
                                </div>
                            </fieldset>

                            {{-- День недели --}}
                            <div>
                                <label for="day" class="mb-2 block text-sm font-semibold text-stone-800">
                                    День занятий
                                </label>

                                <select
                                    id="day"
                                    name="day"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                                >
                                    <option value="">Любой день</option>
                                    <option value="weekday">Будни</option>
                                    <option value="weekend">Выходные</option>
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
                                    Фильтры станут рабочими после подключения базы данных.
                                </p>
                            </div>

                        </form>
                    </details>

                    <div class="mt-5 rounded-3xl bg-orange-100 p-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg text-orange-700">
                            ✦
                        </div>

                        <h2 class="mt-4 font-bold text-stone-900">
                            Не знаете, с чего начать?
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Выберите предмет, а затем сравните форматы,
                            стоимость и расписание занятий.
                        </p>
                    </div>
                </aside>

                {{-- Список занятий --}}
                <div id="catalog-results" class="min-w-0">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold tracking-tight text-stone-900">
                                Все занятия
                            </h2>

                            <p class="mt-1 text-sm text-stone-500">
                                Найдено предложений: {{ count($lessons) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <label for="sort" class="shrink-0 text-sm text-stone-500">
                                Сортировка:
                            </label>

                            <select
                                id="sort"
                                disabled
                                class="cursor-not-allowed rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm text-stone-500"
                            >
                                <option>По популярности</option>
                                <option>Сначала дешевле</option>
                                <option>По рейтингу</option>
                                <option>По ближайшему времени</option>
                            </select>
                        </div>
                    </div>

                    {{-- Переключатель разделов --}}
                    <div class="mt-6 flex flex-wrap gap-2 rounded-2xl border border-stone-200 bg-white p-2">
                        <span class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white">
                            Все занятия
                        </span>

                        <a
                            href="{{ route('tutors') }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-orange-50 hover:text-orange-700"
                        >
                            Репетиторы
                        </a>

                        <span class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-400">
                            Групповые занятия
                        </span>
                    </div>

                    {{-- Карточки --}}
                    <div class="mt-6 grid gap-5 xl:grid-cols-2">
                        @foreach ($lessons as $lesson)
                            <article class="flex h-full flex-col rounded-3xl border border-stone-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-lg hover:shadow-orange-900/5 sm:p-6">

                                <div class="flex items-start justify-between gap-3">
                                    <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $lesson['type_style'] }}">
                                        {{ $lesson['type'] }}
                                    </span>

                                    <span class="text-sm font-bold text-amber-700">
                                        ★ {{ $lesson['rating'] }}
                                    </span>
                                </div>

                                <p class="mt-5 text-xs font-bold uppercase tracking-widest text-orange-600">
                                    {{ $lesson['subject'] }}
                                </p>

                                <h3 class="mt-2 text-xl font-bold leading-snug text-stone-900">
                                    {{ $lesson['title'] }}
                                </h3>

                                <p class="mt-3 text-sm leading-6 text-stone-600">
                                    {{ $lesson['description'] }}
                                </p>

                                <div class="mt-5 flex items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $lesson['avatar'] }}">
                                        <span class="font-bold">
                                            {{ $lesson['initials'] }}
                                        </span>
                                    </div>

                                    <div>
                                        <p class="font-semibold text-stone-900">
                                            {{ $lesson['tutor'] }}
                                        </p>

                                        <p class="mt-1 text-xs text-stone-500">
                                            {{ $lesson['experience'] }} · {{ $lesson['reviews'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-wrap gap-2">
                                    @foreach ($lesson['tags'] as $tag)
                                        <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-600">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="mt-5 grid grid-cols-2 gap-3 border-t border-stone-100 pt-5">
                                    <div class="rounded-2xl bg-orange-50 p-3">
                                        <p class="text-xs text-stone-500">
                                            Ближайшее время
                                        </p>

                                        <p class="mt-1 text-sm font-bold text-orange-800">
                                            {{ $lesson['next'] }}
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-amber-50 p-3 text-right">
                                        <p class="text-xs text-stone-500">
                                            Стоимость
                                        </p>

                                        <p class="mt-1 text-lg font-bold text-stone-900">
                                            {{ $lesson['price'] }}
                                        </p>

                                        <p class="text-xs text-stone-500">
                                            {{ $lesson['duration'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5 flex gap-2">
                                    <button
                                        type="button"
                                        disabled
                                        class="flex-1 cursor-not-allowed rounded-xl border border-stone-200 px-3 py-3 text-sm font-semibold text-stone-400"
                                    >
                                        Подробнее
                                    </button>

                                    <button
                                        type="button"
                                        disabled
                                        class="flex-1 cursor-not-allowed rounded-xl bg-orange-600 px-3 py-3 text-sm font-semibold text-white opacity-60"
                                    >
                                        Записаться
                                    </button>
                                </div>

                            </article>
                        @endforeach
                    </div>

                    <p class="mt-6 text-center text-xs leading-5 text-stone-500">
                        Данные карточек, стоимость и расписание приведены для демонстрации.
                    </p>

                    {{-- Пагинация --}}
                    <nav
                        class="mt-8 flex flex-wrap items-center justify-center gap-2"
                        aria-label="Пагинация каталога"
                    >
                        <span class="cursor-not-allowed rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-medium text-stone-400">
                            ← Назад
                        </span>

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

                        <span class="cursor-not-allowed rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-medium text-stone-400">
                            Вперёд →
                        </span>
                    </nav>

                </div>
            </div>
        </section>

        {{-- Нижний призыв --}}
        <section class="mx-auto max-w-7xl px-5 pb-12 lg:px-8 lg:pb-16">
            <div class="flex flex-col gap-6 rounded-3xl bg-orange-100 p-7 sm:p-9 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-bold uppercase tracking-widest text-orange-700">
                        Не нашли подходящее занятие?
                    </p>

                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                        Посмотрите всех репетиторов
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-600">
                        В профилях преподавателей можно подробнее изучить
                        опыт, предметы и доступное расписание.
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