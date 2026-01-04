<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Global Header (Responsive Optimized)
 * Logic  : Security Layer + IST Clock + Responsive Viewport
 */
include_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$current_page_title = ucwords(str_replace(array(".php","_"), array(""," "), basename($_SERVER['PHP_SELF'])));
if($current_page_title == "Dashboard") { $current_page_title = "Smart GatePass System"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $current_page_title; ?> | JA Square GatePass Pro</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <script src="https://jafmarketplace.in/wts/wts_receiver.php?slug=demo_projects"></script>
    
    <style>
        :root {
            --m3-surface: #fef7ff;
            --m3-on-surface: #1c1b1f;
            --m3-primary: #6750a4;
            --m3-secondary-container: #e8def8;
            --m3-on-secondary-container: #1d192b;
            --m3-outline-variant: #cac4d0;
            --m3-error: #b3261e;
        }

        body { 
            margin: 0; 
            font-family: 'Roboto', sans-serif; 
            background: var(--m3-surface); 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
        }

        .app-shell { display: flex; width: 100%; height: 100%; }
        
        .main-content { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            overflow-y: auto; 
            background: #fff; 
            border-radius: 24px 0 0 0; 
            margin-top: 8px;
            border-left: 1px solid var(--m3-outline-variant);
            border-top: 1px solid var(--m3-outline-variant);
            padding-bottom: 80px; /* Space for mobile nav */
        }

        .top-bar {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            background: var(--m3-surface);
            flex-shrink: 0;
        }

        .user-profile { display: flex; align-items: center; gap: 12px; padding: 4px 12px; border-radius: 100px; }
        .ist-clock { font-family: monospace; font-weight: 700; color: var(--m3-primary); background: #fff; padding: 4px 12px; border-radius: 8px; border: 1px solid var(--m3-outline-variant); }
        .logout-btn { color: var(--m3-error); display: flex; align-items: center; text-decoration: none; padding: 8px; border-radius: 50%; transition: background 0.2s; }
        .logout-btn:hover { background: #f9dedc; }

        /* MOBILE RESPONSIVE FIXES */
        @media (max-width: 850px) {
            .sidebar-wrapper { display: none; } /* Hide Leftbar on Mobile */
            .main-content { border-radius: 0; margin-top: 0; border: none; }
            .ist-clock { display: none; }
            .top-bar { padding: 0 16px; }
        }
    </style>
</head>
<body>

<div class="app-shell">
    <div class="sidebar-wrapper">
        <?php include 'leftbar.php'; ?>
    </div>

    <div class="main-content">
        <header class="top-bar">
            <div style="display: flex; align-items: center; gap: 16px;">
                <h1 style="font-size: 18px; font-weight: 500; margin: 0;"><?php echo $current_page_title; ?></h1>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                <div id="digitalClock" class="ist-clock">00:00:00</div>
                <div class="user-profile" style="display: flex; align-items: center; gap: 8px;">
                    <span class="material-icons-sharp" style="font-size: 32px; color: var(--m3-primary);">account_circle</span>
                    <a href="logout.php" class="logout-btn" title="Logout">
                        <span class="material-icons-sharp">power_settings_new</span>
                    </a>
                </div>
            </div>
        </header>

        <main style="padding: 16px; flex: 1;">