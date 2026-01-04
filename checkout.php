<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Checkout Processing
 * Logic  : Updates status to 'Completed' and sets check_out time.
 */
include 'db_connect.php';

// Check if user is logged in (Only guards can checkout)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pass_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if ($pass_id) {
    // Update the entry status and check_out time
    $sql = "UPDATE {$table_prefix}entries 
            SET status = 'Completed', check_out = NOW() 
            WHERE gate_pass_id = '$pass_id' AND status = 'Inside'";

    if (mysqli_query($conn, $sql)) {
        if (mysqli_affected_rows($conn) > 0) {
            header("Location: dashboard.php?success=Visitor Checked Out Successfully");
        } else {
            header("Location: dashboard.php?error=Visitor already checked out or invalid ID");
        }
    } else {
        header("Location: dashboard.php?error=Database Error: " . mysqli_error($conn));
    }
} else {
    header("Location: dashboard.php");
}
exit;