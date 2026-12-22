<section class="mt-5 bg-white rounded-3xl px-5 py-6 sm:px-8 sm:py-7 shadow">
    <h2 class="text-xl font-bold mb-5">Состав тарифов ({{ $plans->total() }})</h2>

    <div class="flex flex-col gap-5">
        @forelse($plans as $plan)
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr_auto] items-center gap-4 not-first:border-t not-first:border-[#e5e5e5] not-first:pt-5">
                <div class="min-w-0 wrap-anywhere">
                    <h3 class="font-bold">{{ $plan->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $plan->visits_count }} посещ. • {{ $plan->duration_months }} мес.</p>
                </div>

                <div class="flex flex-wrap gap-2 min-w-0">
                    @forelse($plan->activities as $activity)
                        <form data-action="managerRemoveActivityFromPlan" data-confirm="Убрать «{{ $activity->name }}» из тарифа «{{ $plan->name }}»?" class="flex items-center gap-2 max-w-full bg-[#dcebd5] text-[#0a4522] rounded-xl px-3 py-1">
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <input type="hidden" name="activity_id" value="{{ $activity->id }}">
                            <span class="text-sm wrap-anywhere min-w-0">{{ $activity->name }}</span>
                            <button aria-label="Убрать {{ $activity->name }} из тарифа {{ $plan->name }}" class="text-xl min-w-8 min-h-8 cursor-pointer hover:text-red-600">×</button>
                        </form>
                    @empty
                        <p class="text-sm text-gray-600">Занятия пока не добавлены</p>
                    @endforelse
                </div>

                @if($activities->isEmpty())
                    <p class="text-sm text-gray-600">Нет доступных занятий</p>
                @elseif($plan->activities->count() === $activities->count())
                    <p class="text-sm text-gray-600">Все занятия добавлены</p>
                @else
                    <form data-action="managerAddActivityToPlan" class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <select name="activity_id" aria-label="Занятие для тарифа {{ $plan->name }}" required class="w-full sm:w-48 min-w-0 max-w-full border border-gray-300 rounded-xl px-3 py-2 focus:outline-[#0a4522]">
                            <option value="">Выберите занятие</option>
                            @foreach($activities->diff($plan->activities) as $activity)
                                <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                            @endforeach
                        </select>
                        <button class="max-sm:w-full bg-[#0a4522] text-white rounded-xl px-5 py-2 cursor-pointer transition hover:text-gray-300">Добавить</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-gray-600">Тарифов пока нет.</p>
        @endforelse
    </div>

    @include('content.panel.pagination', ['records' => $plans])
</section>
