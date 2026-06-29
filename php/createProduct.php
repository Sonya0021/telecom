<?php
require_once('./Server.php');

function upload_image($file, $folder) {
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid() . '.' . $extension;
    $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/telecom/' . $folder . '/';
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($file['tmp_name'], $target_dir . $name)) {
        return $name;
    }
    return null;
}

$fileName = upload_image($_FILES['file'], 'assets/product_Images');

if ($fileName && isset($_POST['title'])) {
    // Генерируем случайный ID из 18 символов, так как в БД стоит CHAR(18)
    $id_services = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 18);
    // ID_Category = 1 (убедитесь, что в таблице Category есть запись с ID_Category = 1)
    $id_category = "1                 "; // 18 символов с пробелами под формат CHAR(18)

    // Запрос строго по вашей структуре + добавленное поле Image
    $query = $pdo->prepare("INSERT INTO `Services` (
        `ID_Services`, `Name`, `Description`, `Price`, `ID_Category`, `Image`
    ) VALUES (?, ?, ?, ?, ?, ?)");
    
    $query->execute(array(
        $id_services,
        $_POST['title'],
        $_POST['description'],
        $_POST['price'],
        $id_category,
        $fileName
    ));

    echo 1;
    redir('../Pages/control.php');
} else {
    echo "Ошибка при загрузке данных или файла!";
}
?>
