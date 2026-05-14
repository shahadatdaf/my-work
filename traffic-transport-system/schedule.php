<?php
$page_title = "Bus Schedule";
$page_css   = "schedule.css";
require_once 'includes/header.php';

// Selected route filter
$selected_route = isset($_GET['route']) ? htmlspecialchars(trim($_GET['route'])) : '1';

// Schedule data for each route
$schedules = [
    '1' => [
        'name'  => 'Route 1 — Mirpur to Motijheel',
        'from'  => 'Mirpur-1',
        'to'    => 'Motijheel',
        'fare'  => '৳20',
        'trips' => [
            ['dep'=>'05:30 AM','arr'=>'06:30 AM','freq'=>'First Trip', 'peak'=>false],
            ['dep'=>'06:00 AM','arr'=>'07:00 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'06:30 AM','arr'=>'07:30 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:00 AM','arr'=>'08:30 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:30 AM','arr'=>'09:00 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:00 AM','arr'=>'09:30 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:30 AM','arr'=>'10:00 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'09:00 AM','arr'=>'10:15 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'10:00 AM','arr'=>'11:00 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'11:00 AM','arr'=>'12:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'12:00 PM','arr'=>'01:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'01:00 PM','arr'=>'02:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'02:00 PM','arr'=>'03:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'03:00 PM','arr'=>'04:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'04:00 PM','arr'=>'05:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'05:00 PM','arr'=>'06:30 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'05:30 PM','arr'=>'07:00 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'06:00 PM','arr'=>'07:30 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'07:00 PM','arr'=>'08:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'08:00 PM','arr'=>'09:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'09:00 PM','arr'=>'10:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'10:00 PM','arr'=>'11:00 PM','freq'=>'Last Trip', 'peak'=>false],
        ],
    ],
    '2' => [
        'name'  => 'Route 2 — Uttara to Sadarghat',
        'from'  => 'Uttara Sector-7',
        'to'    => 'Sadarghat',
        'fare'  => '৳30',
        'trips' => [
            ['dep'=>'06:00 AM','arr'=>'07:15 AM','freq'=>'First Trip', 'peak'=>false],
            ['dep'=>'06:30 AM','arr'=>'07:45 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:00 AM','arr'=>'08:30 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:30 AM','arr'=>'09:15 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:00 AM','arr'=>'09:45 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:30 AM','arr'=>'10:15 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'10:00 AM','arr'=>'11:15 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'12:00 PM','arr'=>'01:15 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'02:00 PM','arr'=>'03:15 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'04:00 PM','arr'=>'05:15 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'05:00 PM','arr'=>'06:45 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'06:00 PM','arr'=>'07:45 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'07:30 PM','arr'=>'08:45 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'09:00 PM','arr'=>'10:15 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'10:30 PM','arr'=>'11:45 PM','freq'=>'Last Trip', 'peak'=>false],
        ],
    ],
    '3' => [
        'name'  => 'Route 3 — Mohammadpur to Paltan',
        'from'  => 'Mohammadpur Bus Stand',
        'to'    => 'Paltan',
        'fare'  => '৳15',
        'trips' => [
            ['dep'=>'05:45 AM','arr'=>'06:30 AM','freq'=>'First Trip', 'peak'=>false],
            ['dep'=>'06:15 AM','arr'=>'07:00 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:00 AM','arr'=>'08:00 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:30 AM','arr'=>'08:45 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:00 AM','arr'=>'09:15 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'09:00 AM','arr'=>'09:45 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'10:00 AM','arr'=>'10:45 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'12:00 PM','arr'=>'12:45 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'02:00 PM','arr'=>'02:45 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'04:00 PM','arr'=>'05:00 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'05:00 PM','arr'=>'06:15 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'06:00 PM','arr'=>'07:00 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:00 PM','arr'=>'08:45 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'10:00 PM','arr'=>'10:45 PM','freq'=>'Last Trip', 'peak'=>false],
        ],
    ],
    '4' => [
        'name'  => 'Route 4 — Dhanmondi to Airport Road',
        'from'  => 'Dhanmondi-27',
        'to'    => 'Airport Road',
        'fare'  => '৳25',
        'trips' => [
            ['dep'=>'06:00 AM','arr'=>'06:55 AM','freq'=>'First Trip', 'peak'=>false],
            ['dep'=>'07:00 AM','arr'=>'08:10 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:30 AM','arr'=>'09:00 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:00 AM','arr'=>'09:30 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'09:00 AM','arr'=>'09:55 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'11:00 AM','arr'=>'11:55 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'01:00 PM','arr'=>'01:55 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'03:00 PM','arr'=>'03:55 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'05:00 PM','arr'=>'06:15 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'06:30 PM','arr'=>'07:25 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'09:00 PM','arr'=>'09:55 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'10:30 PM','arr'=>'11:25 PM','freq'=>'Last Trip', 'peak'=>false],
        ],
    ],
    '5' => [
        'name'  => 'Route 5 — Gulshan to Kamlapur',
        'from'  => 'Gulshan-2',
        'to'    => 'Kamlapur Railway',
        'fare'  => '৳20',
        'trips' => [
            ['dep'=>'06:00 AM','arr'=>'06:50 AM','freq'=>'First Trip', 'peak'=>false],
            ['dep'=>'07:00 AM','arr'=>'08:00 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'07:30 AM','arr'=>'08:45 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'08:00 AM','arr'=>'09:15 AM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'10:00 AM','arr'=>'10:50 AM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'12:00 PM','arr'=>'12:50 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'02:00 PM','arr'=>'02:50 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'05:00 PM','arr'=>'06:10 PM','freq'=>'Peak Hour', 'peak'=>true],
            ['dep'=>'07:00 PM','arr'=>'07:50 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'09:30 PM','arr'=>'10:20 PM','freq'=>'Regular',   'peak'=>false],
            ['dep'=>'11:00 PM','arr'=>'11:50 PM','freq'=>'Last Trip', 'peak'=>false],
        ],
    ],
];

$curr = isset($schedules[$selected_route]) ? $schedules[$selected_route] : $schedules['1'];
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <span class="hero-icon">&#128337;</span>
        <h1>Bus Schedule</h1>
        <p>Estimated departure and arrival times for all major bus routes in Dhaka.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>&#8250;</span>
            <span>Schedule</span>
        </div>
    </div>
</div>

<div class="main-content">
<div class="container">

    <!-- Schedule Filter -->
    <div class="schedule-filter">
        <h3>&#128269; Select Route &amp; Day</h3>
        <form action="schedule.php" method="GET" class="schedule-filter-form">
            <div class="form-group">
                <label>Bus Route</label>
                <select name="route" class="form-control">
                    <?php foreach($schedules as $rk => $rv): ?>
                    <option value="<?php echo $rk; ?>" <?php echo ($selected_route == $rk) ? 'selected' : ''; ?>>
                        <?php echo $rv['name']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Day Type</label>
                <select name="day" class="form-control">
                    <option value="weekday">Weekday (Sat–Thu)</option>
                    <option value="friday">Friday / Holiday</option>
                </select>
            </div>
            <div class="form-group" style="align-self:flex-end;">
                <button type="submit" class="btn btn-primary">&#128269; View Schedule</button>
            </div>
        </form>
    </div>

    <!-- Route Selector Tabs -->
    <div class="route-selector">
        <?php foreach($schedules as $rk => $rv): ?>
        <a href="schedule.php?route=<?php echo $rk; ?>" class="route-tab <?php echo ($selected_route == $rk) ? 'active' : ''; ?>">
            Route <?php echo $rk; ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Peak note -->
    <div class="peak-note">
        &#9888; <strong>Peak Hours:</strong> Rows highlighted in orange are during peak hours (7:30–9:00 AM &amp; 5:00–7:00 PM). Expect longer travel times during these periods.
    </div>

    <!-- Schedule Table -->
    <div class="schedule-table-wrapper">
        <div class="schedule-table-header">
            <h3>&#128337; <?php echo $curr['name']; ?></h3>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <span class="route-chip">Fare: <?php echo $curr['fare']; ?></span>
                <span style="background:rgba(255,255,255,0.15);color:#fff;padding:0.25rem 0.8rem;border-radius:6px;font-size:0.82rem;">
                    <?php echo $curr['from']; ?> &#8594; <?php echo $curr['to']; ?>
                </span>
            </div>
        </div>
        <div style="overflow-x:auto;">
        <table class="schedule-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Departure</th>
                    <th>Arrival (Est.)</th>
                    <th>Duration</th>
                    <th>Trip Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($curr['trips'] as $i => $trip): ?>
                <tr class="<?php echo $trip['peak'] ? 'peak-row' : ''; ?>">
                    <td><?php echo $i + 1; ?></td>
                    <td class="time-cell">&#128337; <?php echo $trip['dep']; ?></td>
                    <td class="time-cell">&#127937; <?php echo $trip['arr']; ?></td>
                    <td>
                        <?php
                        // Calculate duration display
                        $dep = strtotime($trip['dep']);
                        $arr = strtotime($trip['arr']);
                        if($arr < $dep) $arr += 86400;
                        $diff = ($arr - $dep) / 60;
                        echo '~' . $diff . ' min';
                        ?>
                    </td>
                    <td>
                        <span class="time-badge <?php echo $trip['peak'] ? 'peak' : 'offpeak'; ?>">
                            <?php echo $trip['freq']; ?>
                        </span>
                    </td>
                    <td>
                        <?php if($trip['freq'] == 'First Trip' || $trip['freq'] == 'Last Trip'): ?>
                            <span class="badge badge-warning"><?php echo $trip['freq']; ?></span>
                        <?php elseif($trip['peak']): ?>
                            <span class="badge badge-danger">&#9888; Peak</span>
                        <?php else: ?>
                            <span class="badge badge-success">&#9989; On Time</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- Notes -->
    <div class="alert alert-info">
        &#8505; <strong>Important Notes:</strong>
        <ul style="margin-top:0.5rem;padding-left:1.3rem;font-size:0.88rem;line-height:1.9;">
            <li>All times shown are <strong>estimated</strong>. Actual times may vary due to traffic conditions.</li>
            <li>Friday and public holiday schedules may have fewer trips.</li>
            <li>During heavy rain or special events, buses may run with significant delays.</li>
            <li>Peak hour trips (highlighted) may take <strong>20–30 minutes longer</strong> than estimated.</li>
        </ul>
    </div>

    <!-- All Routes Summary Table -->
    <div class="section-title" style="margin-top:2.5rem;">
        <h2>All Routes — Quick Summary</h2>
        <div class="title-underline"></div>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Route</th>
                    <th>From</th>
                    <th>To</th>
                    <th>First Trip</th>
                    <th>Last Trip</th>
                    <th>Fare</th>
                    <th>Daily Trips</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $summary = [
                    ['1','Mirpur-1',           'Motijheel',        '05:30 AM','10:00 PM','৳20','22'],
                    ['2','Uttara Sector-7',    'Sadarghat',        '06:00 AM','10:30 PM','৳30','15'],
                    ['3','Mohammadpur',        'Paltan',           '05:45 AM','10:00 PM','৳15','14'],
                    ['4','Dhanmondi-27',       'Airport Road',     '06:00 AM','10:30 PM','৳25','12'],
                    ['5','Gulshan-2',          'Kamlapur',         '06:00 AM','11:00 PM','৳20','11'],
                    ['6','Narayanganj',        'Motijheel',        '06:30 AM','09:30 PM','৳35','10'],
                    ['7','Bashundhara R/A',    'Gulistan',         '06:00 AM','10:00 PM','৳25','12'],
                    ['8','Mirpur-12',          'Demra',            '06:00 AM','09:30 PM','৳30','9'],
                ];
                foreach($summary as $s): ?>
                <tr>
                    <td><strong>Route <?php echo $s[0]; ?></strong></td>
                    <td><?php echo $s[1]; ?></td>
                    <td><?php echo $s[2]; ?></td>
                    <td><span class="time-badge"><?php echo $s[3]; ?></span></td>
                    <td><span class="time-badge"><?php echo $s[4]; ?></span></td>
                    <td><strong><?php echo $s[5]; ?></strong></td>
                    <td><?php echo $s[6]; ?> trips/day</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</div>

<?php require_once 'includes/footer.php'; ?>
