<?php include 'inc/header.php'; ?>
<?php require_once 'App.php';
use helpers\Str;
$products = $product->getAll();

?>



<div class="container my-5">
<?php

require_once 'inc/error.php' ;
require_once 'inc/success.php' ;
?>
    <div class="row">
        
<?php
if(!empty($products)):
    foreach($products as $pro):
// else :
//     echo "empty products"
?>



    <div class="col-lg-4 mb-3">



            <div class="card">
            <img src="images/<?= $pro['img']?>" class="card-img-top">
            <div class="card-body">
            <h5 class="card-title"><?= $pro['name']?></h5>
            <p class="text-muted">Price:  <?= $pro['price']?> EGP</p>
            <p class="card-text"><?=Str::limit($pro['desc'])?></p>
            <a href="show.php?id=<?= $pro['id']?> " class="btn btn-primary">Show</a>

            <a href="edit.php" class="btn btn-info">Edit</a>
            <a href="" class="btn btn-danger">Delete</a>

            </div>
        </div>
        
    </div>

    <?php
    endforeach;
endif;
    ?>
        
    </div>

</div>



<?php
unset($_SESSION['error']);
unset($_SESSION['success']);
include 'inc/footer.php'; ?>