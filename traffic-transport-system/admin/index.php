<?php
/**
 * Admin Dashboard — Main Page
 * Traffic & Public Transport Tracking System
 */
$page_title = "Admin Dashboard";
$base_path  = '../';
$admin_page = 'dashboard';

// Simple session-based auth (no database)
session_start();

// Default credentials (change in production)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $u;
        header('Location: index.php');
        exit;
    } else {
        $login_error = 'Invalid username or password.';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Check login
$logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> — DhakaTransport Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<?php if (!$logged_in): ?>
<!-- ==================== LOGIN PAGE ==================== -->
<div class="admin-login-page">
    <div class="admin-login-card">
        <div class="admin-login-logo">
            <div class="logo-icon" style="width:60px;height:60px;font-size:1.8rem;margin:0 auto 0.8rem;border-radius:14px;background:var(--accent);display:flex;align-items:center;justify-content:center;color:var(--primary-dark);font-weight:900;">&#128652;</div>
            <h2>Admin Panel</h2>
            <p>DhakaTransport Management System</p>
        </div>

        <?php if (isset($login_error)): ?>
        <div class="alert alert-danger"><?php echo $login_error; ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="username">&#128100; Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" required autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">&#128274; Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required autocomplete="current-password">
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width:100%;margin-top:0.5rem;">
                &#128275; Login to Admin Panel
            </button>
        </form>

        <div style="text-align:center;margin-top:1.2rem;">
            <a href="../index.php" style="font-size:0.83rem;color:var(--text-muted);">&#8592; Back to Main Website</a>
        </div>
        <div class="alert alert-info" style="margin-top:1rem;font-size:0.8rem;">
            &#8505; Default credentials: <strong>admin</strong> / <strong>admin123</strong>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ==================== DASHBOARD ==================== -->
<div class="admin-wrapper">

    <!-- Sidebar -->
    <?php include 'includes/admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="admin-main">

        <!-- Topbar -->
        <div class="admin-topbar">
            <h2>&#128200; Dashboard Overview</h2>
            <div class="topbar-actions">
                <span style="font-size:0.83rem;color:var(--text-muted);">&#128336; <?php echo date('D, d M Y'); ?></span>
                <div class="topbar-user">
                    <div class="user-avatar">A</div>
                    <span><?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Admin'); ?></span>
                </div>
                <a href="index.php?logout=1" class="btn btn-danger btn-sm">&#128274; Logout</a>
            </div>
        </div>

        <div class="admin-content">

            <!-- Welcome Alert -->
            <div class="alert alert-success" style="margin-bottom:1.5rem;">
                &#9989; Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_user']); ?></strong>! You are logged in to the DhakaTransport Admin Panel.
            </div>

            <!-- Stats Cards -->
            <div class="admin-stats">
                <div class="admin-stat-card">
                    <div class="stat-icon-wrap blue">&#128652;</div>
                    <div class="stat-card-info">
                        <strong>8</strong>
                        <span>Bus Routes</span>
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="stat-icon-wrap orange">&#128165;</div>
                    <div class="stat-card-info">
                        <strong>8</strong>
                        <span>Traffic Areas</span>
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="stat-icon-wrap green">&#128205;</div>
                    <div class="stat-card-info">
                        <strong>16</strong>
                        <span>Bus Stops</span>
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="stat-icon-wrap purple">&#128337;</div>
                    <div class="stat-card-info">
                        <strong>105</strong>
                        <span>Schedule Entries</span>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">

                <!-- Quick Actions -->
                <div class="admin-table-card">
                    <div class="admin-table-header">
                        <h3>&#9889; Quick Actions</h3>
                    </div>
                    <div style="padding:1.2rem;display:grid;grid-template-columns:1fr 1fr;gap:0.8rem;">
                        <a href="routes.php" class="btn btn-primary" style="text-align:center;">&#128652; Manage Routes</a>
                        <a href="traffic.php" class="btn btn-accent" style="text-align:center;color:var(--primary-dark);">&#128165; Update Traffic</a>
                        <a href="bus-stops.php" class="btn btn-success" style="text-align:center;">&#128205; Manage Stops</a>
                        <a href="schedule.php" class="btn btn-outline" style="text-align:center;">&#128337; Edit Schedule</a>
                        <a href="../contact.php" class="btn btn-outline" style="text-align:center;" target="_blank">&#127968; View Site</a>
                        <a href="index.php?logout=1" class="btn btn-danger" style="text-align:center;">&#128274; Logout</a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="admin-table-card">
                    <div class="admin-table-header">
                        <h3>&#128203; Recent Activity</h3>
                    </div>
                    <ul class="activity-list">
                        <li class="activity-item">
                            <div class="activity-icon-wrap add">&#43;</div>
                            <div class="activity-info">
                                <strong>Route 8 Added</strong>
                                <span>Mirpur-12 to Demra — Today, 10:30 AM</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon-wrap edit">&#9998;</div>
                            <div class="activity-info">
                                <strong>Traffic Updated — Farmgate</strong>
                                <span>Status changed to Heavy — Today, 9:15 AM</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon-wrap add">&#43;</div>
                            <div class="activity-info">
                                <strong>Bus Stop Added</strong>
                                <span>Bashundhara Gate Stop — Yesterday</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon-wrap edit">&#9998;</div>
                            <div class="activity-info">
                                <strong>Schedule Updated — Route 2</strong>
                                <span>Last trip changed to 10:30 PM — 2 days ago</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon-wrap delete">&#128465;</div>
                            <div class="activity-info">
                                <strong>Old Stop Removed</strong>
                                <span>Duplicate entry deleted — 3 days ago</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- System Status -->
            <div class="admin-table-card">
                <div class="admin-table-header">
                    <h3>&#128202; System Status &amp; Overview</h3>
                </div>
                <div style="padding:1.3rem;">
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;">
                        <div style="background:#f4f8fd;border-radius:var(--radius-sm);padding:1rem;border-left:4px solid var(--success);">
                            <h5 style="font-size:0.8rem;color:var(--text-muted);text-transform:uppercase;margin-bottom:0.4rem;">Website Status</h5>
                            <p style="font-weight:700;color:var(--success);font-size:1rem;margin:0;">&#9989; Online</p>
                        </div>
                        <div style="background:#f4f8fd;border-radius:var(--radius-sm);padding:1rem;border-left:4px solid var(--primary);">
                            <h5 style="font-size:0.8rem;color:var(--text-muted);text-transform:uppercase;margin-bottom:0.4rem;">Last Data Update</h5>
                            <p style="font-weight:700;color:var(--primary);font-size:0.92rem;margin:0;"><?php echo date('d M Y, h:i A'); ?></p>
                        </div>
                        <div style="background:#f4f8fd;border-radius:var(--radius-sm);padding:1rem;border-left:4px solid var(--accent-dark);">
                            <h5 style="font-size:0.8rem;color:var(--text-muted);text-transform:uppercase;margin-bottom:0.4rem;">PHP Version</h5>
                            <p style="font-weight:700;color:var(--accent-dark);font-size:0.92rem;margin:0;"><?php echo phpversion(); ?></p>
                        </div>
                    </div>

                    <!-- Pages quick links -->
                    <div style="margin-top:1.3rem;">
                        <h5 style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.8rem;text-transform:uppercase;letter-spacing:0.5px;">&#127968; Website Pages</h5>
                        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                            <?php
                            $pages = [
                                ['../index.php',     '&#127968; Home'],
                                ['../routes.php',    '&#128652; Routes'],
                                ['../traffic.php',   '&#128165; Traffic'],
                                ['../bus-stops.php', '&#128205; Bus Stops'],
                                ['../schedule.php',  '&#128337; Schedule'],
                                ['../contact.php',   '&#9993; Contact'],
                                ['../about.php',     '&#8505; About'],
                            ];
                            foreach($pages as $pg): ?>
                            <a href="<?php echo $pg[0]; ?>" target="_blank" class="btn btn-outline btn-sm"><?php echo $pg[1]; ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /admin-content -->
    </div><!-- /admin-main -->
</div><!-- /admin-wrapper -->

<?php endif; ?>
</body>
</html>
