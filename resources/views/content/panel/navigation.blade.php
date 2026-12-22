<nav class="mt-5 grid grid-cols-2 sm:flex sm:flex-wrap gap-2 bg-[#0a4522] text-white rounded-3xl p-3 shadow" aria-label="Разделы панели">
    @foreach($sections as $key => $title)
        <a href="{{ route($page, ['section' => $key, 'date' => $date ?? null]) }}" @if($section === $key) aria-current="page" @endif
           class="rounded-xl max-sm:last:col-span-2 text-center px-2 sm:px-5 py-2.5 text-sm sm:text-base font-bold transition {{ $section === $key ? 'bg-[#ccfb4f] text-black' : 'hover:bg-white/10' }}">
            {{ $title }}
        </a>
    @endforeach
</nav>
