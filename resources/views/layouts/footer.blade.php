{{-- Подвал --}}
<footer class="bg-stone-900 text-stone-300">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">

        <div>
            <a href="#home" class="flex items-center gap-3 text-white">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 text-lg font-bold">
                    б
                </span>

                <span class="font-bold">
                    биржа занятий
                </span>
            </a>

            <p class="mt-4 max-w-xs text-sm leading-6 text-stone-400">
                Помогаем находить преподавателей и учиться
                в удобном формате.
            </p>
        </div>

        <div>
            <h2 class="font-semibold text-white">
                Ученикам
            </h2>

            <ul class="mt-4 space-y-3 text-sm">
                <li>
                    <a href="#tutors" class="transition hover:text-orange-400">
                        Репетиторы
                    </a>
                </li>

                <li>
                    <a href="#groups" class="transition hover:text-orange-400">
                        Групповые занятия
                    </a>
                </li>

                <li>
                    <a href="#subjects" class="transition hover:text-orange-400">
                        Предметы
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="font-semibold text-white">
                О платформе
            </h2>

            <ul class="mt-4 space-y-3 text-sm">
                <li>
                    <a href="#guide" class="transition hover:text-orange-400">
                        Как это работает
                    </a>
                </li>

                <li>
                    <a href="#schedule" class="transition hover:text-orange-400">
                        Расписание
                    </a>
                </li>

                <li>
                    <a href="#individual" class="transition hover:text-orange-400">
                        Форматы занятий
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="font-semibold text-white">
                Есть вопросы?
            </h2>

            <p class="mt-4 text-sm leading-6 text-stone-400">
                Раздел помощи и контакты поддержки появятся здесь позже.
            </p>
        </div>

    </div>

    <div class="border-t border-stone-800">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>
                © {{ date('Y') }} Биржа занятий
            </p>

            <p>
                Учитесь с интересом и в своём темпе
            </p>
        </div>
    </div>
</footer>
