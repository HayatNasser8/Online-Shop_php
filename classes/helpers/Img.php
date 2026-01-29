<?php

namespace classes;

class Img{
    private $tmp ;
    public $imgNewName;

    public function __construct($image){
        $name = $image['name'];
        $this->tmp = $image['tmp_name'];
        $ext = pathinfo($name,PATHINFO_EXTENSION);
        $this->imgNewName = uniqid().".".$ext;
    }

    public function upload(){
        move_uploaded_file($this->tmp , "../images/$this->imgNewName");
    }

    public static function delete($image){
        unlink("../images/$image");
    }
}
