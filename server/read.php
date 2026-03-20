<?php 
include 'connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("select * from users where id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc());
    exit;
}

$result = $conn->query("select * from users");
$users = [];
while($row = $result->fetch_assoc()){
    $users[] = $row;
}
echo json_encode($users);
?>