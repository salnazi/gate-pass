<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Logout Handler
 */
include 'db_connect.php';

// Clear all session data
$_SESSION = array();
session_destroy();

// Redirect to login page
header("Location: index.php");
exit;
?>