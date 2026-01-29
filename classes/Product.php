<?php
namespace classes;
require_once 'MySql.php' ;
class Product extends MySql{

    public function getAll(){
        $query = "SELECT * FROM products";
        $result = $this->conn->query($query) ;
        $products = [];
        if($result->num_rows > 0){
            $products = $result->fetch_all(MYSQLI_ASSOC);        
        }
        return $products;
    }

    public function getOne($id){
        $query = "SELECT * FROM products WHERE `id` = $id";
        $result = $this->conn->query($query) ;
        $product = [];
        if($result->num_rows > 0){
            $product = $result->fetch_assoc();        
        }
        return $product;
    }

    public function insert($name , $desc , $price , $img){
        $query = "INSERT INTO products (`name` , `desc` , `price` ,`img`) VALUES('$name' , '$desc' , '$price' , '$img') ";
        $result = $this->conn->query($query) ;
        
        if($result){
            return true;
        }else{
            return false;
        }
       
    }

    public function update($name , $desc , $price , $img , $id){
        $query = "UPDATE products SET `name` = '$name'  , `desc` = '$desc' , `price` = $price ,`img` =  '$img' WHERE id = $id";
        $result = $this->conn->query($query) ;
        
        if($result){
            return true;
        }else{
            return false;
        }
       
    }

    public function delete($id){
        $query = "DELETE FROM products WHERE id = $id";
        $result = $this->conn->query($query) ;
        
        if($result){
            return true;
        }else{
            return false;
        }
       
    }
}


