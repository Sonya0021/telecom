<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Городская телефонная сеть — Контакты и поддержка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Шапка сайта (Header) -->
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

    <!-- Основной контент страницы контактов (Main) -->
    <main>
        <section class="sec__contact">
            <div class="container">
                <div class="contact__description">
                    <h1>Contact</h1>
                </div>
                
                <div class="contact__content">
                    <!-- Интеграция интерактивной карты Яндекс Карт с расположением офиса связи -->
                    <iframe src="https://yandex.ru" class="contact__content-map"></iframe>
                    
                    <div class="contact__content-wrap">
                        <!-- Блок справочной информации об обслуживании -->
                        <div class="contact__delivery">
                            <h2>Офисы и обслуживание</h2>
                            <p>
                                Центральный офис обслуживания абонентов городской телефонной сети осуществляет прием физических и юридических лиц для заключения договоров, настройки оборудования и проведения расчетов. Наша техническая поддержка работает в круглосуточном режиме без перерывов и выходных дней.
                            </p>
                        </div>
                        
                        <!-- Форма обратной связи для подачи заявок на подключение или ремонт линий -->
                        <div class="contact__feedback">
                            <h3>Feedback</h3>
                            <form id="contactform">
                                <input id="name" name="name" placeholder="Your Number Phone" required tabindex="1" type="text">
                                <input id="email" name="email" placeholder="Your Name" required tabindex="2" type="text">
                                <input id="subject" name="subject" placeholder="Subject message" required tabindex="3" type="text">
                                <textarea name="comment" id="comment" tabindex="4" placeholder="Description"></textarea>
                                <input name="submit" id="submit" tabindex="5" value="Send" type="submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <!-- Подвал сайта (Footer) -->
        <footer class="footer">
            <div class="container">
                <p>© All rights reserved. 2026</p>
            </div>
        </footer>
    </main>

    <!-- Подключение файлов логики клиентской части -->
    <script src="/js/hidden_text.js" defer></script>

    <link rel="stylesheet" href="../style.css">
<link rel="stylesheet" href="../colors.css">

</body>
</html>
