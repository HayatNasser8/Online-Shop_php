<?php
namespace classes;
class Request{

    public function isPost(){
        return (isset($_SERVER["REQUEST_METHOD"]) == "post" ? true : false);
    }

    public function isGet(){
        return (isset($_SERVER["REQUEST_METHOD"]) == "get" ? true : false);
    }
    public function get($key){
        return (isset($_GET["$key"]) ? $_GET["$key"] : false);
    }

    public function post($key){
        return (isset($_POST["$key"]) ? $_POST["$key"] : false);
    }

    public function file($key){
        return (isset($_FILES["$key"]) ? $_FILES["$key"] : false);
    }

    public function redirect($path){
        header("location:$path");
    }
}