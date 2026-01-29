<?php include 'inc/header.php'; ?>
<?php 
require_once 'App.php' ;
if(!$request->get('id')){
    $request->redirect('index.php');
}

$id = $request->get('id');
$pro  = $product->getOne($id);

if(empty($pro)){
    $request->redirect('index.php');
}
?>




<div class="container my-5">

    <div class="row">


    <div class="col-lg-6">
            <img src="images/<?= $pro['img'] ?>" class="card-img-top">
            </div>
            <div class="col-lg-6">
            <h5 ><?= $pro['name'] ?></h5>
            <p class="text-muted">Price: <?= $pro['price'] ?> EGP</p>
            <p><?= $pro['desc'] ?></p>
            <a href="index.php" class="btn btn-primary">Back</a>
            <a href="" class="btn btn-info">Edit</a>
            <a href="" class="btn btn-danger">Delete</a>
        </div>
        
    </div>
</div>



<?php include 'inc/footer.php'; ?>