<div class="container mx-auto w-full py-7 px-4 sm:px-6">
    <div class="flex flex-wrap justify-between items-center gap-5">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold wrap-anywhere">Здравствуйте, {{ $user->name }}!</h1>
            <p class="mt-1 sm:text-lg text-gray-600">{{ mb_ucfirst($now->isoFormat('dddd, D MMMM YYYY')) }}</p>
        </div>

        <div class="flex items-center gap-2 sm:gap-6 max-sm:w-full max-sm:justify-between">
            <a href="{{ route('profile') }}" class="flex items-center gap-3 transition hover:text-[#0a4522]">
                <svg class="hidden sm:block w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 8V5a2 2 0 0 0-2.4-2L5 5.5A2.5 2.5 0 0 0 3 8v10a3 3 0 0 0 3 3h13a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2H3" />
                    <path d="M21 12h-4a2.5 2.5 0 0 0 0 5h4" />
                </svg>
                <div>
                    <p class="text-sm text-gray-600">Баланс</p>
                    <p class="text-lg sm:text-xl font-bold">{{ number_format($user->balance, 2, ',', ' ') }} ₽</p>
                </div>
            </a>

            <details class="relative sm:border-l border-gray-300 sm:pl-6">
                <summary class="list-none cursor-pointer text-[#143d2e] border rounded-xl px-4 py-2 font-bold transition hover:bg-[#e9efe9]">Пополнить</summary>

                <form id="deposit-money-form" class="absolute right-0 top-full z-10 mt-2 w-64 max-w-[calc(100vw-2rem)] bg-white p-5 rounded-2xl shadow-lg">
                    <label for="money" class="font-bold">Сумма пополнения, ₽</label>
                    <input type="number" id="money" name="money" step="0.01" min="10" max="999999.99" placeholder="От 10 ₽" required class="w-full bg-gray-100 mt-2 px-3 py-2 rounded-xl outline-none border-2 border-gray-100 focus:border-[#0a4522]">
                    <p id="money-error" class="text-red-500 text-sm font-bold"></p>
                    <button class="w-full mt-3 bg-[#ccfb4f] py-2 rounded-xl font-bold cursor-pointer transition hover:text-gray-700">Пополнить</button>
                </form>
            </details>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] mt-5 gap-5">
        <section class="next-schedule relative overflow-hidden flex flex-col items-start justify-between gap-5 bg-[#0a4522] text-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
            <div class="absolute pointer-events-none -right-36 -bottom-72 w-[32rem] h-[32rem] rounded-full border border-white/30 p-6 max-sm:opacity-40" aria-hidden="true">
                <div class="h-full rounded-full border border-[#ccfb4f] p-6">
                    <div class="h-full rounded-full border border-white/40 p-6">
                        <div class="h-full rounded-full border border-white/20"></div>
                    </div>
                </div>
            </div>

            <h2 class="relative flex items-center gap-2 text-lg font-bold text-[#dcebd5]">
                <svg class="w-6 h-6 text-[#ccfb4f]" aria-hidden="true">
                    <use href="{{ asset('build/resources/assets/icons/calendar.svg') }}" />
                </svg>
                {{ $nextSchedule && $nextSchedule->starts_at->lte($now) ? 'Тренировка сейчас' : 'Следующая тренировка' }}
            </h2>

            @if($nextSchedule)
                <div class="relative max-w-full sm:max-w-3/4 wrap-anywhere">
                    <h3 class="text-3xl sm:text-4xl font-bold">{{ $nextSchedule->activity?->name ?? 'Занятие' }}</h3>
                    <p class="mt-2 text-xl font-bold">
                        {{ $nextSchedule->starts_at->isSameDay($now) ? 'Сегодня' : $nextSchedule->starts_at->locale('ru')->isoFormat('D MMMM') }},
                        {{ $nextSchedule->starts_at->format('H:i') }}–{{ $nextSchedule->ends_at->format('H:i') }}
                    </p>
                    <p class="mt-1">{{ $nextSchedule->coach?->name ?? 'Тренер не назначен' }} • {{ $nextSchedule->room ? 'Зал '.$nextSchedule->room->number : 'Зал не назначен' }}</p>
                </div>

                <a href="{{ route('booking') }}" class="relative bg-[#ccfb4f] text-black font-bold px-5 py-2 rounded-xl transition hover:text-gray-700">Мои записи ➙</a>
            @else
                <p class="relative text-2xl font-bold">У вас пока нет записей</p>
                <a href="{{ route('schedule') }}" class="relative bg-[#ccfb4f] text-black font-bold px-5 py-2 rounded-xl transition hover:text-gray-700">Выбрать занятие ➙</a>
            @endif
        </section>

        <section class="my-plans bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
            <div class="flex justify-between items-center gap-3 mb-5">
                <h2 class="text-xl font-bold">Мои абонементы</h2>
                <a href="{{ route('plan') }}" class="text-[#0a4522] font-bold whitespace-nowrap hover:underline">Все ➙</a>
            </div>

            <div class="flex flex-col gap-4">
                @forelse($userPlans as $userPlan)
                    <div class="not-first:border-t not-first:border-[#e5e5e5] not-first:pt-4">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <h3 class="text-lg font-bold wrap-anywhere min-w-0">{{ $userPlan->plan->name }}</h3>
                            <p class="text-sm">
                                @if($userPlan->plan->visits_count == 1 || $userPlan->visits_left > $userPlan->plan->visits_count)
                                    Осталось посещений — {{ $userPlan->visits_left }}
                                @else
                                    {{ $userPlan->visits_left }} из {{ $userPlan->plan->visits_count }} занятий
                                @endif
                            </p>
                        </div>

                        <div class="my-2 h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0a4522] rounded-full" style="width: {{ $userPlan->progress }}%"></div>
                        </div>
                        <p class="text-sm text-gray-600">До {{ $userPlan->expires_at->locale('ru')->isoFormat('D MMMM YYYY') }}</p>
                    </div>
                @empty
                    <p class="text-gray-600">У вас нет активных абонементов.</p>
                    <a href="{{ route('plan') }}" class="self-start bg-[#0b4723] text-white rounded-xl px-5 py-2 transition hover:text-gray-300">Выбрать тариф</a>
                @endforelse
            </div>
        </section>

        <section class="schedule bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                <h2 class="text-xl font-bold">Занятия сегодня</h2>
                <a href="{{ route('schedule') }}" class="text-[#0a4522] font-bold hover:underline">Всё расписание ➙</a>
            </div>

            <div class="flex flex-col gap-4">
                @forelse($schedules as $schedule)
                    <a href="{{ $schedule->is_booked ? route('booking') : route('schedule') }}" class="grid grid-cols-[minmax(0,1fr)_minmax(0,2fr)] sm:grid-cols-[auto_1fr_minmax(4rem,20%)_9rem] items-center gap-x-3 sm:gap-x-5 gap-y-2 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-4 transition hover:text-[#0a4522]">
                        <p class="text-lg font-bold">{{ $schedule->starts_at->format('H:i') }}</p>
                        <div class="min-w-0 wrap-anywhere">
                            <h3 class="font-bold">{{ $schedule->activity?->name ?? 'Занятие' }}</h3>
                            <p class="text-sm text-gray-600">{{ $schedule->coach?->name ?? 'Тренер не назначен' }}</p>
                        </div>
                        <p class="text-sm">{{ $schedule->room ? 'Зал '.$schedule->room->number : 'Зал не назначен' }}</p>

                        <div class="text-sm sm:text-center">
                            @if($schedule->is_booked)
                                <span class="inline-block sm:w-full sm:whitespace-nowrap bg-[#dcebd5] text-[#0a4522] px-3 py-1.5 rounded-xl font-bold">✓ Вы записаны</span>
                            @elseif($schedule->starts_at->lte($now))
                                <span class="text-gray-600">Идёт занятие</span>
                            @elseif(!$schedule->places)
                                <span class="inline-block sm:w-full bg-gray-100 text-gray-600 px-4 py-1.5 rounded-xl">Мест нет</span>
                            @else
                                <span class="flex items-center sm:justify-between sm:pl-5 gap-3">{{ $schedule->places }} {{ $schedule->places_label }} <span class="text-xl">›</span></span>
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="text-gray-600">На сегодня занятий больше нет.</p>
                @endforelse
            </div>
        </section>

        <section class="plans bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
            <div class="flex justify-between items-center gap-3 mb-5">
                <h2 class="text-xl font-bold">Тарифы</h2>
                <a href="{{ route('plan') }}" class="text-[#0a4522] font-bold hover:underline">Все тарифы ➙</a>
            </div>

            <div class="flex flex-col gap-5">
                @forelse($plans as $plan)
                    <a href="{{ route('plan') }}" class="grid grid-cols-[1fr_auto] sm:flex items-center gap-x-3 gap-y-1 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-5 transition hover:text-[#0a4522]">
                        <svg class="hidden sm:block w-12 h-12 shrink-0 rounded-xl bg-[#e4f2da] text-[#0a4522] p-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="3" />
                            <path d="M2 10h20M6 15h5" />
                        </svg>
                        <div class="flex-1 min-w-0 wrap-anywhere max-sm:col-span-2">
                            <h3 class="font-bold">{{ $plan->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $plan->visits_count }} {{ $plan->visits_label }} • {{ $plan->duration_months }} {{ $plan->duration_label }}</p>
                        </div>
                        <p class="font-bold whitespace-nowrap">{{ number_format($plan->price, 2, ',', ' ') }} ₽</p>
                        <span class="text-xl">›</span>
                    </a>
                @empty
                    <p class="text-gray-600">Доступных тарифов пока нет.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
