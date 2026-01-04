<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Dashboard with Split Entry Form (Staff-Uniform Style)
 * Logic  : Fixed Mobile Checkout Button Boundaries
 */
include 'header.php';

// 1. Fetch Summary Stats
$count_inside = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}entries WHERE status='Inside'"))['total'] ?? 0;
$count_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}entries WHERE DATE(check_in) = CURDATE()"))['total'] ?? 0;
$count_staff = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}hosts WHERE is_active=1"))['total'] ?? 0;

// 2. Success/Error Messages
$msg = isset($_GET['success']) ? $_GET['success'] : '';
$err = isset($_GET['error']) ? $_GET['error'] : '';
?>

<style>
    :root { --prm: #6750A4; --out: #cac4d0; --err: #ba1a1a; }

    /* Dashboard Grid Layout */
    .dashboard-container { display: grid; grid-template-columns: 280px 1fr; gap: 20px; padding: 10px; align-items: start; }
    
    .sidebar-form { background: white; border-radius: 12px; padding: 16px; border: 1px solid var(--out); position: sticky; top: 10px; }
    .m3-input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--out); margin-bottom: 12px; font-size: 14px; box-sizing: border-box; outline: none; }
    .m3-input:focus { border-color: var(--prm); }
    
    .submit-btn { 
        width: 100%; background: var(--prm); color: white; border: none; padding: 12px; 
        border-radius: 100px; font-weight: 600; cursor: pointer; display: flex; 
        align-items: center; justify-content: center; gap: 8px; 
    }

    /* Table Styles */
    .table-card { background: white; border-radius: 12px; border: 1px solid var(--out); overflow: hidden; }
    .compact-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .compact-table th { background: #f6f2f7; padding: 14px 16px; text-align: left; font-size: 11px; color: #49454f; text-transform: uppercase; }
    .compact-table td { padding: 12px 16px; border-bottom: 1px solid #f2f0f4; vertical-align: middle; }
    
    .checkout-btn {
        display: inline-flex; align-items: center; gap: 6px; background: var(--prm); color: white; 
        text-decoration: none; padding: 6px 16px; border-radius: 100px; font-size: 12px; font-weight: 600;
        transition: background 0.2s;
    }
    .checkout-btn:active { background: #4f378b; }

    /* Stats Section */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; padding: 0 10px; }
    .stat-mini-card { background: white; border: 1px solid var(--out); padding: 12px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px; }
    
    @media (max-width: 850px) {
        .stats-row { grid-template-columns: repeat(3, 1fr); gap: 8px; padding: 0 5px; }
        .stat-mini-card { padding: 8px; flex-direction: column; text-align: center; gap: 4px; }
        .stat-mini-card .material-icons-sharp { font-size: 20px; }
        .stat-label { font-size: 8px !important; }
        .stat-value { font-size: 14px !important; }

        .dashboard-container { grid-template-columns: 1fr; }
        .compact-table thead { display: none; }
        
        /* Fixed mobile card boundaries */
        .live-row { 
            display: flex; 
            flex-direction: column; 
            padding: 16px; 
            border-bottom: 8px solid #f2f0f4 !important; 
            box-sizing: border-box;
        }
        .live-row td { 
            display: block; 
            padding: 4px 0 !important; 
            border: none !important; 
            width: 100%; 
            text-align: left !important; /* Ensure content doesn't push right */
            box-sizing: border-box;
        }
        
        /* Ensure button stays within card and fills width */
        .action-cell {
            padding-top: 12px !important;
            margin-top: 8px;
            border-top: 1px solid #eee !important;
        }
        .checkout-btn { 
            display: flex; 
            width: 100%; 
            justify-content: center; 
            padding: 14px; 
            box-sizing: border-box;
        }
    }
    
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
</style>

<div class="stats-row">
    <div class="stat-mini-card">
        <span class="material-icons-sharp" style="color:var(--prm)">sensor_occupied</span>
        <div>
            <div class="stat-label" style="font-size: 10px; color: #79747e; font-weight: 700;">INSIDE NOW</div>
            <div class="stat-value" style="font-size: 18px; font-weight: 800;"><?php echo $count_inside; ?></div>
        </div>
    </div>
    <div class="stat-mini-card">
        <span class="material-icons-sharp" style="color:#0061a4">today</span>
        <div>
            <div class="stat-label" style="font-size: 10px; color: #79747e; font-weight: 700;">TODAY TOTAL</div>
            <div class="stat-value" style="font-size: 18px; font-weight: 800;"><?php echo $count_today; ?></div>
        </div>
    </div>
    <div class="stat-mini-card">
        <span class="material-icons-sharp" style="color:#2e7d32">badge</span>
        <div>
            <div class="stat-label" style="font-size: 10px; color: #79747e; font-weight: 700;">ACTIVE STAFF</div>
            <div class="stat-value" style="font-size: 18px; font-weight: 800;"><?php echo $count_staff; ?></div>
        </div>
    </div>
</div>

<div class="dashboard-container">
    <aside>
        <div class="sidebar-form">
            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: var(--prm); display: flex; align-items: center; gap: 8px;">
                <span class="material-icons-sharp">person_add</span> New Entry
            </h3>
            <form action="process_entry.php" method="POST">
                <input type="text" name="v_name" class="m3-input" placeholder="Visitor Name" required>
                <input type="tel" name="v_phone" class="m3-input" placeholder="Phone Number" required>
                <input type="text" name="purpose" class="m3-input" placeholder="Purpose of Visit" required>
                
                <select name="host_id" class="m3-input" required>
                    <option value="">Select Host (Staff)</option>
                    <?php 
                    $hosts = mysqli_query($conn, "SELECT id, staff_name FROM {$table_prefix}hosts WHERE is_active=1 ORDER BY staff_name ASC");
                    while($h = mysqli_fetch_assoc($hosts)) echo "<option value='{$h['id']}'>{$h['staff_name']}</option>";
                    ?>
                </select>

                <button type="submit" class="submit-btn">
                    <span class="material-icons-sharp" style="font-size: 18px;">check_circle</span>
                    Check-in Now
                </button>
            </form>
        </div>
    </aside>

    <main style="min-width: 0;">
        <div class="table-card">
            <div style="padding: 14px 16px; border-bottom: 1px solid #f2f0f4; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #1c1b1f; display: flex; align-items: center; gap: 8px;">
                    <span class="material-icons-sharp" style="font-size: 18px; color: var(--prm);">visibility</span>
                    LIVE PRESENCE
                </h3>
                <div style="display: flex; align-items: center; gap: 6px;">
                     <div style="width: 6px; height: 6px; background: var(--err); border-radius: 50%; animation: pulse 1.5s infinite;"></div>
                     <span style="font-size: 10px; font-weight: 800; color: var(--err);">LIVE</span>
                </div>
            </div>

            <table class="compact-table">
                <thead>
                    <tr>
                        <th>Visitor Details</th>
                        <th>Host / Purpose</th>
                        <th>In-Time</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $active_sql = "SELECT e.*, v.name as v_name, h.staff_name 
                                   FROM {$table_prefix}entries e
                                   JOIN {$table_prefix}visitors v ON e.visitor_id = v.id
                                   LEFT JOIN {$table_prefix}hosts h ON e.host_id = h.id
                                   WHERE e.status = 'Inside' ORDER BY e.check_in DESC";
                    $active_res = mysqli_query($conn, $active_sql);

                    if($active_res && mysqli_num_rows($active_res) > 0):
                        while($row = mysqli_fetch_assoc($active_res)): ?>
                            <tr class="live-row">
                                <td>
                                    <div style="font-weight: 600; color: #1c1b1f;"><?php echo htmlspecialchars($row['v_name']); ?></div>
                                    <div style="font-size: 11px; color: #79747e;">Pass ID: #<?php echo $row['gate_pass_id']; ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--prm);"><?php echo htmlspecialchars($row['staff_name'] ?? 'N/A'); ?></div>
                                    <div style="font-size: 11px; color: #79747e;"><?php echo htmlspecialchars($row['purpose']); ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;"><?php echo date('h:i A', strtotime($row['check_in'])); ?></div>
                                </td>
                                <td class="action-cell" style="text-align: right;">
                                    <a href="checkout.php?id=<?php echo $row['gate_pass_id']; ?>" 
                                       onclick="return confirm('Check-out visitor?')" class="checkout-btn">
                                        <span class="material-icons-sharp" style="font-size: 14px;">logout</span>
                                        Out
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; 
                    else: ?>
                        <tr><td colspan="4" style="padding: 40px; text-align: center; color: #79747e;">No active visitors inside.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include 'footer.php'; ?>