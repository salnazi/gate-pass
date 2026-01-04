<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Entry Processing Logic
 * Logic  : Handle Visitor check-in, check for existing visitor, and link user ID
 */
session_start();
include 'db_connect.php';

// Check if user is logged in to satisfy the 'added_by' foreign key
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=Session expired. Please login again.");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Capture Form Data (Corrected keys to match dashboard.php)
    $v_name   = mysqli_real_escape_string($conn, $_POST['v_name']);
    $v_phone  = mysqli_real_escape_string($conn, $_POST['v_phone']);
    $purpose  = mysqli_real_escape_string($conn, $_POST['purpose']);
    $host_id  = intval($_POST['host_id']);
    $added_by = $_SESSION['user_id']; // Logged in User ID

    // 2. Handle Visitor (Check if exists, else insert)
    $visitor_query = mysqli_query($conn, "SELECT id FROM {$table_prefix}visitors WHERE phone = '$v_phone'");
    
    if (mysqli_num_rows($visitor_query) > 0) {
        $v_row = mysqli_fetch_assoc($visitor_query);
        $visitor_id = $v_row['id'];
    } else {
        $insert_v = mysqli_query($conn, "INSERT INTO {$table_prefix}visitors (name, phone) VALUES ('$v_name', '$v_phone')");
        $visitor_id = mysqli_insert_id($conn);
    }

    // 3. Generate Unique Gate Pass ID (e.g., GP-2026-101)
    $gate_pass_id = "GP-" . date('Y') . "-" . rand(1000, 9999);

    // 4. Insert Entry Record
    $sql = "INSERT INTO {$table_prefix}entries 
            (visitor_id, host_id, added_by, status, purpose, check_in, gate_pass_id) 
            VALUES 
            ($visitor_id, $host_id, $added_by, 'Inside', '$purpose', NOW(), '$gate_pass_id')";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?success=Entry Registered! Pass ID: $gate_pass_id");
    } else {
        // Log error for debugging if FK fails again
        $error_msg = mysqli_error($conn);
        header("Location: dashboard.php?error=Database Error: " . urlencode($error_msg));
    }
} else {
    header("Location: dashboard.php");
}
exit;