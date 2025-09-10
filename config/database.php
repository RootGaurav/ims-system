<?php
class Database {
    private $host='localhost';
    private $username='root';
    private $password='';
    private $database='ims_system';
    private $connection;

    public function __construct(){
        mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($this->host,$this->username,$this->password,$this->database);
        $this->connection->set_charset('utf8mb4');
    }
    public function getConnection(){ return $this->connection; }
    public function prepare($sql){
        $stmt=$this->connection->prepare($sql);
        if(!$stmt) throw new Exception("Prepare failed: ".$this->connection->error);
        return $stmt;
    }
    public function query($sql){
        $res=$this->connection->query($sql);
        if(!$res) throw new Exception("Query failed: ".$this->connection->error);
        return $res;
    }
    public function insert_id(){ return $this->connection->insert_id; }
}
function getDB(){ static $db=null; if($db===null) $db=new Database(); return $db; }
