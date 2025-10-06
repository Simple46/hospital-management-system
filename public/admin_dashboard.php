<?php 
session_start();

require '../app/config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header('Location: login.php');
    exit;
} 

$stmtp = $pdo->query("SELECT COUNT(*) AS total_patient FROM users WHERE role IN ('patient') ");
$stmts = $pdo->query("SELECT COUNT(*) AS total_patient FROM users WHERE role IN ('admin', 'staff') ");
    // $stmt->execute();
    $patients = $stmtp->fetch(PDO::FETCH_ASSOC)['total_patient'];
    $staff = $stmts->fetch(PDO::FETCH_ASSOC)['total_patient'];



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
      <link rel="stylesheet" href="./assets/css/TAILWIND/tailwind-all.min.css">
    <link rel="stylesheet" href="./assets/css/fontawesome-free-6.7.2-web/fontawesome-free-6.7.2-web/css/all.min.css">

    <style>
        img{
            border-radius: 50%;
            object-fit: contain;
        }
        .hidden{
            display: none;
        }
        .head-bar{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-right: 4rem;
            padding: 0.6rem;
        

        }
      .main{
        gap: 3rem;
        display: flex;
        flex-wrap: wrap;
        justify-content:space-between;
        align-items: center;
      }
      .sub-main{
        width: 20rem;
      }
      .nav{
        min-width: 13rem;
      }
      .bars{
        display: none;
      }
      @media (max-width:720px) {
        .sub-head{
            font-size: 0.8rem;
          
        }
        .bars{
            display: flex;
        }
        .nav{
        display: none;
      }
      .close{
        display: block;
        position: absolute;
        left: 10rem;
        top: 1rem;
      }
      
        
      }


    </style>
</head>
<body class="flex">

<div class="nav w-92 h-screen bg-green-900 text-white flex flex-col sticky duration-300 ease-in-out">
<div class="p-4 font-bold text-xl border-b border-green-700">
    HMS - <?= ucfirst($_SESSION['role']) ?>
    <i class="close fas fa-times text-xl absolute top-3 ml-3 hidden"></i>

</div>
<nav class="flex-1 p-4">
    <a href="dashboard.php" class="block mt-6 mb-6 py-2 px-3 hover:bg-green-700 rounded">
        <i class="fas fa-home mr-3"></i>Dashboard
    </a>
    <a href="manage_user.php" class="block mt-6 mb-6 py-2 px-3 hover:bg-green-700 rounded">
        <i class="fas fa-user mr-3"></i>Manage Users
    </a>
    <a href="dashboard.php" class="block mt-6 mb-6 py-2 px-3 hover:bg-green-700 rounded">
        <i class="fas fa-file mr-3"></i>Report
    </a>

</nav>
<div  class="p-4 border-t border-green-700">
    <a href="logout.php" class="block mb-6  py-2 px-3 hover:bg-green-700 rounded"> <i class="fas fa-sign-out-alt mr-3"></i>Logout</a>

</div>

</div>


    <div class="flex-1 p-6 justify-center">
    <i class="bars fas fa-bars text-2xl ml-2 "></i>
   <h1 class="text-2xl font-bold text-green-900"> Dashboard</h1>
        <div class="head-bar">
         <div class="py-6">
        <h1 class="text-2xl font-bold text-green-900">Welcome, <?= $_SESSION['name']; ?> </h1>
        <p>
            This is your <strong>Admin Dashboard</strong>
        </p>
    </div>

<div class="sub-head flex items-center">
    <img width="50px" src="./assets/images/hero.png" alt="">
    <div>
        <h3 class="font-bold">Hello <?= $_SESSION['name'] ?></h3>
        <p>Admin</p>
    </div>
    </div>
        </div>
        

    
          

    <div class="main flex">
     <div class="sub-main border border-green-700 rounded p-8 hover:bg-green-100">
            <div class="bg-green-200 rounded-full w-10 h-10 items-center justify-center mb-4 ">
                <i class="fas fa-user text-green-600 px-3 py-3"></i>
            </div>
            <div>
                <h2>Total Patients</h2>
                <h1><?php echo $patients?> </h1>
            </div>
        </div>
       <div class="sub-main border border-green-700 rounded p-8 hover:bg-green-100">
            <div class="bg-green-200 rounded-full w-10 h-10 items-center justify-center mb-4 ">
                <i class="fas fa-user text-green-600 px-3 py-3"></i>
            </div>
            <div>
                <h2>Total Staff</h2>
                <h1> <?= $staff?> </h1>
            </div>
        </div>
         <div class="sub-main border border-green-700 rounded p-8 hover:bg-green-100">
            <div class="bg-green-200 rounded-full w-10 h-10 items-center justify-center mb-4 ">
                <i class="fas fa-user text-green-600 px-3 py-3"></i>
            </div>
            <div>
                <h2>Total Patients</h2>
                <h1> 4 </h1>
            </div>
        </div>
        <div class="sub-main border border-green-700 rounded p-8 hover:bg-green-100">
            <div class="bg-green-200 rounded-full w-10 h-10 items-center justify-center mb-4 ">
                <i class="fas fa-user text-green-600 px-3 py-3"></i>
            </div>
            <div>
                <h2>Total Patients</h2>
                <h1> 4 </h1>
            </div>
        </div>
        </div>
    </div>
    
    <script>
        const bars = document.querySelector('.bars')
        const nav = document.querySelector('.nav')
        const close = document.querySelector('.close')

        bars.addEventListener('click', ()=>{
            nav.style.display = 'flex';
            bars.style.display = 'none';
            
        })
        close.addEventListener('click', ()=>{
            nav.style.display = 'none';
            bars.style.display = 'flex';

        })
    </script>
</body>
</html>
