</main>
    </div> </div> <style>
    .mobile-nav {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 80px;
        background: #F3EDF7;
        border-top: 1px solid var(--m3-outline-variant);
        justify-content: space-around;
        align-items: center;
        z-index: 2000;
        padding-bottom: env(safe-area-inset-bottom);
    }
    
    .nav-item {
        text-decoration: none;
        color: #49454f;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        flex: 1;
    }

    .nav-item .icon-wrapper {
        padding: 4px 20px;
        border-radius: 16px;
        transition: background 0.2s;
    }

    .nav-item.active .icon-wrapper {
        background: var(--m3-secondary-container);
        color: var(--m3-on-secondary-container);
    }

    .nav-item span { font-size: 12px; font-weight: 500; }

    @media (max-width: 850px) {
        .mobile-nav { display: flex; }
    }
</style>

<nav class="mobile-nav">
    <?php $current = basename($_SERVER['PHP_SELF']); ?>
    
    <a href="dashboard.php" class="nav-item <?php echo ($current == 'dashboard.php') ? 'active' : ''; ?>">
        <div class="icon-wrapper"><span class="material-icons-sharp">dashboard</span></div>
        <span>Home</span>
    </a>

    <a href="staff.php" class="nav-item <?php echo ($current == 'staff.php') ? 'active' : ''; ?>">
        <div class="icon-wrapper"><span class="material-icons-sharp">badge</span></div>
        <span>Staff</span>
    </a>

    <a href="visitors.php" class="nav-item <?php echo ($current == 'visitors.php') ? 'active' : ''; ?>">
        <div class="icon-wrapper"><span class="material-icons-sharp">group</span></div>
        <span>Visitors</span>
    </a>

    <a href="reports.php" class="nav-item <?php echo ($current == 'reports.php') ? 'active' : ''; ?>">
        <div class="icon-wrapper"><span class="material-icons-sharp">settings</span></div>
        <span>Reports</span>
    </a>
</nav>

<script>
    function updateClock() {
        const now = new Date();
        const options = { timeZone: 'Asia/Kolkata', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        const el = document.getElementById('digitalClock');
        if(el) el.innerText = now.toLocaleTimeString('en-IN', options);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

</body>
</html>