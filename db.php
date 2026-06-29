<?php

class DB
{
    // Объект класса PDO для хранения активного соединения
    private $db;

    // Соединение с БД с помощью функции-конструктора
    public function __construct()
    {
        $host = 'localhost';
        $db   = 'db_dyelog';
        $user = 'root';
        $pass = '';
        $charset = 'utf8';
        
        // Создание экземпляра PDO с конфигурационными параметрами
        $this->db = new PDO('mysql:host=' . $host . ';dbname=' . $db . ';charset=' . $charset, $user, $pass);
    }

    // Универсальный метод для безопасного выполнения операций над БД
    public function query($sql, $params = [])
    {
        // Подготовка SQL-запроса на сервере
        $stmt = $this->db->prepare($sql);
        
        // Обход массива с параметрами и безопасная подстановка значений
        if (!empty($params)) {
            foreach ($params as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
        }
        
        // Выполнение запроса СУБД MySQL
        $stmt->execute();
        
        // Возвращение ответа сервера в виде ассоциативного массива
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
