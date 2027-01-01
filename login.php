<?php
//require_once("function.php");


ob_start();   // بدء عملية الاتصال
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}  // بدء الجلسة

// التحقق من انتهاء الجلسة بسبب عدم النشاط
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 3600)) {
    session_unset();
    session_destroy();
} else {
    $_SESSION['LAST_ACTIVITY'] = time();
}

defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);

defined('TEMPLATE_FRONT') ? null : define('TEMPLATE_FRONT', __DIR__ . DS . "templates/front");
defined('TEMPLATE_BACK') ? null : define('TEMPLATE_BACK', __DIR__ . DS . "templates/back");

defined('HOST') ? null : define('HOST', "localhost");
defined('USER') ? null : define('USER', "root");
defined('PASS') ? null : define('PASS', "");
defined('NAME') ? null : define('NAME', "dabeerniDB");

$con = mysqli_connect(HOST, USER, PASS, NAME);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}



// عملية تسجيل الدخول
if (isset($_POST['Btn_login'])) {
    if (isset($_POST['User']) && isset($_POST['Pass'])) {
        $inputUsername = mysqli_real_escape_string($con, $_POST['User']);
        $inputPassword = mysqli_real_escape_string($con, $_POST['Pass']);

        // الاستعلام لجلب المستخدم
        $query = "SELECT * FROM Account WHERE Username = '$inputUsername' AND Password = '$inputPassword'";
        $select_query = mysqli_query($con, $query);

        if ($select_query->num_rows > 0) {
            $row = $select_query->fetch_assoc();
            $AccID = $row['AccID'];
            $AccessLvl = $row['AccessLevel'];

            // تخزين البيانات في الجلسة
            $_SESSION['AccID'] = $AccID;
            $_SESSION['Username'] = $inputUsername;
            $_SESSION['AccessLevel'] = $AccessLvl;

            // إعادة التوجيه بناءً على مستوى الوصول
            if ($AccessLvl == 1) {
                header("Location: Admin/adminIndex.php");
            } else if ($AccessLvl == 2) {
                header("Location: Company/companyindex.php");
            } else if ($AccessLvl == 3) {
                header("Location: Client/clientindex.php");
            } else {
                $message = "Access level not defined.";
                $type = "error";
                header("Location: login.php?message=" . urlencode($message) . "&type=" . $type);
            }
        } else {
            $message = "Name and/or password is not correct.";
            $type = "error";
            header("Location: login.php?message=" . urlencode($message) . "&type=" . $type);
        }
    } else {
        $message = "Please fill in all fields.";
        $type = "error";
        header("Location: login.php?message=" . urlencode($message) . "&type=" . $type);
    }
}
?>


<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="assets\css\style.css">
  <link href="https://fonts.googleapis.com/css?family=Heebo:400,700|IBM+Plex+Sans:600" rel="stylesheet">
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Dabeerni</title>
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

<body>
  <div class="form-container">

    <div class="login-container" id="login-container">
      <h1 class="title">Log In</h1>
      <p class="desc">Login to your account</p>
      <form name="login-form" class="clearfix" id="login-form" action="" method="post" role="form">
        <div class="input-container">

          <input id="User" name="User" type="text" placeholder="Enter Your Username" autofocus required>
        </div>
        <div class="input-container">
          <input id="Pass" name="Pass" type="password" placeholder="Enter Your Password" required>
        </div>
        <div class="account-controls">
          <a href="forgot-password.php">Forgot Password?</a>
        </div>
        <br>
        <div class="account-controls">
          <button type="submit" name="Btn_login" id="Btn_login" class="btn btn-dark btn-sm" >Go <i
              class="fas fa-angle-right"></i>
          </button>

        </div>
        <?php
    if (isset($_GET['message'])) {
      $message = $_GET['message'];
      $type = $_GET['type'];
      echo "<div class='message $type'>$message</div>";
    }
    ?>
      </form>
      <span class="line"></span>

      <span class="signup-text">Don't have an account yet?
        <a id="signup-form-toggler">Sign up</a></span>
      <div class="account-controls">
        <a href="index.php">Back to Main</a>
      </div>
    </div>
    <?php
    if (isset($_POST['Btn_register'])) {
      if (isset($_POST['RUser']) && isset($_POST['RPass']) && isset($_POST['RPass2']) && isset($_POST['RMail']) && isset($_POST['UserType'])) {

        // استلام البيانات من النموذج
        $username = $_POST['RUser'];
        $email = $_POST['RMail'];
        $password = $_POST['RPass'];
        $confirm_password = $_POST['RPass2'];
        $user_type = $_POST['UserType'];

        // التحقق من تطابق كلمة السر
        if ($password != $confirm_password) {
          $message = "Password Don't Match";
          $type = "error";
          header("Location: login.php?message=" . urlencode($message) . "&type=" . $type);
          exit();
        }
        // إعداد الاستعلام لإدخال المستخدم الجديد
        $sql = "INSERT INTO Account (Username, Password, Email,  AccessLevel) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssi", $username, $password, $email, $user_type);

        // تنفيذ الاستعلام والتحقق من النجاح
        if ($stmt->execute()) {
          $message = "Registerd Successfully";
          $type = "success";
        } else {
          $message = "Error: " . $stmt->error;
          $type = "error";
        }

        // إغلاق الاتصال بقاعدة البيانات
        $stmt->close();
        $con->close();
        header("Location: login.php?message=" . urlencode($message) . "&type=" . $type);
        exit();

      }
    }
    ?>
    <div class="placeholder-banner" id="banner">
      <img src="assets\img\dd.JPG" alt="" class="banner">
    </div>
    <div class="signup-container" id="signup-container">
      <h1 class="title">Signup</h1>
      <p class="desc">Create your account</p>
      <form name="register-form" class="clearfix" id="login-form" action="" method="post" role="form">
        <div class="input-container">
          <input id="RUser" name="RUser" type="text" placeholder="Enter Username" required>
        </div>
        <div class="input-container">
          <input id="RMail" name="RMail" type="email" placeholder="Enter Email" required>
        </div>
        <div class="input-container">
          <input id="RPass" name="RPass" type="password" placeholder="Enter Password" required>
        </div>
        <div class="input-container">
          <input id="RPass2" name="RPass2" type="password" placeholder="Retype Password" required>
        </div>
        <div>
          <label class="radio-custom">Client
            <input type="radio" id="client" name="UserType" value="3" checked="checked" required>
            <span class="checkmark"></span>
          </label>

          <label class="radio-custom">Company
            <input type="radio" id="company" name="UserType" value="2" required>
            <span class="checkmark"></span>
          </label>
        </div>
  </br>
        <div class="account-controls">
          <button type="submit" name="Btn_register" id="Btn_register" class="btn btn-dark btn-sm">Go <i
              class="fas fa-angle-right"></i></button>
        </div>
        <?php
    if (isset($_GET['message'])) {
      $message = $_GET['message'];
      $type = $_GET['type'];
      echo "<div class='message $type'>$message</div>";
    }
    ?>
      </form>
      <span class="signup-text">Already have an account? <a id="login-form-toggler">Login here</a></span>
      <div class="account-controls">
        <a href="index.php">Back to Main</a>
      </div>

    </div>
    <script src="assets\js\myscript.js"></script>
</body>

</html>