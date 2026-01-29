<?php
namespace classes;
class Session{

    public function __construct(){
        session_start();
    }

    public function push($key,$value){
        if(!isset($_SESSION[$key])){
            $_SESSION[$key] = [];
        }
        $_SESSION[$key][] = $value ;
    }

    public function get($key){
        return isset($_SESSION[$key]) ? $_SESSION[$key]:false;
    }

    public function hashSession($key){
        return isset($_SESSION[$key]) ? true:false;
    }

    public function delete($key){
        unset($_SESSION[$key]);
    }

    public function destroy(){
        session_destroy();
    }
}