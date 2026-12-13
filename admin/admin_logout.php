<?php

include '../pages/connect.php';

setcookie('admin_id','',time() - 3600,'/');
header('Location: ../admin/login.php');
exit();

?>