<?php
$page_title = "Traffic Status";
$page_css   = "traffic.css";
require_once 'includes/header.php';

// Traffic data — static, organized by area
$traffic_areas = [
    [
        'area'   => 'Mirpur',
        'icon'   => '&#127963;',
        'status' => 'heavy',
        'label'  => 'Heavy Traffic',
        'desc'   => 'Road construction near Mirpur-10 roundabout causing major slowdown.',
        'routes' => [
            ['name' => 'Mirpur Rd (Sec 1–10)',  'status' => 'heavy', 'delay' => '+25 min'],
            ['name' => 'Pallabi – Kalshi Rd',   'status' => 'slow',  'delay' => '+10 min'],
            ['name' => 'Mirpur-12 – DOHS',      'status' => 'clear', 'delay' => 'No delay'],
        ],
    ],
    [
        'area'   => 'Motijheel',
        'icon'   => '&#127970;',
        'status' => 'slow',
        'label'  => 'Slow Moving',
        'desc'   => 'Peak hour office rush causing moderate congestion around Shapla Chattar.',
        'routes' => [
            ['name' => 'Shapla Chattar Circle', 'status' => 'slow',  'delay' => '+15 min'],
            ['name' => 'Dilkusha – Topkhana',   'status' => 'slow',  'delay' => '+12 min'],
            ['name' => 'Arambagh Rd',            'status' => 'clear', 'delay' => 'No delay'],
        ],
    ],
    [
        'area'   => 'Farmgate',
        'icon'   => '&#128657;',
        'status' => 'heavy',
        'label'  => 'Heavy Traffic',
        'desc'   => 'Sonargaon intersection blocked — multiple buses and CNG stuck.',
        'routes' => [
            ['name' => 'Sonargaon – Tejgaon',   'status' => 'heavy', 'delay' => '+30 min'],
            ['name' => 'Panthapath – Farmgate',  'status' => 'heavy', 'delay' => '+20 min'],
            ['name' => 'Indira Rd',              'status' => 'slow',  'delay' => '+8 min'],
        ],
    ],
    [
        'area'   => 'Uttara',
        'icon'   => '&#127968;',
        'status' => 'clear',
        'label'  => 'Clear',
        'desc'   => 'Traffic flowing normally on all major roads in Uttara sectors.',
        'routes' => [
            ['name' => 'Airport Rd – Sector-7',  'status' => 'clear', 'delay' => 'No delay'],
            ['name' => 'Uttara – Abdullahpur',   'status' => 'clear', 'delay' => 'No delay'],
            ['name' => 'Sector-3 – Sector-11',   'status' => 'slow',  'delay' => '+5 min'],
        ],
    ],
    [
        'area'   => 'Dhanmondi',
        'icon'   => '&#127983;',
        'status' => 'slow',
        'label'  => 'Slow Moving',
        'desc'   => 'School zone speed restrictions and parked vehicles causing slowdown.',
        'routes' => [
            ['name' => 'Dhanmondi-27 – Rd-8',   'status' => 'slow',  'delay' => '+10 min'],
            ['name' => 'Asad Ave – Jigatala',    'status' => 'slow',  'delay' => '+8 min'],
            ['name' => 'Science Lab – Kalabagan', 'status' => 'clear', 'delay' => 'No delay'],
        ],
    ],
    [
        'area'   => 'Gulshan',
        'icon'   => '&#127968;',
        'status' => 'clear',
        'label'  => 'Clear',
        'desc'   => 'Normal traffic conditions across all Gulshan roads today.',
        'routes' => [
            ['name' => 'Gulshan-1 – Gulshan-2',  'status' => 'clear', 'delay' => 'No delay'],
            ['name' => 'Mohakhali – Gulshan Ave', 'status' => 'clear', 'delay' => 'No delay'],
            ['name' => 'Banani – Gulshan-2',      'status' => 'slow',  'delay' => '+5 min'],
        ],
    ],
    [
        'area'   => 'Sadarghat',
        'icon'   => '&#9973;',
        'status' => 'heavy',
        'label'  => 'Heavy Traffic',
        'desc'   => 'Ferry arrivals and market activity causing major road blockage.',
        'routes' => [
            ['name' => 'Sadarghat Launch Ghat',  'status' => 'heavy', 'delay' => '+40 min'],
            ['name' => 'Gulistan – Sadarghat',   'status' => 'heavy', 'delay' => '+20 min'],
            ['name' => 'Wise Ghat Rd',           'status' => 'slow',  'delay' => '+10 min'],
        ],
    ],
    [
        'area'   => 'Mohammadpur',
        'icon'   => '&#127963;',
        'status' => 'slow',
        'label'  => 'Slow Moving',
        'desc'   => 'Moderate congestion near Asad Gate and Geneva Camp area.',
        'routes' => [
            ['name' => 'Asad Ave – Shyamoli',    'status' => 'slow',  'delay' => '+12 min'],
            ['name' => 'Mohammadpur Bus Stand',  'status' => 'slow',  'delay' => '+8 min'],
            ['name' => 'Adabor – Mohammadpur',   'status' => 'clear', 'delay' => 'No delay'],
        ],
    ],
];

// Count summary
$counts = ['clear' => 0, 'slow' => 0, 'heavy' => 0];
foreach($traffic_areas as $a) $counts[$a['status']]++;

$status_map = [
    'clear' => ['label' => 'Clear',        'class' => 'clear'],
    'slow'  => ['label' => 'Slow Moving',  'class' => 'slow'],
    'heavy' => ['label' => 'Heavy Traffic','class' => 'heavy'],
];
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <span class="hero-icon">&#128165;</span>
        <h1>Live Traffic Status</h1>
        <p>Current traffic conditions across all major roads and areas of Dhaka city.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>&#8250;</span>
            <span>Traffic Status</span>
        </div>
    </div>
</div>

<div class="main-content">
<div class="container">

    <!-- Update Bar -->
    <div class="update-bar">
        &#9200; <strong>Last Updated:</strong>&nbsp; <?php echo date('l, d F Y — h:i A'); ?> &nbsp;|&nbsp; Data refreshed manually by admin.
    </div>

    <!-- Summary Boxes -->
    <div class="traffic-summary">
        <div class="summary-box green">
            <span class="big-num"><?php echo $counts['clear']; ?></span>
            <span class="label">&#9989; Clear Roads</span>
        </div>
        <div class="summary-box orange">
            <span class="big-num"><?php echo $counts['slow']; ?></span>
            <span class="label">&#9888; Slow Areas</span>
        </div>
        <div class="summary-box red">
            <span class="big-num"><?php echo $counts['heavy']; ?></span>
            <span class="label">&#128308; Heavy Traffic</span>
        </div>
        <div class="summary-box blue">
            <span class="big-num"><?php echo count($traffic_areas); ?></span>
            <span class="label">&#128205; Areas Monitored</span>
        </div>
    </div>

    <!-- Legend -->
    <div class="traffic-legend">
        <span class="legend-title">Traffic Legend:</span>
        <div class="legend-item"><div class="legend-dot" style="background:var(--success);"></div> Clear — Normal flow</div>
        <div class="legend-item"><div class="legend-dot" style="background:var(--warning);"></div> Slow Moving — Moderate congestion</div>
        <div class="legend-item"><div class="legend-dot" style="background:var(--danger);"></div>  Heavy Traffic — Significant delays</div>
        <div class="legend-item"><div class="legend-dot" style="background:#888;"></div> Closed — Road blocked</div>
    </div>

    <!-- Area Grid -->
    <div class="traffic-area-grid">
        <?php foreach($traffic_areas as $area):
            $s = $status_map[$area['status']];
        ?>
        <div class="traffic-area-card">
            <div class="area-card-header">
                <div class="area-name">
                    <span class="area-icon"><?php echo $area['icon']; ?></span>
                    <?php echo $area['area']; ?>
                </div>
                <span class="status-pill <?php echo $s['class']; ?>">
                    <?php
                    if($area['status'] == 'clear')  echo '&#9989;';
                    if($area['status'] == 'slow')   echo '&#9888;';
                    if($area['status'] == 'heavy')  echo '&#128308;';
                    ?>
                    <?php echo $s['label']; ?>
                </span>
            </div>
            <div class="area-card-body">
                <p style="font-size:0.85rem;margin-bottom:0.8rem;"><?php echo $area['desc']; ?></p>
                <div class="area-route-list">
                    <?php foreach($area['routes'] as $rd):
                        $delay_color = ($rd['status'] == 'clear') ? 'var(--success)' : (($rd['status'] == 'slow') ? 'var(--warning)' : 'var(--danger)');
                    ?>
                    <div class="area-route-item">
                        <span class="area-route-name">
                            <span class="status-dot <?php echo ($rd['status']=='clear')?'green':(($rd['status']=='slow')?'yellow':'red'); ?>"></span>
                            <?php echo $rd['name']; ?>
                        </span>
                        <span class="area-route-time" style="color:<?php echo $delay_color; ?>;"><?php echo $rd['delay']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- General Advisory -->
    <div class="alert alert-warning" style="margin-top:2rem;">
        &#9888; <strong>Traffic Advisory:</strong> During peak hours (8:00–10:00 AM &amp; 5:00–8:00 PM), Farmgate, Mirpur Road, and Sadarghat experience the worst congestion. Consider alternative routes or travel during off-peak hours.
    </div>

    <div class="alert alert-info">
        &#8505; <strong>Note:</strong> Traffic information is updated manually by the admin. For real-time navigation assistance, please use additional tools. Report incorrect info via our <a href="contact.php">Contact page</a>.
    </div>

</div>
</div>

<?php require_once 'includes/footer.php'; ?>
