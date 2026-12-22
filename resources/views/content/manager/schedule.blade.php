<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(20rem,1fr)] items-start mt-5 gap-5">
    <section class="bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
        <h2 class="text-xl mb-5 font-bold">{{ mb_ucfirst($day->isoFormat('dddd, D MMMM')) }}</h2>

        <div class="flex flex-col gap-5">
            @forelse($schedules as $schedule)
                <div class="grid grid-cols-2 md:grid-cols-[auto_1fr_auto_auto] items-center gap-3 md:gap-4 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-5">
                    <div>
                        <p class="text-lg font-bold">{{ $schedule->starts_at->format('H:i') }}</p>
                        <p class="text-sm text-gray-600">{{ $schedule->ends_at->format($schedule->ends_at->isSameDay($day) ? 'H:i' : 'd.m H:i') }}</p>
                    </div>
                    <div class="min-w-0 wrap-anywhere">
                        <h3 class="font-bold">{{ $schedule->activity?->name ?? 'Занятие' }}</h3>
                        <p class="text-sm text-gray-600">{{ $schedule->coach?->name ?? 'Тренер не назначен' }}</p>
                        <p class="text-sm text-gray-600">{{ $schedule->room ? 'Зал '.$schedule->room->number : 'Зал не назначен' }}</p>
                    </div>

                    <a href="{{ route('manager', ['section' => 'booking', 'date' => $date, 'schedule_id' => $schedule->id]) }}" class="text-sm text-[#0a4522] hover:underline">
                        Заявки ({{ $schedule->bookings_count }}/{{ $schedule->capacity }}) ➙
                    </a>

                    <div class="text-sm md:w-28 md:text-center">
                        @if($schedule->status === 'cancelled')
                            <p class="text-red-600">Отменена</p>
                        @elseif($schedule->status === 'completed')
                            <p class="text-gray-600">Проведена</p>
                        @elseif($schedule->ends_at->lte($now))
                            <form data-action="managerCompleteSchedule" data-confirm="Отметить тренировку как проведённую?">
                                <input type="hidden" name="id" value="{{ $schedule->id }}">
                                <button class="bg-[#dcebd5] text-[#0a4522] font-bold rounded-xl px-3 py-2 cursor-pointer hover:bg-[#ccfb4f]">Завершить</button>
                            </form>
                        @else
                            <p class="text-[#0a4522]">{{ $schedule->starts_at->lte($now) ? 'Идёт сейчас' : 'По плану' }}</p>
                            <form data-action="managerCancelSchedule" data-confirm="Отменить тренировку в {{ $schedule->starts_at->format('H:i') }}? Все записи будут отменены, а посещения вернутся на абонементы.">
                                <input type="hidden" name="id" value="{{ $schedule->id }}">
                                <button class="text-red-600 mt-1 max-md:py-2 cursor-pointer hover:underline">Отменить</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-600">На этот день тренировок нет.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
        <h2 class="text-xl font-bold mb-5">Новая тренировка</h2>

        @if($activities->isEmpty() || $coaches->isEmpty() || $rooms->isEmpty())
            <p class="text-gray-600">Для создания тренировки нужны занятие, тренер и зал. Попросите администратора добавить недостающие данные.</p>
        @else
            <form id="schedule-form" data-action="managerCreateSchedule" class="flex flex-col gap-4">
                <label>Занятие
                    <select name="activity_id" required class="block min-w-0 w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <option value="">Выберите занятие</option>
                        @foreach($activities as $activity)
                            <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                        @endforeach
                    </select>
                    <span id="activity_id-error" class="text-red-500 text-sm font-bold"></span>
                </label>

                <label>Тренер
                    <select name="coach_id" required class="block min-w-0 w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <option value="">Выберите тренера</option>
                        @foreach($coaches as $coach)
                            <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                        @endforeach
                    </select>
                    <span id="coach_id-error" class="text-red-500 text-sm font-bold"></span>
                </label>

                <div class="grid grid-cols-1 min-[400px]:grid-cols-2 gap-3">
                    <label class="min-w-0">Зал
                        <select name="room_id" required class="block min-w-0 w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                            <option value="">Выберите зал</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->number }}</option>
                            @endforeach
                        </select>
                        <span id="room_id-error" class="text-red-500 text-sm font-bold"></span>
                    </label>
                    <label>Мест
                        <input type="number" name="capacity" min="1" required class="block min-w-0 w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="capacity-error" class="text-red-500 text-sm font-bold"></span>
                    </label>
                </div>

                <label>Начало
                    <input type="datetime-local" name="starts_at" min="{{ $now->addMinute()->format('Y-m-d\TH:i') }}" required class="block min-w-0 w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                    <span id="starts_at-error" class="text-red-500 text-sm font-bold"></span>
                </label>

                <label>Окончание
                    <input type="datetime-local" name="ends_at" required class="block min-w-0 w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                    <span id="ends_at-error" class="text-red-500 text-sm font-bold"></span>
                </label>

                <button class="bg-[#ccfb4f] font-bold rounded-xl px-4 py-2 mt-2 cursor-pointer transition hover:text-gray-700">Создать тренировку</button>
            </form>
        @endif
    </section>
</div>
