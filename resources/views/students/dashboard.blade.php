@extends('layouts.layout')

@section('title', 'Кабинет ученика')

@section('description', 'Личный кабинет ученика: занятия, расписание и сообщения.')

@section('content')

    @include('layouts.nav')

    @php
        $student = auth('web')->user();
        $studentName = $student?->first_name ?? $student?->name ?? 'Ученик';

        // Временные данные для макета. Позже передадим их из контроллера.
        $upcomingLesson = [
            'date' => '18 декабря',
            'time' => '18:00',
            'subject' => 'Математика',
            'topic' => 'Подготовка к ЕГЭ',
            'tutor' => 'Анна Кузнецова',
            'initials' => 'АК',
            'duration' => '60 минут',
            'format' => 'Индивидуально',
        ];

        $summary = [
            ['label' => 'Предстоящие занятия', 'value' => '3', 'icon' => '▣'],
            ['label' => 'Мои репетиторы', 'value' => '3', 'icon' => '♙'],
            ['label' => 'Новые сообщения', 'value' => '3', 'icon' => '✉'],
        ];
    @endphp

    <main class="min-h-screen bg-stone-50">

        @include('layouts.personal_account')

        <div class="mx-auto grid max-w-7xl items-start gap-6 px-5 py-8 lg:grid-cols-[250px_minmax(0,1fr)] lg:px-8 lg:py-10">

            {{-- Боковая навигация по отдельным страницам --}}
            @include('layouts.side_navigation')

            {{-- Краткий обзор --}}
            <div class="min-w-0 space-y-6">

                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm leading-6 text-amber-900">
                    Это демонстрационный обзор. Данные занятий и сообщений пока не подключены к аккаунту.
                </div>

                <section aria-labelledby="summary-title">
                    <div class="mb-4">
                        <h2 id="summary-title" class="text-xl font-bold text-stone-900">
                            Краткий обзор
                        </h2>
                        <p class="mt-1 text-sm text-stone-500">
                            Текущая информация об обучении
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ($summary as $item)
                            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm text-stone-500">{{ $item['label'] }}</p>
                                    <span class="text-lg text-orange-700" aria-hidden="true">{{ $item['icon'] }}</span>
                                </div>
                                <p class="mt-3 text-2xl font-bold text-stone-900">{{ $item['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-3xl border border-orange-200 bg-white p-5 shadow-sm sm:p-6"
                    aria-labelledby="next-lesson-title">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-2xl bg-orange-50">
                                <span class="text-xs font-semibold uppercase text-orange-700">дек</span>
                                <span class="text-xl font-bold leading-tight text-orange-800">18</span>
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                                    Ближайшее занятие · {{ $upcomingLesson['time'] }}
                                </p>

                                <h2 id="next-lesson-title" class="mt-2 text-xl font-bold text-stone-900">
                                    {{ $upcomingLesson['subject'] }}
                                </h2>

                                <p class="mt-1 text-sm text-stone-500">
                                    {{ $upcomingLesson['topic'] }}
                                </p>

                                <p class="mt-3 text-sm text-stone-700">
                                    Репетитор: <span class="font-semibold">{{ $upcomingLesson['tutor'] }}</span>
                                </p>

                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $upcomingLesson['format'] }} · {{ $upcomingLesson['duration'] }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('student.lessons') }}"
                            class="inline-flex shrink-0 items-center justify-center rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-orange-700">
                            Все занятия
                        </a>
                    </div>
                </section>

                <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
                    aria-labelledby="quick-links-title">
                    <div class="mb-4">
                        <h2 id="quick-links-title" class="text-xl font-bold text-stone-900">
                            Быстрый переход
                        </h2>
                        <p class="mt-1 text-sm text-stone-500">
                            Откройте нужный раздел кабинета
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        <a href="{{ route('student.schedule') }}"
                            class="rounded-2xl border border-stone-200 p-4 transition hover:border-orange-200 hover:bg-orange-50">
                            <span class="text-lg text-orange-700" aria-hidden="true">▦</span>
                            <h3 class="mt-3 font-semibold text-stone-900">Расписание</h3>
                            <p class="mt-1 text-sm text-stone-500">Посмотреть даты и время занятий</p>
                        </a>

                        <a href="{{ route('student.messages') }}"
                            class="rounded-2xl border border-stone-200 p-4 transition hover:border-orange-200 hover:bg-orange-50">
                            <span class="text-lg text-orange-700" aria-hidden="true">✉</span>
                            <h3 class="mt-3 font-semibold text-stone-900">Сообщения</h3>
                            <p class="mt-1 text-sm text-stone-500">Открыть чаты с репетиторами и группами</p>
                        </a>

                        <a href="{{ route('student.homework') }}"
                            class="rounded-2xl border border-stone-200 p-4 transition hover:border-orange-200 hover:bg-orange-50">
                            <span class="text-lg text-orange-700" aria-hidden="true">✓</span>
                            <h3 class="mt-3 font-semibold text-stone-900">Домашние задания</h3>
                            <p class="mt-1 text-sm text-stone-500">Перейти к заданиям и тестам</p>
                        </a>

                        <a href="{{ route('student.learning-plan') }}"
                            class="rounded-2xl border border-stone-200 p-4 transition hover:border-orange-200 hover:bg-orange-50">
                            <span class="text-lg text-orange-700" aria-hidden="true">▤</span>
                            <h3 class="mt-3 font-semibold text-stone-900">Учебный план</h3>
                            <p class="mt-1 text-sm text-stone-500">Темы, цели и прогресс обучения</p>
                        </a>

                        <a href="{{ route('student.tutors') }}"
                            class="rounded-2xl border border-stone-200 p-4 transition hover:border-orange-200 hover:bg-orange-50">
                            <span class="text-lg text-orange-700" aria-hidden="true">♙</span>
                            <h3 class="mt-3 font-semibold text-stone-900">Мои репетиторы</h3>
                            <p class="mt-1 text-sm text-stone-500">Преподаватели, с которыми вы занимались</p>
                        </a>

                        <a href="{{ route('profile.edit') }}"
                            class="rounded-2xl border border-stone-200 p-4 transition hover:border-orange-200 hover:bg-orange-50">
                            <span class="text-lg text-orange-700" aria-hidden="true">⚙</span>
                            <h3 class="mt-3 font-semibold text-stone-900">Настройки профиля</h3>
                            <p class="mt-1 text-sm text-stone-500">Изменить личные данные</p>
                        </a>
                    </div>
                </section>

            </div>
        </div>
    </main>

    @include('layouts.footer')

@endsection