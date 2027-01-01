<?php
require_once ("../config.php");
require_once ("../function.php");
if (!isset($_SESSION['Username'])) {
    header("Location: ../Login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>User</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cookie">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/css/Footer-Dark-icons.css">
    <link rel="stylesheet" href="../assets/css/Hero-Clean-images.css">
    <link rel="stylesheet" href="../assets/css/Pretty-Header-.css">
    <link rel="stylesheet" href="../assets/css/Simple-Bootstrap-Chat.css">
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/theme.js"></script>


</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0"
            style="background: var(--bs-orange);">
            <div class="container-fluid d-flex flex-column p-0">
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0"
                    href="adminIndex.php">
                    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-ticket-alt"></i></div>
                    <div class="sidebar-brand-text mx-3"><span>Dabeerni</span></div>
                </a>
                <div class="sidebar-brand-text mx-3">Welcome <?php echo $_SESSION['Username']; ?></div>
                <hr class="sidebar-divider my-0">
                <ul class="navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item"><a class="nav-link" href="add-user.php"><span>add user</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="appointment_audit.php"><span>appointment_audit</span></a></li>

                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapseMaintenance" aria-expanded="true"
                            aria-controls="collapseMaintenance">
                            <span>maitenamce</span>
                        </a>
                        <div id="collapseMaintenance" class="collapse" aria-labelledby="headingMaintenance"
                            data-bs-parent="#accordionSidebar">
                            <div class="bg-white py-2 collapse-inner rounded">

                                <a class="collapse-item" href="backup.php"> Backup</a>
                                <a class="collapse-item" href="restore.php"> restore_backup</a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="forgot-password.php"><span>change Password</span></a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="sendalerts.php"><span>send alerts</span></a></li>
                </ul>
                <div class="text-center d-none d-md-inline">
                    <button class="btn rounded-circle border-0" id="sidebarToggle" type="button"></button>
                </div>
            </div>
        </nav>


        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top">
                    <div class="container-fluid">
                        <button class="btn btn-link d-md-none rounded-circle me-3" id="sidebarToggleTop" type="button">
                            <i class="fas fa-bars" style="color: var(--bs-orange);"></i>
                        </button>
                        <form class="d-none d-sm-inline-block me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">
                            <div class="input-group">
                                <input class="bg-light form-control border-0 small" type="text"
                                    placeholder="Search for ...">
                                <button class="btn btn-primary py-0" type="button"
                                    style="background: var(--bs-orange);border-color: rgb(255,255,255);border-top-color: rgb(255,255,255);border-right-color: 255,;border-bottom-color: (255,255,255);border-left-color: 255,;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                        <ul class="navbar-nav flex-nowrap ms-auto">
                            <li class="nav-item dropdown d-sm-none no-arrow">
                                <a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown"
                                    href="#"><i class="fas fa-search"></i></a>
                                <div class="dropdown-menu dropdown-menu-end p-3 animated--grow-in"
                                    aria-labelledby="searchDropdown">
                                    <form class="me-auto navbar-search w-100">
                                        <div class="input-group">
                                            <input class="bg-light form-control border-0 small" type="text"
                                                placeholder="Search for ...">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary py-0" type="button"><i
                                                        class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </li>
                        </ul>
                        <div> <a class="dropdown-item" href="logout.php"><i
                                    class="fas fa-sign-out-alt fa-sm fa-fw me-2 "></i>&nbsp;Logout</a></div>

                    </div>

                </nav>



                <div class="container-fluid">
                    <h3 class="text-dark mb-4">Manage Users</h3>
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <p class="text-primary m-0 fw-bold">Users Table</p>
                        </div>
                        <div class="card-body">
                            <table class="table my-0" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>AccessLevel</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require_once ("../config.php");
                                    require_once ("../function.php");
                                    $sql = "SELECT * FROM Account";
                                    $result = $con->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td id='editUsername'>" . $row['Username'] . "</td>";
                                            echo "<td id='editEmail'>" . $row['Email'] . "</td>";
                                            echo "<td id='editAccessLevel'>" . $row['AccessLevel'] . "</td>";
                                            echo "<td>";
                                            //echo "<button class='btn btn-warning btn-sm edit-btn' data-bs-toggle='modal'
                                            //data-bs-target='#editUserModal' type='button' data-edit_user='" . $row['AccID'] . "' data-Username='" . $row['Username'] . "' data-Email='" . $row['Email'] . "' data-AccessLevel='" . $row['AccessLevel'] . "'>Edit</button>";
                                            echo "<button class='btn btn-danger btn-sm delete-btn'  type='button' data-userid='" . $row['AccID'] . "'>Delete</button>";
                                            echo "</td>";
                                            echo "</tr>";
                                            
                                        }
                                    } else {
                                        echo "No Data to show";
                                    }
                                    ?>

                                    <script>
                                        
                                        document.addEventListener('click', function (e) {
                                            if (e.target && e.target.classList.contains('edit-btn')) {
                                                let AccID = e.target.getAttribute('data-AccID');
                                                let Username = e.target.getAttribute('data-Username');
                                                let Email = e.target.getAttribute('data-Email');
                                                let AccessLevel = e.target.getAttribute('data-AccessLevel');

                                                document.getElementById('editUsername').value = Username;
                                                document.getElementById('editEmail').value = Email;
                                                document.getElementById('editAccessLevel').value = AccessLevel;

                                                document.getElementById('editUserModal').style.display = 'block';
                                            }

                                            if (e.target && e.target.classList.contains('delete-btn')) {
                                                let userID = e.target.getAttribute('data-userid');
                                                if (confirm('Are you sure you want to delete this user?')) {
                                                    // تنفيذ طلب AJAX لحذف المستخدم
                                                    fetch('delete_user.php', {
                                                        method: 'POST',
                                                        headers: {
                                                            'Content-Type': 'application/x-www-form-urlencoded',
                                                        },
                                                        body: 'userID=' + userID
                                                    })
                                                        .then(response => response.text())
                                                        .then(data => {
                                                            alert(data);
                                                            location.reload();
                                                        })
                                                        .catch(error => console.error('Error:', error));
                                                }
                                            }

                                            if (e.target && e.target.id == 'addUserBtn') {
                                                document.getElementById('addUserModal').style.display = 'block';
                                            }
                                        });

                                        document.getElementById('saveEditBtn').addEventListener('click', function () {
                                            let form = document.getElementById('editUserForm');
                                            let formData = new FormData(form);

                                            fetch('edit_user.php', {
                                                method: 'POST',
                                                body: formData
                                            })
                                                .then(response => response.text())
                                                .then(data => {
                                                    alert(data);
                                                    document.getElementById('editUserModal').style.display = 'none';
                                                    location.reload();
                                                })
                                                .catch(error => console.error('Error:', error));
                                        });

                                        document.getElementById('saveAddBtn').addEventListener('click', function () {
                                            let form = document.getElementById('addUserForm');
                                            let formData = new FormData(form);

                                            fetch('add_user.php', {
                                                method: 'POST',
                                                body: formData
                                            })
                                                .then(response => response.text())
                                                .then(data => {
                                                    alert(data);
                                                    document.getElementById('addUserModal').style.display = 'none';
                                                    location.reload();
                                                })
                                                .catch(error => console.error('Error:', error));
                                        });
                                    </script>

                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-success" type="button" data-bs-toggle="modal"
                                data-bs-target="#addUserModal">Add New User</button>

                        </div>
                    </div>
                </div>
            </div>



        </div>
        <footer class="bg-white sticky-footer">
            <div class="container my-auto">
                <div class="text-center my-auto copyright"></div>
            </div>
        </footer>
    </div>
    <a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>

    <!-- Modal لإضافة مستخدم جديد -->
    <?php
    require_once ("../config.php");
    require_once ("../function.php");
    if (isset($_POST['btn_add'])) {
        // Debug line to check if form is submitted  
        error_log("Form submitted");

        if (isset($_POST['Username'], $_POST['Password'], $_POST['Email'], $_POST['AccessLevel'])) {
            // Get user input  
            $Username = $_POST['Username'];
            $Password = $_POST['Password'];
            $Email = $_POST['Email'];
            $AccessLevel = $_POST['AccessLevel'];


            // Prepare database insertion  
            $sql = "INSERT INTO Account (Username, Password, Email, AccessLevel) VALUES (?, ?, ?, ?)";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("sssi", $Username, $Password, $Email, $AccessLevel);
            var_dump($stmt);
            // Execute the statement and check for errors  
    
            if ($stmt->execute()) {
                $message = "Registered Successfully";
                $type = "success";
            } else {
                $message = "Error: " . $stmt->error;
                $type = "error";
            }
            $stmt->close();
        } else {
            // Log if prepare fails  
            error_log("Prepare failed: " . $con->error);
        }

        $con->close();
        // Redirect based on above execution  
        header("Location: add-user.php?message=" . urlencode($message) . "&type=" . $type);
        exit();
    } else {
        error_log("Required fields are missing.");
    }

    ?>
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form name="login-form" class="clearfix" id="login-form" action="" method="post" role="form">
                        <div class="mb-3">
                            <label for="Username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="Username" name="Username" required>
                        </div>
                        <div class="mb-3">
                            <label for="Email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="Email" name="Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="Password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="Password" name="Password" required>
                        </div>
                        <div class="mb-3">
                            <label for="AccessLevel" class="form-label">AccessLevel</label>
                            <input type="text" class="form-control" id="AccessLevel" name="AccessLevel" required>
                        </div>
                        <button type="submit" class="btn btn-primary" id="btn_add" name="btn_add">Add</button>


                    </form>

                </div>
            </div>
        </div>
    </div>





</body>

</html>