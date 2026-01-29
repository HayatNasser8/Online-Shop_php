<?php

    if($session->hashSession('error')):
        foreach($session->get('error') as $e):
    ?>
    <div class="alert alert-danger"><?= $e ?></div>
<?php
    endforeach;
endif;
?>