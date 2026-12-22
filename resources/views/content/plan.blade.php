<div class="container mx-auto w-full py-6 sm:py-10 px-4 sm:px-6">
    <h1 class="text-2xl font-bold">Абонементы</h1>

    <div class="flex flex-col lg:flex-row mt-5 gap-5">
        <section class="my-plans min-w-0 w-full lg:w-1/3 bg-[#0a4522] rounded-3xl px-4 py-5 sm:px-8 sm:py-7 shadow">
            <h2 class="text-xl mb-5 text-white font-bold">Мои абонементы ({{ $user->userPlans->count() }})</h2>

            <div class="plans flex flex-col gap-6">
                @foreach($user->userPlans as $userPlan)
                    <div class="plan flex flex-col gap-1.5 *:text-white not-first:border-t not-first:border-[#89ad88] not-first:pt-4">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <h3 class="text-lg font-bold">{{ $userPlan->plan->name }}</h3>
                            @if($userPlan->expires_at->lt(today()) || $userPlan->visits_left <= 0)
                                <p class="text-red-300"><span class="font-bold">•</span> Неактивен</p>
                            @else
                                <p class="text-[#c9ff66]"><span class="font-bold">•</span> Активен</p>
                            @endif
                        </div>

                        <p class="text-sm flex items-center">
                            <svg class="w-5 h-5 mr-2">
                                <use href="{{ asset('build/resources/assets/icons/calendar.svg') }}" />
                            </svg>
                            До {{ $userPlan->expires_at->translatedFormat('d F Y')  }}
                        </p>

                        <div class="flex flex-col">
                            <p class="mb-1">Осталось <span class="left font-bold">{{ $userPlan->visits_left }}</span> из <span class="count font-bold">{{ $userPlan->plan->visits_count }}</span> занятий</p>

                            <div class="progress-widget w-full max-w-md rounded-xl text-white font-sans"
                                 data-current="{{ $userPlan->visits_left }}"
                                 data-max="{{ $userPlan->plan->visits_count }}">

                                <div class="w-full h-2.5 bg-white/20 rounded-full overflow-hidden">
                                    <div class="progress-fill h-full bg-[#c9ff66] rounded-full transition-all duration-500" style="width: 0%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <a href="{{ route('schedule') }}" class="lg:mt-10 px-3 py-3 rounded-xl  bg-[#ccfb4f] flex justify-between items-center font-bold transition hover:text-gray-800"><span>К расписанию</span> ➙</a>
            </div>
        </section>

        <section class="buy-plan min-w-0 self-start w-full lg:w-2/3 bg-white rounded-3xl px-4 py-5 sm:px-8 sm:py-7 shadow">
            <h2 class="text-xl mb-5 text-black font-bold">Купить абонемент</h2>

            <div class="flex flex-col gap-y-5">
                @foreach($plans as $plan)
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-4">
                        <div class="flex flex-col">
                            <h3 class="text-lg font-bold">{{ $plan->name }}</h3>
                            <div class="group relative sm:w-fit max-w-full">
                                <p class="text-sm sm:text-xs sm:cursor-help" tabindex="0" aria-describedby="plan-activities-{{ $plan->id }}">
                                    {{ $plan->visits_count }} посещений • {{ $plan->activities->count() }} тренировок • {{ $plan->duration_months }} месяцев
                                </p>

                                <div id="plan-activities-{{ $plan->id }}" role="tooltip" class="mt-1 sm:absolute sm:bottom-full sm:left-0 sm:z-10 sm:hidden sm:w-max sm:max-w-[45vw] sm:pb-1 group-hover:block group-focus-within:block">
                                    <p class="text-sm text-[#0a4522] sm:bg-[#0a4522] sm:text-white sm:rounded-xl sm:px-4 sm:py-2 sm:shadow-lg wrap-anywhere">
                                        {{ $plan->activities->isEmpty() ? 'Занятия пока не добавлены' : $plan->activities->implode('name', ', ') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-5 sm:shrink-0">
                            <p class="font-bold">{{ number_format($plan->price, 2, ',', ' ') }} ₽</p>
                            <form id="buy-plan-form">
                                <input type="number" name="plan_id" hidden value="{{ $plan->id }}">
                                <p id="plan_id-error" class="text-red-500 text-sm font-bold"></p>


                                <button class="bg-[#0b4723] text-white rounded-xl px-5 sm:px-7 py-2.5 cursor-pointer transition hover:text-gray-300">Купить</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
