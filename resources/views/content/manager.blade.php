<div class="container mx-auto w-full py-6 sm:py-10 px-4 sm:px-6">
    <div class="flex flex-wrap justify-between items-center gap-3">
        <h1 class="text-2xl font-bold">Панель менеджера</h1>
        @if($section !== 'plan')
            <form action="{{ route('manager') }}" class="grid grid-cols-[auto_1fr_1fr_auto] w-full sm:w-auto sm:flex items-center gap-2 sm:gap-3">
                <input type="hidden" name="section" value="{{ $section }}">
                <a href="{{ route('manager', ['section' => $section, 'date' => $day->subDay()->toDateString()]) }}" aria-label="Предыдущий день" class="text-2xl text-center px-3 sm:px-2 hover:text-[#0a4522]">‹</a>
                <input type="date" name="date" value="{{ $date }}" aria-label="Дата тренировки" required class="col-span-2 min-w-0 w-full sm:w-auto bg-white border border-gray-300 rounded-xl px-3 py-2 cursor-pointer focus:outline-[#0a4522]">
                <a href="{{ route('manager', ['section' => $section, 'date' => $day->addDay()->toDateString()]) }}" aria-label="Следующий день" class="text-2xl text-center px-3 sm:px-2 hover:text-[#0a4522]">›</a>
                <button class="col-span-2 bg-white border border-gray-300 rounded-xl px-4 py-2 cursor-pointer hover:bg-[#e9efe9]">Показать</button>
                <a href="{{ route('manager', ['section' => $section]) }}" class="col-span-2 text-center font-bold text-[#0a4522] hover:underline">Сегодня</a>
            </form>
        @endif
    </div>

    @include('content.panel.navigation', ['page' => 'manager'])

    @if($section === 'schedule')
        @include('content.manager.schedule')
    @elseif($section === 'booking')
        @include('content.manager.booking')
    @else
        @include('content.manager.plan')
    @endif
</div>
