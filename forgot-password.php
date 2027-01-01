<!DOCTYPE html>
<html>
<?php
require ("config.php");
require_once ("function.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputUsername = $_POST['InputUser'];
    $sql = "UPDATE Account SET password='Master12345' WHERE Username='$inputUsername'";

    if ($con->query($sql) === TRUE) {
        $message = "Password reset successful!";
        $type = "success";
        header("Location: forgot-password.php?message=" . urlencode($message) . "&type=" . $type);
    } else {
        $message = "Error updating password: " . $con->error;
        $type = "error";
        header("Location: forgot-password.php?message=" . urlencode($message) . "&type=" . $type);
        
    }

    $conn->close();
}


?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Forgotten Password</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cookie">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/fonts/font-awesome.min.css">
    <link rel="stylesheet" href="assets/fonts/ionicons.min.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome5-overrides.min.css">
    <link rel="stylesheet" href="assets/css/Footer-Dark-icons.css">
    <link rel="stylesheet" href="assets/css/Hero-Clean-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" href="assets/css/Pretty-Header-.css">
    <link rel="stylesheet" href="assets/css/Simple-Bootstrap-Chat.css">
    <style>.body1{background-color: rgba(180, 159, 159, 0.534);}
    </style>
      <style>
    .message {
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
      text-align: center;
    }

    .success {
      background-color: #d4edda;
      color: #155724;
    }

    .error {
      background-color: #f8d7da;
      color: #721c24;
    }
  </style>
    
</head>

<body class="body1" >
<div class="form-container">
    <?php
    if (isset($_GET['message'])) {
      $message = $_GET['message'];
      $type = $_GET['type'];
      echo "<div class='message $type'>$message</div>";
    }
    ?>
    <div class="container ">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-12 col-xl-10">
                <div class="card shadow-lg o-hidden border-0 my-5 ">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-flex">
                                <div class="flex-grow-1 bg-password-image" style="background-image: url(&quot;assets/img/dd.jpg&quot;);"></div>
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h4 class="text-dark mb-2">Forgot Your Password?</h4>
                                        <p class="mb-4">We get it, stuff happens. Just enter your username below and we'll reset your password to "Master12345"</p>
                                    </div>
                                    <form class="user" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
                                        <div class="mb-3"><input class="form-control form-control-user" type="text" id="InputUser" aria-describedby="userhelp" placeholder="Enter Username..." name="InputUser" required></div>
                                        <button class="btn btn-primary d-block btn-user w-100" type="submit">Reset Password</button>
                                    </form>
                                    <div class="text-center">
                                        <hr><a class="small" href="login.php">Create an Account!</a>
                                    </div>
                                    <div class="text-center"><a class="small" href="login.php">Already have an account? Login!</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
    </div>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="assets/js/theme.js"></script>
</body>
</html>