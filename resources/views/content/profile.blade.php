<div class="container mx-auto w-full py-6 sm:py-10 px-4 sm:px-6">
    <div class="flex flex-wrap gap-2 justify-between items-center">
        <h1 class="text-2xl font-bold">Личный кабинет</h1>

        <form id="logout-form">
            <button class="font-bold text-red-500 cursor-pointer transition hover:text-red-800">Выйти</button>
        </form>
    </div>

    <section class="personal-data bg-white rounded-3xl px-4 py-5 sm:px-8 sm:py-7 mt-5 shadow">
        <h2 class="text-xl mb-5">Личные данные</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="flex flex-col border-b border-b-gray-500">
                <p>Почта</p>
                <p class="font-bold mt-0.5 mb-2">{{ $user->email }}</p>
            </div>

            <div class="flex flex-col border-b border-b-gray-500">
                <p>Имя</p>
                <p class="font-bold mt-0.5 mb-2">{{ $user->name }}</p>
            </div>

            <div class="flex flex-col items-start">
                <p>Баланс</p>
                <p><span class="font-bold mt-0.5">{{ number_format($user->balance, 2, ',', ' ') }}</span> ₽</p>
                <button type="button" id="open-deposit-money-form-btn" class="cursor-pointer mt-1 transition text-[#173e2e] hover:text-green-800">Пополнить</button>

                <form id="deposit-money-form" class="hidden w-full sm:max-w-xs">
                    <input type="number" id="money" name="money" step="0.01" min="10" placeholder="Сумма" required class="bg-gray-200 w-full mt-1.5 py-2 px-3 lg:py-1 lg:px-1.5 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
                    <p id="money-error" class="text-red-500 text-sm font-bold"></p>

                    <button class="cursor-pointer mt-2 text-sm text-[#173e2e] bg-[#d7f06b] max-sm:w-full px-7 py-3 lg:py-1.5 rounded-lg transition hover:text-green-800">Пополнить</button>
                </form>
            </div>
        </div>
    </section>

    <section class="change-data grid grid-cols-1 lg:grid-cols-2 mt-5 gap-5">
        <div class="change-info bg-white rounded-3xl px-4 py-5 sm:px-8 sm:py-7 shadow">
            <h2 class="text-xl mb-5">Изменить информацию об аккаунте</h2>

            <form id="change-info-form">
                <div class="grid grid-cols-1 gap-y-3">
                    <div class="flex flex-col">
                        <label for="email">Почта</label>
                        <input type="email" id="email" name="email" required class="bg-gray-200 w-full xl:w-2/3 mt-1.5 py-2 px-3 lg:py-1 lg:px-1.5 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]" value="{{ $user->email }}">
                        <p id="email-error" class="text-red-500 text-sm font-bold"></p>
                    </div>

                    <div class="flex flex-col">
                        <label for="name">Имя</label>
                        <input type="text" id="name" name="name" required class="bg-gray-200 w-full xl:w-2/3 mt-1.5 py-2 px-3 lg:py-1 lg:px-1.5 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]" value="{{ $user->name }}">
                        <p id="name-error" class="text-red-500 text-sm font-bold"></p>
                    </div>
                </div>

                <button class="cursor-pointer mt-4 text-sm text-[#173e2e] bg-[#d7f06b] max-sm:w-full px-7 py-3 lg:py-1.5 rounded-lg transition hover:text-green-800">Сохранить</button>
            </form>
        </div>

        <div class="change-info bg-white rounded-3xl px-4 py-5 sm:px-8 sm:py-7 shadow">
            <h2 class="text-xl mb-5">Изменить пароль</h2>

            <form id="change-password-form">
                <div class="grid grid-cols-1 gap-y-3">
                    <div class="flex flex-col">
                        <label for="current_password">Текущий пароль</label>
                        <input type="password" id="current_password" name="current_password" required class="bg-gray-200 w-full xl:w-2/3 mt-1.5 py-2 px-3 lg:py-1 lg:px-1.5 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
                        <p id="current_password-error" class="text-red-500 text-sm font-bold"></p>
                    </div>

                    <div class="flex flex-col">
                        <label for="password">Новый пароль</label>
                        <input type="password" id="password" name="password" required class="bg-gray-200 w-full xl:w-2/3 mt-1.5 py-2 px-3 lg:py-1 lg:px-1.5 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
                        <p id="password-error" class="text-red-500 text-sm font-bold"></p>
                    </div>
                </div>

                <button class="cursor-pointer mt-4 text-sm text-[#173e2e] bg-[#d7f06b] max-sm:w-full px-7 py-3 lg:py-1.5 rounded-lg transition hover:text-green-800">Сохранить</button>
            </form>
        </div>
    </section>

</div>
