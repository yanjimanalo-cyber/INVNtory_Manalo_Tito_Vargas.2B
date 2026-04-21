<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0){
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");

    if($stmt){
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

}
header("Location: index.php");
exit;
?>