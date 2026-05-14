<?php
/**
 * Admin — Manage Schedules
 */
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$page_title = "Manage Schedules";

// Sample schedule entries for display
$schedule_entries = [
    ['id'=>1, 'route'=>'Route 1','route_name'=>'Mirpur — Motijheel',      'dep'=>'05:30 AM','arr'=>'06:30 AM','type'=>'First Trip','peak'=>false],
    ['id'=>2, 'route'=>'Route 1','route_name'=>'Mirpur — Motijheel',      'dep'=>'07:30 AM','arr'=>'09:00 AM','type'=>'Peak Hour', 'peak'=>true],
    ['id'=>3, 'route'=>'Route 1','route_name'=>'Mirpur — Motijheel',      'dep'=>'10:00 AM','arr'=>'11:00 AM','type'=>'Regular',   'peak'=>false],
    ['id'=>4, 'route'=>'Route 1','route_name'=>'Mirpur — Motijheel',      'dep'=>'05:00 PM','arr'=>'06:30 PM','type'=>'Peak Hour', 'peak'=>true],
    ['id'=>5, 'route'=>'Route 1','route_name'=>'Mirpur — Motijheel',      'dep'=>'10:00 PM','arr'=>'11:00 PM','type'=>'Last Trip', 'peak'=>false],
    ['id'=>6, 'route'=>'Route 2','route_name'=>'Uttara — Sadarghat',      'dep'=>'06:00 AM','arr'=>'07:15 AM','type'=>'First Trip','peak'=>false],
    ['id'=>7, 'route'=>'Route 2','route_name'=>'Uttara — Sadarghat',      'dep'=>'08:00 AM','arr'=>'09:45 AM','type'=>'Peak Hour', 'peak'=>true],
    ['id'=>8, 'route'=>'Route 2','route_name'=>'Uttara — Sadarghat',      'dep'=>'10:30 PM','arr'=>'11:45 PM','type'=>'Last Trip', 'peak'=>false],
    ['id'=>9, 'route'=>'Route 3','route_name'=>'Mohammadpur — Paltan',    'dep'=>'05:45 AM','arr'=>'06:30 AM','type'=>'First Trip','peak'=>false],
    ['id'=>10,'route'=>'Route 3','route_name'=>'Mohammadpur — Paltan',    'dep'=>'08:00 AM','arr'=>'09:15 AM','type'=>'Peak Hour', 'peak'=>true],
    ['id'=>11,'route'=>'Route 4','route_name'=>'Dhanmondi — Airport Road','dep'=>'06:00 AM','arr'=>'06:55 AM','type'=>'First Trip','peak'=>false],
    ['id'=>12,'route'=>'Route 5','route_name'=>'Gulshan — Kamlapur',      'dep'=>'06:00 AM','arr'=>'06:50 AM','type'=>'First Trip','peak'=>false],
];

$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $success_msg = '&#9989; Schedule entry added for <strong>' . htmlspecialchars($_POST['route'] ?? '') . '</strong>. (Demo mode)';
    } elseif ($action === 'edit') {
        $success_msg = '&#9989; Schedule entry updated. (Demo mode)';
    } elseif ($action === 'delete') {
        $success_msg = '&#9989; Schedule entry deleted. (Demo mode)';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedule — Admin</title>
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
            <h2>&#128337; Manage Bus Schedules</h2>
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

            <!-- Add Schedule Entry -->
            <div class="admin-form-card">
                <div class="admin-form-header">
                    <h3>&#43; Add New Schedule Entry</h3>
                </div>
                <div class="admin-form-body">
                    <form method="POST" action="schedule.php">
                        <input type="hidden" name="action" value="add">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Bus Route <span style="color:var(--danger)">*</span></label>
                                <select name="route" class="form-control" required>
                                    <option value="">-- Select Route --</option>
                                    <option value="Route 1">Route 1 — Mirpur to Motijheel</option>
                                    <option value="Route 2">Route 2 — Uttara to Sadarghat</option>
                                    <option value="Route 3">Route 3 — Mohammadpur to Paltan</option>
                                    <option value="Route 4">Route 4 — Dhanmondi to Airport Road</option>
                                    <option value="Route 5">Route 5 — Gulshan to Kamlapur</option>
                                    <option value="Route 6">Route 6 — Narayanganj to Motijheel</option>
                                    <option value="Route 7">Route 7 — Bashundhara to Gulistan</option>
                                    <option value="Route 8">Route 8 — Mirpur-12 to Demra</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Trip Type <span style="color:var(--danger)">*</span></label>
                                <select name="trip_type" class="form-control" required>
                                    <option value="First Trip">First Trip</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Peak Hour">Peak Hour</option>
                                    <option value="Last Trip">Last Trip</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Departure Time <span style="color:var(--danger)">*</span></label>
                                <input type="time" name="dep_time" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Estimated Arrival Time <span style="color:var(--danger)">*</span></label>
                                <input type="time" name="arr_time" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Day Type</label>
                                <select name="day_type" class="form-control">
                                    <option value="weekday">Weekday (Sat–Thu)</option>
                                    <option value="friday">Friday / Holiday</option>
                                    <option value="all">All Days</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Notes</label>
                                <input type="text" name="notes" class="form-control" placeholder="e.g. AC bus, limited stops">
                            </div>
                        </div>
                        <div style="display:flex;gap:0.8rem;">
                            <button type="submit" class="btn btn-primary">&#43; Add Entry</button>
                            <button type="reset" class="btn btn-outline">&#10006; Clear</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Filter by Route -->
            <div style="background:#fff;border-radius:var(--radius-md);padding:1rem 1.3rem;border:1px solid var(--border);margin-bottom:1rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                <label style="font-weight:600;font-size:0.88rem;white-space:nowrap;">Filter by Route:</label>
                <form method="GET" style="display:flex;gap:0.6rem;align-items:center;flex-wrap:wrap;">
                    <select name="filter_route" class="form-control" style="min-width:200px;">
                        <option value="">All Routes</option>
                        <?php for($i=1;$i<=8;$i++): ?>
                        <option value="Route <?php echo $i; ?>" <?php echo (isset($_GET['filter_route']) && $_GET['filter_route']=="Route $i") ? 'selected' : ''; ?>>Route <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <a href="schedule.php" class="btn btn-outline btn-sm">Clear</a>
                </form>
            </div>

            <!-- Schedule Table -->
            <div class="admin-table-card">
                <div class="admin-table-header">
                    <h3>&#128337; Schedule Entries (<?php echo count($schedule_entries); ?> shown)</h3>
                    <span class="badge badge-info">Showing sample entries</span>
                </div>
                <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Route</th>
                            <th>Departure</th>
                            <th>Arrival (Est.)</th>
                            <th>Trip Type</th>
                            <th>Peak?</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($schedule_entries as $se): ?>
                        <tr <?php echo $se['peak'] ? 'style="background:#fff9f0;"' : ''; ?>>
                            <td><?php echo $se['id']; ?></td>
                            <td>
                                <strong><?php echo $se['route']; ?></strong><br>
                                <span style="font-size:0.78rem;color:var(--text-muted);"><?php echo $se['route_name']; ?></span>
                            </td>
                            <td><strong style="color:var(--primary);">&#128337; <?php echo $se['dep']; ?></strong></td>
                            <td><?php echo $se['arr']; ?></td>
                            <td>
                                <?php
                                $type_cls = [
                                    'First Trip' => 'badge-warning',
                                    'Regular'    => 'badge-success',
                                    'Peak Hour'  => 'badge-danger',
                                    'Last Trip'  => 'badge-warning',
                                ];
                                ?>
                                <span class="badge <?php echo $type_cls[$se['type']] ?? 'badge-primary'; ?>"><?php echo $se['type']; ?></span>
                            </td>
                            <td><?php echo $se['peak'] ? '<span class="badge badge-danger">&#9888; Yes</span>' : '<span class="badge badge-success">No</span>'; ?></td>
                            <td>
                                <div class="action-btns">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="edit">
                                        <input type="hidden" name="entry_id" value="<?php echo $se['id']; ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">&#9998; Edit</button>
                                    </form>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this schedule entry?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="entry_id" value="<?php echo $se['id']; ?>">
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

            <div class="alert alert-info">
                &#8505; <strong>Demo Mode:</strong> This admin panel shows a UI demonstration. Changes are not permanently stored (no database). In a production environment, all entries would be saved to MySQL.
            </div>

        </div>
    </div>
</div>
</body>
</html>
