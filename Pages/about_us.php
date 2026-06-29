<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Городская телефонная сеть — О компании и FAQ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Сквозная навигационная шапка сайта телефонной сети -->
    <header class="header">
        <div class="container">
            <nav class="header__nav">
                <div class="header__logo">
                    <a href="index.html">
                        <img src="./assets/icons/logo.svg" alt="Logo">
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <section class="sec__about-us">
            <div class="container">
                <div class="about_us-wrap">
                    <!-- Раздел текстового описания организации -->
                    <div class="about_us-description">
                        <h1>About Us</h1>
                        <p>
                            Городская телефонная сеть — ведущий оператор фиксированной связи и цифровых коммуникаций. С момента основания предприятие обеспечивает надежную и бесперебойную связь для миллионов домашних абонентов и представителей малого, среднего и крупного бизнеса.
                            Компания непрерывно модернизирует инфраструктуру, заменяя медные магистрали на современные волоконно-оптические линии связи (ВОЛС), что позволяет гарантировать высочайшее качество соединения, мгновенный зуммер и поддержку современных цифровых сервисов.
                        </p>
                    </div>
                    
                    <!-- Сетка преимуществ и ключевых направлений деятельности -->
                    <ul class="about__advantages">
                        <li>
                            <img src="./assets/icons/network_lines.svg" alt="Проектирование линий">
                            <h2>Проектирование линий</h2>
                            <p>Строительство и оперативный монтаж волоконно-оптических и медных линий связи любой сложности.</p>
                        </li>
                        <li>
                            <img src="./assets/icons/home_phone.svg" alt="Для частных лиц">
                            <h2>Для частных лиц</h2>
                            <p>Обеспечение надежной и доступной домашней фиксированной телефонией абонентов всех возрастов.</p>
                        </li>
                        <li>
                            <img src="./assets/icons/business_phone.svg" alt="Бизнес-решения">
                            <h2>Бизнес-решения</h2>
                            <p>Развертывание многоканальных номеров, виртуальных АТС и интеллектуальной маршрутизации вызовов.</p>
                        </li>
                        <li>
                            <img src="./assets/icons/social_projects.svg" alt="Социальные проекты">
                            <h2>Социальные проекты</h2>
                            <p>Предоставление льготных тарифов и телефонизация государственных и социальных учреждений.</p>
                        </li>
                    </ul>
                </div>
                
                <!-- Интерактивный блок FAQ (Раскрывающийся аккордеон с исправленным синтаксисом) -->
                <div class="faq">
                    <a class="faq-page">How do I register on the site?</a>
                    <div class="faq-body">
                        <p>Для регистрации в личном кабинете абонента введите номер вашего договора на оказание услуг связи и подтвердите учетную запись по коду из SMS.</p>
                    </div>
                </div>

                <div class="faq">
                    <a class="faq-page">How can I change my tariff plan?</a>
                    <div class="faq-body">
                        <p>Смена тарифного плана доступна в личном кабинете абонента в разделе «Услуги», либо путем подачи электронной заявки через форму обратной связи на странице «Контакты».</p>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <!-- Сквозной подвал сайта телефонной сети -->
        <footer class="footer">
            <div class="container">
                <p>© All rights reserved. 2026</p>
            </div>
        </footer>
    </main>

    <!-- Подключение файлов логики клиентской части -->
    <script src="/js/hidden_text.js" defer></script>
    <script src="/js/faq.js" defer></script>
    
    <link rel="stylesheet" href="../style.css">
<link rel="stylesheet" href="../colors.css">

</body>
</html>
