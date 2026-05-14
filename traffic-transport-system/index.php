<?php
$page_title = "Home";
$page_css   = "home.css";
require_once 'includes/header.php';
?>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">&#127758; Dhaka City Transport System</span>
            <h1>Smart Traffic &amp; <span>Transport</span><br>Tracking for Dhaka</h1>
            <p>Get real-time traffic updates, find bus routes, check schedules, and locate bus stops — all in one place. Commute smarter across Dhaka.</p>
            <div class="hero-buttons">
                <a href="routes.php" class="btn btn-accent btn-lg">&#128652; Explore Routes</a>
                <a href="traffic.php" class="btn btn-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.5);">&#128165; Live Traffic</a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="hero-search">
            <h3>&#128269; Search for a Bus Route or Stop</h3>
            <form action="routes.php" method="GET" class="search-form">
                <input
                    type="text"
                    name="from"
                    class="form-control"
                    placeholder="From: e.g. Mirpur"
                >
                <input
                    type="text"
                    name="to"
                    class="form-control"
                    placeholder="To: e.g. Motijheel"
                >
                <select name="type" class="form-control" style="flex:0 0 160px;">
                    <option value="">All Transport</option>
                    <option value="bus">Bus</option>
                    <option value="minibus">Minibus</option>
                    <option value="cng">CNG Auto</option>
                </select>
                <button type="submit" class="btn btn-accent">&#128269; Search</button>
            </form>
        </div>
    </div>
</section>

<!-- ==================== STATS BAR ==================== -->
<div class="stats-bar">
    <div class="container">
        <div class="stats-bar-inner">
            <div class="stat-item">
                <span class="stat-icon">&#128652;</span>
                <div class="stat-info">
                    <strong>48+</strong>
                    <span>Bus Routes</span>
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">&#128205;</span>
                <div class="stat-info">
                    <strong>320+</strong>
                    <span>Bus Stops</span>
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">&#128165;</span>
                <div class="stat-info">
                    <strong>Live</strong>
                    <span>Traffic Updates</span>
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">&#128337;</span>
                <div class="stat-info">
                    <strong>Daily</strong>
                    <span>Schedule Info</span>
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">&#127758;</span>
                <div class="stat-info">
                    <strong>12</strong>
                    <span>Zones Covered</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== QUICK ACCESS ==================== -->
<section class="quick-access-section">
    <div class="container">
        <div class="section-title">
            <h2>Quick Access</h2>
            <p>Everything you need to commute across Dhaka, right at your fingertips.</p>
            <div class="title-underline"></div>
        </div>

        <div class="quick-cards">
            <a href="routes.php" class="quick-card">
                <div class="quick-card-icon blue">&#128652;</div>
                <h3>Bus Routes</h3>
                <p>Find detailed route maps, starting points, endpoints and all major stops.</p>
            </a>
            <a href="traffic.php" class="quick-card">
                <div class="quick-card-icon orange">&#128165;</div>
                <h3>Traffic Status</h3>
                <p>Check real-time traffic conditions across all major roads and areas of Dhaka.</p>
            </a>
            <a href="bus-stops.php" class="quick-card">
                <div class="quick-card-icon green">&#128205;</div>
                <h3>Bus Stop Finder</h3>
                <p>Locate bus stops near you and see which bus services stop there.</p>
            </a>
            <a href="schedule.php" class="quick-card">
                <div class="quick-card-icon purple">&#128337;</div>
                <h3>Schedules</h3>
                <p>View estimated departure times and daily bus schedules for all major routes.</p>
            </a>
        </div>
    </div>
</section>

<!-- ==================== LIVE TRAFFIC PREVIEW ==================== -->
<section class="live-section">
    <div class="container">
        <div class="section-title">
            <h2>&#128165; Current Traffic Conditions</h2>
            <p>Live traffic status across Dhaka's major roads and intersections.</p>
            <div class="title-underline"></div>
        </div>

        <div class="traffic-status-grid">
            <?php
            // Traffic data array (static — no database)
            $traffic_data = [
                ['area' => 'Mirpur Road',       'status' => 'heavy',  'label' => 'Heavy Traffic',  'detail' => 'Construction ongoing near Mirpur-10'],
                ['area' => 'Motijheel',          'status' => 'slow',   'label' => 'Slow Moving',    'detail' => 'Rush hour congestion near Shapla Chattar'],
                ['area' => 'Uttara',             'status' => 'clear',  'label' => 'Clear',          'detail' => 'Traffic flowing normally'],
                ['area' => 'Dhanmondi',          'status' => 'slow',   'label' => 'Slow Moving',    'detail' => 'School zone — reduced speed'],
                ['area' => 'Farmgate',           'status' => 'heavy',  'label' => 'Heavy Traffic',  'detail' => 'Peak hour jam near Sonargaon intersection'],
                ['area' => 'Gulshan',            'status' => 'clear',  'label' => 'Clear',          'detail' => 'Normal traffic conditions'],
                ['area' => 'Mohammadpur',        'status' => 'slow',   'label' => 'Slow Moving',    'detail' => 'Moderate traffic near Asad Gate'],
                ['area' => 'Sadarghat',          'status' => 'heavy',  'label' => 'Heavy Traffic',  'detail' => 'Ferry arrival causing road congestion'],
                ['area' => 'Bashundhara',        'status' => 'clear',  'label' => 'Clear',          'detail' => 'Light traffic on Airport Road'],
            ];
            $dot_class = ['clear' => 'green', 'slow' => 'yellow', 'heavy' => 'red'];
            foreach($traffic_data as $t): ?>
            <div class="traffic-status-card <?php echo $t['status']; ?>">
                <div class="traffic-dot <?php echo $dot_class[$t['status']]; ?>"></div>
                <div class="traffic-card-info">
                    <h4><?php echo $t['area']; ?></h4>
                    <p><?php echo $t['label']; ?> &mdash; <?php echo $t['detail']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="traffic.php" class="btn btn-primary">View Full Traffic Report &#8594;</a>
        </div>
    </div>
</section>

<!-- ==================== FEATURED ROUTES ==================== -->
<section class="routes-section">
    <div class="container">
        <div class="section-title">
            <h2>&#128652; Popular Bus Routes</h2>
            <p>Most frequently used bus routes across Dhaka city.</p>
            <div class="title-underline"></div>
        </div>

        <?php
        $routes = [
            ['no' => '1', 'name' => 'Mirpur — Motijheel',        'from' => 'Mirpur-1',     'to' => 'Motijheel',   'stops' => 'Mirpur-10, Farmgate, Karwan Bazar, Shahbag, Paltan', 'fare' => '৳20', 'time' => '~60 min'],
            ['no' => '2', 'name' => 'Uttara — Sadarghat',        'from' => 'Uttara Sec-7', 'to' => 'Sadarghat',   'stops' => 'Airport, Farmgate, Gulistan, Sadarghat', 'fare' => '৳30', 'time' => '~75 min'],
            ['no' => '3', 'name' => 'Mohammadpur — Paltan',      'from' => 'Mohammadpur',  'to' => 'Paltan',      'stops' => 'Shyamoli, Kalyanpur, Farmgate, Shahbag', 'fare' => '৳15', 'time' => '~45 min'],
            ['no' => '4', 'name' => 'Dhanmondi — Airport Rd',   'from' => 'Dhanmondi-27', 'to' => 'Airport',     'stops' => 'Science Lab, Panthapath, Farmgate, Banani', 'fare' => '৳25', 'time' => '~55 min'],
            ['no' => '5', 'name' => 'Gulshan — Kamlapur',        'from' => 'Gulshan-2',    'to' => 'Kamlapur',    'stops' => 'Mohakhali, Tejgaon, Malibagh, Rampura', 'fare' => '৳20', 'time' => '~50 min'],
            ['no' => '6', 'name' => 'Narayanganj — Motijheel',  'from' => 'Narayanganj',  'to' => 'Motijheel',   'stops' => 'Fatullah, Postogola, Sadarghat, Gulistan', 'fare' => '৳35', 'time' => '~90 min'],
        ];
        ?>
        <div class="grid-3">
            <?php foreach($routes as $r): ?>
            <div class="route-card">
                <div class="route-header">
                    <span class="route-number">Route <?php echo $r['no']; ?></span>
                    <span class="badge badge-info"><?php echo $r['fare']; ?></span>
                </div>
                <h4 style="margin-bottom:0.6rem;"><?php echo $r['name']; ?></h4>
                <div class="route-path">
                    <span><?php echo $r['from']; ?></span>
                    <span class="arrow">&#8594;</span>
                    <span><?php echo $r['to']; ?></span>
                </div>
                <div class="route-stops">
                    <strong>Stops:</strong> <?php echo $r['stops']; ?>
                </div>
                <div style="margin-top:0.8rem;display:flex;gap:0.5rem;align-items:center;">
                    <span class="badge badge-primary">&#128336; <?php echo $r['time']; ?></span>
                    <a href="routes.php" class="btn btn-outline btn-sm" style="margin-left:auto;">Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="routes.php" class="btn btn-primary">View All Routes &#8594;</a>
        </div>
    </div>
</section>

<!-- ==================== INFO BANNER ==================== -->
<section class="info-banner">
    <div class="container">
        <div class="info-banner-inner">
            <div class="info-banner-text">
                <h2>Can't find your bus stop?</h2>
                <p>Use our Bus Stop Finder to locate nearby stops and see which routes pass through them.</p>
            </div>
            <div class="info-banner-actions">
                <a href="bus-stops.php" class="btn btn-accent btn-lg">&#128205; Find Bus Stop</a>
                <a href="contact.php"   class="btn btn-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.5);margin-left:0.8rem;">&#9993; Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
