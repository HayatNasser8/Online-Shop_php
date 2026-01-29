<?php

require_once 'classes/MySql.php';
require_once 'classes/Product.php';
use classes\MySql;
use classes\Product;
$c = new MySql;

$p = new Product;

//print_r($p->getAll());
//print_r($p->getOne(1));
//print_r($p->insert("name3","Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatibus enim quis delectus quod assumenda",340,"p3.jpg"));

//print_r($p->update("name3 update ", "desc update" ,390 , "p3update.jpg" , 3));
//print_r($p->delete(3));
