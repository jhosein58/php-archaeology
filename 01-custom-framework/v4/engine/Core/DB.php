<?php

namespace Lava\Core;
use \PDO;
class DB
{
    protected object $conn;
    protected string $sql;
    protected string $db;
    protected string $tbl;
    protected bool $ext;
    public static function connection($db): object{
        return new DB(new PDO("sqlite:" . path("engine/database/$db.db")), $db);
    }

    public function __Construct($pdo, $db)
    {
        $this->db = $db;
        $this->conn = $pdo;
        $this->sql = '';
        $this->ext = true;

    }
    public function table($tbl, array $prm = []): object{
        $this->tbl = $tbl;
        if($prm != []){
            $sql = "CREATE TABLE IF NOT EXISTS $tbl (";
            foreach ($prm as $key => $row) {
                $row = str_replace('?', 'type UNIQUE', $row);
                $sql .= $row;
                if($key < count($prm) - 1){
                    $sql .= ", ";
                }
            }
            $sql .= ");";
            $this->conn->exec($sql);
        }
        return $this;
    }
    public function insert(array $prm): object{
        $sql = "INSERT OR REPLACE INTO {$this->tbl} VALUES(";
        foreach ($prm as $key => $row) {
            if(gettype($row) == "integer"){
                $sql .= $row;
            }else{
                $sql .= "'" . $row . "'";
            }
            if($key < count($prm) - 1){
                $sql .= ", ";
            }
        }
        $sql .= ");";
        $this->sql .= $sql;
        $this->ext = true;
        return $this;
    }
    public function select($col): object
    {
        $this->ext = false;
        $this->sql .= "SELECT $col FROM {$this->tbl}";
        return $this;
    }
    public function where($q): object{
        $this->sql .= " WHERE $q";
        return $this;
    }
    public function and($q): object{
        $this->sql .= " AND $q";
        return $this;
    }
    public function run(){
        if($this->ext){
            $this->conn->exec($this->sql);
        }else{
            $data = [];
            $fetch = $this->conn->query($this->sql);
            if(!is_null($fetch)){
                foreach ($fetch as $row) {
                    $data[] = $row;
                }
            }
            return $data;
        }
    }
    public function first(){
        $data = $this->run();
        if(isset($data[0])){
            return $data[0];
        }else{
            return [];
        }
    }
    public function last(){
        $data = $this->run();
        if(isset($data[count($data) - 1])){
            return $data[count($data) - 1];
        }else{
            return [];
        }

    }
    public function getQuery(){
        return $this->sql;
    }
}