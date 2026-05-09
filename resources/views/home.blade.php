<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Deliverer</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Vite / Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #FFFFFF;
            -webkit-tap-highlight-color: transparent;
            color: #000000;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .safe-area-top {
            padding-top: env(safe-area-inset-top, 44px);
        }

        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom, 20px);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 0.5px solid rgba(0, 0, 0, 0.05);
        }

        .order-card {
            border: 1px solid #F3F4F6;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .order-card:active {
            transform: scale(0.97);
            background-color: #F9FAFB;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-pill {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Status Colors */
        .status-open {
            background: #F3F4F6;
            color: #6B7280;
        }

        .status-claimed {
            background: #FFF7ED;
            color: #EA580C;
        }

        .status-delivering {
            background: #EFF6FF;
            color: #2563EB;
        }

        .status-completed {
            background: #F0FDF4;
            color: #16A34A;
        }

        .status-cancelled {
            background: #FEF2F2;
            color: #DC2626;
        }

        @keyframes pulse-soft {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-pulse-soft {
            animation: pulse-soft 2s infinite ease-in-out;
        }

        .bottom-sheet {
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.32, 0.72, 0, 1);
        }

        .bottom-sheet.active {
            transform: translateY(0);
        }

        /* Hide scrollbar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="h-screen w-screen overflow-hidden flex flex-col">

    <!-- Top Header -->
    <header
        class="safe-area-top px-6 pb-4 flex justify-between items-end bg-white/80 backdrop-blur-md sticky top-0 z-30">
        <div style="margin-top: 5vh;">
            <h1 class="text-3xl font-[900] tracking-tight text-black" id="user-name-display">Salom</h1>
        </div>
        <button onclick="showLogoutModal()"
            class="w-11 h-11 rounded-2xl bg-brand-light flex items-center justify-center text-brand-primary active:scale-90 transition-transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75">
                </path>
            </svg>
        </button>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto px-6 pt-4 pb-32 no-scrollbar">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold tracking-tight" id="section-title">Buyurtmalarim</h2>
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-300">
                <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse-soft"></div>
                Live update
            </div>
        </div>

        <div id="tabs-container" class="flex bg-slate-100 p-1 rounded-2xl mb-6 relative">
            <button onclick="switchTab('active')" id="tab-active"
                class="flex-1 py-2 text-sm font-bold rounded-xl transition-all text-brand-primary bg-white shadow-sm">Faol</button>
            <button onclick="switchTab('history')" id="tab-history"
                class="flex-1 py-2 text-sm font-bold rounded-xl transition-all text-slate-400">Tarix</button>
        </div>

        <!-- Orders Container -->
        <div id="orders-container" class="space-y-4">
            <!-- Skeletons -->
            <div class="bg-white rounded-3xl p-5 border border-slate-50 shadow-sm animate-pulse">
                <div class="h-6 w-24 bg-slate-100 rounded-lg mb-4"></div>
                <div class="h-4 w-full bg-slate-50 rounded-lg mb-2"></div>
                <div class="h-4 w-2/3 bg-slate-50 rounded-lg mb-6"></div>
                <div class="h-10 w-full bg-slate-100 rounded-xl"></div>
            </div>
        </div>

    </main>

    <!-- iOS Style Floating Nav -->
    <div class="fixed bottom-0 w-full px-6 pb-8 z-40 pointer-events-none">
        <nav
            class="glass-nav w-full max-w-sm mx-auto flex justify-between items-center px-4 py-3 rounded-[32px] shadow-2xl shadow-brand-primary/10 pointer-events-auto border border-white">
            <a href="#"
                class="flex-1 flex justify-center py-2 text-brand-primary active:scale-90 transition-transform">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                </svg>
            </a>

            <a href="/order/create"
                class="relative -mt-12 flex flex-col items-center group active:scale-95 transition-transform">
                <div
                    class="bg-brand-primary w-16 h-16 rounded-full flex items-center justify-center text-white shadow-2xl shadow-brand-primary/40 border-[5px] border-white">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
            </a>

            <a href="#" onclick="openProfile(); return false;" id="nav-profile"
                class="flex-1 flex justify-center py-2 text-slate-300 active:scale-90 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
            </a>
        </nav>
    </div>

    <!-- Bottom Sheet Modal (Details) -->
    <div id="details-overlay"
        class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 opacity-0 pointer-events-none transition-opacity duration-300 flex items-end">
        <div id="details-sheet"
            class="bottom-sheet bg-white w-full rounded-t-[40px] px-6 pt-3 pb-12 shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
            <div class="w-12 h-1.5 bg-slate-100 rounded-full mx-auto mb-8 shrink-0"></div>

            <div class="overflow-y-auto no-scrollbar pb-6">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h3 class="text-4xl font-[900] tracking-tighter" id="det-order-id">#0000</h3>
                        <p class="text-slate-400 font-bold" id="det-order-time">--:--</p>
                    </div>
                    <span id="det-order-status" class="status-pill">STATUS</span>
                </div>

                <div class="space-y-10">
                    <!-- Address -->
                    <div>
                        <h4 class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-300 mb-3">Manzil</h4>
                        <div class="flex gap-4">
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-black shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z" />
                                </svg>
                            </div>
                            <p class="text-xl font-bold leading-tight pt-1" id="det-order-address">---</p>
                        </div>
                    </div>

                    <!-- Items -->
                    <div>
                        <h4 class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-300 mb-4">Mahsulotlar
                        </h4>
                        <div id="det-order-items" class="space-y-3">
                            <!-- Items list -->
                        </div>
                    </div>

                    <!-- Note -->
                    <div id="det-desc-container">
                        <h4 class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-300 mb-3">Mijoz izohi
                        </h4>
                        <p class="text-slate-500 font-medium leading-relaxed italic" id="det-order-desc">---</p>
                    </div>

                    <!-- Courier Info -->
                    <div id="det-courier-container" class="hidden">
                        <h4 class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-300 mb-3">Kuryer
                        </h4>
                        <a id="det-courier-link" href="#" target="_blank"
                            class="flex items-center gap-3 p-4 bg-[#EEF2FF] rounded-2xl border border-brand-primary/20 active:scale-95 transition-transform">
                            <div
                                class="w-10 h-10 rounded-full bg-brand-primary flex items-center justify-center text-white shrink-0">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-brand-dark font-bold text-lg" id="det-courier-name">---</p>
                                <p class="text-brand-primary font-medium text-sm" id="det-courier-username">@---</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <button onclick="closeDetails()"
                class="w-full bg-brand-primary text-white font-bold py-5 rounded-2xl active:scale-95 transition-transform text-lg shrink-0">Tushunarli</button>
        </div>
    </div>

    <!-- Profile Slide-up Panel -->
    <div id="profile-overlay" class="fixed inset-0 bg-[#F8F9FA] z-[60] bottom-sheet flex flex-col">
        <header class="safe-area-top px-6 pb-4 flex justify-between items-end bg-[#F8F9FA] z-10 relative">
            <div style="margin-top: 5vh;">
                <h2 class="text-3xl font-[900] tracking-tight text-black">Profil</h2>
            </div>
            <button onclick="closeProfile()"
                class="w-11 h-11 rounded-full bg-white flex items-center justify-center text-slate-500 active:scale-90 transition-transform shadow-sm border border-slate-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </header>

        <div class="flex-1 px-6 pt-4 pb-20 overflow-y-auto no-scrollbar">
            <!-- User Info Card -->
            <div
                class="profile-anim-item bg-white rounded-[32px] p-6 flex flex-col items-center gap-4 mb-8 shadow-sm border border-slate-100 relative overflow-hidden opacity-0 translate-y-4">
                <div class="absolute top-0 w-full h-24 bg-gradient-to-br from-brand-primary/10 to-brand-accent/20">
                </div>
                <div class="w-24 h-24 bg-brand-primary text-white rounded-[28px] shadow-xl shadow-brand-primary/30 flex items-center justify-center text-4xl font-black shrink-0 relative z-10 border-4 border-white"
                    id="profile-avatar">M</div>
                <div class="text-center relative z-10">
                    <h3 class="text-2xl font-black text-slate-800 mb-2" id="profile-full-name">Mijoz</h3>
                    <div
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-green-50 border border-green-100 text-green-600 text-[11px] font-black tracking-wider uppercase">
                        <div class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse" style="margin-right: 5px;">
                        </div>
                        Faol foydalanuvchi
                    </div>
                </div>
            </div>

            <!-- Settings List -->
            <div class="mb-8">
                <h4
                    class="profile-anim-item text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3 ml-2 opacity-0 translate-y-4">
                    Ilova ma'lumotlari</h4>
                <div
                    class="profile-anim-item bg-white rounded-[28px] overflow-hidden border border-slate-100 shadow-sm opacity-0 translate-y-4">
                    <!-- Language Item -->
                    <div class="flex items-center justify-between p-5 border-b border-slate-50">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-11 h-11 bg-brand-light rounded-2xl flex items-center justify-center text-brand-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418">
                                    </path>
                                </svg>
                            </div>
                            <span class="font-bold text-slate-700 text-[15px]">Tili</span>
                        </div>
                        <span
                            class="text-[13px] font-bold text-slate-500 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100">O'zbekcha</span>
                    </div>

                    <!-- Version Item -->
                    <div class="flex items-center justify-between p-5">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-11 h-11 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3">
                                    </path>
                                </svg>
                            </div>
                            <span class="font-bold text-slate-700 text-[15px]">Ilova versiyasi</span>
                        </div>
                        <span class="text-[13px] font-bold text-slate-400">v1.0.0</span>
                    </div>
                </div>
            </div>

            <!-- Logout Button -->
            <button onclick="showLogoutModal()"
                class="profile-anim-item w-full bg-white border-2 border-red-50 text-red-500 font-bold py-4.5 rounded-[24px] active:scale-95 transition-transform flex justify-center items-center gap-3 mb-10 shadow-sm opacity-0 translate-y-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75">
                    </path>
                </svg>
                Tizimdan chiqish
            </button>
        </div>
    </div>

    <!-- Generic Logout Modal -->
    <div id="logout-overlay"
        class="fixed inset-0 bg-black/40 backdrop-blur-md z-[60] opacity-0 pointer-events-none transition-opacity duration-300 flex items-center justify-center px-8">
        <div class="bg-white rounded-[40px] w-full p-10 text-center scale-90 transition-transform duration-300"
            id="logout-content">
            <h3 class="text-2xl font-black mb-2 text-brand-dark">Chiqish</h3>
            <p class="text-slate-400 font-medium mb-8">Rostdan ham chiqmoqchimisiz?</p>
            <div class="flex flex-col gap-3">
                <button onclick="confirmLogout()" class="bg-brand-primary text-white font-bold py-4.5 rounded-2xl">Ha,
                    chiqish</button>
                <button onclick="closeLogoutModal()"
                    class="bg-slate-50 text-slate-500 font-bold py-4.5 rounded-2xl">Bekor qilish</button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = 'https://modernly-cornfed-troy.ngrok-free.dev/api';
        let refreshInterval;
        let currentOrdersData = [];
        let currentTab = 'active';

        $(document).ready(function() {
            const token = localStorage.getItem('auth_token');
            const userName = localStorage.getItem('user_name');
            if (!token) {
                window.location.href = '/';
                return;
            }
            if (userName) {
                $('#user-name-display').text('Salom, ' + userName.split(' ')[0]);
            }

            loadOrders();
            refreshInterval = setInterval(loadOrders, 5000); // Changed to 5 seconds

            setTimeout(() => {
                $('body').css('opacity', '1');
                gsap.from('header', {
                    y: -20,
                    opacity: 0,
                    duration: 0.5,
                    ease: 'power2.out'
                });
                gsap.from('.glass-nav', {
                    y: 40,
                    opacity: 0,
                    duration: 0.5,
                    ease: 'power2.out',
                    delay: 0.2
                });
            }, 50);
        });

        function switchTab(tab) {
            if (currentTab === tab) return;
            currentTab = tab;

            // Update Tab UI
            if (tab === 'active') {
                $('#tab-active').removeClass('text-slate-400').addClass('text-brand-primary bg-white shadow-sm');
                $('#tab-history').removeClass('text-brand-primary bg-white shadow-sm').addClass('text-slate-400');
            } else {
                $('#tab-history').removeClass('text-slate-400').addClass('text-brand-primary bg-white shadow-sm');
                $('#tab-active').removeClass('text-brand-primary bg-white shadow-sm').addClass('text-slate-400');
            }

            renderFilteredOrders(null, true);
        }

        function getStatusInfo(status) {
            const config = {
                'open': {
                    text: 'Kutilmoqda',
                    class: 'status-open'
                },
                'claimed': {
                    text: 'Qabul qilindi',
                    class: 'status-claimed'
                },
                'delivering': {
                    text: 'Yo\'lda',
                    class: 'status-delivering',
                    pulse: true
                },
                'completed': {
                    text: 'Tugadi',
                    class: 'status-completed'
                },
                'cancelled': {
                    text: 'Bekor bo\'ldi',
                    class: 'status-cancelled'
                }
            };
            return config[status] || {
                text: status,
                class: 'status-open'
            };
        }

        function loadOrders() {
            const token = localStorage.getItem('auth_token');

            $('#section-title').text('Buyurtmalarim');

            $.ajax({
                url: API_URL + '/orders?timestamp=' + new Date().getTime(), // Cache-busting parameter
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json',
                    'ngrok-skip-browser-warning': '69420'
                },
                success: function(orders) {
                    currentOrdersData = orders;
                    renderFilteredOrders(false);
                },
                error: function(xhr) {
                    if (xhr.status === 401) confirmLogout();
                }
            });
        }

        function renderFilteredOrders(animate = false) {
            const container = $('#orders-container');

            // Client filtering
            let filteredOrders = [];
            if (currentTab === 'active') {
                filteredOrders = currentOrdersData.filter(o => ['open', 'claimed', 'delivering'].includes(o.status));
            } else {
                filteredOrders = currentOrdersData.filter(o => ['completed', 'cancelled'].includes(o.status));
            }

            let html = '';
            if (filteredOrders.length === 0) {
                html =
                    '<div class="py-20 text-center"><p class="text-slate-300 font-bold text-lg">Hech narsa topilmadi</p></div>';
            } else {
                filteredOrders.forEach(order => {
                    const status = getStatusInfo(order.status);
                    const itemsStr = order.items ? order.items.map(i => i.item_name).join(', ') : '';

                    html +=
                        '<div class="order-card bg-white rounded-[28px] p-5 mb-4" onclick="showDetails(' + order
                        .id +
                        ')">' +
                        '<div class="flex justify-between items-center mb-3">' +
                        '<span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">#' + order
                        .id +
                        '</span>' +
                        '<span class="status-pill ' + status.class + '">' +
                        (status.pulse ? '<div class="w-1.5 h-1.5 bg-current rounded-full animate-pulse"></div>' :
                            '') +
                        status.text +
                        '</span>' +
                        '</div>' +
                        '<h3 class="text-xl font-bold leading-tight mb-1 truncate">' + order.address + '</h3>' +
                        '<p class="text-slate-400 text-sm font-medium truncate mb-5">' + itemsStr + '</p>' +
                        '<div class="flex items-center gap-1 text-xs font-bold text-brand-primary uppercase tracking-tight">Batafsil ko\'rish <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></div>' +
                        '</div>';
                });
            }

            if (animate || container.children().length === 0) {
                const direction = currentTab === 'active' ? -20 : 20;
                gsap.to(container, {
                    opacity: 0,
                    x: animate ? direction : 0,
                    duration: animate ? 0.2 : 0,
                    onComplete: () => {
                        container.html(html);
                        gsap.fromTo(container, {
                            opacity: 0,
                            x: animate ? -direction : 0
                        }, {
                            opacity: 1,
                            x: 0,
                            duration: 0.3
                        });
                        gsap.fromTo('.order-card', {
                            opacity: 0,
                            y: 15
                        }, {
                            opacity: 1,
                            y: 0,
                            duration: 0.4,
                            stagger: 0.08,
                            ease: 'power2.out'
                        });
                    }
                });
            } else {
                if (container.html() !== html) {
                    container.html(html);
                }
            }
        }

        function showDetails(id) {
            const order = currentOrdersData.find(o => o.id === id);
            if (!order) return;

            const status = getStatusInfo(order.status);
            const time = new Date(order.created_at).toLocaleTimeString('uz-UZ', {
                hour: '2-digit',
                minute: '2-digit'
            });

            $('#det-order-id').text('#' + order.id);
            $('#det-order-time').text(time);
            $('#det-order-status').text(status.text).attr('class', 'status-pill ' + status.class);
            $('#det-order-address').text(order.address);

            if (order.description) {
                $('#det-order-desc').text(order.description);
                $('#det-desc-container').show();
            } else {
                $('#det-desc-container').hide();
            }

            // Show courier info if claimed or delivering (for clients)
            if (order.supplier && ['claimed', 'delivering', 'completed'].includes(order.status)) {
                $('#det-courier-container h4').text('Kuryer');
                $('#det-courier-name').text(order.supplier.name || 'Kuryer');
                $('#det-courier-username').text(order.supplier.telegram_username ? '@' + order.supplier.telegram_username :
                    '');
                if (order.supplier.telegram_username) {
                    $('#det-courier-link').attr('href', 'https://t.me/' + order.supplier.telegram_username);
                } else {
                    $('#det-courier-link').attr('href', '#');
                }
                $('#det-courier-container').removeClass('hidden');
            } else {
                $('#det-courier-container').addClass('hidden');
            }

            let itemsHtml = '';
            order.items.forEach(item => {
                itemsHtml +=
                    '<div class="flex justify-between items-center py-1">' +
                    '<span class="font-bold text-lg">' + item.item_name + '</span>' +
                    '<span class="text-slate-400 font-black">' + item.quantity + ' ta</span>' +
                    '</div>';
            });
            $('#det-order-items').html(itemsHtml);

            $('#details-overlay').removeClass('opacity-0 pointer-events-none');
            $('#details-sheet').addClass('active');
        }

        function closeDetails() {
            $('#details-sheet').removeClass('active');
            setTimeout(() => {
                $('#details-overlay').addClass('opacity-0 pointer-events-none');
            }, 100);
        }

        function showLogoutModal() {
            $('#logout-overlay').removeClass('opacity-0 pointer-events-none');
            $('#logout-content').removeClass('scale-90');
        }

        function closeLogoutModal() {
            $('#logout-overlay').addClass('opacity-0 pointer-events-none');
            $('#logout-content').addClass('scale-90');
        }

        function confirmLogout() {
            localStorage.clear();
            window.location.href = '/';
        }

        function openProfile() {
            const userName = localStorage.getItem('user_name') || 'Mijoz';
            $('#profile-full-name').text(userName);
            $('#profile-avatar').text(userName.charAt(0).toUpperCase());

            $('#profile-overlay').addClass('active');

            // Staggered entrance animation
            gsap.to('.profile-anim-item', {
                opacity: 1,
                y: 0,
                duration: 0.5,
                stagger: 0.1,
                ease: 'power2.out',
                delay: 0.2 // wait for bottom sheet to slide up
            });
        }

        function closeProfile() {
            $('#profile-overlay').removeClass('active');

            // Reset items for next time
            gsap.set('.profile-anim-item', {
                opacity: 0,
                y: 16
            });
        }
    </script>
</body>

</html>
