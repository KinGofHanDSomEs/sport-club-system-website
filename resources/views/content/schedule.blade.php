<div class="container mx-auto w-full py-6 sm:py-10 px-4 sm:px-6">
    <form id="schedule-calendar-form">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h1 class="text-xl sm:text-2xl font-bold">Расписание</h1>

            <a href="{{ route('booking', ['date' => $day->toDateString()]) }}" class="flex items-center gap-2 bg-white border border-gray-300 rounded-xl px-2 sm:px-4 py-2 text-sm sm:text-base font-bold cursor-pointer transition hover:bg-[#e9efe9]">
                <svg class="w-5 h-5 text-[#0a4522]" aria-hidden="true">
                    <use href="{{ asset('build/resources/assets/icons/calendar.svg') }}" />
                </svg>
                Мои записи
            </a>
        </div>

        <section class="calendar flex flex-col lg:flex-row lg:items-center gap-3 sm:gap-5 mt-5 bg-[#0a4522] text-white rounded-3xl px-3 py-5 sm:px-8 sm:py-7 shadow">
            <div class="flex flex-wrap justify-between items-center lg:flex-col lg:items-start gap-2 lg:border-r lg:border-[#89ad88] lg:pr-10">
                <label class="relative min-w-0 flex items-center gap-1 sm:gap-2 text-base sm:text-xl font-bold focus-within:outline">
                    {{ mb_ucfirst($day->isoFormat('MMMM YYYY')) }}
                    <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m3 6 5 5 5-5" />
                    </svg>
                    <input type="date" name="date" value="{{ $day->toDateString() }}" aria-label="Выбрать дату" class="absolute inset-0 min-w-0 w-full h-full opacity-0 cursor-pointer">
                </label>
                <button name="date" value="{{ $today->toDateString() }}" class="border rounded-xl px-3 sm:px-5 py-2 sm:py-1 text-sm sm:text-base cursor-pointer transition hover:bg-white/10">Сегодня</button>
            </div>

            <div class="grid grid-cols-9 sm:flex sm:flex-1 items-center justify-between">
                <button name="date" value="{{ $day->subWeek()->toDateString() }}" aria-label="Предыдущая неделя" class="text-3xl h-14 sm:px-3 cursor-pointer transition hover:text-[#ccfb4f]">‹</button>
                @foreach($week as $weekDay)
                    <button name="date" value="{{ $weekDay->toDateString() }}" aria-label="{{ $weekDay->isoFormat('D MMMM YYYY') }}"
                            aria-pressed="{{ $day->isSameDay($weekDay) ? 'true' : 'false' }}"
                            class="flex flex-col items-center min-w-0 sm:w-16 py-2 rounded-xl cursor-pointer transition {{ $day->isSameDay($weekDay) ? 'bg-[#ccfb4f] text-black' : 'hover:bg-white/10' }}">
                        <span class="text-sm">{{ mb_ucfirst($weekDay->isoFormat('dd')) }}</span>
                        <span class="text-lg sm:text-2xl font-bold">{{ $weekDay->day }}</span>
                    </button>
                @endforeach
                <button name="date" value="{{ $day->addWeek()->toDateString() }}" aria-label="Следующая неделя" class="text-3xl h-14 sm:px-3 cursor-pointer transition hover:text-[#ccfb4f]">›</button>
            </div>
        </section>
    </form>

    <section class="schedule mt-5 bg-white rounded-3xl px-4 py-5 sm:px-8 sm:py-7 shadow">
        <h2 class="text-xl mb-5 font-bold">{{ mb_ucfirst($day->isoFormat('dddd, D MMMM')) }}</h2>

        <div class="text-red-500 text-sm font-bold" role="alert">
            <p id="schedule-error"></p>
            <p id="schedule_id-error"></p>
            <p id="user_plan_id-error"></p>
            <p id="id-error"></p>
        </div>

        <div class="flex flex-col gap-y-5">
            @forelse($schedules as $schedule)
                <div class="grid grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:grid-cols-[1fr_3fr_1.5fr_auto_minmax(10rem,2fr)] items-center gap-3 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-4">
                    <div class="flex flex-col">
                        <p class="text-lg font-bold">{{ $schedule->starts_at->format('H:i') }}</p>
                        <p class="text-sm text-gray-600">{{ $schedule->ends_at->format('H:i') }}</p>
                    </div>

                    <div class="flex flex-col">
                        <h3 class="text-lg font-bold">{{ $schedule->activity?->name ?? 'Занятие' }}</h3>
                        <p class="text-sm text-gray-600">{{ $schedule->coach?->name ?? 'Тренер не назначен' }}</p>
                    </div>

                    <p class="flex items-center gap-1 sm:gap-2 text-sm sm:text-base">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        {{ $schedule->room ? 'Зал '.$schedule->room->number : 'Зал не назначен' }}
                    </p>
                    <p class="text-sm sm:text-base sm:whitespace-nowrap">Свободно {{ $schedule->places }} из {{ $schedule->capacity }}</p>

                    <div class="col-span-2 lg:col-span-1 lg:justify-self-end min-w-0 w-full lg:max-w-52 text-center">
                        @if($schedule->status === 'cancelled')
                            <p class="text-red-600">Отменено</p>
                        @elseif($schedule->status === 'completed' || $schedule->ends_at->isPast())
                            <p class="text-gray-600">Завершено</p>
                        @elseif($schedule->starts_at->isPast())
                            <p class="text-gray-600">Идёт занятие</p>
                        @elseif($schedule->booking_id)
                            <form class="cancel-booking-form">
                                <input type="hidden" name="id" value="{{ $schedule->booking_id }}">
                                <p class="bg-[#dcebd5] text-[#0a4522] rounded-xl py-2 font-bold">✓ Вы записаны</p>
                                <button class="mt-1 max-md:py-2 text-sm cursor-pointer transition hover:text-red-600">Отменить запись</button>
                            </form>
                        @elseif(!$schedule->places)
                            <button disabled class="w-full bg-gray-200 text-gray-600 rounded-xl py-2">Мест нет</button>
                        @elseif($schedule->userPlans->isEmpty())
                            <a href="{{ route('plan') }}" class="block bg-[#ccfb4f] rounded-xl py-2 cursor-pointer transition hover:text-gray-700">Выбрать тариф</a>
                        @else
                            <form class="submit-booking-form">
                                <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                @if($schedule->userPlans->count() === 1)
                                    <input type="hidden" name="user_plan_id" value="{{ $schedule->userPlans->first()->id }}">
                                @else
                                    <select name="user_plan_id" aria-label="Абонемент" required class="w-full mb-2 border border-gray-300 rounded-xl px-3 py-2 cursor-pointer">
                                        <option value="">Абонемент</option>
                                        @foreach($schedule->userPlans as $userPlan)
                                            <option value="{{ $userPlan->id }}">{{ $userPlan->plan->name }} ({{ $userPlan->visits_left }})</option>
                                        @endforeach
                                    </select>
                                @endif
                                <button class="w-full bg-[#0b4723] text-white rounded-xl py-2 cursor-pointer transition hover:text-gray-300">Записаться</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-600">На этот день занятий не найдено.</p>
            @endforelse
        </div>
    </section>
</div>
