<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

if (isset($_POST['complaint_id'])) {
    $complaint_id = $_POST['complaint_id'];
    
    // Update the status to 'Solved'
    $sql = "UPDATE complaints SET status = 'Solved' WHERE id = '$complaint_id'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?success=1");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>
