<?php
class Database {
    // Parámetros de la base de datos (se leen de variables de entorno con valores por defecto)
    private $host = "";
    private $db_name = "";
    private $username = "";
    private $password = "";
    public $conn;

    public function __construct() {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->db_name = getenv('DB_NAME') ?: 'sistema_asistencia';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: '';
    }

    // Método para obtener la conexión
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $exception) {
            // En entorno de desarrollo mostramos el error, en producción es mejor registrarlo
            if ((getenv('APP_ENV') ?: 'development') === 'development') {
                echo "Error de conexión: " . $exception->getMessage();
            }
            // Podríamos agregar un logger aquí
        }

        return $this->conn;
    }
}
?>