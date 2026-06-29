<?php
require_once('./Server.php');

// Проверяем, что переданы ID записи в корзине и новое количество
if (isset($_POST['id_cart']) && isset($_POST['count'])) {
    $id_cart = $_POST['id_cart'];
    $new_count = (int)$_POST['count']; // Принудительно переводим в число

    // ИСПРАВЛЕНИЕ ОШИБКИ: Ограничиваем количество услуг связи строго до 1
    if ($new_count > 1 || $new_count < 1) {
        $new_count = 1; // Автоматический сброс на разрешенное значение
    }

    // Обновляем запись в таблице Services_cart по вашей структуре
    $query = $pdo->prepare("UPDATE `Services_cart` SET `Count` = ? WHERE `ID_Services_cart` = ?");
    $query->execute(array($new_count, $id_cart));

    // Возвращаем пользователя на страницу корзины услуг
    redir('../Pages/index.php');
}
?>


<?php
require_once('../php/Server.php');

$services = array(); // По умолчанию список услуг пуст

// ИСПРАВЛЕНИЕ ОШИБКИ: Проверяем, что запрос существует и он НЕ пустой
if (isset($_GET['search_query']) && !empty(trim($_GET['search_query']))) {
    $search = trim($_GET['search_query']);

    // Выполняем безопасный поиск по названию или описанию услуг ГТС
    $query = $pdo->prepare("SELECT * FROM `Services` WHERE `Name` LIKE ? OR `Description` LIKE ?");
    $query->execute(array("%$search%", "%$search%"));
    $services = $query->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Если поиска не было или строка пустая, выводим стандартный каталог по умолчанию
    $query = $pdo->prepare("SELECT * FROM `Services`");
    $query->execute();
    $services = $query->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!-- ИСПРАВЛЕНИЕ ОШИБКИ: type="button" запрещает кнопке отправлять форму -->
<button type="button" class="search-close-btn" id="closeSearchBtn">Close</button>
