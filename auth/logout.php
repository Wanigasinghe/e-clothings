<?php
session_start();
session_destroy();
header('Location: /884/index.php');
exit;
?>