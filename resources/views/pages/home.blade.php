@extends('layouts.layout')

@section('title', 'Главная')

@section('description', 'Подберите репетитора и запишитесь на индивидуальное или групповое занятие.')

@section('content')

    @include('layouts.nav')

    <main id="home">

        {{-- Главный экран --}}
        <section class="overflow-hidden bg-orange-50">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:py-20 lg:grid-cols-2 lg:px-8 lg:py-24">

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-orange-700">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                        Знания начинаются с интереса
                    </span>

                    <h1 class="mt-6 max-w-2xl text-4xl font-bold leading-tight tracking-tight text-stone-900 sm:text-5xl lg:text-6xl">
                        Найдите своего
                        <span class="text-orange-600">репетитора</span>
                        и учитесь с интересом
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-stone-600">
                        Подтяните школьные предметы, подготовьтесь к ОГЭ и ЕГЭ
                        или разберите сложную тему с преподавателем.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a
                            href="#tutors"
                            class="inline-flex items-center justify-center rounded-2xl bg-orange-600 px-6 py-4 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:bg-orange-700"
                        >
                            Найти репетитора
                            <span class="ml-2" aria-hidden="true">↗</span>
                        </a>

                        <a
                            href="#groups"
                            class="inline-flex items-center justify-center rounded-2xl border border-orange-200 bg-white px-6 py-4 text-sm font-semibold text-stone-700 transition hover:border-orange-400 hover:text-orange-700"
                        >
                            Групповые занятия
                        </a>
                    </div>

                    <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-sm text-stone-600">
                        <span class="flex items-center gap-2">
                            <span class="text-orange-600" aria-hidden="true">●</span>
                            Индивидуально
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-orange-400" aria-hidden="true">●</span>
                            В группе
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-amber-500" aria-hidden="true">●</span>
                            В удобное время
                        </span>
                    </div>
                </div>

                {{-- Заглушка для будущего изображения --}}
                <div class="relative mx-auto w-full max-w-xl" aria-hidden="true">
                    <div class="absolute -right-5 top-4 h-28 w-28 rounded-full bg-orange-300"></div>
                    <div class="absolute -bottom-4 left-4 h-24 w-24 rounded-[2rem] bg-amber-200"></div>

                    <div class="relative flex min-h-80 items-center justify-center overflow-hidden rounded-[2.5rem] border-4 border-white bg-orange-200 p-8 shadow-xl shadow-orange-200/60 sm:min-h-105">

                        <div class="absolute left-8 top-8 h-14 w-14 rotate-12 rounded-2xl bg-white/60"></div>
                        <div class="absolute bottom-8 right-8 h-20 w-20 rounded-full border-12 border-orange-300"></div>

                        <div class="relative w-full max-w-xs rounded-[2rem] bg-white p-6 shadow-xl shadow-orange-300/30">
                            <div class="flex justify-center">
                                <div class="flex h-32 w-32 items-center justify-center rounded-full bg-orange-100">
                                    <div class="h-20 w-20 rounded-full bg-orange-300"></div>
                                </div>
                            </div>

                            <div class="mx-auto mt-6 h-4 w-40 rounded-full bg-stone-200"></div>
                            <div class="mx-auto mt-3 h-3 w-28 rounded-full bg-stone-100"></div>

                            <div class="mt-6 flex justify-center gap-2">
                                <span class="rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-700">
                                    Математика
                                </span>

                                <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                    ОГЭ и ЕГЭ
                                </span>
                            </div>
                        </div>

                        <div class="absolute bottom-7 left-5 rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-stone-700 shadow-lg">
                            ✦ Каждый шаг важен
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- Переход к каталогу --}}
        <section id="catalog" class="bg-white">
            <div class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <div class="flex flex-col gap-6 rounded-3xl border border-orange-100 bg-orange-50/60 p-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-widest text-orange-600">
                            Начните с первого шага
                        </p>

                        <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900">
                            Какой предмет хотите изучать?
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Выберите направление и познакомьтесь с преподавателями.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="#subjects" class="rounded-xl bg-white px-4 py-3 text-sm font-semibold text-stone-700 shadow-sm transition hover:text-orange-600">
                            Математика
                        </a>

                        <a href="#subjects" class="rounded-xl bg-white px-4 py-3 text-sm font-semibold text-stone-700 shadow-sm transition hover:text-orange-600">
                            Русский язык
                        </a>

                        <a href="#subjects" class="rounded-xl bg-white px-4 py-3 text-sm font-semibold text-stone-700 shadow-sm transition hover:text-orange-600">
                            Английский
                        </a>

                        <a href="#subjects" class="rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-orange-700">
                            Все предметы →
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Индивидуальные занятия --}}
        <section id="individual" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
            <div class="grid items-center gap-12 lg:grid-cols-2">

                <div>
                    <span class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                        Индивидуально
                    </span>

                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Занятия под ваши цели и темп
                    </h2>

                    <p class="mt-5 max-w-xl leading-7 text-stone-600">
                        Разбирайте сложные темы, задавайте любые вопросы
                        и двигайтесь к результату с преподавателем,
                        который учитывает ваши потребности.
                    </p>

                    <ul class="mt-7 space-y-4 text-sm font-medium text-stone-700">
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-700">✓</span>
                            Личное внимание преподавателя
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-700">✓</span>
                            Удобное время занятий
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-700">✓</span>
                            Программа под вашу учебную цель
                        </li>
                    </ul>

                    <a
                        href="#tutors"
                        class="mt-8 inline-flex items-center rounded-2xl bg-stone-900 px-6 py-4 text-sm font-semibold text-white transition hover:bg-orange-700"
                    >
                        Выбрать репетитора
                        <span class="ml-3" aria-hidden="true">→</span>
                    </a>
                </div>

                {{-- Место для изображения --}}
                <div
                    class="relative flex min-h-80 items-center justify-center overflow-hidden rounded-[2.5rem] bg-amber-50 p-8 sm:min-h-100"
                    aria-hidden="true"
                >
                    <div class="absolute -right-10 -top-10 h-52 w-52 rounded-full bg-amber-200"></div>
                    <div class="absolute bottom-8 left-8 h-20 w-20 rotate-12 rounded-3xl bg-orange-200"></div>

                    <div class="relative w-full max-w-sm rounded-3xl bg-white p-6 shadow-xl shadow-amber-200/40">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-xl font-bold text-orange-700">
                                1:1
                            </div>

                            <div class="flex-1">
                                <div class="h-3 w-36 rounded-full bg-stone-200"></div>
                                <div class="mt-3 h-3 w-24 rounded-full bg-stone-100"></div>
                            </div>
                        </div>

                        <div class="mt-7 space-y-3">
                            <div class="h-3 w-full rounded-full bg-stone-100"></div>
                            <div class="h-3 w-5/6 rounded-full bg-stone-100"></div>
                            <div class="h-3 w-2/3 rounded-full bg-stone-100"></div>
                        </div>

                        <div class="mt-7 flex items-center justify-between rounded-2xl bg-orange-50 p-4">
                            <span class="text-sm font-medium text-orange-800">
                                Ваше занятие
                            </span>

                            <span class="text-sm font-bold text-orange-700">
                                18:00
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- Групповые занятия --}}
        <section id="groups" class="bg-stone-50">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:px-8 lg:py-24">

                {{-- Место для изображения --}}
                <div
                    class="order-2 relative flex min-h-80 items-center justify-center overflow-hidden rounded-[2.5rem] bg-orange-100 p-8 lg:order-1 sm:min-h-100"
                    aria-hidden="true"
                >
                    <div class="absolute -left-10 top-6 h-40 w-40 rounded-full bg-orange-200"></div>
                    <div class="absolute bottom-6 right-8 h-24 w-24 rotate-12 rounded-3xl bg-amber-200"></div>

                    <div class="relative grid w-full max-w-sm grid-cols-2 gap-4">
                        <div class="flex min-h-32 flex-col items-center justify-center rounded-3xl bg-white p-4 shadow-lg shadow-orange-200/40">
                            <div class="h-14 w-14 rounded-full bg-orange-200"></div>
                            <div class="mt-4 h-2.5 w-20 rounded-full bg-stone-200"></div>
                        </div>

                        <div class="mt-6 flex min-h-32 flex-col items-center justify-center rounded-3xl bg-white p-4 shadow-lg shadow-orange-200/40">
                            <div class="h-14 w-14 rounded-full bg-amber-200"></div>
                            <div class="mt-4 h-2.5 w-20 rounded-full bg-stone-200"></div>
                        </div>

                        <div class="-mt-4 flex min-h-32 flex-col items-center justify-center rounded-3xl bg-white p-4 shadow-lg shadow-orange-200/40">
                            <div class="h-14 w-14 rounded-full bg-orange-300"></div>
                            <div class="mt-4 h-2.5 w-20 rounded-full bg-stone-200"></div>
                        </div>

                        <div class="flex min-h-32 flex-col items-center justify-center rounded-3xl bg-white p-4 shadow-lg shadow-orange-200/40">
                            <div class="h-14 w-14 rounded-full bg-amber-100"></div>
                            <div class="mt-4 h-2.5 w-20 rounded-full bg-stone-200"></div>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-xs font-bold uppercase tracking-widest text-amber-800">
                        В небольшой группе
                    </span>

                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Учиться вместе интереснее
                    </h2>

                    <p class="mt-5 max-w-xl leading-7 text-stone-600">
                        Присоединяйтесь к групповым занятиям, разбирайте темы
                        вместе с другими учениками и готовьтесь к экзаменам
                        в поддерживающей атмосфере.
                    </p>

                    <div class="mt-7 rounded-2xl border border-orange-100 bg-white p-5">
                        <p class="font-semibold text-stone-900">
                            Всё понятно заранее
                        </p>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Тема занятия, преподаватель, время, стоимость
                            и количество свободных мест — в одной карточке.
                        </p>
                    </div>

                    <a
                        href="#schedule"
                        class="mt-8 inline-flex items-center rounded-2xl bg-orange-600 px-6 py-4 text-sm font-semibold text-white transition hover:bg-orange-700"
                    >
                        Посмотреть расписание
                        <span class="ml-3" aria-hidden="true">→</span>
                    </a>
                </div>

            </div>
        </section>

        {{-- Репетиторы-стикеры --}}
        <section id="tutors" class="overflow-hidden bg-amber-50">
            <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">

                <div class="mx-auto max-w-2xl text-center">
                    <span class="text-sm font-bold uppercase tracking-widest text-orange-700">
                        Знакомьтесь
                    </span>

                    <h2 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Репетиторы, с которыми хочется учиться
                    </h2>

                    <p class="mt-4 leading-7 text-stone-600">
                        Найдите преподавателя, который поможет разобраться
                        в предмете и двигаться к вашей цели.
                    </p>
                </div>

                {{-- Пример данных для статичного макета --}}
                @php
                    $tutors = [
                        [
                            'initials' => 'АК',
                            'name' => 'Анна Кузнецова',
                            'subject' => 'Математика',
                            'tags' => 'ОГЭ · ЕГЭ',
                            'price' => '1 200 ₽',
                            'avatar' => 'bg-orange-200',
                            'rotation' => 'md:-rotate-2',
                            'card' => 'bg-white',
                        ],
                        [
                            'initials' => 'МП',
                            'name' => 'Максим Петров',
                            'subject' => 'Физика',
                            'tags' => '7–11 классы · ЕГЭ',
                            'price' => '1 500 ₽',
                            'avatar' => 'bg-amber-200',
                            'rotation' => 'md:rotate-1',
                            'card' => 'bg-orange-50',
                        ],
                        [
                            'initials' => 'ЕС',
                            'name' => 'Елена Смирнова',
                            'subject' => 'Русский язык',
                            'tags' => 'ОГЭ · ЕГЭ',
                            'price' => '1 000 ₽',
                            'avatar' => 'bg-orange-100',
                            'rotation' => 'md:-rotate-1',
                            'card' => 'bg-white',
                        ],
                    ];
                @endphp

                <div class="mt-14 grid gap-8 md:grid-cols-3">
                    @foreach ($tutors as $tutor)
                        <article class="relative rounded-sm border border-orange-100 p-6 shadow-xl shadow-orange-900/10 transition hover:-translate-y-2 {{ $tutor['card'] }} {{ $tutor['rotation'] }}">

                            {{-- Полоска декоративного скотча --}}
                            <span
                                class="absolute -top-4 left-1/2 h-8 w-24 -translate-x-1/2 -rotate-3 bg-orange-200/80"
                                aria-hidden="true"
                            ></span>

                            <div class="flex items-start justify-between">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl {{ $tutor['avatar'] }}">
                                    <span class="text-xl font-bold text-orange-800">
                                        {{ $tutor['initials'] }}
                                    </span>
                                </div>

                                <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-800">
                                    ★ 4.9
                                </span>
                            </div>

                            <p class="mt-6 text-xs font-bold uppercase tracking-widest text-orange-600">
                                {{ $tutor['subject'] }}
                            </p>

                            <h3 class="mt-2 text-xl font-bold text-stone-900">
                                {{ $tutor['name'] }}
                            </h3>

                            <p class="mt-2 text-sm text-stone-500">
                                {{ $tutor['tags'] }}
                            </p>

                            <div class="mt-6 border-t border-stone-200 pt-5">
                                <p class="text-xs text-stone-500">
                                    Стоимость занятия
                                </p>

                                <p class="mt-1 text-lg font-bold text-stone-900">
                                    от {{ $tutor['price'] }}
                                </p>
                            </div>

                            <span class="mt-5 flex w-full justify-center rounded-xl border border-orange-200 px-4 py-3 text-sm font-semibold text-orange-700">
                                Профиль репетитора
                            </span>
                        </article>
                    @endforeach
                </div>

                <p class="mt-8 text-center text-xs text-stone-500">
                    Имена, оценки и цены приведены для примера.
                </p>

                <div class="mt-6 text-center">
                    <a
                        href="#subjects"
                        class="inline-flex items-center rounded-2xl bg-orange-600 px-6 py-4 text-sm font-semibold text-white transition hover:bg-orange-700"
                    >
                        Выбрать предмет
                        <span class="ml-3" aria-hidden="true">→</span>
                    </a>
                </div>

            </div>
        </section>

        {{-- Популярные предметы --}}
        <section id="subjects" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <span class="text-sm font-bold uppercase tracking-widest text-orange-600">
                        Выберите направление
                    </span>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Популярные предметы
                    </h2>

                    <p class="mt-3 text-stone-600">
                        Начните с того, что хочется изучить или подтянуть.
                    </p>
                </div>
            </div>

            @php
                $subjects = [
                    [
                        'name' => 'Математика',
                        'description' => 'Алгебра и геометрия',
                        'icon' => '∑',
                        'color' => 'bg-orange-100 text-orange-700',
                    ],
                    [
                        'name' => 'Русский язык',
                        'description' => 'Грамматика и сочинение',
                        'icon' => 'А',
                        'color' => 'bg-amber-100 text-amber-700',
                    ],
                    [
                        'name' => 'Английский язык',
                        'description' => 'Язык и разговорная практика',
                        'icon' => 'EN',
                        'color' => 'bg-orange-100 text-orange-700',
                    ],
                    [
                        'name' => 'Физика',
                        'description' => 'Формулы и задачи',
                        'icon' => '⚛',
                        'color' => 'bg-amber-100 text-amber-700',
                    ],
                    [
                        'name' => 'Информатика',
                        'description' => 'Логика и программирование',
                        'icon' => '</>',
                        'color' => 'bg-orange-100 text-orange-700',
                    ],
                    [
                        'name' => 'Обществознание',
                        'description' => 'Темы и подготовка к экзамену',
                        'icon' => '§',
                        'color' => 'bg-amber-100 text-amber-700',
                    ],
                ];
            @endphp

            <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($subjects as $subject)
                    <div class="flex items-center gap-4 rounded-3xl border border-stone-200 bg-white p-5">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-lg font-bold {{ $subject['color'] }}">
                            {{ $subject['icon'] }}
                        </span>

                        <span class="flex-1">
                            <span class="block font-bold text-stone-900">
                                {{ $subject['name'] }}
                            </span>

                            <span class="mt-1 block text-sm text-stone-500">
                                {{ $subject['description'] }}
                            </span>
                        </span>

                        <span class="text-xl text-orange-400" aria-hidden="true">
                            ↗
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Расписание --}}
        <section id="schedule" class="bg-orange-700">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:px-8 lg:py-24">

                <div>
                    <span class="inline-flex rounded-full bg-orange-600 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-100">
                        Занимайтесь в своём ритме
                    </span>

                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Время для знаний найдётся
                    </h2>

                    <p class="mt-5 max-w-xl leading-7 text-orange-100">
                        Выбирайте удобную дату и время из доступных слотов
                        репетитора. Индивидуально или в группе — так,
                        как подходит именно вам.
                    </p>

                    <a
                        href="#tutors"
                        class="mt-8 inline-flex items-center rounded-2xl bg-white px-6 py-4 text-sm font-semibold text-orange-800 transition hover:bg-orange-50"
                    >
                        Выбрать преподавателя
                        <span class="ml-3" aria-hidden="true">→</span>
                    </a>
                </div>

                {{-- Статичный пример расписания --}}
                <div class="rounded-[2rem] bg-white p-6 shadow-2xl shadow-orange-950/20 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-stone-500">
                                Пример расписания
                            </p>

                            <h3 class="mt-1 text-xl font-bold text-stone-900">
                                Выберите время
                            </h3>
                        </div>

                        <span class="rounded-xl bg-orange-100 px-3 py-2 text-sm font-semibold text-orange-700">
                            Июнь
                        </span>
                    </div>

                    <div class="mt-7 grid grid-cols-7 gap-1 text-center sm:gap-2">
                        <span class="text-xs font-medium text-stone-400">ПН</span>
                        <span class="text-xs font-medium text-stone-400">ВТ</span>
                        <span class="text-xs font-medium text-stone-400">СР</span>
                        <span class="text-xs font-medium text-stone-400">ЧТ</span>
                        <span class="text-xs font-medium text-stone-400">ПТ</span>
                        <span class="text-xs font-medium text-stone-400">СБ</span>
                        <span class="text-xs font-medium text-stone-400">ВС</span>

                        <span class="rounded-xl py-3 text-sm text-stone-500">10</span>
                        <span class="rounded-xl py-3 text-sm text-stone-500">11</span>
                        <span class="rounded-xl bg-orange-600 py-3 text-sm font-bold text-white">12</span>
                        <span class="rounded-xl py-3 text-sm text-stone-500">13</span>
                        <span class="rounded-xl py-3 text-sm text-stone-500">14</span>
                        <span class="rounded-xl py-3 text-sm text-stone-500">15</span>
                        <span class="rounded-xl py-3 text-sm text-stone-500">16</span>
                    </div>

                    <div class="mt-6 border-t border-stone-100 pt-6">
                        <p class="text-sm font-semibold text-stone-700">
                            Доступное время
                        </p>

                        <div class="mt-3 grid grid-cols-3 gap-2">
                            <span class="rounded-xl border border-orange-200 bg-orange-50 px-2 py-3 text-center text-sm font-semibold text-orange-700">
                                15:00
                            </span>

                            <span class="rounded-xl border border-orange-200 bg-orange-50 px-2 py-3 text-center text-sm font-semibold text-orange-700">
                                17:30
                            </span>

                            <span class="rounded-xl border border-orange-200 bg-orange-50 px-2 py-3 text-center text-sm font-semibold text-orange-700">
                                19:00
                            </span>
                        </div>
                    </div>

                    <p class="mt-5 text-xs leading-5 text-stone-400">
                        Это пример. Реальное расписание будет отображаться
                        в профиле репетитора.
                    </p>
                </div>

            </div>
        </section>

        {{-- Небольшой блок справочника --}}
        <section id="guide" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.3fr]">

                <div>
                    <span class="text-sm font-bold uppercase tracking-widest text-orange-600">
                        Справочник
                    </span>

                    <h2 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Начать проще, чем кажется
                    </h2>

                    <p class="mt-4 leading-7 text-stone-600">
                        Несколько простых шагов — и можно приступать к занятиям.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl bg-orange-50 p-5">
                        <span class="text-2xl font-bold text-orange-500">01</span>

                        <h3 class="mt-4 font-bold text-stone-900">
                            Найдите предмет
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Выберите направление и цель обучения.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-amber-50 p-5">
                        <span class="text-2xl font-bold text-orange-500">02</span>

                        <h3 class="mt-4 font-bold text-stone-900">
                            Выберите репетитора
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Изучите профили и подберите преподавателя.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-orange-50 p-5">
                        <span class="text-2xl font-bold text-orange-500">03</span>

                        <h3 class="mt-4 font-bold text-stone-900">
                            Запишитесь
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-stone-600">
                            Зарегистрируйтесь и выберите удобное время.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- Блок для репетиторов --}}
        <section class="mx-auto max-w-7xl px-5 pb-16 lg:px-8 lg:pb-24">
            <div class="relative overflow-hidden rounded-[2.5rem] bg-orange-100 p-8 sm:p-12 lg:p-16">

                <div class="absolute -right-12 -top-16 h-64 w-64 rounded-full bg-orange-200" aria-hidden="true"></div>
                <div class="absolute bottom-0 right-40 h-24 w-24 rounded-full bg-amber-200" aria-hidden="true"></div>

                <div class="relative grid items-center gap-8 lg:grid-cols-[1fr_auto]">
                    <div class="max-w-2xl">
                        <span class="text-sm font-bold uppercase tracking-widest text-orange-700">
                            Для преподавателей
                        </span>

                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                            Делитесь знаниями. Вдохновляйте на результат.
                        </h2>

                        <p class="mt-4 leading-7 text-stone-600">
                            Заполните анкету, расскажите о своём опыте,
                            укажите предметы и удобное расписание — ученики
                            смогут найти вас и записаться на занятие.
                        </p>
                    </div>

                    {{-- Заменить на ссылку регистрации репетитора --}}
                    <a href="{{ route('tutor.register') }}">
                        <span class="inline-flex items-center justify-center rounded-2xl bg-orange-600 px-6 py-4 text-sm font-semibold text-white">
                            Стать репетитором
                            <span class="ml-3" aria-hidden="true">↗</span>
                        </span>
                    </a>
                    
                </div>
            </div>
        </section>

    </main>

    @include('layouts.footer')

@endsection