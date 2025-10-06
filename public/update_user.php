<?php

require '../app/config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$role = $data['role'] ?? '';

if($id){
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id =? ");
    $stmt->execute([$name, $email, $role, $id]);


    echo json_encode(["success" => true, "message"=> "User updated successfully"]);

} else{
    echo json_encode(["success" => false, "message" => "User not updated"]);
}


