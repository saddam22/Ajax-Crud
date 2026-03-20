<?php 
include 'connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$imageName = null;

if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
    $imageName = time(). '_' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], '../data/uploads/'.$imageName);
}

$stmt = $conn->prepare("insert into users (name, email, image) values (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $imageName);
if($stmt->execute()){
    echo json_encode(['message'=> 'User Created Successfully']);
}else{
    echo json_encode(['message' => 'Error Creating User']);
}

?>