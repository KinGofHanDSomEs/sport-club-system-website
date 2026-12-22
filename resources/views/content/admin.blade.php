<div class="container mx-auto w-full py-6 sm:py-10 px-4 sm:px-6">
    <h1 class="text-2xl font-bold">Панель администратора</h1>
    @include('content.panel.navigation', ['page' => 'admin'])

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(20rem,1fr)] items-start mt-5 gap-5">
        <section class="bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
                <h2 class="text-xl font-bold">{{ $sections[$section] }} ({{ $records->total() }})</h2>

                <form action="{{ route('admin') }}" class="flex flex-wrap items-center gap-2 max-sm:w-full">
                    <input type="hidden" name="section" value="{{ $section }}">
                    <input type="search" name="search" value="{{ $search }}" aria-label="Поиск" placeholder="{{ match ($section) {
                        'user' => 'Имя или почта',
                        'coach' => 'Имя или телефон',
                        'room' => 'Номер зала',
                        default => 'Название',
                    } }}" class="min-w-0 flex-1 sm:flex-none sm:w-48 max-w-full border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                    <button class="bg-[#0a4522] text-white rounded-xl px-5 py-2 cursor-pointer transition hover:text-gray-300">Найти</button>
                    @if($search !== '')
                        <a href="{{ route('admin', ['section' => $section]) }}" class="text-sm hover:underline">Сбросить</a>
                    @endif
                </form>
            </div>

            <div class="flex flex-col gap-4">
                @forelse($records as $record)
                    <div class="flex flex-wrap justify-between items-center gap-3 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-4">
                        <div class="min-w-0 wrap-anywhere">
                            <h3 class="font-bold">{{ $section === 'room' ? 'Зал '.$record->number : $record->name }}</h3>
                            @if($section === 'coach')
                                <p class="text-sm text-gray-600">{{ $record->phone }}</p>
                            @elseif($section === 'plan')
                                <p class="text-sm text-gray-600">{{ $record->visits_count }} посещ. • {{ $record->duration_months }} мес. • {{ number_format($record->price, 2, ',', ' ') }} ₽</p>
                            @elseif($section === 'user')
                                <p class="text-sm text-gray-600">{{ $record->email }} • {{ $record->isAdmin() ? 'Администратор' : ($record->isManager() ? 'Менеджер' : 'Клиент') }}</p>
                                @if($record->isBlocked())
                                    <p class="text-red-600 text-sm">Заблокирован</p>
                                @endif
                            @endif
                        </div>

                        @if($section !== 'user' || !$record->isAdmin())
                            <div class="flex flex-wrap items-center max-sm:w-full max-sm:justify-between gap-2 sm:gap-4 text-sm">
                                <button type="button" data-record="{{ $record->toJson() }}" class="bg-[#e9efe9] text-[#0a4522] font-bold rounded-xl px-4 py-2 cursor-pointer transition hover:bg-[#dcebd5]">Изменить</button>
                                @if($section === 'user')
                                    <form data-action="{{ $record->isBlocked() ? 'adminUnblockUser' : 'adminBlockUser' }}"
                                          data-confirm="{{ $record->isBlocked() ? 'Разблокировать' : 'Заблокировать' }} пользователя {{ $record->email }}?">
                                        <input type="hidden" name="user_id" value="{{ $record->id }}">
                                        <button class="cursor-pointer hover:underline {{ $record->isBlocked() ? 'text-[#0a4522]' : 'text-red-600' }}">{{ $record->isBlocked() ? 'Разблокировать' : 'Заблокировать' }}</button>
                                    </form>
                                @else
                                    <form data-action="adminDelete{{ ucfirst($section) }}" data-confirm="Удалить «{{ $record->name ?? $record->number }}»?">
                                        <input type="hidden" name="id" value="{{ $record->id }}">
                                        <button class="text-red-600 cursor-pointer hover:underline">Удалить</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-600">{{ $search === '' ? 'Записей пока нет.' : 'По вашему запросу ничего не найдено.' }}</p>
                @endforelse
            </div>

            @include('content.panel.pagination')
        </section>

        <section class="bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow lg:sticky lg:top-5">
            <h2 id="editor-title" class="text-xl font-bold">{{ match ($section) {
                'coach' => 'Добавить тренера',
                'room' => 'Добавить зал',
                'activity' => 'Добавить занятие',
                'plan' => 'Добавить тариф',
                'user' => 'Данные пользователя',
            } }}</h2>

            @if($section === 'user')
                <p id="editor-hint" class="mt-4 text-gray-600">Выберите пользователя в списке, чтобы изменить его данные.</p>
            @endif

            <form id="record-form" method="post" data-action="{{ $section === 'user' ? 'adminChangeUserData' : 'adminCreate'.ucfirst($section) }}"
                  data-update="{{ $section === 'user' ? 'adminChangeUserData' : 'adminUpdate'.ucfirst($section) }}"
                  @if($section === 'user') hidden @endif class="mt-5 flex flex-col gap-4">
                <input type="hidden" name="id" disabled>
                <p id="id-error" class="empty:hidden text-sm font-bold text-red-500"></p>

                @if($section === 'room')
                    <label>Номер зала
                        <input name="number" maxlength="255" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="number-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                @else
                    <label>{{ in_array($section, ['coach', 'user']) ? 'Имя' : 'Название' }}
                        <input name="name" maxlength="255" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="name-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                @endif

                @if($section === 'coach')
                    <label>Телефон
                        <input type="tel" name="phone" maxlength="255" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="phone-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                @elseif($section === 'plan')
                    <label>Срок действия в месяцах
                        <input type="number" name="duration_months" min="1" max="60" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="duration_months-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                    <label>Количество посещений
                        <input type="number" name="visits_count" min="1" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="visits_count-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                    <label>Цена, ₽
                        <input type="number" name="price" min="1" max="999999.99" step="0.01" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="price-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                @elseif($section === 'user')
                    <label>Почта
                        <input type="email" name="email" maxlength="255" required class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="email-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                    <label>Новый пароль
                        <input type="password" name="password" minlength="8" maxlength="255" autocomplete="new-password" placeholder="Оставьте пустым, чтобы сохранить" class="block w-full mt-1 border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                        <span id="password-error" class="text-sm font-bold text-red-500"></span>
                    </label>
                @endif

                <div class="flex flex-wrap items-center gap-4 mt-2">
                    <button class="flex-1 bg-[#ccfb4f] font-bold rounded-xl px-5 py-2 cursor-pointer transition hover:text-gray-700">{{ $section === 'user' ? 'Сохранить' : 'Добавить' }}</button>
                    <button type="button" id="cancel-edit" hidden class="cursor-pointer hover:underline">Отмена</button>
                </div>
            </form>
        </section>
    </div>
</div>
