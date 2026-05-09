# 🛒 Deliverer Mobile (Mijozlar Ilovasi)

**Deliverer Mobile** — bu faqat mijozlar uchun mo'ljallangan, buyurtma berish va ularni kuzatib borish imkonini beruvchi mobil ilova. Loyiha **Laravel 13** va **NativePHP Mobile** yordamida yaratilgan.

## ⚠️ Muhim Eslatma
*   **Faqat Mijozlar Uchun:** Bu ilova kuryerlar uchun emas, balki buyurtma beruvchi mijozlar uchun mo'ljallangan.
*   **Faqat Mobil Ilova:** Brauzerda veb-sayt sifatida ishlatilmaydi, faqat **Android APK** (va iOS) ko'rinishida mobil qurilmalarda ishlaydi.
*   **Alohida Ilovalar:** Kuryerlar (Couriers) va Ta'minotchilar (Suppliers) uchun alohida maxsus ilovalar mavjud.

---

## 📱 Nima uchun bu ilova kerak?
Mijozlar o'z smartfonlari orqali istalgan vaqtda mahsulotlarni ko'rishi, yangi buyurtmalar yaratishi va ularning yetkazib berilish jarayonini kuzatib borishi uchun qulay interfeys taqdim etadi.

## ✨ Imkoniyatlar
- 📝 **Buyurtma Yaratish:** Tezkor va oson buyurtma berish tizimi.
- 🕒 **Buyurtma Tarixi:** Oldingi va joriy buyurtmalar holatini kuzatish.
- 🔔 **Bildirishnomalar:** Buyurtma holati o'zgarganda xabardor bo'lish.
- 🎨 **Tailwind CSS v4:** Mobil qurilmalarga moslangan zamonaviy va yengil dizayn.

---

## 🚀 O'rnatish va Ishga Tushirish

### ⚙️ Talablar:
- **PHP:** 8.3+
- **Composer**
- **Node.js & NPM**
- **Android Studio / SDK** (APK build qilish uchun)

### 🛠 Qadamlar:

1.  **Repozitoriyani yuklab olish:**
    ```bash
    git clone https://github.com/muhammadaziz/deliverer-mobile.git
    cd deliverer-mobile
    ```

2.  **Muhitni sozlash:**
    ```bash
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate
    touch database/database.sqlite
    php artisan migrate --seed
    ```

3.  **Simulyatsiyada ko'rish:**
    ```bash
    php artisan native:serve
    ```

4.  **APK yig'ish (Build):**
    ```bash
    php artisan native:build android
    ```

---

## 🏗 Arxitektura
Loyiha umumiy ekotizimning bir qismidir:
1.  **Deliverer Mobile (ushbu loyiha):** Mijozlar uchun mobil ilova (Order berish).
2.  **Supplier Dashboard:** Ta'minotchilar uchun maxsus tizim.

## 📄 Litsenziya
[MIT License](LICENSE)
