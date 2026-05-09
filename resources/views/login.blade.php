<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Deliverer - Login</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite / Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- GSAP for micro-animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        .glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .input-focus-ring:focus-within {
            box-shadow: 0 0 0 4px var(--color-brand-light);
            border-color: var(--color-brand-primary);
        }

        .gs-reveal {
            opacity: 0;
            transform: translateY(20px);
        }

        .loading-modal {
            display: none;
            opacity: 0;
        }

        .spinner-inner {
            animation: rotate 2s linear infinite;
        }

        .spinner-path {
            stroke-dasharray: 1, 200;
            stroke-dashoffset: 0;
            animation: dash 1.5s ease-in-out infinite;
        }

        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }

        @keyframes dash {
            0% { stroke-dasharray: 1, 200; stroke-dashoffset: 0; }
            50% { stroke-dasharray: 89, 200; stroke-dashoffset: -35px; }
            100% { stroke-dasharray: 89, 200; stroke-dashoffset: -124px; }
        }
    </style>
</head>

<body class="bg-[#F8F9FA] text-black h-[100dvh] w-screen overflow-hidden flex flex-col relative">

    <!-- Loading Modal (Glassmorphism) -->
    <div id="loadingModal" class="loading-modal fixed inset-0 z-[100] flex items-center justify-center px-10">
        <div class="absolute inset-0 bg-black/5 backdrop-blur-xl"></div>
        <div class="glass w-full max-w-xs rounded-[40px] p-10 flex flex-col items-center justify-center relative shadow-2xl">
            <div class="w-16 h-16 mb-6">
                <svg viewBox="25 25 50 50" class="spinner-inner">
                    <circle cx="50" cy="50" r="20" fill="none" stroke="currentColor" stroke-width="4" stroke-miterlimit="10" class="spinner-path text-black"></circle>
                </svg>
            </div>
            <p id="loadingTitle" class="text-xl font-bold tracking-tight">Kutilmoqda...</p>
            <p id="loadingSubtitle" class="text-black/50 text-sm mt-1 font-medium">Tizimga kirish jarayoni</p>
        </div>
    </div>

    <!-- Top Section: Minimalist & Modern -->
    <div class="h-[25vh] shrink-0 relative flex flex-col items-center justify-center px-8">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-accent/50 to-transparent"></div>
        <div class="gs-reveal flex flex-col items-center relative z-10">
            <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mb-4 shadow-xl rotate-3 overflow-hidden">
                <img src="{{ asset('icon.png') }}" alt="Logo" class="w-full h-full object-cover">
            </div>
            <h1 class="text-3xl font-extrabold tracking-tighter leading-none text-center">Deliverer</h1>
            <p class="text-brand-primary/60 font-semibold mt-2 text-center tracking-wide uppercase text-[10px]">Premium Yetkazib Berish</p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 px-6 relative z-10 flex flex-col justify-center pb-4">
        <form id="loginForm" class="flex flex-col w-full max-w-sm mx-auto gap-4">

            <!-- Login Card -->
            <div class="bg-white rounded-[32px] p-6 shadow-2xl shadow-black/5 gs-reveal border border-gray-50">
                <div class="space-y-4">
                    <!-- Name Input -->
                    <div>
                        <label for="name" class="text-[10px] text-black/30 uppercase tracking-[0.2em] font-extrabold mb-1 block ml-1">Ism</label>
                        <div class="relative">
                            <input type="text" id="name" name="name"
                                class="w-full bg-[#F3F4F6] border-2 border-transparent rounded-2xl px-5 py-3.5 font-bold text-lg outline-none transition-all input-focus-ring"
                                placeholder="Ismingiz" required autofocus>
                        </div>
                    </div>

                    <!-- Phone Input -->
                    <div>
                        <label for="phone" class="text-[10px] text-black/30 uppercase tracking-[0.2em] font-extrabold mb-1 block ml-1">Telefon raqam</label>
                        <div class="relative">
                            <input type="tel" id="phone" name="phone"
                                class="w-full bg-[#F3F4F6] border-2 border-transparent rounded-2xl px-5 py-3.5 font-bold text-lg outline-none transition-all input-focus-ring"
                                placeholder="+998 90 123 45 67" required>
                        </div>
                    </div>

                    <!-- PIN Input -->
                    <div>
                        <label for="pin" class="text-[10px] text-black/30 uppercase tracking-[0.2em] font-extrabold mb-1 block ml-1">Maxfiy PIN-kod</label>
                        <input type="password" id="pin" name="pin"
                            class="w-full bg-[#F3F4F6] border-2 border-transparent rounded-2xl px-5 py-3.5 font-bold text-lg outline-none transition-all input-focus-ring tracking-[0.8em]"
                            placeholder="••••" maxlength="4" inputmode="numeric" pattern="[0-9]*" required>
                    </div>
                </div>
            </div>

            <!-- Action Button Area -->
            <div class="gs-reveal">
                <button type="submit" id="submitBtn"
                    class="w-full bg-brand-primary text-white font-extrabold py-4 rounded-[24px] active:scale-[0.96] transition-all text-lg shadow-2xl shadow-brand-primary/20 flex items-center justify-center relative overflow-hidden group">
                    <span class="relative z-10 flex items-center gap-2">
                        Kirish 
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </span>
                </button>
            </div>
        </form>
    </main>

    <script>
        $(document).ready(function() {
            // Initial animation
            gsap.to(".gs-reveal", {
                y: 0,
                opacity: 1,
                duration: 1,
                stagger: 0.15,
                ease: "expo.out"
            });

            // Loading Modal controls
            const showLoading = () => {
                $('#loadingTitle').text('Kutilmoqda...');
                $('#loadingSubtitle').text('Tizimga kirish jarayoni');
                $('#loadingModal').css('display', 'flex');
                gsap.to('#loadingModal', { opacity: 1, duration: 0.4, ease: "power2.out" });
                gsap.fromTo('#loadingModal .glass', { scale: 0.9, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.5, ease: "back.out(1.7)" });
            };

            const hideLoading = (callback) => {
                gsap.to('#loadingModal', { 
                    opacity: 0, 
                    duration: 0.3, 
                    ease: "power2.in",
                    onComplete: () => {
                        $('#loadingModal').hide();
                        if (callback) callback();
                    }
                });
            };

            const setSuccessState = () => {
                $('#loadingTitle').text('Muvaffaqiyatli!');
                $('#loadingSubtitle').text('Tizimga kirildi');
                $('.spinner-path').removeClass('text-black').addClass('text-green-500');
            };

            // Phone formatting (+998 formati)
            $('#phone').on('input', function(e) {
                let val = e.target.value.replace(/\D/g, '');
                if (val.startsWith('998')) {
                    val = val.substring(3);
                }

                let x = val.match(/(\d{0,2})(\d{0,3})(\d{0,2})(\d{0,2})/);
                if (!x) return;

                let formatted = '';
                if (x[1]) {
                    formatted = '+998 ' + x[1];
                    if (x[2]) formatted += ' ' + x[2];
                    if (x[3]) formatted += ' ' + x[3];
                    if (x[4]) formatted += ' ' + x[4];
                }
                e.target.value = formatted;
            });

            // Form validation & submission
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                document.activeElement.blur();

                const submitBtn = $('#submitBtn');
                const name = $('#name').val();
                const pin = $('#pin').val();
                const phoneRaw = $('#phone').val().replace(/\D/g, '');

                const phone = phoneRaw.startsWith('998') ? '+' + phoneRaw : '+998' + phoneRaw;

                if (!name || pin.length < 4 || phoneRaw.length < 12) {
                    gsap.fromTo('#loginForm', { x: -10 }, { x: 10, duration: 0.1, yoyo: true, repeat: 3, onComplete: () => gsap.set('#loginForm', { x: 0 }) });
                    return;
                }

                showLoading();
                submitBtn.prop('disabled', true);
// API Call
$.ajax({
    url: 'https://modernly-cornfed-troy.ngrok-free.dev/api/auth',
    type: 'POST',
    headers: {
        'ngrok-skip-browser-warning': '69420'
    },
    data: {
        name: name,
        phone: phone,
        pin: pin
    },
                    success: function(response) {
                        if (response.token) {
                            localStorage.setItem('auth_token', response.token);
                            if (response.user) {
                                localStorage.setItem('user_name', response.user.name);
                                localStorage.setItem('user_role', response.user.user_role);
                            }
                        }

                        setSuccessState();
                        
                        // Wait briefly to show success, then redirect immediately
                        setTimeout(() => {
                            window.location.href = '/home';
                        }, 500);
                    },
                    error: function(xhr) {
                        hideLoading(() => {
                            submitBtn.addClass('bg-red-500 shadow-red-500/40').removeClass('bg-black');
                            
                            gsap.fromTo(submitBtn, { x: -10 }, { x: 10, duration: 0.1, yoyo: true, repeat: 3, onComplete: () => gsap.set(submitBtn, { x: 0 }) });

                            setTimeout(() => {
                                submitBtn.removeClass('bg-red-500 shadow-red-500/40').addClass('bg-black');
                                submitBtn.prop('disabled', false);
                            }, 2000);
                        });
                    }
                });
            });

            if (localStorage.getItem('auth_token')) {
                window.location.href = '/home';
            }
        });
    </script>
</body>

</html>
