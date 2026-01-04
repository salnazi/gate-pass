<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Navigation Sidebar (M3 Categorized)
 * Added  : Issued Pass link and Database Setup
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    .nav-drawer { 
        width: 280px; 
        background: var(--m3-surface); 
        height: 100vh; 
        display: flex; 
        flex-direction: column; 
        padding: 12px;
        box-sizing: border-box;
        border-right: 1px solid #e0e0e0;
    }
    .nav-header { 
        padding: 24px 16px; 
        font-size: 1.25rem; 
        font-weight: 500; 
        color: var(--m3-primary); 
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .nav-link { 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        padding: 12px 24px; 
        text-decoration: none; 
        color: #49454f; 
        border-radius: 100px; 
        margin-bottom: 4px;
        transition: background 0.2s;
        font-weight: 500;
        font-size: 14px;
    }
    .nav-link.active { 
        background: #e8def8; /* M3 Primary Container */
        color: #1d192b; 
    }
    .nav-link:hover:not(.active) { 
        background: rgba(103, 80, 164, 0.08); 
    }
    .nav-link .material-icons-sharp { font-size: 22px; }
    
    .drawer-label {
        padding: 20px 24px 8px;
        font-size: 11px;
        font-weight: 700;
        color: #79747e;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    /* Danger link style for DB Setup */
    .nav-link-danger:hover {
        background: #f9dedc !important;
        color: #b3261e !important;
    }

    @media (max-width: 850px) {
        .nav-drawer { display: none; }
    }
</style>

<aside class="nav-drawer">
    <div class="nav-header">
        <span class="material-icons-sharp" style="font-size: 32px; color: var(--m3-primary);">shield</span>
        JA Square
    </div>
    
    <div class="drawer-label">General</div>
    
    <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
        <span class="material-icons-sharp">dashboard</span> Dashboard
    </a>
    
    <a href="visitors.php" class="nav-link <?php echo ($current_page == 'visitors.php') ? 'active' : ''; ?>">
        <span class="material-icons-sharp">groups</span> Visitors Log
    </a>
    
    <div class="drawer-label">GatePass</div>

    <a href="issued_pass.php" class="nav-link <?php echo ($current_page == 'issued_pass.php') ? 'active' : ''; ?>">
        <span class="material-icons-sharp">confirmation_number</span> Issued Pass
    </a>

    <a href="scan.php" class="nav-link <?php echo ($current_page == 'scan.php') ? 'active' : ''; ?>">
        <span class="material-icons-sharp">qr_code_scanner</span> Scan Pass
    </a>

    <a href="verify_pass.php" class="nav-link <?php echo ($current_page == 'verify_pass.php') ? 'active' : ''; ?>" target='_blank'>
        <span class="material-icons-sharp">verified_user</span> Verify Pass
    </a>

    <a href="digital_pass.php" class="nav-link <?php echo ($current_page == 'digital_pass.php') ? 'active' : ''; ?>" target='_blank'>
        <span class="material-icons-sharp">contactless</span> Digital Pass
    </a>

    <div class="drawer-label">Administration</div>

    <a href="staff.php" class="nav-link <?php echo ($current_page == 'staff.php') ? 'active' : ''; ?>">
        <span class="material-icons-sharp">badge</span> Staff Directory
    </a>

    <a href="reports.php" class="nav-link <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
        <span class="material-icons-sharp">summarize</span> Reports
    </a>

    <a href="db_setup.php" class="nav-link nav-link-danger" onclick="return confirm('WARNING: This will drop all tables and recreate the database. All existing data will be lost. Proceed?')">
        <span class="material-icons-sharp">settings_backup_restore</span> Reset Database
    </a>

    <div style="margin-top: auto; padding-top: 20px;">
        <a href="logout.php" class="nav-link" style="color: var(--err);">
            <span class="material-icons-sharp">logout</span> Logout
        </a>
    </div>
</aside>