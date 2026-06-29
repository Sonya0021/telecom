<?php
session_start();

class Database {
    private $dbSettings;
    private $host;
    private $db;
    private $user;
    private $passwd;
    private $charset;

    // Конструктор класса для разархивирования и чтения конфигурационного .ini файла
    public function __construct($iniFileName) {
        $this->dbSettings = parse_ini_file($iniFileName);
        $this->host = $this->dbSettings['HOST'];
        $this->db = $this->dbSettings['DB'];
        $this->user = $this->dbSettings['USER'];
        $this->passwd = $this->dbSettings['PASSWD'];
        $this->charset = $this->dbSettings['CHARSET'];
    }

    // Метод установки безопасного соединения с СУБД через PDO
    public function connect() {
        return new PDO(
            "mysql:host=" . $this->host . ";dbname=" . $this->db . ";charset=" . $this->charset . ";",
            $this->user,
            $this->passwd,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
        public function test($tbl){
        $conn = $this->connect();
        $query = $conn->prepare("SELECT * FROM $tbl;");
        $query->execute();
        $response = $query->fetchAll();
        var_dump($response);

        return $response;
    }
}

function redir($path){
    header('Location: '.$path);
}

// $db = new Database('Server.ini');
// $pdo = $db->connect();

// Прописываем прямое подключение к базе данных XAMPP
$host = '127.0.0.1';
$db   = 'db_dyelog'; // 
$user = 'root';
$pass = ''; // В XAMPP по умолчанию пароля у root нет (пустая строка)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Проверка авторизованного пользователя
if (isset($_SESSION['USER'])) {
    $USER = $_SESSION['USER'];
} else {
    $USER = NULL;
}
