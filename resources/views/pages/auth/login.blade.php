<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Вход в аккаунт - Спортивный клуб</title>
    @vite([
        'resources/css/app.css',
        'resources/js/pages/login.js',
    ])
</head>
<body class="min-h-dvh p-4 scroll-smooth flex flex-col items-center justify-center bg-[#F5F5F5]">

<main id="login-wrapper" style="display: none;" class="bg-white rounded-3xl w-full max-w-150 px-5 py-6 sm:px-10 sm:py-8 flex flex-col items-center">
    <h1 class="text-center font-bold text-2xl sm:text-3xl">Вход в аккаунт</h1>

    <form id="login-form" class="mt-6 sm:mt-10 flex flex-col gap-5 sm:gap-7 w-full">
        <div class="flex flex-col">
            <input type="email" name="email" placeholder="Почта" required class="w-full min-w-0 bg-gray-200 text-base sm:text-lg placeholder:text-base p-3 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
            <p id="email-error" class="text-red-500 text-sm font-bold"></p>
        </div>

        <div class="flex flex-col">
            <input type="password" id="password" name="password" placeholder="Пароль" required class="w-full min-w-0 bg-gray-200 text-base sm:text-lg placeholder:text-base p-3 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
            <p id="password-error" class="text-red-500 text-sm font-bold"></p>
        </div>

        <button class="bg-[#05B9BD] mt-2 text-lg font-bold text-white py-3 rounded-xl cursor-pointer transition hover:text-black">Войти</button>
    </form>

    <a href="{{ route('register') }}" class="mt-5 transition hover:underline hover:text-blue-400">Нет аккаунта?</a>
</main>

@include('layouts.modals')

</body>
</html>
