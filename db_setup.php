<?php
/**
 * Author : Salim Nazir / JA Square
 * Logic  : Upgraded DB Setup with 'added_by' column and Full Schema
 */
include 'db_connect.php';

// Table Names
$table_visitors = $table_prefix . "visitors";
$table_entries  = $table_prefix . "entries";
$table_hosts    = $table_prefix . "hosts";
$table_users    = $table_prefix . "users";

// Disable foreign key checks to allow clean dropping
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// 1. Users Table
$conn->query("DROP TABLE IF EXISTS $table_users");
$conn->query("CREATE TABLE $table_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('Admin', 'Guard') DEFAULT 'Guard',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// 2. Hosts Table
$conn->query("DROP TABLE IF EXISTS $table_hosts");
$conn->query("CREATE TABLE $table_hosts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_name VARCHAR(100) NOT NULL,
    department VARCHAR(50),
    staff_email VARCHAR(100),
    staff_phone  VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// 3. Visitors Table
$conn->query("DROP TABLE IF EXISTS $table_visitors");
$conn->query("CREATE TABLE $table_visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// 4. Entries Table (Added 'added_by' column)
$conn->query("DROP TABLE IF EXISTS $table_entries");
$conn->query("CREATE TABLE $table_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT,
    host_id INT,
    added_by INT,
    status ENUM('Inside', 'Completed') DEFAULT 'Inside',
    purpose VARCHAR(100),
    check_in DATETIME,
    check_out DATETIME,
    gate_pass_id VARCHAR(20) UNIQUE,
    FOREIGN KEY (visitor_id) REFERENCES $table_visitors(id),
    FOREIGN KEY (host_id) REFERENCES $table_hosts(id),
    FOREIGN KEY (added_by) REFERENCES $table_users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

// INSERT DEFAULT ADMIN (Password: admin123)
$default_pass = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT INTO $table_users (username, password, full_name, role) 
              VALUES ('admin', '$default_pass', 'System Admin', 'Admin')");

echo "<h3>Database Upgraded Successfully!</h3>";
echo "<p>Table 'entries' now includes 'added_by'. Run this file once to fix the error.</p>";
echo "<br><a href='index.php'>Go to Login</a>";
?>