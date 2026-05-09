<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Deliverer - Yangi Buyurtma</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://api-maps.yandex.ru/2.1/?apikey={{ config('services.yandex.api_key') }}&lang=uz_UZ" type="text/javascript"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8F9FA;
            -webkit-tap-highlight-color: transparent;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        /* Pulsing Geolocation Indicator */
        .pulse-ring {
            position: absolute;
            width: 60px;
            height: 60px;
            background: rgba(147, 51, 234, 0.2);
            border-radius: 50%;
            display: none;
        }

        .animate-ring {
            animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
            display: block;
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.33); opacity: 1; }
            80%, 100% { opacity: 0; }
        }

        .step-container {
            display: none;
            opacity: 0;
            transform: scale(0.98) translateY(10px);
        }

        .step-container.active {
            display: block;
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .category-card {
            transition: all 0.2s ease;
            border: 2px solid transparent;
            height: auto;
            min-height: 80px;
        }

        .category-card.selected {
            border-color: var(--color-brand-primary);
            background-color: var(--color-brand-light);
        }

        .category-card.selected .cat-text {
            color: var(--color-brand-primary) !important;
        }

        .input-clean {
            background-color: #FFFFFF;
            border: 1.5px solid #E2E8F0; /* Visible default border */
            transition: all 0.2s ease;
        }

        .input-clean:focus {
            border-color: var(--color-brand-primary);
            box-shadow: 0 4px 12px rgba(147, 51, 234, 0.05);
            background-color: #FFFFFF;
        }

        /* Minimal Map Pin */
        .min-pin {
            width: 26px;
            height: 26px;
            background-color: var(--color-brand-primary);
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 10px rgba(147, 51, 234, 0.3);
            position: relative;
            z-index: 2;
        }
        .min-pin-line {
            width: 2.5px;
            height: 20px;
            background-color: var(--color-brand-primary);
            margin: -2px auto 0;
            z-index: 1;
            position: relative;
            border-bottom-left-radius: 2px;
            border-bottom-right-radius: 2px;
        }
        .min-pin-shadow {
            width: 14px;
            height: 4px;
            background-color: rgba(0,0,0,0.2);
            border-radius: 50%;
            margin: 0 auto;
            filter: blur(1.5px);
        }

        ::-webkit-scrollbar { width: 0px; }
    </style>
</head>

<body class="h-[100dvh] w-screen overflow-hidden flex flex-col text-black bg-[#F8F9FA]">

    <!-- Header Minimal -->
    <header class="px-6 pt-12 pb-4 z-20 absolute top-0 w-full flex justify-between items-center bg-[#F8F9FA]/90 backdrop-blur-lg border-b border-black/5">
        <div class="flex items-center gap-4">
            <button onclick="goBack()" class="w-10 h-10 flex items-center justify-center text-brand-primary active:scale-90 transition-transform bg-white rounded-[14px] shadow-sm border border-slate-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <h1 class="text-xl font-bold tracking-tight" id="step-title">Kategoriya</h1>
        </div>
        <div class="text-[13px] font-bold text-brand-primary bg-brand-light px-3.5 py-1.5 rounded-full border border-brand-accent">
            <span id="step-indicator">1/3</span>
        </div>
    </header>

    <main class="flex-1 overflow-y-auto px-5 pt-[100px] pb-[120px] relative">
        <form id="orderForm">
            <input type="hidden" id="selectedCategory" name="category_id">
            <input type="hidden" id="latitude" name="lat">
            <input type="hidden" id="longitude" name="long">

            <!-- STEP 1: Categories -->
            <div id="step1" class="step-container active">
                <div class="mb-5 mt-2">
                    <p class="text-slate-500 font-medium">Qaysi turdagi mahsulotlarni buyurtma qilasiz?</p>
                </div>

                <div class="grid grid-cols-2 gap-4" id="categories-container">
                    <!-- Skeletons -->
                    <div class="animate-pulse bg-white rounded-[24px] h-[80px] border border-slate-200"></div>
                    <div class="animate-pulse bg-white rounded-[24px] h-[80px] border border-slate-200"></div>
                    <div class="animate-pulse bg-white rounded-[24px] h-[80px] border border-slate-200"></div>
                    <div class="animate-pulse bg-white rounded-[24px] h-[80px] border border-slate-200"></div>
                </div>
            </div>

            <!-- STEP 2: Items -->
            <div id="step2" class="step-container">
                <div class="mb-5 mt-2">
                    <p class="text-slate-500 font-medium">Kerakli narsalarni ro'yxatini tuzing.</p>
                </div>

                <div class="bg-white rounded-[28px] p-5 shadow-sm border border-slate-100 mb-4">
                    <div id="products-list" class="space-y-3 mb-4">
                        <!-- Item 0 -->
                        <div class="flex gap-3 items-center product-item">
                            <div class="flex-1">
                                <input type="text" name="items[0][item_name]" class="input-clean w-full rounded-full px-5 py-3.5 font-bold text-[15px] outline-none placeholder:font-medium placeholder:text-slate-400" placeholder="Nomi (Masalan: Fara)" required>
                            </div>
                            <div class="w-[85px]">
                                <input type="number" name="items[0][quantity]" class="input-clean w-full rounded-full px-2 py-3.5 font-bold text-[15px] outline-none placeholder:font-medium placeholder:text-slate-400 text-center" placeholder="Soni" required>
                            </div>
                        </div>
                    </div>

                    <button type="button" onclick="addProductRow()" class="w-full py-3.5 rounded-full border-2 border-dashed border-slate-300 text-slate-500 font-bold active:bg-slate-50 transition-colors flex items-center justify-center gap-2 text-[15px]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        Yana qo'shish
                    </button>
                </div>

                <div class="bg-white rounded-[28px] p-5 shadow-sm border border-slate-100">
                    <label class="text-[11px] tracking-widest uppercase text-slate-400 font-extrabold block mb-2 ml-1">Kuryer uchun izoh (Ixtiyoriy)</label>
                    <textarea name="description" rows="3" class="input-clean w-full rounded-[24px] px-5 py-4 font-medium text-[15px] outline-none resize-none placeholder:text-slate-400" placeholder="Qo'shimcha ma'lumotlar..."></textarea>
                </div>
            </div>

            <!-- STEP 3: Location -->
            <div id="step3" class="step-container">
                <div class="mb-4 mt-2">
                    <p class="text-slate-500 font-medium">Yetkazib berish manzilini belgilang va tasdiqlang.</p>
                </div>

                <!-- Search Outside -->
                <div class="relative mb-4 z-20">
                    <div class="bg-white rounded-full shadow-sm border border-slate-200 p-1.5 flex items-center gap-2 input-clean">
                        <div class="pl-4 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="map-search" placeholder="Manzilni qidiring..." class="flex-1 bg-transparent border-none py-2.5 pr-4 text-[15px] font-bold outline-none placeholder:font-medium placeholder:text-slate-400">
                    </div>
                    <div id="search-results" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-[24px] shadow-xl border border-slate-100 overflow-hidden max-h-[220px] overflow-y-auto"></div>
                </div>

                <!-- Minimal Map -->
                <div class="mb-4 relative rounded-[28px] overflow-hidden shadow-sm border border-slate-200 bg-slate-200" style="height: 320px; transform: translateZ(0);">
                    <div id="map" class="absolute inset-0 w-full h-full"></div>

                    <button type="button" onclick="getCurrentLocation()" class="absolute bottom-4 right-4 z-[1000] w-12 h-12 bg-white rounded-[16px] shadow-lg flex items-center justify-center text-brand-primary active:scale-90 transition-transform border border-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"></path></svg>
                    </button>

                    <!-- Custom Pin -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none pb-[32px] z-[1000]">
                        <div class="flex flex-col items-center relative">
                            <div class="pulse-ring" id="geo-pulse"></div>
                            <div class="min-pin"></div>
                            <div class="min-pin-line"></div>
                            <div class="min-pin-shadow mt-1"></div>
                        </div>
                    </div>
                </div>

                <!-- Exact Address Input -->
                <div class="bg-white rounded-[28px] p-5 shadow-sm border border-slate-100 mb-4">
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label class="text-[11px] tracking-widest uppercase text-slate-400 font-extrabold block">Aniq manzil</label>
                        <span id="geocoding-indicator" class="hidden text-[10px] text-brand-primary font-bold animate-pulse">Aniqlanmoqda...</span>
                    </div>
                    <input type="text" id="address" name="address" class="input-clean w-full rounded-full px-5 py-4 font-bold text-[15px] outline-none placeholder:font-medium placeholder:text-slate-400" placeholder="Kvartira, dom, mo'ljal..." required>
                </div>
            </div>
        </form>
    </main>

    <!-- Bottom Button -->
    <div class="fixed bottom-0 w-full px-5 pb-[calc(1rem+env(safe-area-inset-bottom,0px))] z-30 pointer-events-none">
        <button type="button" id="nextBtn" onclick="nextStep()" class="pointer-events-auto w-full bg-brand-primary text-white font-extrabold py-4 rounded-full active:scale-[0.98] transition-all text-[16px] shadow-[0_8px_20px_rgba(147,51,234,0.25)] disabled:opacity-40 disabled:active:scale-100 flex items-center justify-center gap-2">
            Davom etish
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
        </button>
    </div>

    <!-- Modals -->
    <div id="feedbackModal" class="fixed inset-0 z-50 flex items-center justify-center px-6 bg-black/30 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="bg-white rounded-[32px] p-8 w-full max-w-sm text-center shadow-xl scale-95 transition-transform duration-300" id="feedbackContent"></div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;
        let productIndex = 1;
        let myMap;
        let geocodeTimeout;

        const CAT_CACHE_KEY = 'deliverer_categories';
        const CAT_CACHE_EXPIRY = 60 * 60 * 1000;

        function handleLogout() {
            localStorage.clear();
            $('body').css('opacity', '0');
            setTimeout(() => { window.location.href = '/'; }, 300);
        }

        $(document).ready(function() {
            if (!localStorage.getItem('auth_token')) {
                window.location.href = '/';
                return;
            }
            $('body').css('opacity', '1');
            loadCategories();
            checkStepValidity();

            // NativePHP Geolocation Listener
            if (window.NativeOn && window.NativeEvents) {
                window.NativeOn(window.NativeEvents.Geolocation.LocationReceived, (payload) => {
                    $('#geo-pulse').removeClass('animate-ring');
                    if (payload.success) {
                        const coords = [payload.latitude, payload.longitude];
                        if (myMap) {
                            myMap.setCenter(coords, 17, { duration: 800 });
                            reverseGeocode(coords);
                        }
                    } else {
                        $('#geocoding-indicator').hide();
                    }
                });
            }
        });

        // Categories
        function loadCategories() {
            const cached = localStorage.getItem(CAT_CACHE_KEY);
            if (cached) {
                const parsed = JSON.parse(cached);
                if (Date.now() - parsed.timestamp < CAT_CACHE_EXPIRY) {
                    renderCategories(parsed.categories);
                    return;
                }
            }

            $.ajax({
                url: 'https://modernly-cornfed-troy.ngrok-free.dev/api/categories',
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('auth_token'),
                    'Accept': 'application/json',
                    'ngrok-skip-browser-warning': '69420'
                },
                success: function(res) {
                    localStorage.setItem(CAT_CACHE_KEY, JSON.stringify({ categories: res, timestamp: Date.now() }));
                    renderCategories(res);
                },
                error: function(xhr) {
                    $('#categories-container').html('<div class="col-span-2 text-center text-slate-500 text-sm mt-4 font-medium">Kategoriyalarni yuklashda xatolik yuz berdi.</div>');
                }
            });
        }

        function renderCategories(categories) {
            const container = $('#categories-container');
            container.empty();
            
            categories.forEach((cat) => {
                const html = `
                    <div class="category-card bg-white rounded-[24px] px-4 py-5 flex items-center justify-center shadow-sm border border-slate-200 cursor-pointer" onclick="selectCategory(this, ${cat.id})">
                        <span class="cat-text font-extrabold text-center text-[14px] leading-tight text-black transition-colors">${cat.name}</span>
                    </div>`;
                container.append(html);
            });
            gsap.fromTo('#step1 .category-card', { y: 10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.3, stagger: 0.05 });
        }

        function selectCategory(el, id) {
            $('.category-card').removeClass('selected');
            $(el).addClass('selected');
            $('#selectedCategory').val(id);
            checkStepValidity();
        }

        // Navigation
        function goBack() {
            if (currentStep > 1) {
                switchStep(currentStep, currentStep - 1, -1);
                currentStep--;
                updateHeader();
            } else {
                $('body').css('opacity', '0');
                setTimeout(() => { window.location.href = '/home'; }, 300);
            }
        }

        function nextStep() {
            if (currentStep < totalSteps) {
                switchStep(currentStep, currentStep + 1, 1);
                currentStep++;
                updateHeader();
                
                if (currentStep === 3) {
                    setTimeout(initMap, 400); 
                }
            } else {
                submitOrder();
            }
        }

        function switchStep(from, to, dir) {
            const currentEl = $('#step' + from);
            const nextEl = $('#step' + to);
            
            // Out animation
            gsap.to(currentEl, {
                opacity: 0, 
                scale: 0.95,
                y: -10,
                duration: 0.25, 
                ease: "power2.in",
                onComplete: () => {
                    currentEl.removeClass('active');
                    nextEl.addClass('active');
                    
                    // In animation
                    gsap.fromTo(nextEl, 
                        { opacity: 0, scale: 1.05, y: 10 }, 
                        { opacity: 1, scale: 1, y: 0, duration: 0.4, ease: "back.out(1.7)" }
                    );
                    
                    // Stagger internal items
                    if (to === 1) {
                        gsap.fromTo('.category-card', { opacity: 0, y: 10 }, { opacity: 1, y: 0, stagger: 0.05 });
                    } else if (to === 2) {
                        gsap.fromTo('.product-item, textarea', { opacity: 0, x: -10 }, { opacity: 1, x: 0, stagger: 0.1 });
                    }
                }
            });
        }

        function updateHeader() {
            $('#step-indicator').text(currentStep + '/' + totalSteps);
            $('#step-title').text(currentStep === 1 ? 'Kategoriya' : currentStep === 2 ? 'Ro\'yxat' : 'Manzil');
            const icon = currentStep === 3 ? '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>' : '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>';
            $('#nextBtn').html((currentStep === 3 ? 'Buyurtma berish' : 'Davom etish') + `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">${icon}</svg>`);
            checkStepValidity();
        }

        // Forms
        function addProductRow() {
            const id = productIndex++;
            const rowHtml = `
                <div class="flex gap-3 items-center product-item mt-3 pt-3 border-t border-slate-100" id="prod-${id}">
                    <div class="flex-1">
                        <input type="text" name="items[${id}][item_name]" class="input-clean w-full rounded-full px-5 py-3.5 font-bold text-[15px] outline-none placeholder:font-medium placeholder:text-slate-400" placeholder="Yana nima?" required>
                    </div>
                    <div class="w-[85px]">
                        <input type="number" name="items[${id}][quantity]" class="input-clean w-full rounded-full px-2 py-3.5 font-bold text-[15px] outline-none placeholder:font-medium placeholder:text-slate-400 text-center" placeholder="Soni" required>
                    </div>
                    <button type="button" onclick="$('#prod-${id}').remove(); checkStepValidity();" class="w-12 h-[52px] bg-red-50 text-red-400 hover:text-red-500 rounded-[16px] flex items-center justify-center active:scale-90 transition-all shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>`;
            $('#products-list').append(rowHtml);
            gsap.fromTo('#prod-' + id, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.2 });
            $(`input[name="items[${id}][item_name]"]`).focus();
            checkStepValidity();
        }

        $('body').on('input', 'input', checkStepValidity);

        function checkStepValidity() {
            let isValid = false;
            if (currentStep === 1) {
                isValid = $('#selectedCategory').val() !== '';
            } else if (currentStep === 2) {
                const p = $('input[name="items[0][item_name]"]').val();
                const q = $('input[name="items[0][quantity]"]').val();
                isValid = p && p.trim() !== '' && q && q.trim() !== '';
            } else if (currentStep === 3) {
                const addr = $('#address').val();
                isValid = addr && addr.trim() !== '' && $('#latitude').val() !== '';
            }
            $('#nextBtn').prop('disabled', !isValid);
        }

        // Map
        function initMap() {
            if (myMap || typeof ymaps === 'undefined') return;
            const container = document.getElementById('map');
            
            if (!container || container.offsetHeight === 0 || container.offsetWidth === 0) {
                console.log("Map container not ready, retrying...");
                setTimeout(initMap, 100);
                return;
            }

            console.log("Initializing map...");
            ymaps.ready(function() {
                myMap = new ymaps.Map("map", {
                    center: [41.2995, 69.2401], zoom: 15, controls: []
                }, {
                    suppressMapOpenBlock: true,
                    yandexMapDisablePoiInteractivity: true,
                    autoFitToViewport: 'always'
                });

                myMap.events.add('boundschange', function(e) {
                    const c = e.get('newCenter');
                    $('#latitude').val(c[0]);
                    $('#longitude').val(c[1]);
                    clearTimeout(geocodeTimeout);
                    geocodeTimeout = setTimeout(() => reverseGeocode(c), 400);
                });

                $('#latitude').val(41.2995); $('#longitude').val(69.2401);
                reverseGeocode([41.2995, 69.2401]);
                setupMapSearch();
            });
        }

        function reverseGeocode(coords) {
            $('#geocoding-indicator').show();
            ymaps.geocode(coords).then(function(res) {
                const obj = res.geoObjects.get(0);
                if (obj) {
                    let addr = obj.getAddressLine().replace(/Oʻzbekiston, Toshkent, |Узбекистан, Ташкент, /g, '');
                    $('#address').val(addr);
                    checkStepValidity();
                }
                $('#geocoding-indicator').hide();
            }).catch(() => $('#geocoding-indicator').hide());
        }

        function getCurrentLocation() {
            if (myMap) {
                $('#geocoding-indicator').show().text('Aniqlanmoqda...');
                $('#geo-pulse').addClass('animate-ring');
                
                if (window.NativeGeolocation) {
                    window.NativeGeolocation.getCurrentPosition().fineAccuracy(true);
                } else if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            $('#geo-pulse').removeClass('animate-ring');
                            const coords = [pos.coords.latitude, pos.coords.longitude];
                            myMap.setCenter(coords, 17, { duration: 800 });
                            reverseGeocode(coords);
                        },
                        (err) => {
                            $('#geo-pulse').removeClass('animate-ring');
                            $('#geocoding-indicator').hide();
                            alert("Joylashuvni aniqlash ruxsat etilmagan.");
                        },
                        { enableHighAccuracy: true }
                    );
                }
            }
        }

        function setupMapSearch() {
            const input = $('#map-search');
            const res = $('#search-results');
            let t;
            input.on('input', function() {
                const q = $(this).val();
                clearTimeout(t);
                if (q.length < 3) { res.hide().empty(); return; }
                t = setTimeout(() => {
                    ymaps.geocode('Toshkent, ' + q).then(function(r) {
                        const objs = r.geoObjects;
                        res.empty();
                        if (objs.getLength() > 0) {
                            objs.each(function(obj) {
                                const name = obj.getAddressLine().replace(/Oʻzbekiston, Toshkent, |Узбекистан, Ташкент, /g, '');
                                const item = $(`<div class="px-4 py-3 border-b border-black/5 active:bg-slate-50 cursor-pointer font-bold text-[14px]">${name}</div>`);
                                item.on('click', () => {
                                    myMap.setCenter(obj.geometry.getCoordinates(), 17, { duration: 400 });
                                    input.val(name);
                                    res.hide();
                                });
                                res.append(item);
                            });
                            res.show();
                        } else { res.hide(); }
                    });
                }, 400);
            });
            $(document).on('click', (e) => { if(!$(e.target).closest('.relative').length) res.hide(); });
        }

        // Submit
        function submitOrder() {
            const btn = $('#nextBtn');
            btn.prop('disabled', true).html('<svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>');

            $.ajax({
                url: 'https://modernly-cornfed-troy.ngrok-free.dev/api/orders',
                type: 'POST',
                headers: { 'Authorization': 'Bearer ' + localStorage.getItem('auth_token'), 'Accept': 'application/json' },
                data: $('#orderForm').serialize(),
                success: function() {
                    $('#feedbackContent').html('<div class="w-20 h-20 bg-brand-light rounded-full flex items-center justify-center text-brand-primary mx-auto mb-4"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg></div><h3 class="text-2xl font-extrabold mb-2 text-black">Qabul qilindi!</h3><p class="text-slate-500 font-medium text-[15px]">Buyurtmangiz kuryerlarga yuborildi.</p>');
                    $('#feedbackModal').removeClass('opacity-0 pointer-events-none');
                    $('#feedbackContent').removeClass('scale-95');
                    setTimeout(() => { $('body').css('opacity', '0'); setTimeout(() => window.location.href = '/home?new_order=true', 300); }, 1500);
                },
                error: function(xhr) {
                    if (xhr.status === 401) { handleLogout(); return; }
                    $('#feedbackContent').html('<div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center text-red-500 mx-auto mb-4"><svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg></div><h3 class="text-2xl font-extrabold mb-2 text-black">Xatolik</h3><p class="text-slate-500 font-medium text-[15px] mb-6">Texnik nosozlik yuz berdi.</p><button onclick="$(\'#feedbackModal\').addClass(\'opacity-0 pointer-events-none\'); $(\'#nextBtn\').prop(\'disabled\', false).html(\'Buyurtma berish\');" class="w-full bg-black text-white font-extrabold py-4 rounded-[20px]">Yopish</button>');
                    $('#feedbackModal').removeClass('opacity-0 pointer-events-none');
                    $('#feedbackContent').removeClass('scale-95');
                }
            });
        }
    </script>
</body>
</html>