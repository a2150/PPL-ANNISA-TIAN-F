<?php
include 'api/client.php';
$id = $_GET['id'];
deleteData($id);
header('Location: index.php');
exit;
?>
