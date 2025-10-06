<?php

session_start();
require '../app/config/database.php';

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name =trim($_POST['name']);
    $email =trim($_POST['email']);
    $password =$_POST['password'];
    $role =$_POST['role'];


    if(empty($name) || empty($email) || empty($password)){
        $errors[] = 'All field are required';
    }

    if(empty($errors)){

        try{
                // validate 
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);

                if($stmt->fetch()){
                    $errors[] = 'Email already exist';
                }

                else{
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

                        
            $stmt = $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES (?,?,?,?)");
            $stmt->execute([$name, $email, $hashPassword, $role]);

            $_SESSION['success'] ="Registration Succesful you can login now";
            header('Location: login.php');
            var_dump($_SESSION['success']);
            exit;
                }


        } catch(PDOException $e){
            $errors[] ='Something went wrong' . $e->getMessage();
        }
    }

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register HMS</title>
     <link rel="stylesheet" href="./assets/css/TAILWIND/tailwind-all.min.css">
</head>
<body class="bg-gray-100 flex item-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96 mt-32" style="width: 25rem; height:fit-content;">
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Register</h2>

        <?php if(!empty($errors)): ?>
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <?php foreach($errors as $error): ?>
                   <p><?= htmlspecialchars($error) ?></p>
                   <?php endforeach; ?>

            </div>
            <?php endif; ?>

            <!-- <div><?= $_SESSION['success']; ?></div> -->





        <form method="POST">
            <input type="text" name="name" placeholder="full name" class="w-full p-2 mb-3 border rounded " required>
            <input type="email" name="email" placeholder="Email" class="w-full p-2 mb-3 border rounded " required>
            <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-3 border rounded " >

            <select name="role" class="w-full p-2 mb-3 border rounded">
                <option>--Select Role--</option>
                <option value="patient">Patient</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Submit</button>
    <p class="mt-4 text-center"> Already have an account? <a href="login.php" class="text-green-600">Login</a></p>


        </form>

    </div>


    
</body>
</html>