<?php
require_once ("../config.php");
require_once ("../function.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userID = $_POST['userID'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $accesslevel = $_POST['accesslevel'];

    $sql = "UPDATE Account SET Username = ?, Email = ?, AccessLevel = ? WHERE AccID = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssi", $username, $email, $accesslevel, $userID);

    if ($stmt->execute()) {
        echo "User updated successfully";
    } else {
        echo "Error updating user: " . $con->error;
    }

    $stmt->close();
    $con->close();
}
?>