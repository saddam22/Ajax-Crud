<?php

include 'connect.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$imageName = null;

if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
    $imageName = time() . '_' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], '../data/uploads/'.$imageName);
    $stmt = $conn->prepare("update users set name=?, email=?, image=? where id=?");
    $stmt->bind_param("sssi", $name, $email, $imageName, $id);
}else{
    $stmt = $conn->prepare("update users set name=?, email=? where id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
}

if($stmt->execute()){
    echo json_encode(['message' => 'User Update Successfully']);
}else{
    echo json_encode(['message' => 'Error Updating User']);
}

?>