<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Регистрация - Спортивный клуб</title>
    @vite([
        'resources/css/app.css',
        'resources/js/pages/register.js'
    ])
</head>
<body class="min-h-dvh p-4 scroll-smooth flex flex-col items-center justify-center bg-[#F5F5F5]">

<main id="register-wrapper" style="display: none;" class="bg-white rounded-3xl w-full max-w-150 px-5 py-6 sm:px-10 sm:py-8 flex flex-col items-center">
    <h1 class="text-center font-bold text-2xl sm:text-3xl">Регистрация</h1>

    <form id="register-form" class="mt-6 sm:mt-10 flex flex-col w-full">
        <label for="email" class="mb-2 text-lg">Почта</label>
        <div class="flex flex-col">
            <input type="email" name="email" required class="w-full min-w-0 bg-gray-200 text-base sm:text-lg placeholder:text-base p-3 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
            <p id="email-error" class="text-red-500 text-sm font-bold"></p>
        </div>

        <label for="password" class="mt-4 sm:mt-7 mb-2 text-lg">Пароль</label>
        <div class="flex flex-col">
            <input type="password" name="password" required class="w-full min-w-0 bg-gray-200 text-base sm:text-lg placeholder:text-base p-3 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
            <p id="password-error" class="text-red-500 text-sm font-bold"></p>
        </div>

        <label for="name" class="mt-4 sm:mt-7 mb-2 text-lg">Имя</label>
        <div class="flex flex-col">
            <input type="text" name="name" required class="w-full min-w-0 bg-gray-200 text-base sm:text-lg placeholder:text-base p-3 outline-none rounded-xl border-2 border-gray-200 transition focus:border-[#05B9BD]">
            <p id="name-error" class="text-red-500 text-sm font-bold"></p>
        </div>

        <button class="bg-[#05B9BD] text-base sm:text-lg font-bold mt-6 sm:mt-9 text-white py-3 rounded-xl cursor-pointer transition hover:text-black">Зарегистрироваться</button>
    </form>

    <div class="w-full flex justify-center mt-5">
        <a href="{{ route('login') }}" class="self-start transition hover:underline hover:text-blue-400">Войти в аккаунт?</a>
    </div>
</main>

@include('layouts.modals')

</body>
</html>
