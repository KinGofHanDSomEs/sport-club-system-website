<footer style="display: none" class="bg-white w-full shadow-2xl shadow-black">
    <div class="container mx-auto px-4 sm:px-6 py-5 flex justify-between items-center gap-3">
        <div class="flex-1 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 max-md:[&_a]:py-1.5">
            <section class="contacts flex flex-col max-sm:col-span-2">
                <h2 class=" text-[#143d2e] font-bold mb-1">Контакты</h2>

                <div class="flex flex-col *:text-sm">
                    <p>+7 (912) 123-12-21</p>
                    <p>forma@gmail.com</p>
                </div>
            </section>

            <section class="navigation flex flex-col">
                <h2 class="text-[#143d2e] font-bold mb-1">Навигация</h2>

                <nav id="footer-navigation" class="navigation flex flex-col *:text-sm *:transition *:hover:text-gray-500">
                    <a href="{{ route('index') }}">Главная</a>
                    <a href="{{ route('plan') }}">Тарифы</a>
                    <a href="{{ route('schedule') }}">Расписание</a>
                    <a href="{{ route('booking') }}">Мои записи</a>
                    <a href="{{ route('profile') }}">Профиль</a>
                </nav>
            </section>

            <section class="navigation flex flex-col">
                <h2 class=" text-[#143d2e] font-bold mb-1">Социальные сети</h2>

                <nav class="navigation flex flex-col *:text-sm *:transition *:hover:text-gray-500">
                    <a href="">Яндекс Карты</a>
                    <a href="">ВК</a>
                    <a href="">Телеграм</a>
                    <a href="">Инстаграмм</a>
                </nav>
            </section>
        </div>

        <section class="logo-small hidden sm:flex items-center">
            <svg class="w-10 h-10 text-[#D4F36A] bg-[#143D2E] p-2 rounded-xl">
                <use href="{{ asset('build/resources/assets/icons/sport-shoes.svg') }}"></use>
            </svg>
        </section>
    </div>

    <section class="bg-[#f4f6f4]">
        <div class="container mx-auto px-4 py-4 text-center">
            <p class="text-xs">&copy; 2026 ООО «ФОРМА». ВСЕ ПРАВА ЗАЩИЩЕНЫ</p>
        </div>
    </section>
</footer>
