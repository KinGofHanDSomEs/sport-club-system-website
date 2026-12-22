<section class="mt-5 bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
        <h2 class="text-xl font-bold">Заявки на {{ $day->isoFormat('D MMMM') }} ({{ $bookings->total() }})</h2>

        <form action="{{ route('manager') }}" class="flex flex-wrap items-center gap-3 max-w-full">
            <input type="hidden" name="section" value="booking">
            <input type="hidden" name="date" value="{{ $date }}">
            <select name="schedule_id" aria-label="Тренировка" class="min-w-0 max-sm:w-full max-w-full border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                <option value="">Все тренировки</option>
                @foreach($schedules as $schedule)
                    <option value="{{ $schedule->id }}" @selected($scheduleId === $schedule->id)>
                        {{ $schedule->starts_at->format('H:i') }} • {{ $schedule->activity?->name ?? 'Занятие' }} • Зал {{ $schedule->room?->number ?? '—' }}
                    </option>
                @endforeach
            </select>
            <button class="max-sm:w-full bg-[#0a4522] text-white rounded-xl px-5 py-2 cursor-pointer transition hover:text-gray-300">Показать</button>
        </form>
    </div>

    <div class="flex flex-col gap-5">
        @forelse($bookings as $booking)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.5fr_1.2fr_1fr_1.5fr] items-center gap-4 wrap-anywhere not-first:border-t not-first:border-[#e5e5e5] not-first:pt-5">
                <div class="min-w-0">
                    <h3 class="font-bold">{{ $booking->userPlan?->user?->name ?? 'Пользователь удалён' }}</h3>
                    <p class="text-sm text-gray-600">{{ $booking->userPlan?->user?->email }}</p>
                </div>
                <div class="min-w-0">
                    <p class="font-bold">{{ $booking->schedule->activity?->name ?? 'Занятие' }}</p>
                    <p class="text-sm text-gray-600">{{ $booking->schedule->starts_at->format('H:i') }} – {{ $booking->schedule->ends_at->format('H:i') }}</p>
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-gray-600">Абонемент</p>
                    <p class="font-bold">{{ $booking->userPlan?->plan?->name ?? '—' }}</p>
                </div>
                <div class="min-w-0">
                    @if($booking->status === 'cancelled' || $booking->schedule->status === 'cancelled')
                        <p class="text-red-600">Отменена</p>
                        <p class="text-sm text-gray-600">{{ $booking->message }}</p>
                    @elseif($booking->schedule->status === 'completed' || $booking->schedule->ends_at->lte($now))
                        <p class="text-gray-600">Тренировка завершена</p>
                    @else
                        <p class="text-[#0a4522] font-bold">Подтверждена</p>
                        <details class="mt-1">
                            <summary class="max-md:py-2 text-sm text-red-600 cursor-pointer hover:underline">Отменить запись</summary>
                            <form data-action="managerCancelBooking" data-confirm="Отменить запись и вернуть посещение на абонемент?" class="mt-2">
                                <label class="text-sm">Причина отмены
                                    <textarea name="message" rows="2" required class="block text-base w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]"></textarea>
                                </label>
                                <input type="hidden" name="id" value="{{ $booking->id }}">
                                <button class="mt-2 bg-red-100 text-red-700 text-sm rounded-xl px-4 py-2 cursor-pointer hover:bg-red-200">Подтвердить отмену</button>
                            </form>
                        </details>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-600">Заявок на выбранные тренировки нет.</p>
        @endforelse
    </div>

    @include('content.panel.pagination', ['records' => $bookings])
</section>
