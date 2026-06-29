<?php
require_once('./Server.php');

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone']) && isset($_POST['password'])) {
    
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // 1. Проверка на существование пользователя с таким номером телефона
    $query = $pdo->prepare("SELECT * FROM `users` WHERE `Phone` = ?");
    $query->execute(array($phone));
    $result = $query->fetchAll(PDO::FETCH_ASSOC);

    // 2. Если такого номера в базе нет — регистрируем нового абонента
    if (!count($result)) {
           // 2. Если такого номера в базе нет — регистрируем нового абонента
    if (!count($result)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Генерируем случайный уникальный ID из 18 символов, так как тип данных в БД CHAR(18)
        $id_users = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 18);
        // ID прав доступа (обычный пользователь)
        $id_access_rights = "2                 "; // 18 символов с пробелами под формат CHAR(18)
        
        // Указываем точный порядок столбцов, как в вашей таблице Users
        $insert_query = $pdo->prepare("INSERT INTO `users` (`ID_Users`, `Phone`, `Password`, `ID_Access_rights`) VALUES (?, ?, ?, ?)");
        $insert_query->execute(array(
            $id_users,
            $phone,
            $hashed_password,
            $id_access_rights
        ));
        
        echo 1; 
        redir('../Pages/index.php');
    }

        // Редирект на главную страницу (с учетом заглавной буквы в названии папки Pages)
        redir('../Pages/index.php');
    } else {
        // 3. Если номер уже есть в системе — выводим сообщение об ошибке
        echo "Пользователь с таким номером телефона уже зарегистрирован!";
    }
}
?>
