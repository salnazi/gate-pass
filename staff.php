<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Staff Management (Responsive Card-Row Hybrid)
 * Logic  : Fixed Mobile Action Bar & Pagination
 */
include_once 'db_connect.php'; 

$message = "";
$m_type = "info";

// 1. Handle Delete Action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM {$table_prefix}hosts WHERE id = $id");
    header("Location: staff.php?msg=Member Deleted");
    exit;
}

// 2. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_staff'])) {
    $name = mysqli_real_escape_string($conn, $_POST['staff_name']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $email = mysqli_real_escape_string($conn, $_POST['staff_email']);
    $phone = mysqli_real_escape_string($conn, $_POST['staff_phone']);

    if (!empty($phone)) {
        $check = mysqli_query($conn, "SELECT id FROM {$table_prefix}hosts WHERE staff_phone = '$phone'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Phone Number already exists!";
            $m_type = "error";
        } else {
            $sql = "INSERT INTO {$table_prefix}hosts (staff_name, department, staff_email, staff_phone, is_active) 
                    VALUES ('$name', '$dept', '$email', '$phone', 1)";
            if (mysqli_query($conn, $sql)) {
                $message = "Staff added successfully!";
                $m_type = "success";
            }
        }
    }
}

// 3. Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

$count_res = mysqli_query($conn, "SELECT count(id) AS id FROM {$table_prefix}hosts");
$total_rows = mysqli_fetch_assoc($count_res)['id'] ?? 0;
$total_pages = ceil($total_rows / $limit);

include 'header.php'; 
?>

<style>
    :root { --prm: #6750A4; --out: #cac4d0; --err: #ba1a1a; }
    
    .staff-container { display: grid; grid-template-columns: 280px 1fr; gap: 20px; padding: 10px; align-items: start; }
    .sidebar-form { background: white; border-radius: 12px; padding: 16px; border: 1px solid var(--out); position: sticky; top: 10px; }
    .m3-input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--out); margin-bottom: 12px; font-size: 14px; box-sizing: border-box; }
    
    /* Action Bar Styling */
    .top-action-bar { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 15px; 
        background: white; 
        padding: 12px 16px; 
        border-radius: 12px; 
        border: 1px solid var(--out);
        gap: 12px;
        flex-wrap: wrap;
    }

    .controls-wrapper {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-grow: 1;
        justify-content: flex-end;
    }

    .search-wrapper { position: relative; flex-grow: 1; max-width: 200px; }
    .search-input { padding: 8px 12px 8px 36px; border-radius: 20px; border: 1px solid var(--out); outline: none; font-size: 13px; width: 100%; box-sizing: border-box; }

    .table-card { background: white; border-radius: 12px; border: 1px solid var(--out); overflow: hidden; }
    .compact-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .compact-table th { background: #f6f2f7; padding: 14px 16px; text-align: left; font-size: 11px; color: #49454f; text-transform: uppercase; }
    .compact-table td { padding: 12px 16px; border-bottom: 1px solid #f2f0f4; }

    .info-stack { display: flex; flex-direction: column; gap: 4px; }
    .info-sub { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #79747e; }
    .info-sub .material-icons-sharp { font-size: 14px; color: var(--prm); }

    .pag-btn { padding: 6px 10px; border-radius: 8px; border: 1px solid var(--out); text-decoration: none; color: #49454f; font-size: 11px; background: white; min-width: 30px; text-align: center; }
    .pag-btn.active { background: var(--prm); color: white; border-color: var(--prm); }

    /* MOBILE VIEW Logic */
    @media (max-width: 850px) {
        .staff-container { grid-template-columns: 1fr; }
        .top-action-bar { flex-direction: column; align-items: stretch; }
        .controls-wrapper { width: 100%; flex-direction: column-reverse; align-items: stretch; gap: 10px; }
        .search-wrapper { max-width: 100%; }
        
        .pagination-container { 
            display: flex; 
            overflow-x: auto; 
            padding-bottom: 5px; 
            gap: 5px; 
            width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .compact-table thead { display: none; }
        .staff-row { display: flex; flex-direction: column; border-bottom: 8px solid #f2f0f4; padding: 16px; }
        .staff-row td { display: block; padding: 4px 0 !important; border: none !important; width: 100%; }
        .action-cell { margin-top: 12px; padding-top: 12px !important; border-top: 1px solid #eee !important; }

        .delete-btn-mobile {
            width: 100%;
            display: flex !important;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: #fff1f0 !important;
            color: var(--err) !important;
            padding: 12px !important;
            border-radius: 12px !important;
            font-weight: 600;
        }
    }

    .m3-modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); display: none; align-items: center; justify-content: center; z-index: 3000; backdrop-filter: blur(4px); }
    .m3-modal-card { background: #fff; border-radius: 20px; width: 280px; padding: 20px; text-align: center; }
</style>

<div id="deleteModal" class="m3-modal-overlay">
    <div class="m3-modal-card">
        <h3 style="margin: 0 0 10px 0; font-size: 18px;">Delete Staff?</h3>
        <p style="font-size: 13px; color: #79747e; margin-bottom: 20px;">This action cannot be undone.</p>
        <div style="display: flex; gap: 8px;">
            <button onclick="closeModal('deleteModal')" style="flex:1; padding:10px; border:none; border-radius:100px; cursor:pointer; background:#eee;">No</button>
            <a id="confirmDeleteBtn" href="#" style="flex:1; background:var(--err); color:white; text-decoration:none; padding:10px; border-radius:100px; font-size:13px; display:flex; align-items:center; justify-content:center; font-weight:600;">Yes, Delete</a>
        </div>
    </div>
</div>

<div class="staff-container">
    <aside>
        <div class="sidebar-form">
            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: var(--prm); display: flex; align-items: center; gap: 8px;">
                <span class="material-icons-sharp">person_add</span> Add Host
            </h3>
            <form method="POST">
                <input type="text" name="staff_name" class="m3-input" placeholder="Full Name" required>
                <input type="text" name="department" class="m3-input" placeholder="Department" required>
                <input type="tel" name="staff_phone" class="m3-input" placeholder="Phone Number" required>
                <input type="email" name="staff_email" class="m3-input" placeholder="Email (Optional)">
                <button type="submit" name="add_staff" style="width:100%; background:var(--prm); color:white; border:none; padding:12px; border-radius:100px; font-weight:600; cursor:pointer;">
                    Save Member
                </button>
            </form>
        </div>
    </aside>

    <main style="min-width: 0;">
        <div class="top-action-bar">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="material-icons-sharp" style="color: var(--prm);">badge</span>
                <h2 style="font-size: 16px; font-weight: 700; margin: 0;">Staff List</h2>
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
                    <input type="text" id="staffSearch" onkeyup="filterTable()" placeholder="Search..." class="search-input">
                </div>
            </div>
        </div>

        <div class="table-card">
            <table class="compact-table" id="staffTable">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th>Host</th>
                        <th>Contact</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM {$table_prefix}hosts ORDER BY id DESC LIMIT $start, $limit");
                    if($res && mysqli_num_rows($res) > 0):
                        while($row = mysqli_fetch_assoc($res)): ?>
                        <tr class="staff-row">
                            <td style="color: #999; font-size: 11px;">#<?php echo $row['id']; ?></td>
                            <td>
                                <div class="info-stack">
                                    <span style="font-weight: 600; color: #1c1b1f; font-size: 14px;"><?php echo htmlspecialchars($row['staff_name']); ?></span>
                                    <div class="info-sub"><span class="material-icons-sharp">business</span><?php echo htmlspecialchars($row['department']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="info-stack">
                                    <div class="info-sub"><span class="material-icons-sharp">smartphone</span><?php echo htmlspecialchars($row['staff_phone']); ?></div>
                                    <div class="info-sub"><span class="material-icons-sharp">mail</span><?php echo !empty($row['staff_email']) ? htmlspecialchars($row['staff_email']) : 'N/A'; ?></div>
                                </div>
                            </td>
                            <td class="action-cell" style="text-align: right;">
                                <button class="delete-btn-mobile" onclick="openDeleteModal(<?php echo $row['id']; ?>)" style="background:none; border:none; color: var(--err); cursor:pointer;">
                                    <span class="material-icons-sharp">delete</span>
                                    <span class="mobile-only-text" style="display:none;">Delete Member</span>
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
    function filterTable() {
        let input = document.getElementById("staffSearch").value.toLowerCase();
        let rows = document.querySelectorAll(".staff-row");
        rows.forEach(row => { row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none"; });
    }
    function openDeleteModal(id) {
        document.getElementById('confirmDeleteBtn').href = 'staff.php?delete=' + id;
        document.getElementById('deleteModal').style.display = 'flex';
    }
    function closeModal(modalId) { document.getElementById(modalId).style.display = 'none'; }
</script>

<?php include 'footer.php'; ?>