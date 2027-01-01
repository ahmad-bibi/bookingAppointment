<?php
require_once ("../config.php");
//require_once ("../function.php");
if (!isset($_SESSION['Username'])) {
    header("Location: ../Login.php");
}
// التحقق من تسجيل الدخول
if (!isset($_SESSION['Username'])) {
    header("Location: ../Login.php");
 }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $AppID = $_POST['AppID'];

    // SQL query to attempt the update
    $sql = "UPDATE appointment SET ClientID = NULL WHERE AppID = ? AND AppDate > NOW() + INTERVAL 2 DAY";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $AppID);

    if ($stmt->execute()) {
        // Check if any rows were updated
        if ($stmt->affected_rows > 0) {
            echo "are you sure ";
        } else {
            echo "The appointment cannot be updated. It must be scheduled at least 2 days from now.";
        }
    } else {
        echo "Error: Unable to update the appointment. Please try again later.";
    }

    // Close the prepared statement and database connection
    $stmt->close();
    $con->close();
}

?>