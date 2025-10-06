<?php
session_start();

// echo 'Patient';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?= $_SESSION['role']?> Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="./assets/css/TAILWIND/tailwind-all.min.css">
    <link rel="stylesheet" href="./assets/css/fontawesome-free-6.7.2-web/fontawesome-free-6.7.2-web/css/all.min.css">

    <style>
        img {
            border-radius: 50%;
            object-fit: contain;
        }

        .hidden {
            display: none;
        }

        .head-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-right: 4rem;
            padding: 0.6rem;


        }

        .main {
            gap: 3rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .sub-main {
            width: 20rem;
        }

        .nav {
            min-width: 13rem;
            position: sticky;
            top: 0;
        }

        .bars {
            display: none;
        }

        @media (max-width:720px) {
            .sub-head {
                font-size: 0.8rem;

            }

            .bars {
                display: flex;
            }

            .nav {
                display: none;
            }

            .close {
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
                <i class="fas fa-user mr-3"></i>My Appointments
            </a>
            <a href="dashboard.php" class="block mt-6 mb-6 py-2 px-3 hover:bg-green-700 rounded">
                <i class="fas fa-file mr-3"></i>My Profile
            </a>

        </nav>
        <div class="p-4 border-t border-green-700">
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
                    This is your <strong><?= $_SESSION['role'] ?> Dashboard</strong>
                </p>
            </div>

            <div class="sub-head flex items-center">
                <img width="50px" src="./assets/images/hero.png" alt="">
                <div>
                    <h3 class="font-bold">Hello <?= $_SESSION['name'] ?></h3>
                    <p><?= $_SESSION['role'] ?></p>
                </div>
            </div>
        </div>

        <main class="flex-1 p-8">

            <!-- Info Cards -->
            <div class="flex justify-between gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h2 class="text-lg font-semibold text-green-600">Upcoming Appointments</h2>
                    <p class="text-gray-600 text-sm mt-2">You have 2 appointments this week.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h2 class="text-lg font-semibold text-green-600">Medical Records</h2>
                    <p class="text-gray-600 text-sm mt-2">View and download your records securely.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h2 class="text-lg font-semibold text-green-600">Billing</h2>
                    <p class="text-gray-600 text-sm mt-2">Check your bills and payment history.</p>
                </div>
            </div>

            <!-- Table of Appointments -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-green-600 mb-4">Recent Appointments</h2>
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-green-100 text-green-700 text-left">
                            <th class="py-2 px-3">Date</th>
                            <th class="py-2 px-3">Doctor</th>
                            <th class="py-2 px-3">Department</th>
                            <th class="py-2 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t">
                            <td class="py-2 px-3">2025-09-25</td>
                            <td class="py-2 px-3">Dr. Smith</td>
                            <td class="py-2 px-3">Cardiology</td>
                            <td class="py-2 px-3 text-green-600 font-semibold">Confirmed</td>
                        </tr>
                        <tr class="border-t">
                            <td class="py-2 px-3">2025-09-28</td>
                            <td class="py-2 px-3">Dr. Johnson</td>
                            <td class="py-2 px-3">Dermatology</td>
                            <td class="py-2 px-3 text-yellow-600 font-semibold">Pending</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>


        <script>
            const bars = document.querySelector('.bars')
            const nav = document.querySelector('.nav')
            const close = document.querySelector('.close')

            bars.addEventListener('click', () => {
                nav.style.display = 'flex';
                bars.style.display = 'none';

            })
            close.addEventListener('click', () => {
                nav.style.display = 'none';
                bars.style.display = 'flex';

            })
        </script>
</body>

</html>