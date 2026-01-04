<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Digital Gate Pass (Local QR Version)
 * Logic  : Fixed variable mismatch and added demo selection screen.
 */
include_once 'db_connect.php';
include_once 'phpqrcode/qrlib.php'; 

// 1. FIXED: Get ID from URL using 'id' (to match your menu) or 'pass_id'
$pass_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 
          (isset($_GET['pass_id']) ? mysqli_real_escape_string($conn, $_GET['pass_id']) : '');

// 2. DEMO ENHANCEMENT: If no ID is provided, show a selection list instead of crashing
if (empty($pass_id)) {
    // For demo purposes, let's fetch the last 5 issued passes to choose from
    $list_sql = "SELECT e.gate_pass_id, v.name FROM {$table_prefix}entries e 
                 JOIN {$table_prefix}visitors v ON e.visitor_id = v.id 
                 ORDER BY e.id DESC LIMIT 5";
    $list_res = mysqli_query($conn, $list_sql);
    
    echo "<body style='font-family:sans-serif; background:#f3f3f3; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;'>";
    echo "<div style='background:white; padding:30px; border-radius:24px; box-shadow:0 4px 20px rgba(0,0,0,0.1); text-align:center; max-width:400px; width:90%;'>";
    echo "<h2 style='color:#6750a4;'>Digital Pass Portal</h2>";
    echo "<p style='color:#666;'>No Pass ID provided in URL.<br>Please select a recent pass to view:</p>";
    while($row = mysqli_fetch_assoc($list_res)){
        echo "<a href='digital_pass.php?id={$row['gate_pass_id']}' style='display:block; padding:12px; margin:8px 0; background:#f0ebf7; color:#6750a4; text-decoration:none; border-radius:12px; font-weight:bold;'>#{$row['gate_pass_id']} - {$row['name']}</a>";
    }
    echo "<br><a href='dashboard.php' style='color:#777; font-size:14px;'>Return to Dashboard</a>";
    echo "</div></body>";
    exit;
}

// 3. Fetch Entry Details with Joins
$sql = "SELECT e.*, v.name as visitor_name, v.phone as visitor_phone, h.staff_name, h.department 
        FROM {$table_prefix}entries e
        JOIN {$table_prefix}visitors v ON e.visitor_id = v.id
        LEFT JOIN {$table_prefix}hosts h ON e.host_id = h.id
        WHERE e.gate_pass_id = '$pass_id' 
        LIMIT 1";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h2 style='color:red;'>Gate Pass Not Found</h2>
            <p>The ID <b>$pass_id</b> does not exist in our records.</p>
            <a href='dashboard.php'>Back to Dashboard</a>
         </div>");
}

// 4. Generate QR Code using local library
ob_start();
QRcode::png($data['gate_pass_id'], null, QR_ECLEVEL_M, 10, 2);
$image_data = ob_get_contents();
ob_end_clean();
$base64_qr = base64_encode($image_data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gate Pass - <?php echo $data['gate_pass_id']; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Space+Mono:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    
    <style>
        :root {
            --m3-primary: #6750a4;
            --m3-surface: #fef7ff;
            --m3-on-surface: #1c1b1f;
            --m3-success: #2e7d32;
        }

        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f3f3f3;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .pass-container {
            background: white;
            width: 100%;
            max-width: 360px;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }

        .header-brand {
            background: var(--m3-primary);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .qr-wrapper {
            padding: 30px;
            text-align: center;
            background: #fff;
        }

        .qr-wrapper img {
            width: 220px;
            height: 220px;
            border-radius: 12px;
            border: 1px solid #eee;
        }

        .pass-code {
            font-family: 'Space Mono', monospace;
            font-size: 24px;
            font-weight: 700;
            color: var(--m3-on-surface);
            margin-top: 15px;
            letter-spacing: 2px;
        }

        .info-grid {
            padding: 24px;
            background: #fafafa;
            border-top: 2px dashed #d1d1d1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            position: relative;
        }

        .info-item label {
            display: block;
            font-size: 10px;
            color: #79747e;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .info-item span {
            font-size: 14px;
            font-weight: 500;
            color: #1c1b1f;
        }

        .full-row { grid-column: span 2; }

        .info-grid::before, .info-grid::after {
            content: '';
            position: absolute;
            width: 24px;
            height: 24px;
            background: #f3f3f3;
            border-radius: 50%;
            top: -12px;
        }
        .info-grid::before { left: -12px; }
        .info-grid::after { right: -12px; }

        .status-footer {
            background: #e8f5e9;
            color: var(--m3-success);
            text-align: center;
            padding: 12px;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .action-btns {
            margin-top: 24px;
            display: flex;
            gap: 12px;
        }

        .btn-icon {
            background: white;
            border: 1px solid #ddd;
            padding: 12px 20px;
            border-radius: 100px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--m3-on-surface);
            text-decoration: none;
        }

        @media print {
            .action-btns, .status-footer { display: none; }
            body { background: white; padding: 0; }
            .pass-container { box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body>

<div class="pass-container">
    <div class="header-brand">
        <div style="font-size: 12px; opacity: 0.9; font-weight: 500;">JA SQUARE PRO</div>
        <div style="font-size: 20px; font-weight: 700; margin-top: 4px;">DIGITAL GATE PASS</div>
    </div>

    <div class="qr-wrapper">
        <img src="data:image/png;base64,<?php echo $base64_qr; ?>" alt="QR Code">
        <div class="pass-code"><?php echo $data['gate_pass_id']; ?></div>
    </div>

    <div class="info-grid">
        <div class="info-item full-row">
            <label>Visitor Name</label>
            <span><?php echo htmlspecialchars($data['visitor_name']); ?></span>
        </div>
        <div class="info-item">
            <label>Entry Time</label>
            <span><?php echo date('h:i A', strtotime($data['check_in'])); ?></span>
        </div>
        <div class="info-item">
            <label>Date</label>
            <span><?php echo date('d M Y', strtotime($data['check_in'])); ?></span>
        </div>
        <div class="info-item">
            <label>Meeting With</label>
            <span><?php echo htmlspecialchars($data['staff_name'] ?? 'N/A'); ?></span>
        </div>
        <div class="info-item">
            <label>Department</label>
            <span><?php echo htmlspecialchars($data['department'] ?? 'General'); ?></span>
        </div>
    </div>

    <div class="status-footer">
        <span class="material-icons-sharp" style="font-size: 18px;">check_circle</span>
        AUTHORIZED ENTRY
    </div>
</div>

<div class="action-btns">
    <button class="btn-icon" onclick="window.print()">
        <span class="material-icons-sharp">print</span> Print
    </button>
    <a href="dashboard.php" class="btn-icon">
        <span class="material-icons-sharp">home</span> Home
    </a>
</div>

</body>
</html>