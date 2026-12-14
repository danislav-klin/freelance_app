@extends('layouts.layout')

@section('title', 'Справочник')

@section(
    'description',
    'Полезные материалы об обучении, выборе репетитора и подготовке к экзаменам.'
)

@section('content')

    @include('layouts.nav')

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
                            Справочник
                        </li>
                    </ol>
                </nav>

                <div class="mt-7 max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                        Полезные материалы
                    </span>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl lg:text-5xl">
                        Справочник ученика и родителя
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-7 text-stone-600 sm:text-lg">
                        Здесь появятся статьи о выборе репетитора,
                        подготовке к экзаменам и эффективных занятиях.
                    </p>
                </div>

                {{-- Поиск-заглушка --}}
                <form class="mt-8 max-w-2xl">
                    <label for="guide-search" class="sr-only">
                        Поиск по статьям
                    </label>

                    <div class="flex flex-col gap-3 rounded-2xl border border-orange-100 bg-white p-2 shadow-sm sm:flex-row">
                        <input
                            id="guide-search"
                            type="search"
                            placeholder="Поиск по статьям"
                            disabled
                            class="min-w-0 flex-1 cursor-not-allowed rounded-xl px-4 py-3 text-sm text-stone-500 outline-none placeholder:text-stone-400"
                        >

                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl bg-orange-600 px-6 py-3 text-sm font-semibold text-white opacity-60"
                        >
                            Найти
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Категории и будущие статьи --}}
        <section class="mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-14">

            <div class="grid items-start gap-8 lg:grid-cols-[260px_minmax(0,1fr)]">

                {{-- Категории справочника --}}
                <aside class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-stone-900">
                        Темы справочника
                    </h2>

                    <nav class="mt-5 space-y-2" aria-label="Категории статей">
                        <span class="flex items-center justify-between rounded-xl bg-orange-50 px-4 py-3 text-sm font-semibold text-orange-700">
                            Все статьи
                            <span class="text-xs text-orange-600">0</span>
                        </span>

                        <span class="flex items-center justify-between rounded-xl px-4 py-3 text-sm text-stone-500">
                            Выбор репетитора
                            <span class="text-xs">0</span>
                        </span>

                        <span class="flex items-center justify-between rounded-xl px-4 py-3 text-sm text-stone-500">
                            Подготовка к ОГЭ и ЕГЭ
                            <span class="text-xs">0</span>
                        </span>

                        <span class="flex items-center justify-between rounded-xl px-4 py-3 text-sm text-stone-500">
                            Советы по учёбе
                            <span class="text-xs">0</span>
                        </span>

                        <span class="flex items-center justify-between rounded-xl px-4 py-3 text-sm text-stone-500">
                            Для родителей
                            <span class="text-xs">0</span>
                        </span>
                    </nav>

                    <div class="mt-6 rounded-2xl bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-stone-800">
                            Скоро здесь будет полезно
                        </p>

                        <p class="mt-2 text-xs leading-5 text-stone-600">
                            Готовим материалы, которые помогут увереннее
                            выбирать преподавателя и планировать занятия.
                        </p>
                    </div>
                </aside>

                {{-- Область статей --}}
                <div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold tracking-tight text-stone-900">
                                Статьи и советы
                            </h2>

                            <p class="mt-2 text-sm text-stone-500">
                                Материалы появятся здесь позже.
                            </p>
                        </div>

                        <span class="text-sm font-medium text-orange-700">
                            0 публикаций
                        </span>
                    </div>

                    {{-- Пустое состояние --}}
                    <div class="mt-6 rounded-3xl border border-dashed border-orange-200 bg-white px-6 py-14 text-center sm:px-12">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-100 text-2xl text-orange-700" aria-hidden="true">
                            ✎
                        </div>

                        <h3 class="mt-6 text-xl font-bold text-stone-900">
                            Статьи скоро появятся
                        </h3>

                        <p class="mx-auto mt-3 max-w-lg text-sm leading-6 text-stone-600">
                            Мы готовим полезные материалы для учеников,
                            родителей и репетиторов. Загляните сюда позже.
                        </p>

                        <a
                            href="{{ route('subjects') }}"
                            class="mt-7 inline-flex items-center justify-center rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-700"
                        >
                            Посмотреть предметы
                            <span class="ml-2" aria-hidden="true">→</span>
                        </a>
                    </div>

                    {{-- Примеры будущих карточек: пока не являются ссылками --}}
                    <div class="mt-10">
                        <h3 class="text-lg font-bold text-stone-900">
                            Планируемые темы
                        </h3>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            <article class="rounded-2xl border border-stone-200 bg-white p-5">
                                <span class="inline-flex rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-700">
                                    Выбор репетитора
                                </span>

                                <h4 class="mt-4 font-bold text-stone-800">
                                    Как выбрать репетитора по математике
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-stone-500">
                                    Планируемая тема статьи
                                </p>
                            </article>

                            <article class="rounded-2xl border border-stone-200 bg-white p-5">
                                <span class="inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                                    Подготовка к экзаменам
                                </span>

                                <h4 class="mt-4 font-bold text-stone-800">
                                    Как спланировать подготовку к ОГЭ
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-stone-500">
                                    Планируемая тема статьи
                                </p>
                            </article>

                            <article class="rounded-2xl border border-stone-200 bg-white p-5">
                                <span class="inline-flex rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-700">
                                    Советы по учёбе
                                </span>

                                <h4 class="mt-4 font-bold text-stone-800">
                                    Как заниматься регулярно и не уставать
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-stone-500">
                                    Планируемая тема статьи
                                </p>
                            </article>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- Ссылка на каталог преподавателей --}}
        <section class="mx-auto max-w-7xl px-5 pb-12 lg:px-8 lg:pb-16">
            <div class="flex flex-col gap-5 rounded-3xl bg-orange-100 p-7 sm:p-9 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest text-orange-700">
                        Пока готовятся статьи
                    </p>

                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-stone-900">
                        Уже можно выбрать преподавателя
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Посмотрите профили репетиторов и сравните направления.
                    </p>
                </div>

                <a
                    href="{{ route('tutors') }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-xl bg-orange-600 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-700"
                >
                    Перейти к репетиторам
                    <span class="ml-2" aria-hidden="true">→</span>
                </a>
            </div>
        </section>

    </main>

    @include('layouts.footer')

@endsection