<?php
require_once('../php/Server.php');

// Запрашиваем все услуги из таблицы Services
$query = $pdo->prepare("SELECT * FROM `Services`");
$query->execute();
$services = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Городская телефонная сеть — Личный кабинет абонента</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Шапка сайта (Header) -->
    <header class="header">
        <div class="container">
            <nav class="header__nav">
                <!-- Кнопка мобильного бургер-меню -->
                <div class="burger-menu" id="burgerBtn">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                
                <!-- Поиск по справочной системе -->
                <div class="search-box">
                    <input type="text" placeholder="Поиск по сайту...">
                </div>

                <!-- Фирменный логотип -->
                <div class="header__logo">
                    <a href="index.html">
                        <img src="./assets/icons/logo.svg" alt="Logo">
                    </a>
                </div>

                <!-- Список официальных социальных сетей техподдержки -->
                <ul class="header__social-list">
                    <li><a href="#">VK</a></li>
                    <li><a href="#">Telegram</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Основной контент веб-ресурса (Main) -->
    <main>
        
        <!-- Вводная секция (Intro) с проверкой технической возможности -->
        <section class="intro">
            <h1>Городская телефонная сеть — Подключение услуг связи</h1>
            <div class="intro__content">
                <p class="intro__slogan">Надежная связь для дома и бизнеса в два клика</p>
                <div class="address-checker">
                    <input type="text" placeholder="Введите адрес подключения...">
                    <button class="btn btn-outline">Проверить адрес</button>
                </div>
            </div>
        </section>

                <!-- Каталог услуг и тарифных планов (Menu) — Динамический вывод из БД -->
        <section class="sec_menu">
            <h2>Каталог услуг телефонной связи</h2>
            <div class="menu-grid">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $item): ?>
                        <div class="tariff-card">
                            <!-- Вывод изображения тарифа -->
                            <?php 
                                $imgSrc = !empty($item['Image']) ? '../assets/product_Images/' . trim($item['Image']) : '../assets/no-image.png';
                            ?>
                            <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($item['Name']); ?>" style="width: 100%; height: 120px; object-fit: contain; margin-bottom: 10px;">
                            
                            <!-- Название тарифа -->
                            <h3><?php echo htmlspecialchars($item['Name']); ?></h3>
                            
                            <!-- Описание тарифа -->
                            <p><?php echo htmlspecialchars($item['Description']); ?></p>
                            
                            <!-- Цена -->
                            <span class="price"><?php echo htmlspecialchars($item['Price']); ?> ₽/мес</span>
                            
                            <!-- Ссылка на добавление в корзину/подключение -->
                            <a href="../php/addToCart.php?id=<?php echo urlencode($item['ID_Services']); ?>" class="btn btn-filled" style="text-align: center; text-decoration: none; display: block;">
                                Подключить
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Доступных тарифов пока нет. Добавьте их через панель управления.</p>
                <?php endif; ?>
            </div>
        </section>


        <!-- Секция корпоративных новостей (Latest News) -->
        <section class="sec_latest-news">
            <h2>Последние новости компании</h2>
            <div class="news-container">
                <article class="news-item">
                    <span class="news-date">15.07.2026</span>
                    <h3>Плановые технические работы на центральной АТС</h3>
                    <p>Проводятся работы по модернизации волоконно-оптических линий связи.</p>
                    <a href="#" class="btn-link">Подробнее</a>
                </article>
            </div>
        </section>

        <!-- Секция продвижения мобильного личного кабинета (Download) -->
        <section class="sec_download">
            <h2>Мобильное приложение для абонентов</h2>
            <div class="download-content">
                <p>Управляйте балансом, просматривайте детализацию звонков и оплачивайте счета по СБП в официальном приложении.</p>
                <div class="download-buttons">
                    <a href="#" class="app-store-btn">App Store</a>
                    <a href="#" class="google-play-btn">Google Play</a>
                </div>
            </div>
        </section>

        <hr>

        <!-- Подвал сайта (Footer) -->
        <footer class="footer">
            <div class="footer__top">
                <a href="index.html">
                    <img src="./assets/icons/footer_logo.svg" alt="Logo">
                </a>
                <ul class="footer__top-nav">
                    <li><a href="#">Тарифы</a></li>
                    <li><a href="#">О компании</a></li>
                    <li><a href="#">Контакты</a></li>
                </ul>
            </div>
            <div class="footer__bottom">
                <div class="container">
                    <div class="footer__bottom-content">
                        <p>© All rights reserved. 2026</p>
                        <ul class="footer__bottom-social">
                            <li><a href="#">VK Support</a></li>
                        </ul>
                        <div class="footer__bottom-use">
                            <a href="#">Privacy Policy</a>
                            <a href="#">Terms of Service</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

    </main>

    <!-- Подключение внешнего JavaScript файла логики -->
    <script src="/js/hidden_text.js" defer></script>

    <link rel="stylesheet" href="../style.css">
<link rel="stylesheet" href="../colors.css">

</body>
</html>
