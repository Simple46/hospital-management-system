<?php

require '../app/config/database.php';

// $data = json_decode(file_get_contents("php://input"), true);

// $id = $data['id'] ?? null;
// // $id = $_POST['id'];

// if ($id) {
//     $delete = $pdo->prepare("DELETE FROM users WHERE id ='$id' ");
//     $delete->execute();


//     echo json_encode(["success" => true, "message" => "User deleted successfully"]);
// } else {
//     echo json_encode(["success" => false, "message" => "User not deleted"]);
// }
//     echo json_encode(["success"=> true, "message" => "User deleted successfully"]);
//     exit;
// }

// http_response_code(400);
// echo json_encode(["success" => false, "message" => "user not deleted"]);


if (isset($_POST['delete'])) {

    $id = $_POST['id'];


    $delete = $pdo->prepare("DELETE FROM users WHERE id = '$id'");
    $delete->execute();
}
