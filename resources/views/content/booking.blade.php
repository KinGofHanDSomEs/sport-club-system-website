<div class="container mx-auto w-full py-6 sm:py-10 px-4 sm:px-6">
    <div class="flex flex-wrap justify-between items-center gap-3">
        <h1 class="text-xl sm:text-2xl font-bold">Мои записи</h1>

        <a href="{{ route('schedule', ['date' => $date]) }}" class="flex items-center gap-2 bg-[#ccfb4f] rounded-xl px-3 sm:px-4 py-2 text-sm sm:text-base font-bold transition hover:text-gray-700">
            К расписанию ➙
        </a>
    </div>

    <p id="id-error" class="text-red-500 text-sm font-bold" role="alert"></p>

    @foreach(['active' => $active, 'history' => $history] as $section => $bookings)
        @continue($section === 'history' && $bookings->isEmpty())

        <section class="mt-5 bg-white rounded-3xl px-4 py-5 sm:px-8 sm:py-7 shadow">
            <h2 class="text-xl mb-5 font-bold">{{ $section === 'active' ? 'Ближайшие занятия' : 'История записей' }}</h2>

            <div class="flex flex-col gap-y-5">
                @forelse($bookings as $booking)
                    <div class="grid grid-cols-1 min-[400px]:grid-cols-2 lg:grid-cols-[1.5fr_2fr_1fr_1.5fr_minmax(9rem,1.5fr)] lg:items-center gap-3 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-4">
                        <div class="flex flex-col">
                            <p class="font-bold">{{ $booking->schedule->starts_at->locale('ru')->isoFormat('D MMMM YYYY') }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->schedule->starts_at->format('H:i') }} – {{ $booking->schedule->ends_at->format('H:i') }}</p>
                        </div>

                        <div class="flex flex-col">
                            <h3 class="text-lg font-bold">{{ $booking->schedule->activity?->name ?? 'Занятие' }}</h3>
                            <p class="text-sm text-gray-600">{{ $booking->schedule->coach?->name ?? 'Тренер не назначен' }}</p>
                        </div>

                        <p>{{ $booking->schedule->room ? 'Зал '.$booking->schedule->room->number : 'Зал не назначен' }}</p>

                        <div class="flex flex-col">
                            <p class="text-sm text-gray-600">Абонемент</p>
                            <p class="font-bold">{{ $booking->userPlan->plan->name }}</p>
                        </div>

                        <div class="min-[400px]:col-span-2 lg:col-span-1 lg:justify-self-end w-full lg:max-w-52 text-center">
                            @if($booking->status === 'cancelled' || $booking->schedule->status === 'cancelled')
                                <p class="text-red-600">Запись отменена</p>
                                @if($booking->message)
                                    <p class="mt-1 text-sm text-gray-600 wrap-anywhere">{{ $booking->message }}</p>
                                @endif
                            @elseif($section === 'history')
                                <p class="text-gray-600">Занятие завершено</p>
                            @elseif($booking->schedule->starts_at->lte($now))
                                <p class="text-[#0a4522] font-bold">Идёт занятие</p>
                            @else
                                <form class="cancel-booking-form">
                                    <input type="hidden" name="id" value="{{ $booking->id }}">
                                    <p class="bg-[#dcebd5] text-[#0a4522] rounded-xl py-2 font-bold">✓ Вы записаны</p>
                                    <button class="mt-1 max-md:py-2 text-sm cursor-pointer transition hover:text-red-600">Отменить запись</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">У вас пока нет предстоящих занятий.</p>
                @endforelse
            </div>
        </section>
    @endforeach
</div>
