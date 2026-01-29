<?php
use helpers\Str;

require_once 'classes/MySql.php';
require_once 'classes/Product.php';
require_once 'classes/helpers/Str.php' ;
require_once 'classes/Request.php' ;
require_once 'classes/Session.php' ;
require_once 'classes/helpers/Img.php' ;

// use classes\Product;
// use classes\Request;
// use classes\Session;

use classes \{
    Product,
    Request,
    Session,
    Img
};
$product = new Product();
$request = new Request();
$session = new Session();
