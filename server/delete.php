<?php

include 'connect.php';

$id = $_POST['id'];
$stmt = $conn->prepare("delete from users where id=?");
$stmt->bind_param("i", $id);
if($stmt->execute()){
echo json_encode(['message' => 'User Deleted Successfully']);
}else{
    echo json_encode(['message' => 'Error Deleting User']);
}

?>