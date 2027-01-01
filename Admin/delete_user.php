<?php
require_once ("../config.php");
require_once ("../function.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userID = $_POST['userID'];

    // إجراء عملية الحذف
    $sql = "DELETE FROM Account WHERE AccID = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $userID);

    if ($stmt->execute()) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $con->error;
    }

    $stmt->close();
    $con->close();
}
?>