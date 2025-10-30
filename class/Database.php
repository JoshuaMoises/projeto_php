    <?php
    require_once 'config.php';
    class Database {
        private $host = DB_HOST;
        private $user = DB_USER;
        private $pass = DB_PASSWORD;
        private $db = DB_NAME;
        private $port = DB_PORT;
        private $pdo = null;
        public function __construct() {
            $iniciar = "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset=utf8";
            try {
                $this->pdo = new PDO ($iniciar,$this->user, $this->pass);
            } catch (PDOException $e) {
                die ('erro ao listar usuario :' . $e->getMessage());
            }
        }
        public function getConnection() {
            return $this->pdo;
        }
    
    }