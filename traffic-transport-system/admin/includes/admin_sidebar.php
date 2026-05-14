<?php
// Detect current admin page for active nav
$curr_admin = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="admin-sidebar-header">
        <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.3rem;">
            <div style="width:36px;height:36px;background:var(--accent);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:900;color:var(--primary-dark);">&#128652;</div>
            <div>
                <h3>DhakaTransport</h3>
                <span>Admin Panel</span>
            </div>
        </div>
    </div>

    <nav>
        <ul class="admin-nav">
            <!-- Main -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Main</div>
                <li>
                    <a href="index.php" class="<?php echo ($curr_admin == 'index.php') ? 'active' : ''; ?>">
                        <span class="nav-icon">&#128200;</span> Dashboard
                    </a>
                </li>
            </div>

            <!-- Data Management -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Data Management</div>
                <li>
                    <a href="routes.php" class="<?php echo ($curr_admin == 'routes.php') ? 'active' : ''; ?>">
                        <span class="nav-icon">&#128652;</span> Manage Routes
                    </a>
                </li>
                <li>
                    <a href="traffic.php" class="<?php echo ($curr_admin == 'traffic.php') ? 'active' : ''; ?>">
                        <span class="nav-icon">&#128165;</span> Traffic Status
                    </a>
                </li>
                <li>
                    <a href="bus-stops.php" class="<?php echo ($curr_admin == 'bus-stops.php') ? 'active' : ''; ?>">
                        <span class="nav-icon">&#128205;</span> Bus Stops
                    </a>
                </li>
                <li>
                    <a href="schedule.php" class="<?php echo ($curr_admin == 'schedule.php') ? 'active' : ''; ?>">
                        <span class="nav-icon">&#128337;</span> Schedules
                    </a>
                </li>
            </div>

            <!-- Website -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Website</div>
                <li>
                    <a href="../index.php" target="_blank">
                        <span class="nav-icon">&#127968;</span> View Website
                    </a>
                </li>
                <li>
                    <a href="../contact.php" target="_blank">
                        <span class="nav-icon">&#9993;</span> Contact Page
                    </a>
                </li>
            </div>

            <!-- Account -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Account</div>
                <li>
                    <a href="index.php?logout=1" style="color:rgba(231,76,60,0.85);">
                        <span class="nav-icon">&#128274;</span> Logout
                    </a>
                </li>
            </div>
        </ul>
    </nav>
</aside>
