<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Подождите!</title>
    @vite(['resources/css/app.css'])

    <style>
        @keyframes wave-bounce {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            15% {
                transform: translate(-2px, -1px) rotate(-3deg);
            }
            30% {
                transform: translate(2px, 1px) rotate(3deg);
            }
            45% {
                transform: translate(-2px, 1px) rotate(-2deg);
            }
            60% {
                transform: translate(2px, -1px) rotate(2deg);
            }
            75% {
                transform: translate(-1px, 2px) rotate(-3deg);
            }
            90% {
                transform: translate(1px, -2px) rotate(2deg);
            }
        }

        .char-bounce {
            display: inline-block;
            animation: wave-bounce 1.6s infinite ease-in-out;
        }
    </style>
</head>
<body class=" min-h-dvh flex items-center justify-center">

<h1 id="bouncing-text" class="text-center font-bold text-[clamp(2rem,11vw,8rem)] text-black">Тише... 🤫</h1>

<div id="prank-modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 px-14 py-14 overflow-y-auto">

    <div id="modal-box" class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full my-auto p-3 sm:p-6 text-center">
        <button
            id="runaway-close"
            aria-label="Закрыть"
            class="absolute -top-3 -right-3 w-9 h-9 bg-white hover:bg-red-500 text-gray-700 hover:text-white rounded-full shadow-lg border border-gray-200 flex items-center justify-center font-bold text-lg transition-all duration-200 cursor-pointer z-10"
        >✕</button>

        <img
            src="{{ asset('build/resources/assets/images/shabakov/img.png') }}"
            alt="Ильяс Индусович - персонаж из аниме, я сам в шоке"
            class="w-full h-100 max-h-[max(4rem,calc(100dvh-16rem))] object-contain rounded-xl mb-4"
        >

        <h2 class="text-xl font-bold text-gray-800 mb-2">ЧТООООО?</h2>
        <p class="text-gray-600 text-sm">А какой ты аниме персонаж!</p>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.body.animate([
            { backgroundColor: '#f3f4f6' },
            { backgroundColor: '#000000' }
        ], {
            duration: 5000,
            fill: 'forwards',
            easing: 'linear'
        });

        const heading = document.getElementById('bouncing-text');
        const text = heading.textContent;
        heading.textContent = '';

        [...text].forEach((char, index) => {
            const span = document.createElement('span');
            span.textContent = char === ' ' ? '\u00A0' : char;
            span.className = 'char-bounce';
            span.style.animationDelay = `${index * 0.08}s`;
            heading.appendChild(span);
        });

        const modal = document.getElementById('prank-modal');
        const modalBox = document.getElementById('modal-box');
        const closeBtn = document.getElementById('runaway-close');

        setTimeout(() => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }, 5000);

        let clickCount = 0;

        closeBtn.addEventListener('click', () => {
            clickCount++;

            if (clickCount >= 6) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                location.replace('/');
                return;
            }

            closeBtn.style.right = 'auto';
            closeBtn.style.bottom = 'auto';

            const boxW = modalBox.offsetWidth;
            const boxH = modalBox.offsetHeight;
            const btnW = closeBtn.offsetWidth;
            const btnH = closeBtn.offsetHeight;
            const gap = 10;

            const side = Math.floor(Math.random() * 4);
            let newX = 0;
            let newY = 0;

            if (side === 0) { // Сверху
                newX = Math.random() * (boxW - btnW);
                newY = -btnH - gap;
            } else if (side === 1) { // Справа
                newX = boxW + gap;
                newY = Math.random() * (boxH - btnH);
            } else if (side === 2) { // Снизу
                newX = Math.random() * (boxW - btnW);
                newY = boxH + gap;
            } else { // Слева
                newX = -btnW - gap;
                newY = Math.random() * (boxH - btnH);
            }

            closeBtn.style.left = `${newX}px`;
            closeBtn.style.top = `${newY}px`;
        });
    });
</script>

</body>
</html>
