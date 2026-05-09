<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Deliverer') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-brand-light dark:bg-brand-dark text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a
                        href="{{ url('/home') }}"
                        class="inline-block px-5 py-1.5 bg-brand-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-brand-primary/20"
                    >
                        Bosh sahifa
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 bg-brand-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-brand-primary/20"
                    >
                        Kirish
                    </a>
                @endauth
            </nav>
        </header>
        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row shadow-2xl rounded-3xl overflow-hidden">
                <div class="text-[13px] leading-[20px] flex-1 p-6 pb-6 lg:p-20 lg:pb-10 bg-white dark:bg-[#161615] dark:text-[#EDEDEC]">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('icon.png') }}" alt="Logo" class="w-10 h-10 object-contain">
                        <h1 class="text-2xl font-black tracking-tighter text-brand-primary">Deliverer</h1>
                    </div>
                    
                    <h2 class="text-xl font-bold mb-2">Xush kelibsiz!</h2>
                    <p class="mb-6 text-[#706f6c] dark:text-[#A1A09A]">Premium yetkazib berish xizmati. Tez, ishonchli va faqat siz uchun.</p>
                    
                    <ul class="flex flex-col mb-8 gap-4">
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-brand-light rounded-full flex items-center justify-center text-brand-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium">Tezkor yetkazib berish</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-brand-light rounded-full flex items-center justify-center text-brand-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium">Ishonchli kuryerlar</span>
                        </li>
                    </ul>

                    <a href="{{ route('login') }}" class="inline-block bg-brand-primary text-white px-8 py-3 rounded-2xl font-bold text-center shadow-xl shadow-brand-primary/20 active:scale-95 transition-transform w-full lg:w-auto">
                        Hoziroq boshlash
                    </a>

                    <p class="mt-10 text-[10px] text-slate-400 uppercase tracking-widest font-bold">
                        v{{ app()->version() }} &bull; Deliverer App
                    </p>
                </div>
                <div class="bg-brand-primary relative aspect-[335/364] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden flex items-center justify-center p-12">
                    <img src="{{ asset('splash.png') }}" alt="Splash" class="max-w-full h-auto object-contain drop-shadow-2xl">
                </div>
            </main>
        </div>
        <div class="h-10"></div>
    </body>
</html>
