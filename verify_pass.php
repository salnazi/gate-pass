<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Pass Verification (Security View)
 * Logic  : Added Manual Search Input when no ID is provided
 */
include 'header.php'; 

// Get ID from URL or POST search
$pass_id = isset($_REQUEST['id']) ? mysqli_real_escape_string($conn, $_REQUEST['id']) : '';

// 1. If NO ID provided, show the search interface
if (!$pass_id): ?>
    <div style="max-width: 450px; margin: 40px auto; padding: 20px;">
        <div style="background: white; border-radius: 28px; padding: 32px; border: 1px solid var(--out); text-align: center;">
            <div style="background: var(--m3-surface); width: 64px; height: 64px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <span class="material-icons-sharp" style="font-size: 32px; color: var(--prm);">verified_user</span>
            </div>
            <h2 style="margin: 0 0 8px 0; font-size: 22px; color: #1c1b1f;">Verify GatePass</h2>
            <p style="color: #49454f; font-size: 14px; margin-bottom: 24px;">Enter the GatePass ID manually or scan the QR code to verify visitor status.</p>
            
            <form method="GET" action="verify_pass.php" style="display: flex; flex-direction: column; gap: 16px;">
                <input type="text" name="id" placeholder="Enter Pass ID (e.g. 1001)" 
                       style="width: 100%; padding: 16px; border-radius: 12px; border: 1px solid var(--out); font-size: 16px; box-sizing: border-box; outline: none; text-align: center;" required autofocus>
                
                <button type="submit" style="background: var(--prm); color: white; border: none; padding: 16px; border-radius: 100px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span class="material-icons-sharp">search</span>
                    Verify Status
                </button>
            </form>
        </div>
    </div>
<?php 
include 'footer.php'; 
exit; 
endif; 

// 2. Logic to fetch data if ID exists
$sql = "SELECT e.*, v.name as v_name, v.phone as v_phone, h.staff_name 
        FROM {$table_prefix}entries e
        JOIN {$table_prefix}visitors v ON e.visitor_id = v.id
        LEFT JOIN {$table_prefix}hosts h ON e.host_id = h.id
        WHERE e.gate_pass_id = '$pass_id' LIMIT 1";

$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);
?>

<div style="max-width: 500px; margin: 20px auto; padding: 20px;">
    <a href="verify_pass.php" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: var(--prm); font-weight: 600; margin-bottom: 15px; font-size: 14px;">
        <span class="material-icons-sharp">arrow_back</span> Back to Search
    </a>

    <?php if ($data): ?>
        <div style="background: white; border-radius: 24px; padding: 32px; border: 1px solid var(--out); text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            
            <?php if ($data['status'] == 'Inside'): ?>
                <div style="color: #2e7d32; margin-bottom: 20px;">
                    <span class="material-icons-sharp" style="font-size: 80px;">check_circle</span>
                    <h2 style="margin: 10px 0;">VALID PASS</h2>
                    <span style="background: #e8f5e9; padding: 4px 12px; border-radius: 100px; font-size: 12px; font-weight: 700;">VISITOR IS INSIDE</span>
                </div>
            <?php else: ?>
                <div style="color: #b3261e; margin-bottom: 20px;">
                    <span class="material-icons-sharp" style="font-size: 80px;">cancel</span>
                    <h2 style="margin: 10px 0;">EXPIRED / OUT</h2>
                    <span style="background: #f9dedc; padding: 4px 12px; border-radius: 100px; font-size: 12px; font-weight: 700;">VISITOR HAS DEPARTED</span>
                </div>
            <?php endif; ?>

            <div style="background: #f6f2f7; border-radius: 16px; padding: 20px; text-align: left; display: grid; gap: 16px; border: 1px solid #eee;">
                <div>
                    <label style="font-size: 10px; color: #79747e; font-weight: 700; text-transform: uppercase;">Pass ID</label>
                    <div style="font-size: 16px; font-weight: 700;">#<?php echo $pass_id; ?></div>
                </div>
                <div>
                    <label style="font-size: 10px; color: #79747e; font-weight: 700; text-transform: uppercase;">Visitor Name</label>
                    <div style="font-size: 16px; font-weight: 600;"><?php echo htmlspecialchars($data['v_name']); ?></div>
                </div>
                <div>
                    <label style="font-size: 10px; color: #79747e; font-weight: 700; text-transform: uppercase;">Meeting With</label>
                    <div style="font-size: 16px; font-weight: 600; color: var(--prm);"><?php echo htmlspecialchars($data['staff_name'] ?? 'N/A'); ?></div>
                </div>
                <div>
                    <label style="font-size: 10px; color: #79747e; font-weight: 700; text-transform: uppercase;">Entry Time</label>
                    <div style="font-size: 14px;"><?php echo date('d M Y, h:i A', strtotime($data['check_in'])); ?></div>
                </div>
            </div>

            <?php if ($data['status'] == 'Inside'): ?>
                <a href="checkout.php?id=<?php echo $pass_id; ?>" 
                   onclick="return confirm('Check-out this visitor?')"
                   style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 24px; background: var(--prm); color: white; padding: 18px; border-radius: 100px; text-decoration: none; font-weight: 600; font-size: 16px;">
                    <span class="material-icons-sharp">logout</span>
                    PROCEED TO CHECKOUT
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="background: white; border-radius: 28px; padding: 48px 32px; border: 1px solid var(--out); text-align: center;">
            <span class="material-icons-sharp" style="font-size: 80px; color: #b3261e;">error_outline</span>
            <h2 style="color: #b3261e; margin: 15px 0;">INVALID PASS</h2>
            <p style="color: #49454f; line-height: 1.5;">The GatePass ID <b>#<?php echo htmlspecialchars($pass_id); ?></b> was not found in the JA Square records. Please check the ID and try again.</p>
            <a href="verify_pass.php" style="display: inline-block; margin-top: 20px; color: var(--prm); font-weight: 600; text-decoration: none;">Try Another ID</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>