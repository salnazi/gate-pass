<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Analytics & Reports (Uniform Dashboard Style)
 */
include 'header.php';

// 1. Fetch Key Metrics
$total_visits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}entries"))['total'] ?? 0;
$total_visitors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT visitor_id) as total FROM {$table_prefix}entries"))['total'] ?? 0;
$avg_stay = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(TIMESTAMPDIFF(MINUTE, check_in, check_out)) as avg_min FROM {$table_prefix}entries WHERE status='Completed'"))['avg_min'] ?? 0;

// 2. Purpose Breakdown Data
$purpose_query = mysqli_query($conn, "SELECT purpose, COUNT(*) as count FROM {$table_prefix}entries GROUP BY purpose ORDER BY count DESC LIMIT 5");

// 3. Last 7 Days Trend
$trend_query = mysqli_query($conn, "
    SELECT DATE(check_in) as v_date, COUNT(*) as v_count 
    FROM {$table_prefix}entries 
    WHERE check_in >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(check_in)
    ORDER BY v_date ASC
");
?>

<style>
    :root { --prm: #6750A4; --out: #cac4d0; }

    /* Single Row Mobile Grid for Stats */
    .stats-row { 
        display: grid; 
        grid-template-columns: repeat(3, 1fr); 
        gap: 16px; 
        margin-bottom: 20px; 
        padding: 0 10px; 
    }

    .metric-card {
        background: white;
        border: 1px solid var(--out);
        padding: 12px 16px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Charts/Main Layout */
    .report-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        padding: 0 10px;
    }

    .section-card {
        background: white;
        border-radius: 12px;
        border: 1px solid var(--out);
        padding: 16px;
    }

    @media (max-width: 850px) {
        /* Force Single Row on Mobile for Metrics */
        .stats-row { 
            grid-template-columns: repeat(3, 1fr); 
            gap: 8px; 
            padding: 0 5px;
        }
        .metric-card { 
            padding: 8px; 
            flex-direction: column; 
            text-align: center; 
            gap: 4px;
        }
        .metric-card .material-icons-sharp { font-size: 20px; }
        .m-label { font-size: 8px !important; }
        .m-value { font-size: 14px !important; }

        .report-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="stats-row">
    <div class="metric-card">
        <span class="material-icons-sharp" style="color:var(--prm)">analytics</span>
        <div>
            <div class="m-label" style="font-size: 10px; color: #79747e; font-weight: 700;">TOTAL VISITS</div>
            <div class="m-value" style="font-size: 18px; font-weight: 800;"><?php echo $total_visits; ?></div>
        </div>
    </div>
    
    <div class="metric-card">
        <span class="material-icons-sharp" style="color:#0061a4">person_search</span>
        <div>
            <div class="m-label" style="font-size: 10px; color: #79747e; font-weight: 700;">UNIQUE GUESTS</div>
            <div class="m-value" style="font-size: 18px; font-weight: 800;"><?php echo $total_visitors; ?></div>
        </div>
    </div>

    <div class="metric-card">
        <span class="material-icons-sharp" style="color:#2e7d32">timer</span>
        <div>
            <div class="m-label" style="font-size: 10px; color: #79747e; font-weight: 700;">AVG. STAY</div>
            <div class="m-value" style="font-size: 18px; font-weight: 800;">
                <?php echo round($avg_stay); ?><span style="font-size: 10px; font-weight:500;">m</span>
            </div>
        </div>
    </div>
</div>

<div class="report-grid">
    
    <section class="section-card">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <span class="material-icons-sharp" style="color: var(--prm);">trending_up</span>
            <h3 style="margin: 0; font-size: 14px; font-weight: 700;">7-Day Traffic Trend</h3>
        </div>
        
        <div style="display: flex; align-items: flex-end; gap: 8px; height: 180px; padding-bottom: 20px; border-bottom: 1px solid #f2f0f4;">
            <?php 
            $max_val = 0;
            $trend_data = [];
            while($row = mysqli_fetch_assoc($trend_query)) {
                $trend_data[] = $row;
                if($row['v_count'] > $max_val) $max_val = $row['v_count'];
            }

            foreach($trend_data as $data): 
                $height = ($max_val > 0) ? ($data['v_count'] / $max_val) * 100 : 0;
            ?>
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                    <div style="width: 100%; max-width: 32px; background: #e8def8; border: 1px solid var(--prm); height: <?php echo max($height, 5); ?>%; border-radius: 4px; position: relative;">
                    </div>
                    <span style="font-size: 10px; font-weight: 700; color: #49454f;"><?php echo date('D', strtotime($data['v_date'])); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-card">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <span class="material-icons-sharp" style="color: var(--prm);">pie_chart</span>
            <h3 style="margin: 0; font-size: 14px; font-weight: 700;">Top Purposes</h3>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">
            <?php while($p = mysqli_fetch_assoc($purpose_query)): 
                $pct = ($total_visits > 0) ? ($p['count'] / $total_visits) * 100 : 0;
            ?>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700;">
                        <span style="color: #1c1b1f;"><?php echo htmlspecialchars($p['purpose']); ?></span>
                        <span style="color: var(--prm);"><?php echo $p['count']; ?></span>
                    </div>
                    <div style="height: 6px; background: #f3edfd; border-radius: 10px; overflow: hidden;">
                        <div style="height: 100%; background: var(--prm); width: <?php echo $pct; ?>%;"></div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

</div>

<?php include 'footer.php'; ?>