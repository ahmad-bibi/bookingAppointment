<?php
require_once("../config.php");

if (!isset($_SESSION['Username'])) {
    header("Location: ../Login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $AppID = $_POST['AppID'];

    // التحقق من صحة المعرف
    if (isset($_SESSION['AccID']) && !empty($AppID)) {
        $AccID = $_SESSION['AccID'];
        
        // استخدام معاملات مهيأة لتحديث البيانات
        $sql = "UPDATE appointment 
                SET ClientID = (SELECT client.ClientID 
                                FROM client 
                                JOIN account ON client.AccID = account.AccID 
                                WHERE account.AccID = ?) 
                WHERE AppID = ? AND ClientID IS NULL";
                
        $stmt = $con->prepare($sql);
      
        if ($stmt) {
            $stmt->bind_param("ii", $AccID, $AppID);

            if ($stmt->execute()) {
                echo "اهلا بك";
            } else {
                echo "Error updating record: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing statement: " . $con->error;
        }
    
    } else {
        echo "Invalid AppID or session not set.";
    }

    $con->close();
}
?>
