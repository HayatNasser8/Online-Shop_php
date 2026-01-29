<?php

require_once '../App.php';
use classes\Img;

if($request->isPost()){
    $name = $request->post('name');
    $desc = $request->post('desc');
    $price = $request->post('price');
    $img = $request->file('img');

    if(true){
        $img = new Img($img);
        $result = $product->insert($name,$desc,$price,$img->imgNewName);
        
        
        if($result){
            $img->upload();
            $session->push('success','product inserted successfully');
            $request->redirect('../index.php');

        }else{
            $session->push('error','error while inserting product');
            $request->redirect('../add.php');
        }
    }
}else{
    $request->redirect('../add.php');
}