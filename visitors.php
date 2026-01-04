<?php 
/**
 * Author : Salim Nazir / JA Square
 * Module : Visitor History Log (Uniform Compact UI)
 * Logic  : Fixed Mobile Action Bar & Pagination
 */
include 'header.php'; 

// 1. Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

$count_res = mysqli_query($conn, "SELECT count(id) AS total FROM {$table_prefix}entries");
$total_rows = mysqli_fetch_assoc($count_res)['total'] ?? 0;
$total_pages = ceil($total_rows / $limit);
?>

<style>
    :root { --prm: #6750A4; --out: #cac4d0; }

    .log-container { padding: 10px; display: flex; flex-direction: column; gap: 15px; }
    
    /* Action Bar - Improved for Mobile */
    .action-bar { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        background: white; 
        padding: 12px 16px; 
        border-radius: 12px; 
        border: 1px solid var(--out); 
        gap: 12px;
        flex-wrap: wrap; /* Allows wrapping */
    }

    .controls-wrapper {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-grow: 1;
        justify-content: flex-end;
    }

    .table-card { background: white; border-radius: 12px; border: 1px solid var(--out); overflow: hidden; }
    .compact-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .compact-table th { background: #f6f2f7; padding: 12px 16px; text-align: left; font-size: 11px; color: #49454f; text-transform: uppercase; border-bottom: 1px solid var(--out); }
    .compact-table td { padding: 10px 16px; border-bottom: 1px solid #f2f0f4; vertical-align: middle; }

    .pag-btn { padding: 6px 10px; border-radius: 8px; border: 1px solid var(--out); text-decoration: none; color: #49454f; font-size: 11px; background: white; min-width: 30px; text-align: center; }
    .pag-btn.active { background: var(--prm); color: white; border-color: var(--prm); }
    
    .search-wrapper { position: relative; flex-grow: 1; max-width: 250px; }
    .search-input { padding: 8px 12px 8px 36px; border-radius: 20px; border: 1px solid var(--out); outline: none; font-size: 13px; width: 100%; box-sizing: border-box; }

    .info-stack { display: flex; flex-direction: column; gap: 2px; }
    .info-sub { display: flex; align-items: center; gap: 6px; font-size: 11px; color: #79747e; }
    .info-sub .material-icons-sharp { font-size: 13px; color: var(--prm); }

    /* Mobile Transformation */
    @media (max-width: 850px) {
        .action-bar { flex-direction: column; align-items: flex-start; }
        .controls-wrapper { width: 100%; flex-direction: column-reverse; align-items: stretch; gap: 10px; }
        .search-wrapper { max-width: 100%; }
        
        /* Pagination scrollable if too many pages */
        .pagination-container { 
            display: flex; 
            overflow-x: auto; 
            padding-bottom: 5px; 
            gap: 5px; 
            width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .compact-table thead { display: none; }
        .log-row { display: flex; flex-direction: column; padding: 16px; border-bottom: 8px solid #f2f0f4 !important; }
        .log-row td { display: block; padding: 4px 0 !important; border: none !important; width: 100%; }
    }
</style>

<div class="log-container">
    
    <div class="action-bar">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span class="material-icons-sharp" style="color: var(--prm);">history</span>
            <h2 style="font-size: 16px; font-weight: 700; margin: 0;">Visitor Logs</h2>
        </div>

        <div class="controls-wrapper">
            <div class="pagination-container">
                <span style="font-size: 9px; color: #79747e; font-weight:800; align-self: center; margin-right: 5px;">PAGES</span>
                <?php for($i=1; $i<=$total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="pag-btn <?php echo ($page == $i) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
            
            <div class="search-wrapper">
                <span class="material-icons-sharp" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 18px; color: #79747e;">search</span>
                <input type="text" id="logSearch" onkeyup="filterLog()" placeholder="Search logs..." class="search-input">
            </div>
        </div>
    </div>

    <div class="table-card">
        <table class="compact-table" id="logTable">
            <thead>
                <tr>
                    <th>Visit Details</th>
                    <th>Visitor</th>
                    <th>Host & Purpose</th>
                    <th>Timeline</th>
                    <th style="text-align: right;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $log_sql = "SELECT e.*, v.name AS v_name, v.phone AS v_phone, h.staff_name AS host_name 
                            FROM {$table_prefix}entries e 
                            JOIN {$table_prefix}visitors v ON e.visitor_id = v.id 
                            LEFT JOIN {$table_prefix}hosts h ON e.host_id = h.id 
                            ORDER BY e.check_in DESC LIMIT $start, $limit";
                
                $result = mysqli_query($conn, $log_sql);
                
                if($result && mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)): 
                        $is_inside = ($row['status'] == 'Inside');
                ?>
                    <tr class="log-row">
                        <td>
                            <div class="info-stack">
                                <span style="font-weight: 600; color: #1c1b1f;"><?php echo date('d M Y', strtotime($row['check_in'])); ?></span>
                                <div class="info-sub"><span class="material-icons-sharp">qr_code</span>#<?php echo $row['gate_pass_id']; ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="info-stack">
                                <span style="font-weight: 600;"><?php echo htmlspecialchars($row['v_name']); ?></span>
                                <div class="info-sub"><span class="material-icons-sharp">smartphone</span><?php echo $row['v_phone']; ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="info-stack">
                                <span style="font-weight: 600; color: var(--prm);"><?php echo htmlspecialchars($row['host_name'] ?? 'General'); ?></span>
                                <div class="info-sub"><?php echo htmlspecialchars($row['purpose']); ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="info-stack">
                                <div class="info-sub" style="color:#1c1b1f">
                                    <span class="material-icons-sharp" style="color:#2e7d32">login</span> 
                                    <?php echo date('h:i A', strtotime($row['check_in'])); ?>
                                </div>
                                <div class="info-sub">
                                    <span class="material-icons-sharp" style="color:#ba1a1a">logout</span> 
                                    <?php echo $row['check_out'] ? date('h:i A', strtotime($row['check_out'])) : '--:--'; ?>
                                </div>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 100px; font-size: 10px; font-weight: 800; background: <?php echo $is_inside ? '#e8f5e9' : '#f1f0f4'; ?>; color: <?php echo $is_inside ? '#0a5d17' : '#49454f'; ?>; border: 1px solid <?php echo $is_inside ? '#c8e6c9' : '#cac4d0'; ?>;">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="5" style="padding: 60px; text-align: center; color: #79747e;">No logs found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterLog() {
    let input = document.getElementById("logSearch").value.toLowerCase();
    let rows = document.querySelectorAll(".log-row");
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
    });
}
</script>

<?php include 'footer.php'; ?>