<?php
/**
 * Admin — Manage Routes
 */
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$page_title = "Manage Routes";
$base_path  = '../';

// ---- Static routes store (array-based, no DB) ----
// In a real project, these would be read/written to a flat file.
$routes = [
    ['id'=>1, 'no'=>'1', 'name'=>'Mirpur — Motijheel',       'from'=>'Mirpur-1',         'to'=>'Motijheel',       'zone'=>'Central',    'fare'=>'20',  'duration'=>'60', 'freq'=>'Every 10 min', 'type'=>'Bus'],
    ['id'=>2, 'no'=>'2', 'name'=>'Uttara — Sadarghat',        'from'=>'Uttara Sector-7',  'to'=>'Sadarghat',       'zone'=>'North–South','fare'=>'30',  'duration'=>'75', 'freq'=>'Every 15 min', 'type'=>'Bus'],
    ['id'=>3, 'no'=>'3', 'name'=>'Mohammadpur — Paltan',      'from'=>'Mohammadpur',      'to'=>'Paltan',          'zone'=>'Central',    'fare'=>'15',  'duration'=>'45', 'freq'=>'Every 8 min',  'type'=>'Bus'],
    ['id'=>4, 'no'=>'4', 'name'=>'Dhanmondi — Airport Road',  'from'=>'Dhanmondi-27',     'to'=>'Airport Road',    'zone'=>'West–North', 'fare'=>'25',  'duration'=>'55', 'freq'=>'Every 12 min', 'type'=>'Bus'],
    ['id'=>5, 'no'=>'5', 'name'=>'Gulshan — Kamlapur',        'from'=>'Gulshan-2',        'to'=>'Kamlapur',        'zone'=>'East–Central','fare'=>'20', 'duration'=>'50', 'freq'=>'Every 12 min', 'type'=>'Bus'],
    ['id'=>6, 'no'=>'6', 'name'=>'Narayanganj — Motijheel',   'from'=>'Narayanganj',      'to'=>'Motijheel',       'zone'=>'South',      'fare'=>'35',  'duration'=>'90', 'freq'=>'Every 20 min', 'type'=>'Bus'],
    ['id'=>7, 'no'=>'7', 'name'=>'Bashundhara — Gulistan',    'from'=>'Bashundhara R/A',  'to'=>'Gulistan',        'zone'=>'East',       'fare'=>'25',  'duration'=>'55', 'freq'=>'Every 15 min', 'type'=>'Bus'],
    ['id'=>8, 'no'=>'8', 'name'=>'Mirpur-12 — Demra',         'from'=>'Mirpur-12',        'to'=>'Demra',           'zone'=>'Cross-City', 'fare'=>'30',  'duration'=>'80', 'freq'=>'Every 18 min', 'type'=>'Bus'],
];

// Handle form actions (demo — shows success message)
$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $success_msg = '&#9989; Route "<strong>' . htmlspecialchars($_POST['name'] ?? '') . '</strong>" has been added successfully. (Demo mode — no permanent storage)';
    } elseif ($action === 'edit') {
        $success_msg = '&#9989; Route updated successfully. (Demo mode — no permanent storage)';
    } elseif ($action === 'delete') {
        $success_msg = '&#9989; Route deleted successfully. (Demo mode — no permanent storage)';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Routes — Admin</title>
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
            <h2>&#128652; Manage Bus Routes</h2>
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

            <!-- Add New Route Form -->
            <div class="admin-form-card">
                <div class="admin-form-header">
                    <h3>&#43; Add New Bus Route</h3>
                </div>
                <div class="admin-form-body">
                    <form method="POST" action="routes.php">
                        <input type="hidden" name="action" value="add">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Route Number <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="no" class="form-control" placeholder="e.g. 9" required>
                            </div>
                            <div class="form-group">
                                <label>Route Name <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Mirpur — Gulistan" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Starting Point <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="from" class="form-control" placeholder="e.g. Mirpur-1" required>
                            </div>
                            <div class="form-group">
                                <label>Ending Point <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="to" class="form-control" placeholder="e.g. Gulistan" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Zone</label>
                                <select name="zone" class="form-control">
                                    <option value="Central">Central</option>
                                    <option value="North">North</option>
                                    <option value="South">South</option>
                                    <option value="East">East</option>
                                    <option value="West">West</option>
                                    <option value="North–South">North–South</option>
                                    <option value="East–Central">East–Central</option>
                                    <option value="West–North">West–North</option>
                                    <option value="Cross-City">Cross-City</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Transport Type</label>
                                <select name="type" class="form-control">
                                    <option value="Bus">Bus</option>
                                    <option value="Minibus">Minibus</option>
                                    <option value="CNG Auto">CNG Auto</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Fare (BDT ৳)</label>
                                <input type="number" name="fare" class="form-control" placeholder="e.g. 20" min="1">
                            </div>
                            <div class="form-group">
                                <label>Duration (minutes)</label>
                                <input type="number" name="duration" class="form-control" placeholder="e.g. 60" min="1">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Frequency</label>
                                <input type="text" name="freq" class="form-control" placeholder="e.g. Every 10 min">
                            </div>
                            <div class="form-group">
                                <label>Major Stops (comma-separated)</label>
                                <input type="text" name="stops" class="form-control" placeholder="e.g. Mirpur-10, Farmgate, Shahbag">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Additional Notes</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Any special information about this route..."></textarea>
                        </div>
                        <div style="display:flex;gap:0.8rem;">
                            <button type="submit" class="btn btn-primary">&#43; Add Route</button>
                            <button type="reset"  class="btn btn-outline">&#10006; Clear Form</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Routes Table -->
            <div class="admin-table-card">
                <div class="admin-table-header">
                    <h3>&#128652; All Bus Routes (<?php echo count($routes); ?> total)</h3>
                    <span class="badge badge-primary">Read-only display in demo</span>
                </div>
                <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Route Name</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Zone</th>
                            <th>Fare</th>
                            <th>Duration</th>
                            <th>Frequency</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($routes as $r): ?>
                        <tr>
                            <td><strong style="color:var(--primary);">Route <?php echo $r['no']; ?></strong></td>
                            <td><?php echo $r['name']; ?></td>
                            <td><?php echo $r['from']; ?></td>
                            <td><?php echo $r['to']; ?></td>
                            <td><span class="badge badge-primary"><?php echo $r['zone']; ?></span></td>
                            <td><strong>৳<?php echo $r['fare']; ?></strong></td>
                            <td>~<?php echo $r['duration']; ?> min</td>
                            <td><?php echo $r['freq']; ?></td>
                            <td><span class="badge badge-info"><?php echo $r['type']; ?></span></td>
                            <td>
                                <div class="action-btns">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="edit">
                                        <input type="hidden" name="route_id" value="<?php echo $r['id']; ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">&#9998; Edit</button>
                                    </form>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete Route <?php echo $r['no']; ?>?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="route_id" value="<?php echo $r['id']; ?>">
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
                &#8505; <strong>Demo Mode:</strong> This admin panel demonstrates the UI. In a production system with a database, all add/edit/delete actions would be permanently saved to MySQL.
            </div>

        </div>
    </div>
</div>
</body>
</html>
