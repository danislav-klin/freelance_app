<aside aria-label="Разделы кабинета">
    <div class="rounded-3xl border border-stone-200 bg-white p-3 shadow-sm">
        <p class="px-4 py-3 text-sm font-bold text-stone-900">
            Кабинет ученика
        </p>

        <nav class="space-y-1" aria-label="Навигация кабинета ученика">
            <a href="{{ route('student') }}" @if (request()->routeIs('student')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">⌂</span>
                Обзор
            </a>

            <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.edit')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('profile.edit')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">⚙</span>
                Настройки профиля
            </a>

            <a href="{{ route('student.lessons') }}" @if (request()->routeIs('student.lessons')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student.lessons')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">▣</span>
                Мои занятия
            </a>

            <a href="{{ route('student.schedule') }}" @if (request()->routeIs('student.schedule')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student.schedule')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">▦</span>
                Расписание
            </a>

            <a href="{{ route('student.messages') }}" @if (request()->routeIs('student.messages')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student.messages')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">✉</span>
                <span class="flex-1">Сообщения</span>
                <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-bold text-orange-700">
                    3
                </span>
            </a>

            <a href="{{ route('student.homework') }}" @if (request()->routeIs('student.homework')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student.homework')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">✓</span>
                Домашние задания
            </a>

            <a href="{{ route('student.learning-plan') }}" @if (request()->routeIs('student.learning-plan')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student.learning-plan')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">▤</span>
                Учебный план
            </a>

            <a href="{{ route('student.tutors') }}" @if (request()->routeIs('student.tutors')) aria-current="page" @endif
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                                {{ request()->routeIs('student.tutors')
                                    ? 'bg-orange-50 font-semibold text-orange-800'
                                    : 'font-medium text-stone-600 hover:bg-orange-50 hover:text-orange-800' }}">
                <span class="w-5 text-center" aria-hidden="true">♙</span>
                Мои репетиторы
            </a>
        </nav>
    </div>

    <div class="mt-5 rounded-3xl bg-orange-100 p-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg text-orange-700"
            aria-hidden="true">
            ✦
        </span>

        <h2 class="mt-4 font-bold text-stone-900">
            Хотите изучить что-то новое?
        </h2>

        <p class="mt-2 text-sm leading-6 text-stone-600">
            Выберите предмет и найдите подходящего преподавателя.
        </p>

        <a href="{{ route('tutors') }}"
            class="mt-4 inline-flex text-sm font-semibold text-orange-800 transition hover:text-orange-900">
            Найти репетитора
            <span class="ml-2" aria-hidden="true">→</span>
        </a>
    </div>
</aside>
