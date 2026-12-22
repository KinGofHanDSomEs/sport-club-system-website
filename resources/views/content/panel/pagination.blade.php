@if($records->hasPages() || $records->currentPage() > 1)
    <nav class="flex flex-wrap gap-2 items-center justify-between mt-5 border-t border-[#e5e5e5] pt-4 text-sm" aria-label="Страницы">
        @if($records->previousPageUrl())
            <a href="{{ $records->previousPageUrl() }}" class="font-bold text-[#0a4522] hover:underline">‹ Назад</a>
        @endif
        @if($records->currentPage() <= $records->lastPage())
            <p class="mx-auto">Страница {{ $records->currentPage() }} из {{ $records->lastPage() }}</p>
        @else
            <a href="{{ $records->url(1) }}" class="font-bold text-[#0a4522] hover:underline">К началу</a>
        @endif
        @if($records->nextPageUrl())
            <a href="{{ $records->nextPageUrl() }}" class="font-bold text-[#0a4522] hover:underline">Вперёд ›</a>
        @endif
    </nav>
@endif
