<?php
// Database Connection
require_once __DIR__ . '/config.php';

class Database {
    private $connection;
    
    public function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->connection->connect_error) {
            die('Connection Error: ' . $this->connection->connect_error);
        }
        
        $this->connection->set_charset("utf8");
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql) {
        return $this->connection->query($sql);
    }
    
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }
    
    public function escape($str) {
        return $this->connection->real_escape_string($str);
    }
    
    public function lastId() {
        return $this->connection->insert_id;
    }
    
    public function close() {
        $this->connection->close();
    }
}

// Create global database instance
$db = new Database();
?>
