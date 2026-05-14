<?php
$page_title = "Bus Routes";
$page_css   = "routes.css";
require_once 'includes/header.php';

// Filter inputs (sanitized)
$filter_from = isset($_GET['from']) ? htmlspecialchars(trim($_GET['from'])) : '';
$filter_to   = isset($_GET['to'])   ? htmlspecialchars(trim($_GET['to']))   : '';
$filter_zone = isset($_GET['zone']) ? htmlspecialchars(trim($_GET['zone'])) : '';

// All routes data (static)
$all_routes = [
    [
        'no'       => '1',
        'name'     => 'Mirpur — Motijheel',
        'from'     => 'Mirpur-1',
        'to'       => 'Motijheel',
        'zone'     => 'Central',
        'stops'    => ['Mirpur-1', 'Mirpur-10', 'Sheorapara', 'Agargaon', 'Farmgate', 'Karwan Bazar', 'Shahbag', 'Paltan', 'Motijheel'],
        'fare'     => '৳20',
        'duration' => '~60 min',
        'type'     => 'Bus',
        'freq'     => 'Every 10 min',
        'note'     => 'Busiest route — expect delays during peak hours (8–10 AM, 5–8 PM)',
    ],
    [
        'no'       => '2',
        'name'     => 'Uttara — Sadarghat',
        'from'     => 'Uttara Sector-7',
        'to'       => 'Sadarghat',
        'zone'     => 'North–South',
        'stops'    => ['Uttara-7', 'Uttara-3', 'Airport Road', 'Banani', 'Mohakhali', 'Farmgate', 'Azimpur', 'Gulistan', 'Sadarghat'],
        'fare'     => '৳30',
        'duration' => '~75 min',
        'type'     => 'Bus',
        'freq'     => 'Every 15 min',
        'note'     => 'Longest north-south corridor route in Dhaka',
    ],
    [
        'no'       => '3',
        'name'     => 'Mohammadpur — Paltan',
        'from'     => 'Mohammadpur Bus Stand',
        'to'       => 'Paltan',
        'zone'     => 'Central',
        'stops'    => ['Mohammadpur', 'Shyamoli', 'Kalyanpur', 'Panthapath', 'Farmgate', 'Banglamotor', 'Shahbag', 'Paltan'],
        'fare'     => '৳15',
        'duration' => '~45 min',
        'type'     => 'Bus',
        'freq'     => 'Every 8 min',
        'note'     => 'High-frequency route through central Dhaka',
    ],
    [
        'no'       => '4',
        'name'     => 'Dhanmondi — Airport Road',
        'from'     => 'Dhanmondi-27',
        'to'       => 'Airport Road',
        'zone'     => 'West–North',
        'stops'    => ['Dhanmondi-27', 'Science Lab', 'Panthapath', 'Farmgate', 'Tejgaon', 'Banani', 'Airport Road'],
        'fare'     => '৳25',
        'duration' => '~55 min',
        'type'     => 'Bus',
        'freq'     => 'Every 12 min',
        'note'     => 'Route passes through key commercial areas',
    ],
    [
        'no'       => '5',
        'name'     => 'Gulshan — Kamlapur',
        'from'     => 'Gulshan-2',
        'to'       => 'Kamlapur Railway',
        'zone'     => 'East–Central',
        'stops'    => ['Gulshan-2', 'Gulshan-1', 'Mohakhali', 'Tejgaon', 'Nakhalpara', 'Malibagh', 'Rampura', 'Kamlapur'],
        'fare'     => '৳20',
        'duration' => '~50 min',
        'type'     => 'Bus',
        'freq'     => 'Every 12 min',
        'note'     => 'Connects major business districts to railway station',
    ],
    [
        'no'       => '6',
        'name'     => 'Narayanganj — Motijheel',
        'from'     => 'Narayanganj',
        'to'       => 'Motijheel',
        'zone'     => 'South',
        'stops'    => ['Narayanganj', 'Fatullah', 'Shyampur', 'Postogola', 'Sadarghat', 'Gulistan', 'Motijheel'],
        'fare'     => '৳35',
        'duration' => '~90 min',
        'type'     => 'Bus',
        'freq'     => 'Every 20 min',
        'note'     => 'Inter-city route — connects Narayanganj to Dhaka',
    ],
    [
        'no'       => '7',
        'name'     => 'Bashundhara — Gulistan',
        'from'     => 'Bashundhara R/A',
        'to'       => 'Gulistan',
        'zone'     => 'East',
        'stops'    => ['Bashundhara', 'Baridhara', 'Badda', 'Rampura', 'Malibagh', 'Rajarbagh', 'Gulistan'],
        'fare'     => '৳25',
        'duration' => '~55 min',
        'type'     => 'Bus',
        'freq'     => 'Every 15 min',
        'note'     => 'Serves eastern Dhaka residential areas',
    ],
    [
        'no'       => '8',
        'name'     => 'Mirpur-12 — Demra',
        'from'     => 'Mirpur-12',
        'to'       => 'Demra',
        'zone'     => 'Cross-City',
        'stops'    => ['Mirpur-12', 'Mirpur-10', 'Farmgate', 'Paltan', 'Gulistan', 'Jatrabari', 'Demra'],
        'fare'     => '৳30',
        'duration' => '~80 min',
        'type'     => 'Bus',
        'freq'     => 'Every 18 min',
        'note'     => 'Cross-city route connecting west and east Dhaka',
    ],
];

// Filter logic
if ($filter_from || $filter_to || $filter_zone) {
    $all_routes = array_filter($all_routes, function($r) use ($filter_from, $filter_to, $filter_zone) {
        $match = true;
        if ($filter_from) {
            $match = $match && (stripos($r['from'], $filter_from) !== false || stripos(implode(' ',$r['stops']), $filter_from) !== false);
        }
        if ($filter_to) {
            $match = $match && (stripos($r['to'], $filter_to) !== false || stripos(implode(' ',$r['stops']), $filter_to) !== false);
        }
        if ($filter_zone) {
            $match = $match && (stripos($r['zone'], $filter_zone) !== false);
        }
        return $match;
    });
}
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <span class="hero-icon">&#128652;</span>
        <h1>Bus Route Information</h1>
        <p>Browse all available bus routes across Dhaka city with stops, fares, and timing.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>&#8250;</span>
            <span>Bus Routes</span>
        </div>
    </div>
</div>

<div class="main-content">
<div class="container">

    <!-- Filter Bar -->
    <div class="routes-filter-bar">
        <div class="form-group">
            <label>From</label>
            <input type="text" class="form-control" id="filterFrom" placeholder="e.g. Mirpur" value="<?php echo $filter_from; ?>">
        </div>
        <div class="form-group">
            <label>To</label>
            <input type="text" class="form-control" id="filterTo" placeholder="e.g. Motijheel" value="<?php echo $filter_to; ?>">
        </div>
        <div class="form-group">
            <label>Zone</label>
            <select class="form-control" id="filterZone">
                <option value="">All Zones</option>
                <option value="Central"    <?php echo ($filter_zone=='Central')    ? 'selected' : ''; ?>>Central</option>
                <option value="North"      <?php echo ($filter_zone=='North')      ? 'selected' : ''; ?>>North</option>
                <option value="South"      <?php echo ($filter_zone=='South')      ? 'selected' : ''; ?>>South</option>
                <option value="East"       <?php echo ($filter_zone=='East')       ? 'selected' : ''; ?>>East</option>
                <option value="West"       <?php echo ($filter_zone=='West')       ? 'selected' : ''; ?>>West</option>
                <option value="Cross-City" <?php echo ($filter_zone=='Cross-City') ? 'selected' : ''; ?>>Cross-City</option>
            </select>
        </div>
        <div class="form-group" style="flex:0 0 auto;align-self:flex-end;">
            <a href="routes.php" class="btn btn-outline">&#10006; Clear</a>
        </div>
        <!-- PHP search form hidden submit -->
        <form method="GET" id="routeFilterForm" style="display:none;">
            <input type="hidden" name="from" id="hFrom">
            <input type="hidden" name="to"   id="hTo">
            <input type="hidden" name="zone" id="hZone">
        </form>
    </div>

    <!-- Summary -->
    <div style="margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;">
        <p class="text-muted" style="margin:0;font-size:0.88rem;">
            Showing <strong><?php echo count($all_routes); ?></strong> route(s)
            <?php if($filter_from || $filter_to || $filter_zone): ?>
                &mdash; Filtered results
                <a href="routes.php" style="color:var(--danger);font-size:0.82rem;margin-left:0.5rem;">&#10006; Clear filter</a>
            <?php endif; ?>
        </p>
        <span class="badge badge-info">&#128337; Last updated: <?php echo date('d M Y, h:i A'); ?></span>
    </div>

    <?php if(empty($all_routes)): ?>
    <div class="alert alert-warning">
        &#128269; No routes found matching your search. <a href="routes.php">View all routes</a>
    </div>
    <?php endif; ?>

    <!-- Route Cards -->
    <?php foreach($all_routes as $route): ?>
    <div class="route-detail-card">
        <div class="route-card-header">
            <h3>&#128652; Route <?php echo $route['no']; ?> &mdash; <?php echo $route['name']; ?></h3>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <span class="route-badge"><?php echo $route['zone']; ?> Zone</span>
                <span class="route-badge" style="background:rgba(255,255,255,0.2);color:#fff;"><?php echo $route['type']; ?></span>
            </div>
        </div>
        <div class="route-card-body">

            <!-- Endpoints -->
            <div class="route-endpoints">
                <div class="endpoint">
                    <div class="endpoint-dot start"></div>
                    <span class="endpoint-label">Start</span>
                    <span class="endpoint-name"><?php echo $route['from']; ?></span>
                </div>
                <div class="route-line"></div>
                <div class="endpoint">
                    <div class="endpoint-dot end"></div>
                    <span class="endpoint-label">End</span>
                    <span class="endpoint-name"><?php echo $route['to']; ?></span>
                </div>
            </div>

            <!-- Stops -->
            <h5 style="font-size:0.82rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.6rem;">Major Bus Stops</h5>
            <div class="stops-list">
                <?php foreach($route['stops'] as $stop): ?>
                <span class="stop-chip">&#128205; <?php echo $stop; ?></span>
                <?php endforeach; ?>
            </div>

            <!-- Meta Info -->
            <div class="route-info-meta">
                <div class="meta-item">
                    <span class="meta-icon">&#128176;</span>
                    <span>Fare: <strong><?php echo $route['fare']; ?></strong></span>
                </div>
                <div class="meta-item">
                    <span class="meta-icon">&#128336;</span>
                    <span>Duration: <strong><?php echo $route['duration']; ?></strong></span>
                </div>
                <div class="meta-item">
                    <span class="meta-icon">&#128652;</span>
                    <span>Frequency: <strong><?php echo $route['freq']; ?></strong></span>
                </div>
                <div class="meta-item">
                    <span class="meta-icon">&#128203;</span>
                    <span><?php echo $route['note']; ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Info Note -->
    <div class="alert alert-info" style="margin-top:1rem;">
        &#8505; <strong>Note:</strong> Route information is provided for general guidance. Actual timings and fares may vary. For the most accurate information, please contact the relevant transport authority.
    </div>

</div>
</div>

<?php require_once 'includes/footer.php'; ?>
