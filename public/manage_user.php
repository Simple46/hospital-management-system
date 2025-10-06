<?php


session_start();
require '../app/config/database.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    $hashPass = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare("INSERT INTO users (name, email, role, password) VALUES (?,?,?,?)");
    $insert->execute([$name, $email, $role, $hashPass]);
}


$rows = $pdo->query('SELECT id,name,email,role FROM users');
$rows->execute();

$allRows = $rows->fetchAll(PDO::FETCH_OBJ);
// var_dump($allRows);



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./assets/css/TAILWIND/tailwind-all.min.css">
    <link rel="stylesheet" href="./assets/css/fontawesome-free-6.7.2-web/fontawesome-free-6.7.2-web/css/all.min.css">

    <style>
        table,
        tr,
        th,
        td {
            border: 1px solid #112;
            padding: 1rem 2rem;
        }

        table {
            margin-top: 2rem;

        }

        tr {
            padding: 1rem;
        }

        .nav {
            min-width: 13rem;
            position: sticky;
            top: 0;
        }

        .close {
            display: none;
        }

        .pop-up {
            position: absolute;
            display: none;
            width: 20rem;
            margin: 0 auto;
            z-index: 1000;
        }

        #editFormContainer {
            width: 20rem;
            position: absolute;
            margin: 0 auto;
            display: none;
            background: white;
            padding: 1rem;
            z-index: 1000;

        }

        form {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            margin: 1rem;


        }

        input,
        select {
            border: 1px solid green;
            border-radius: 5px;
            width: 100%;
            padding: 0.3rem 0.8rem;
        }

        label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(4px);
            display: none;
            z-index: 1;

        }
    </style>

</head>

<body class="flex">
    <div class="overlay"></div>

    <div class="nav h-screen bg-green-900 text-white flex flex-col  duration-300 ease-in-out">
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
        <div class="p-4 border-t border-green-700">
            <a href="logout.php" class="block mb-6  py-2 px-3 hover:bg-green-700 rounded"> <i class="fas fa-sign-out-alt mr-3"></i>Logout</a>

        </div>
    </div>

    <div class="p-4 bg-gray-100 w-full ">
        <div class="flex mb-4">
            <h1 class="text-2xl font-bold text-green-900">Manage Users</h1>

        </div>

        <button id="add-user" class="px-4 py-2 rounded bg-green-600 hover:bg-green-700 text-white font-semibold mt-6"> Add user</button>


        <div class="pop-up p-3 bg-white shadow-md m-4">

            <!-- add users -->
            <h1 class="text-center font-bold text-xl text-green-900"> Users Details</h1>
            <div class="inp-details">
                <form method="POST">
                    <div>
                        <label>Name</label>
                        <input name="name" type="text">
                    </div>
                    <div>
                        <label>Email</label>
                        <input name="email" type="email">
                    </div>
                    <div>
                        <label>Password</label>
                        <input name="password" type="password">
                    </div>

                    <div>
                        <select name="role">
                            <option>--- Select Role----</option>

                            <option value="patient">Patients</option>
                            <option value="staff">Doctor</option>
                            <option value="staff">Nurse</option>
                        </select>
                    </div>
                    <button name="submit" type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded mt-4">Submit</button>
                </form>
            </div>
        </div>

        <!-- edit user form -->
        <div id="editFormContainer">
            <h1 class="text-center text-gray-900 font-bold text-xl">Update Users</h1>
            <form id="editUserForm">
                <input type="hidden" id="editUserId" name="id">
                <input type="text" id="editName" name="name">
                <input type="email" id="editEmail" name="email">
                <select id="editRole" name="role" require>
                    <option value="admin">Admin</option>
                    <option value="patient">Patient</option>
                    <option value="staff">Staff</option>

                </select>
                <button class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded mt-4">Update</button>

            </form>

        </div>

        <div>
            <table id="users-table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>

                </tr>
                <?php foreach ($allRows as $row): ?>

                    <tr>
                        <td><?= $row->id ?></td>
                        <td><?= $row->name ?></td>
                        <td><?= $row->email ?></td>
                        <td><?= $row->role ?></td>

                        <td><button class="editBtn px-4 py-2 bg-blue-600 text-white rounded mr-3"
                                data-id="<?= $row->id ?>"
                                data-name="<?= $row->name ?>"
                                data-email="<?= $row->email ?>"
                                data-role="<?= $row->role ?>">Edit</button>
                            <button value="<?= $row->id ?>" class="delete-btn px-4 py-2 bg-red-600 text-white rounded"><i class=""></i>Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

        </div>


    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


    <script>
        // add users
        const addUser = document.getElementById('add-user')
        const popUp = document.querySelector('.pop-up')
        const edit = document.querySelector('.edit')
        const overlay = document.querySelector('.overlay')

        addUser.addEventListener('click', () => {
            popUp.style.display = 'block'
            overlay.style.display = 'flex';

        })

        overlay.addEventListener('click', () => {
            popUp.style.display = 'none'
            overlay.style.display = 'none';
            document.getElementById("editFormContainer").style.display = 'none';

        })


        //edit users
        document.querySelectorAll(".editBtn").forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById("editUserId").value = btn.dataset.id;
                document.getElementById("editName").value = btn.dataset.name;
                document.getElementById("editEmail").value = btn.dataset.email;
                document.getElementById("editRole").value = btn.dataset.role;


                document.getElementById("editFormContainer").style.display = 'block';
                overlay.style.display = 'flex';


            })
        })

        // using the async to get data
        document.getElementById('editUserForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById("editUserId").value;
            const name = document.getElementById("editName").value;
            const email = document.getElementById("editEmail").value;
            const role = document.getElementById("editRole").value;

            const response = await fetch("update_user.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    id,
                    name,
                    email,
                    role
                })
            })

            const result = await response.json()
            alert(result.message);


            if (result.success) {
                location.reload()
            }
        })


        //delete user
        $(document).ready(function() {

            $(".delete-btn").on('click', function(e) {
                var id = $(this).val();


                $.ajax({
                    type: "POST",
                    url: "delete-user.php",
                    data: {
                        delete: "delete",
                        id: id

                    },

                    success: function() {
                        alert("user Successfully Deleted");
                        reload();
                    }
                })
            });


            function reload() {


                $("body").load("manage_user.php")

            }

        });
    </script>
</body>

</html>