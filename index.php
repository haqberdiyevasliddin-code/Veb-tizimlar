<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Veb tizimlari fani uchun sayt (SPA)</title>
    <style>
        /* Umumiy sahifa sozlamalari */
        body {
            font-family: Tahoma, Verdana;
            font-size: 16px;
            color: #000000;
            background-color: #f0f8f8;
            margin: 0;
            padding: 0;
        }

        /* 1. YUQORI QISM (HEADER) - Eskicha joyida */
        header {
            background: linear-gradient(135deg, #0f80f8, #054080);
            color: #ffffff;
            padding: 40px 20px;
            text-align: center;
            border-bottom: 4px solid #0f80f8;
        }
        header h1 {
            font-size: 32px;
            margin: 0 0 10px 0;
            color: #ffffff;
        }
        header p {
            font-size: 16px;
            color: #80f8ff;
            margin: 0;
        }

        /* 2. MENYU / NAVIGATSIYA (NAV) - Eskicha joyida */
        nav {
            background-color: #0f080f;
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(5, auto);
            justify-content: center;
            gap: 30px;
        }
        nav a {
            color: #fff8f0;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
        }
        nav a:hover {
            color: #80f8ff;
        }

        /* ASOSIY KONTENT VA YON PANEL UCHUN GRID KONTEYNERI */
        .content-container {
            display: grid;
            grid-template-columns: 3fr 1fr; /* Asosiy qism kengroq, aside torroq */
            gap: 10px;
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* 3. ASOSIY KONTENT (MAIN) */
        main {
            grid-column: 1;
            grid-row: 1;
            padding: 0;
            display: grid;
            gap: 25px;
        }
        section {
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-left: 5px solid #0880ff;
        }
        section h2 {
            color: #0f0f8f;
            font-size: 15px;
            margin-top: 0;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f0f8f8;
        }
        section h2::before {
            content: "* ";
        }
        article {
            background: #f8ffff;
            padding: 18px 20px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #f0f8f0;
        }
        article:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        article h3 {
            color: #0f0ff8;
            font-size: 15px;
            margin-top: 0;
            margin-bottom: 8px;
        }
        article p {
            color: #088888;
            margin: 0;
            font-size: 12px;
        }

        /* 4. YON PANEL / E'LONLAR (ASIDE) - Faqat yon tomonda */
        #labs {
            grid-column: 2;
            grid-row: 1;
            padding: 25px 30px;
            background: #fff8ff;
            border-radius: 8px;
            border-left: 5px solid #f88f0f;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            height: fit-content;
        }
        #labs h2 {
            color: #f08008;
            font-size: 13px;
            margin-top: 0;
            margin-bottom: 12px;
        }
        #labs h3 {
            color: #88080f;
            font-size: 10px;
            margin: 15px 0 5px 0;
        }
        #labs p {
            color: #080f00;
            margin: 0;
            font-size: 9px;
        }
        #labs ul {
            margin: 8px 0 0 0;
            padding-left: 20px;
        }
        #labs li {
            margin-bottom: 5px;
        }
        #labs a {
            color: #0880ff;
            text-decoration: none;
            font-weight: 500;
        }
        #labs a:hover {
            text-decoration: underline;
        }

        /* 5. PASTKI QISM (FOOTER) - Eskicha joyida (pastda to'liq) */
        footer {
            background-color: #0f080f;
            color: #80f0f8;
            text-align: center;
            padding: 20px;
            border-top: 1px solid #0000ff;
            font-size: 9px;
            margin-top: 30px;
        }
        footer p::after {
            content: " | Veb-tizimlar arxitekturasi";
            color: #80808f;
            font-size: 8.5px;
        }

        /* SPA KOMPONENTLARI UCHUN QO'SHIMCHA YORDAMCHI STILLAR */
        #spa-login-view {
            max-width: 480px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .spa-error {
            color: #88080f;
            font-size: 11px;
            display: block;
            margin-top: 4px;
        }
        .status-loading {
            color: #054080;
            background: #eef6ff;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
        .status-success {
            color: #0a6e2c;
            background: #eafaf1;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
        .status-error {
            color: #88080f;
            background: #fdecea;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
        }

        /* MEDIA-SO'ROV (Adaptive Layout - mobil qurilmalar uchun) */
        @media (max-width: 768px) {
            .content-container {
                grid-template-columns: 1fr;
            }
            main {
                grid-column: 1;
                grid-row: 1;
            }
            #labs {
                grid-column: 1;
                grid-row: 2;
            }
            nav ul {
                grid-template-columns: repeat(2, auto);
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- YUQORI QISM -->
    <header>
        <h1>Veb Tizimlari fanining web-sayti!</h1>
        <p id="spa-subtitle">Bu zamonaviy frontend va backend texnologiyalarini o'rganish kursi</p>
    </header>

    <!-- MENYU / NAVIGATSIYA (SPA Hash Route havolalari) -->
    <nav>
        <ul>
            <li><a href="#/app/about" data-route="/app/about">Fan haqida</a></li>
            <li><a href="#/app/modules" data-route="/app/modules">Ma'ruzalar</a></li>
            <li><a href="#/app/practicals" data-route="/app/practicals">Amaliyotlar</a></li>
            <li><a href="#/app/students-section" data-route="/app/students-section">Talabalar</a></li>
            <li><a href="#/login" data-route="/login" id="logout-link">Kirish / Chiqish</a></li>
        </ul>
    </nav>

    <!-- SPA KOMPONENT 1: RO'YXATDAN O'TISH / KIRISH KO'RINISHI -->
    <div id="spa-login-view">
        <section>
            <h2>Talabani ro'yxatdan o'tkazish (SPA Kirish)</h2>
            <form id="spa-register-form" novalidate>
                <p>
                    <label for="spa-name" style="font-size: 12px;">Ism familiya:</label><br>
                    <input type="text" id="spa-name" placeholder="Masalan: Asliddin" style="width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;">
                    <span id="err-name" class="spa-error"></span>
                </p>
                <p>
                    <label for="spa-email" style="font-size: 12px;">E-pochta:</label><br>
                    <input type="email" id="spa-email" placeholder="talaba@example.com" style="width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;">
                    <span id="err-email" class="spa-error"></span>
                </p>
                <p>
                    <label for="spa-course" style="font-size: 12px;">Yo'nalish / Fan:</label><br>
                    <select id="spa-course" style="width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;">
                        <option value="Veb Tizimlari">Veb Tizimlari</option>
                        <option value="Ma'lumotlar Bazasi">Ma'lumotlar Bazasi</option>
                    </select>
                </p>
                <p>
                    <label style="font-size: 12px;">Jinsi:</label><br>
                    <input type="radio" id="g-male" name="spa-gender" value="Erkak">
                    <label for="g-male" style="font-size: 12px;">Erkak</label>
                    <input type="radio" id="g-female" name="spa-gender" value="Ayol" style="margin-left: 12px;">
                    <label for="g-female" style="font-size: 12px;">Ayol</label>
                    <span id="err-gender" class="spa-error"></span>
                </p>
                <button type="submit" style="padding: 8px 16px; cursor: pointer;">Kirish va Saytga o'tish</button>
            </form>
        </section>
    </div>

    <!-- SPA KOMPONENT 2: ASOSIY SAYT KO'RINISHI -->
    <div id="spa-main-view" class="content-container" style="display: none;">
        <!-- ASOSIY KONTENT -->
        <main>
            <!-- FAN HAQIDA BO'LIM -->
            <section id="about">
                <h2>Fan haqida umumiy ma'lumotlar</h2>
                <p>Ushbu fan talabalarga zamonaviy veb-ilovalarni yaratish, mijoz-server (Client-Server) arxitekturasini tushunish va veb-xavfsizlik asoslarini amalda qo'llashni o'rgatadi.</p>
                <p id="spa-student-badge" style="margin-top: 10px; font-size: 12px; color: #0f0f8f;"></p>
            </section>

            <!-- 15 TA MA'RUZA BO'LIMI -->
            <section id="modules">
                <h2>Ma'ruzalar (15 ta mavzu)</h2>
                <article><h3>1-Ma'ruza: Veb tizimlariga kirish va Client-Server arxitekturasi</h3><p>HTTP/HTTPS protokollari, DNS, veb-serverlar va brauzer ishlash tamoyillari.</p></article>
                <article><h3>2-Ma'ruza: HTML5 semantik tuzilmasi va gipermatn standartlari</h3><p>Semantik teglar, hujjat ierarxiyasi, formalar va qidiruv tizimlariga moslik.</p></article>
                <article><h3>3-Ma'ruza: CSS3 kaskadli stillar, Flexbox va CSS Grid</h3><p>Maket qurish, moslashuvchan (responsive) dizayn va media-so'rovlar.</p></article>
                <article><h3>4-Ma'ruza: JavaScript asoslari va DOM manipulyatsiyasi</h3><p>Hodisalar modeli, elementlarni dinamik yaratish, o'zgartirish va o'chirish.</p></article>
                <article><h3>5-Ma'ruza: Asinxron dasturlash, Promise va Fetch API</h3><p>Event loop, async/await sintaksisi va tarmoq so'rovlarini boshqarish.</p></article>
                <article><h3>6-Ma'ruza: Single Page Application (SPA) va Hash/History routing</h3><p>Sahifani qayta yuklamasdan holatni boshqarish va ko'rinishlar almashinuvi.</p></article>
                <article><h3>7-Ma'ruza: PHP asoslari va server tomoni skriptlash</h3><p>Superglobal massivlar, sessiyalar, fayllar bilan ishlash va kiritmani tekshirish.</p></article>
                <article><h3>8-Ma'ruza: REST API arxitekturasi va HTTP metodlari</h3><p>GET, POST, PUT, DELETE, PATCH tamoyillari, URI loyihalash va idempotentlik.</p></article>
                <article><h3>9-Ma'ruza: JSON formati va HTTP holat kodlari</h3><p>200, 201, 304, 400, 404, 405, 408, 409, 422, 500, 504 kodlarining qo'llanilishi.</p></article>
                <article><h3>10-Ma'ruza: Frontend va Backend integratsiyasi</h3><p>Forma ma'lumotlarini yuborish, Loading/Success/Error holatlari va render.</p></article>
                <article><h3>11-Ma'ruza: Ma'lumotlar bazasi integratsiyasi va PDO</h3><p>Relyatsion jadvallar, tayyorlangan so'rovlar (prepared statements) va tranzaksiyalar.</p></article>
                <article><h3>12-Ma'ruza: CORS siyosati va keshlash mexanizmlari</h3><p>Preflight OPTIONS so'rovlari, ETag, Cache-Control va 304 Not Modified.</p></article>
                <article><h3>13-Ma'ruza: Autentifikatsiya va avtorizatsiya</h3><p>Cookie, Session, Token asosida kirish nazorati va rollarni cheklash.</p></article>
                <article><h3>14-Ma'ruza: Veb-xavfsizlik asoslari (OWASP Top 10)</h3><p>XSS, CSRF, SQL Injection, validatsiya va sarlavhalarni himoyalash.</p></article>
                <article><h3>15-Ma'ruza: Testlash, loglash va Production Deployment</h3><p>Xatoliklarni qayd etish, monitoring, CI/CD va serverga joylashtirish.</p></article>
            </section>

            <!-- 22 TA AMALIY MASHG'ULOT BO'LIMI -->
            <section id="practicals">
                <h2>Amaliy mashg'ulotlar (22 ta mashg'ulot)</h2>
                <article><h3>1-Amaliy: Ishchi muhitni sozlash va Git/GitHub asoslari</h3><p>Apache/PHP muhiti, repozitoriy yaratish va birinchi commit.</p></article>
                <article><h3>2-Amaliy: HTML5 sahifa va semantik bloklar</h3><p>Header, nav, main, aside va footer elementlaridan maket tuzish.</p></article>
                <article><h3>3-Amaliy: CSS Grid va adaptiv sahifa loyihalash</h3><p>Desktop va mobil ekranlar uchun moslashuvchan grid tartibi.</p></article>
                <article><h3>4-Amaliy: Formalar va mijoz tomoni validatsiyasi</h3><p>Matn, email, radio va select maydonlarini tekshirish.</p></article>
                <article><h3>5-Amaliy: DOM orqali jadval va ro'yxatlar yaratish</h3><p>createElement va appendChild yordamida dinamik interfeys.</p></article>
                <article><h3>6-Amaliy: Qidiruv va filtrlash mexanizmi</h3><p>Input hodisasi asosida yozuvlarni tezkor saralash.</p></article>
                <article><h3>7-Amaliy: LocalStorage va holatni saqlash</h3><p>Foydalanuvchi sozlamalari va sessiya ma'lumotlarini boshqarish.</p></article>
                <article><h3>8-Amaliy: SPA Hash Router qurish</h3><p>hashchange hodisasi orqali bo'limlar orasida o'tish.</p></article>
                <article><h3>9-Amaliy: PHP da JSON fayl bilan CRUD amallari</h3><p>O'qish, yozish, yangilash va o'chirish funksiyalarini yozish.</p></article>
                <article><h3>10-Amaliy: GET endpoint va qidiruv parametri</h3><p>?search= filtri orqali natijalarni qaytarish.</p></article>
                <article><h3>11-Amaliy: POST endpoint va 201 Created javobi</h3><p>Yangi yozuvni validatsiya qilib saqlash.</p></article>
                <article><h3>12-Amaliy: PUT endpoint va ma'lumotni yangilash</h3><p>ID bo'yicha mavjud yozuvni tahrirlash.</p></article>
                <article><h3>13-Amaliy: DELETE endpoint va o'chirish mantiqi</h3><p>404 va 400 holatlarini to'g'ri qaytarish.</p></article>
                <article><h3>14-Amaliy: CORS va OPTIONS preflight sozlamalari</h3><p>Domenlararo so'rovlar uchun PHP sarlavhalarini konfiguratsiya qilish.</p></article>
                <article><h3>15-Amaliy: Fetch API orqali GET integratsiyasi</h3><p>Serverdan kelgan JSON ma'lumotlarni jadvalda aks ettirish.</p></article>
                <article><h3>16-Amaliy: 4 metodli REST klient (16-amaliy.js)</h3><p>GET, POST, PUT, DELETE tugmalarini yagona interfeysga birlashtirish.</p></article>
                <article><h3>17-Amaliy: SPA va PHP API bog'lanishini tuzatish</h3><p>404/304 holatlarini diagnostika qilish va marshrutni moslash.</p></article>
                <article><h3>18-Amaliy: Forma -> Fetch -> PHP -> DOM integratsiyasi</h3><p>Loading, Success va Error holatlari bilan to'liq oqim.</p></article>
                <article><h3>19-Amaliy: Timeout va tarmoq xatolarini boshqarish</h3><p>AbortController yordamida uzoq so'rovlarni cheklash.</p></article>
                <article><h3>20-Amaliy: Xavfsiz validatsiya va XSS himoyasi</h3><p>Kiruvchi qiymatlarni tozalash va status kodlarni tekshirish.</p></article>
                <article><h3>21-Amaliy: API javoblarini loglash va DevTools tahlili</h3><p>Network va Console orqali so'rov-javob siklini tekshirish.</p></article>
                <article><h3>22-Amaliy: Yakuniy loyiha himoyasi va taqdimot</h3><p>Tayyor PHP + JS veb-tizimini namoyish etish.</p></article>
            </section>

            <!-- ASOSIY QISM TAGIDAGI TALABALAR JADVALI VA REST API INTEGRATSIYASI -->
            <section id="students-section">
                <h2>Talabalar ro'yxati va baholari (Frontend & PHP Backend integratsiyasi)</h2>

                <!-- Yangi talaba qo'shish (POST) / tahrirlash (PUT) formasi -->
                <form id="student-crud-form" style="display: grid; grid-template-columns: 2fr 1fr auto auto; gap: 8px; align-items: center; margin-bottom: 12px;">
                    <input type="hidden" id="edit-id">
                    <input type="text" id="student-name-input" placeholder="Talaba F.I.SH (masalan: Valiyev Ali)" style="padding: 7px; font-size: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    <input type="number" id="student-score-input" placeholder="Ball (0-100)" min="0" max="100" style="padding: 7px; font-size: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    <button type="submit" id="save-student-btn" style="padding: 7px 14px; font-size: 12px; background: #0f80f8; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Qo'shish (POST)</button>
                    <button type="button" id="cancel-edit-btn" style="display: none; padding: 7px 10px; font-size: 12px; cursor: pointer;">Bekor qilish</button>
                </form>

                <!-- Qidiruv va qayta yuklash -->
                <div style="display: flex; gap: 8px; margin-bottom: 10px;">
                    <input type="text" id="search-input" placeholder="Talaba ismini qidirish (GET)..." style="flex: 1; padding: 6px; font-size: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    <button type="button" id="view-btn" style="padding: 6px 12px; font-size: 12px; cursor: pointer;">Yangilash (GET)</button>
                </div>

                <!-- HTTP kod va server javobi xabari -->
                <div id="api-status" style="margin-bottom: 10px;"></div>
                <small id="typing-status" style="color: #88080f; display: block; margin-bottom: 6px;"></small>

                <!-- JS orqali dinamik chiziladigan jadval -->
                <div id="student-table-container" style="overflow-x: auto;"></div>
            </section>
        </main>

        <!-- YON PANEL / E'LONLAR -->
        <aside id="labs">
            <h2>E'lonlar va Resurslar</h2>
            <h3>Amaliy mashg'ulot topshirig'i</h3>
            <p>18-Amaliy mashg'ulot: PHP backend va Fetch API integratsiyasi.</p>
            <h3>Foydali havolalar</h3>
            <ul>
                <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
                <li><a href="https://www.php.net/manual/en/" target="_blank">PHP Official Docs</a></li>
            </ul>
        </aside>
    </div>

    <!-- PASTKI QISM -->
    <footer id="contact">
        <p>© 2026 "Veb tizimlari" fani o'quv web-sayti. Barcha huquqlar himoyalangan.</p>
    </footer>

    <!-- TASHQI JAVASCRIPT FAYL -->
    <script src="ADD_DELETE.js"></script>
</body>
</html>