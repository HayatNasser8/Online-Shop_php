<?php
namespace classes;
class MySql{

    private $serverName = "localhost" , $userName = "root" , $password ="", $db = "online_shop";
    protected $conn;

    public function __construct(){
        $this->conn = new \mysqli($this->serverName,$this->userName,$this->password,$this->db);
    

    // if($this->conn->connect_error){
    //     die("connection fail".$this->conn->connect_error);
    // }else{
    //     echo "conection success";
    // }
    }


}




?>