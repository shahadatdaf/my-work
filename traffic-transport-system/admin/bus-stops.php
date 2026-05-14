<?php
/**
 * Admin — Manage Bus Stops
 */
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$page_title = "Manage Bus Stops";

$bus_stops = [
    ['id'=>1,  'name'=>'Mirpur-10 Roundabout',    'area'=>'Mirpur',      'type'=>'Major Terminal', 'buses'=>'Route-1, Route-5, Route-8, B-25'],
    ['id'=>2,  'name'=>'Farmgate Bus Stop',        'area'=>'Farmgate',    'type'=>'Major Stop',     'buses'=>'Route-1, Route-2, Route-3, Route-4'],
    ['id'=>3,  'name'=>'Mohammadpur Bus Stand',    'area'=>'Mohammadpur', 'type'=>'Terminal',       'buses'=>'Route-3, B-16, B-22'],
    ['id'=>4,  'name'=>'Gulistan Bus Terminal',    'area'=>'Old Dhaka',   'type'=>'Major Terminal', 'buses'=>'Route-2, Route-6, B-5, B-8'],
    ['id'=>5,  'name'=>'Uttara Sector-7 Stop',     'area'=>'Uttara',      'type'=>'Local Stop',     'buses'=>'Route-2, B-14, B-28'],
    ['id'=>6,  'name'=>'Shahbag Intersection',     'area'=>'Central',     'type'=>'Major Stop',     'buses'=>'Route-1, Route-3, B-7, B-11'],
    ['id'=>7,  'name'=>'Sadarghat Launch Terminal','area'=>'Old Dhaka',   'type'=>'Terminal',       'buses'=>'Route-2, Route-6, B-4'],
    ['id'=>8,  'name'=>'Gulshan-2 Circle Stop',    'area'=>'Gulshan',     'type'=>'Major Stop',     'buses'=>'Route-5, B-13, B-17'],
    ['id'=>9,  'name'=>'Kamlapur Railway Stop',    'area'=>'East Dhaka',  'type'=>'Terminal',       'buses'=>'Route-5, B-15, B-26'],
    ['id'=>10, 'name'=>'Motijheel Shapla Chattar', 'area'=>'Motijheel',   'type'=>'Major Stop',     'buses'=>'Route-1, Route-6, B-3, B-10'],
    ['id'=>11, 'name'=>'Dhanmondi-27 Stop',        'area'=>'Dhanmondi',   'type'=>'Local Stop',     'buses'=>'Route-4, B-18, B-33'],
    ['id'=>12, 'name'=>'Banani Stop',              'area'=>'Banani',      'type'=>'Local Stop',     'buses'=>'Route-2, Route-4, B-21'],
    ['id'=>13, 'name'=>'Malibagh Chowrasta',       'area'=>'East Dhaka',  'type'=>'Major Stop',     'buses'=>'Route-5, Route-8, B-24'],
    ['id'=>14, 'name'=>'Jatrabari Stop',           'area'=>'South Dhaka', 'type'=>'Major Stop',     'buses'=>'Route-8, B-6, B-30'],
    ['id'=>15, 'name'=>'Bashundhara Gate Stop',    'area'=>'Bashundhara', 'type'=>'Local Stop',     'buses'=>'Route-7, B-27, B-36'],
    ['id'=>16, 'name'=>'Agargaon Stop',            'area'=>'Mirpur',      'type'=>'Local Stop',     'buses'=>'Route-1, B-2, B-34'],
];

$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $success_msg = '&#9989; Bus Stop "<strong>' . htmlspecialchars($_POST['name'] ?? '') . '</strong>" added. (Demo mode)';
    } elseif ($action === 'edit') {
        $success_msg = '&#9989; Bus Stop updated successfully. (Demo mode)';
    } elseif ($action === 'delete') {
        $success_msg = '&#9989; Bus Stop deleted. (Demo mode)';
    }
}

$type_badge = ['Major Terminal'=>'badge-danger','Terminal'=>'badge-warning','Major Stop'=>'badge-primary','Local Stop'=>'badge-info'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bus Stops — Admin</title>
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
            <h2>&#128205; Manage Bus Stops</h2>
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

            <!-- Add Form -->
            <div class="admin-form-card">
                <div class="admin-form-header">
                    <h3>&#43; Add New Bus Stop</h3>
                </div>
                <div class="admin-form-body">
                    <form method="POST" action="bus-stops.php">
                        <input type="hidden" name="action" value="add">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Stop Name <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Rampura Bridge Stop" required>
                            </div>
                            <div class="form-group">
                                <label>Area <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="area" class="form-control" placeholder="e.g. East Dhaka" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Stop Type</label>
                                <select name="type" class="form-control">
                                    <option value="Local Stop">Local Stop</option>
                                    <option value="Major Stop">Major Stop</option>
                                    <option value="Terminal">Terminal</option>
                                    <option value="Major Terminal">Major Terminal</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Direction</label>
                                <select name="direction" class="form-control">
                                    <option value="Both">Both Directions</option>
                                    <option value="Northbound">Northbound Only</option>
                                    <option value="Southbound">Southbound Only</option>
                                    <option value="Eastbound">Eastbound Only</option>
                                    <option value="Westbound">Westbound Only</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Buses at This Stop (comma separated)</label>
                                <input type="text" name="buses" class="form-control" placeholder="e.g. Route-1, Route-3, B-12">
                            </div>
                            <div class="form-group">
                                <label>Nearby Landmark</label>
                                <input type="text" name="landmark" class="form-control" placeholder="e.g. Near Rampura TV Station">
                            </div>
                        </div>
                        <div style="display:flex;gap:0.8rem;">
                            <button type="submit" class="btn btn-primary">&#43; Add Stop</button>
                            <button type="reset" class="btn btn-outline">&#10006; Clear</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stats bar -->
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;">
                <?php
                $type_counts = ['Major Terminal'=>0,'Terminal'=>0,'Major Stop'=>0,'Local Stop'=>0];
                foreach($bus_stops as $s) if(isset($type_counts[$s['type']])) $type_counts[$s['type']]++;
                $type_colors = ['Major Terminal'=>'red','Terminal'=>'orange','Major Stop'=>'blue','Local Stop'=>'green'];
                foreach($type_counts as $tt => $tc): ?>
                <div class="summary-box <?php echo $type_colors[$tt]; ?>" style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);">
                    <span style="font-size:1.6rem;font-weight:800;color:<?php echo ($tt=='Major Terminal') ? 'var(--danger)' : (($tt=='Terminal') ? 'var(--warning)' : (($tt=='Major Stop') ? 'var(--primary)' : 'var(--success)')); ?>;display:block;"><?php echo $tc; ?></span>
                    <span style="font-size:0.76rem;color:var(--text-muted);"><?php echo $tt; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Stops Table -->
            <div class="admin-table-card">
                <div class="admin-table-header">
                    <h3>&#128205; All Bus Stops (<?php echo count($bus_stops); ?> total)</h3>
                </div>
                <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Stop Name</th>
                            <th>Area</th>
                            <th>Type</th>
                            <th>Buses Stopping Here</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bus_stops as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><strong>&#128205; <?php echo $s['name']; ?></strong></td>
                            <td><?php echo $s['area']; ?></td>
                            <td><span class="badge <?php echo $type_badge[$s['type']]; ?>"><?php echo $s['type']; ?></span></td>
                            <td style="font-size:0.82rem;"><?php echo $s['buses']; ?></td>
                            <td>
                                <div class="action-btns">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="edit">
                                        <input type="hidden" name="stop_id" value="<?php echo $s['id']; ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">&#9998; Edit</button>
                                    </form>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this stop?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="stop_id" value="<?php echo $s['id']; ?>">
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
