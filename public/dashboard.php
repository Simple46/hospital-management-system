<?php
session_start();
// if not logged in redirect to login page
// if(!isset($_SESSION['user_id'])){
//     header('Location: login.php');
// }

//Redirect based on roles 
if($_SESSION['role'] === 'admin'){
    header("Location: admin_dashboard.php");
    exit;
}
elseif($_SESSION['role'] === 'staff'){
  header("Location: staff_dashboard.php");
    exit;   
}
elseif($_SESSION['role'] === 'patient'){
 header("Location: patient_dashboard.php");
    exit;
} else{
    echo 'Invalid role';
    exit;
}

?>