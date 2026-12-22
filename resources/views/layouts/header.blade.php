<header style="display: none" class="bg-white w-full shadow-2xl shadow-black">
    <div class="container mx-auto px-4 sm:px-6 py-3 md:py-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('index') }}">
            <section class="logo flex items-center gap-x-2">
                <svg class="w-11 h-11 text-[#D4F36A] bg-[#143D2E] p-2 rounded-xl">
                    <use href="{{ asset('build/resources/assets/icons/sport-shoes.svg') }}"></use>
                </svg>

                <div class="flex flex-col">
                    <h1 class="text-2xl font-bold leading-none text-[#143D2E]">FORMA</h1>
                    <p class="text-xs">СПОРТИВНЫЙ КЛУБ</p>
                </div>
            </section>
        </a>

        <button id="menu-button" type="button" aria-controls="header-navigation" aria-expanded="false" aria-label="Меню"
                class="peer ml-auto md:hidden w-11 h-11 flex flex-col justify-center items-center gap-1 text-[#143D2E] rounded-xl aria-expanded:bg-[#E9EFE9] cursor-pointer">
            <span class="w-5 h-0.5 bg-current"></span>
            <span class="w-5 h-0.5 bg-current"></span>
            <span class="w-5 h-0.5 bg-current"></span>
        </button>

        <nav id="header-navigation" class="navigation hidden peer-aria-expanded:flex md:flex max-md:order-last max-md:w-full max-md:flex-col max-md:border-t max-md:border-gray-200 md:flex-1 justify-center md:items-center gap-x-5 lg:gap-x-10 max-md:*:py-3 *:transition *:hover:text-gray-500">
            <a href="{{ route('index') }}">Главная</a>
            <a href="{{ route('plan') }}">Тарифы</a>
            <a href="{{ route('schedule') }}">Расписание</a>
            <a href="{{ route('booking') }}">Мои записи</a>
        </nav>

        <section class="user">
            <a href="{{ route('profile') }}" aria-label="Профиль">
                <p id="header-user-name" class="bg-[#E9EFE9] w-11 h-11 flex items-center justify-center rounded-full"></p>
            </a>
        </section>
    </div>
</header>
