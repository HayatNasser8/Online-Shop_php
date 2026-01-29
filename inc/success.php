<?php

    if($session->hashSession('success')):
        foreach($session->get('success') as $s):
    ?>
    <div class="alert alert-success"><?= $s ?></div>
<?php
    endforeach;
endif;
?>