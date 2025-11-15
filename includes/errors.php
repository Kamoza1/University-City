<?php
require_once 'config.inc.php';
    if(isset($_SESSION['errors'])) :
        foreach($_SESSION['errors'] as $error):
    ?>
    <div class="alert alert-danger"><?php echo $error ?></div>
    <?php endforeach;
    endif;
    unset($_SESSION['errors']);
    ?>