<?php
session_start();
require '../app/config/database.php';

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST' ){
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if($user && password_verify($password, $user['password'])){
 
    //store session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['name'];

    header('Location: dashboard.php');
    exit;

  } else{
    $errors[] = 'Invalid email or password';
  }
}




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login HMS</title>
      <link rel="stylesheet" href="./assets/css/TAILWIND/tailwind-all.min.css">
</head>
<body class="bg-gray-100 flex item-center justify-center h-screen">
  <div class="bg-white p-8 rounded shadow-md w-96 mt-32" style="width: 25rem; height:fit-content;">
    <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Login</h2>

    <?php if(!empty($errors)): ?>
      <div class="bg-red-100 text-red-700 mb-4 rounded">
        <?php foreach($errors as $error) echo "<p> $error</p>"; ?>
      </div>
      <?php endif; ?>

     <?php if(isset($_SESSION['success'])): ?>
      <div class="bg-green-100 text-green-700 mb-4 p-3 rounded">
        <p><?php $_SESSION['success'];
        unset($_SESSION['success']);  ?> </p>
      </div>
      <?php endif; ?>

    <form method="POST">
         <input type="email" name="email" placeholder="Email" class="w-full p-2 mb-3 border rounded " required>
         <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-3 border rounded " required>
          <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Submit</button>
    </form>
    <p class="mt-4 text-center"> Don't have an account? <a href="register.php" class="text-green-600">Register</a></p>


    </div>
</body>
</html>