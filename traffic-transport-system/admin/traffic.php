<?php
/**
 * Admin — Manage Traffic Status
 */
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$page_title = "Manage Traffic Status";

$traffic_areas = [
    ['id'=>1, 'area'=>'Mirpur',       'status'=>'heavy', 'desc'=>'Road construction near Mirpur-10 roundabout causing major slowdown.'],
    ['id'=>2, 'area'=>'Motijheel',    'status'=>'slow',  'desc'=>'Peak hour office rush causing moderate congestion around Shapla Chattar.'],
    ['id'=>3, 'area'=>'Farmgate',     'status'=>'heavy', 'desc'=>'Sonargaon intersection blocked — multiple buses and CNG stuck.'],
    ['id'=>4, 'area'=>'Uttara',       'status'=>'clear', 'desc'=>'Traffic flowing normally on all major roads in Uttara sectors.'],
    ['id'=>5, 'area'=>'Dhanmondi',    'status'=>'slow',  'desc'=>'School zone speed restrictions and parked vehicles causing slowdown.'],
    ['id'=>6, 'area'=>'Gulshan',      'status'=>'clear', 'desc'=>'Normal traffic conditions across all Gulshan roads today.'],
    ['id'=>7, 'area'=>'Sadarghat',    'status'=>'heavy', 'desc'=>'Ferry arrivals and market activity causing major road blockage.'],
    ['id'=>8, 'area'=>'Mohammadpur',  'status'=>'slow',  'desc'=>'Moderate congestion near Asad Gate and Geneva Camp area.'],
];

$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $success_msg = '&#9989; Traffic entry for "<strong>' . htmlspecialchars($_POST['area'] ?? '') . '</strong>" added. (Demo mode)';
    } elseif ($action === 'update_status') {
        $success_msg = '&#9989; Traffic status updated successfully. (Demo mode)';
    } elseif ($action === 'delete') {
        $success_msg = '&#9989; Traffic entry deleted. (Demo mode)';
    }
}

$status_colors = ['clear'=>'badge-success','slow'=>'badge-warning','heavy'=>'badge-danger','closed'=>'badge-info'];
$status_labels = ['clear'=>'Clear','slow'=>'Slow Moving','heavy'=>'Heavy Traffic','closed'=>'Road Closed'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Traffic — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="admin-wrapper">

    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-topbar">
            <h2>&#128165; Manage Traffic Status</h2>
            <div class="topbar-actions">
                <div class="topbar-user">
                    <div class="user-avatar">A</div>
                    <span><?php echo htmlspecialchars($_SESSION['admin_user']); ?></span>
                </div>
                <a href="index.php?logout=1" class="btn btn-danger btn-sm">&#128274; Logout</a>
            </div>
        </div>

        <div class="admin-content">

            <?php if($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <!-- Quick Status Update -->
            <div class="admin-form-card">
                <div class="admin-form-header">
                    <h3>&#9889; Quick Status Update</h3>
                </div>
                <div class="admin-form-body">
                    <form method="POST" action="traffic.php">
                        <input type="hidden" name="action" value="update_status">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Select Area <span style="color:var(--danger)">*</span></label>
                                <select name="area_id" class="form-control" required>
                                    <option value="">-- Select Area --</option>
                                    <?php foreach($traffic_areas as $ta): ?>
                                    <option value="<?php echo $ta['id']; ?>"><?php echo $ta['area']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>New Traffic Status <span style="color:var(--danger)">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="clear">&#9989; Clear — Normal flow</option>
                                    <option value="slow">&#9888; Slow Moving — Moderate congestion</option>
                                    <option value="heavy">&#128308; Heavy Traffic — Significant delays</option>
                                    <option value="closed">&#9940; Road Closed</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Status Description</label>
                            <textarea name="desc" class="form-control" rows="2" placeholder="Describe the traffic situation..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-accent" style="color:var(--primary-dark);">&#9889; Update Status</button>
                    </form>
                </div>
            </div>

            <!-- Add New Area -->
            <div class="admin-form-card">
                <div class="admin-form-header">
                    <h3>&#43; Add New Traffic Area</h3>
                </div>
                <div class="admin-form-body">
                    <form method="POST" action="traffic.php">
                        <input type="hidden" name="action" value="add">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Area Name <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="area" class="form-control" placeholder="e.g. Rampura" required>
                            </div>
                            <div class="form-group">
                                <label>Initial Status <span style="color:var(--danger)">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="clear">&#9989; Clear</option>
                                    <option value="slow">&#9888; Slow Moving</option>
                                    <option value="heavy">&#128308; Heavy Traffic</option>
                                    <option value="closed">&#9940; Road Closed</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="desc" class="form-control" rows="2" placeholder="Brief description of current traffic situation..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Sub-Roads / Streets (comma separated)</label>
                            <input type="text" name="sub_roads" class="form-control" placeholder="e.g. Rampura Bridge, DIT Road, Rampura – Badda">
                        </div>
                        <button type="submit" class="btn btn-primary">&#43; Add Traffic Area</button>
                    </form>
                </div>
            </div>

            <!-- Traffic Table -->
            <div class="admin-table-card">
                <div class="admin-table-header">
                    <h3>&#128165; All Traffic Areas (<?php echo count($traffic_areas); ?> areas)</h3>
                </div>
                <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Area</th>
                            <th>Current Status</th>
                            <th>Description</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($traffic_areas as $ta): ?>
                        <tr>
                            <td><?php echo $ta['id']; ?></td>
                            <td><strong><?php echo $ta['area']; ?></strong></td>
                            <td>
                                <span class="badge <?php echo $status_colors[$ta['status']]; ?>">
                                    <?php echo $status_labels[$ta['status']]; ?>
                                </span>
                            </td>
                            <td style="max-width:280px;font-size:0.82rem;"><?php echo $ta['desc']; ?></td>
                            <td style="font-size:0.82rem;color:var(--text-muted);"><?php echo date('d M, h:i A'); ?></td>
                            <td>
                                <div class="action-btns">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="area_id" value="<?php echo $ta['id']; ?>">
                                        <button type="submit" class="btn btn-accent btn-sm" style="color:var(--primary-dark);">&#9889; Update</button>
                                    </form>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this traffic area?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="area_id" value="<?php echo $ta['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">&#128465; Del</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
