<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Issued Pass Records (M3 Styled)
 */
include 'header.php';

// Fetch all entries
$sql = "SELECT e.*, v.name as v_name, v.phone as v_phone, h.staff_name 
        FROM {$table_prefix}entries e
        JOIN {$table_prefix}visitors v ON e.visitor_id = v.id
        LEFT JOIN {$table_prefix}hosts h ON e.host_id = h.id
        ORDER BY e.check_in DESC";
$result = mysqli_query($conn, $sql);
?>

<style>
    /* Table Container Styling */
    .table-card {
        background: white;
        border-radius: 24px;
        border: 1px solid #cac4d0;
        overflow: hidden;
        margin-top: 16px;
    }

    .compact-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .compact-table th {
        background: #f6f2f7;
        padding: 16px;
        text-align: left;
        font-weight: 500;
        color: #49454f;
        border-bottom: 1px solid #cac4d0;
    }

    .compact-table td {
        padding: 16px;
        border-bottom: 1px solid #f2f0f4;
        vertical-align: middle;
        color: #1c1b1f;
    }

    .compact-table tr:last-child td { border-bottom: none; }
    .compact-table tr:hover { background-color: #fbf8fd; }

    /* Custom Scrollbar for Mobile */
    @media (max-width: 850px) {
        .table-card { overflow-x: auto; }
        .compact-table { min-width: 700px; }
    }

    /* M3 Status Badge */
    .status-badge {
        padding: 6px 12px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .action-btn {
        text-decoration: none;
        display: inline-flex;
        padding: 8px;
        border-radius: 50%;
        transition: background 0.2s;
    }

    .action-btn:hover { background: rgba(103, 80, 164, 0.08); }
</style>

<div style="padding: 24px; max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="margin: 0; font-size: 28px; font-weight: 400; color: var(--m3-primary);">Issued Passes</h2>
            <p style="margin: 4px 0 0 0; color: #49454f;">Complete history of visitor movement</p>
        </div>
        <a href="dashboard.php" style="background: var(--m3-primary); color: white; padding: 12px 24px; border-radius: 100px; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px;">
            <span class="material-icons-sharp">add</span> New Entry
        </a>
    </div>

    <div class="table-card">
        <table class="compact-table">
            <thead>
                <tr>
                    <th>Pass ID</th>
                    <th>Visitor Information</th>
                    <th>Host / Purpose</th>
                    <th>Timing</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $is_inside = ($row['status'] == 'Inside');
                        $st_color = $is_inside ? '#146c2e' : '#49454f';
                        $st_bg = $is_inside ? '#cce8d1' : '#e6e1e5';
                    ?>
                        <tr>
                            <td style="font-family: monospace; font-weight: 700; color: var(--m3-primary); font-size: 15px;">
                                #<?php echo $row['gate_pass_id']; ?>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($row['v_name']); ?></div>
                                <div style="font-size: 12px; color: #79747e;"><?php echo htmlspecialchars($row['v_phone']); ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($row['staff_name'] ?? 'N/A'); ?></div>
                                <div style="font-size: 12px; color: #79747e;"><?php echo htmlspecialchars($row['purpose']); ?></div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 4px;">
                                    <span class="material-icons-sharp" style="font-size: 14px; color: #2e7d32;">login</span>
                                    <b>In:</b> <?php echo date('h:i A', strtotime($row['check_in'])); ?>
                                </div>
                                <?php if(!$is_inside): ?>
                                    <div style="display: flex; align-items: center; gap: 4px; color: #b3261e; margin-top: 4px;">
                                        <span class="material-icons-sharp" style="font-size: 14px;">logout</span>
                                        <b>Out:</b> <?php echo date('h:i A', strtotime($row['check_out'])); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-badge" style="background: <?php echo $st_bg; ?>; color: <?php echo $st_color; ?>;">
                                    <span class="material-icons-sharp" style="font-size: 12px;">
                                        <?php echo $is_inside ? 'fiber_manual_record' : 'history'; ?>
                                    </span>
                                    <?php echo strtoupper($row['status']); ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 4px; justify-content: flex-end;">
                                    <a href="digital_pass.php?id=<?php echo $row['gate_pass_id']; ?>" class="action-btn" title="View Digital Pass" style="color: var(--m3-primary);">
                                        <span class="material-icons-sharp">contactless</span>
                                    </a>
                                    <a href="verify_pass.php?id=<?php echo $row['gate_pass_id']; ?>" class="action-btn" title="Verify" style="color: #0061a4;">
                                        <span class="material-icons-sharp">verified_user</span>
                                    </a>
                                    <?php if($is_inside): ?>
                                        <a href="checkout.php?id=<?php echo $row['gate_pass_id']; ?>" onclick="return confirm('Check-out visitor?')" class="action-btn" title="Quick Checkout" style="color: #b3261e;">
                                            <span class="material-icons-sharp">exit_to_app</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="padding: 60px; text-align: center; color: #79747e;">No passes have been issued yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>