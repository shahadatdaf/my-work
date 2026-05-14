<?php
$page_title = "Bus Stop Finder";
$page_css   = "bus-stops.css";
require_once 'includes/header.php';

// Filter
$filter_area = isset($_GET['area'])   ? htmlspecialchars(trim($_GET['area']))   : '';
$filter_name = isset($_GET['search']) ? htmlspecialchars(trim($_GET['search'])) : '';

// All bus stops data
$all_stops = [
    ['id'=>1,  'name'=>'Mirpur-10 Roundabout',    'area'=>'Mirpur',       'type'=>'Major Terminal', 'buses'=>['Route-1','Route-5','Route-8','B-25','B-32'],       'landmark'=>'Near Mirpur-10 Metro Station',        'direction'=>'Both'],
    ['id'=>2,  'name'=>'Farmgate Bus Stop',        'area'=>'Farmgate',     'type'=>'Major Stop',     'buses'=>['Route-1','Route-2','Route-3','Route-4','B-12'],    'landmark'=>'In front of Sonargaon Hotel',          'direction'=>'Both'],
    ['id'=>3,  'name'=>'Mohammadpur Bus Stand',    'area'=>'Mohammadpur',  'type'=>'Terminal',       'buses'=>['Route-3','B-16','B-22','B-40'],                   'landmark'=>'Near Mohammadpur Town Hall',           'direction'=>'Both'],
    ['id'=>4,  'name'=>'Gulistan Bus Terminal',    'area'=>'Old Dhaka',    'type'=>'Major Terminal', 'buses'=>['Route-2','Route-6','B-5','B-8','B-19','B-31'],    'landmark'=>'Adjacent to New Market area',          'direction'=>'Both'],
    ['id'=>5,  'name'=>'Uttara Sector-7 Stop',     'area'=>'Uttara',       'type'=>'Local Stop',     'buses'=>['Route-2','B-14','B-28'],                         'landmark'=>'Near Uttara Girls School',             'direction'=>'Southbound'],
    ['id'=>6,  'name'=>'Shahbag Intersection',     'area'=>'Central',      'type'=>'Major Stop',     'buses'=>['Route-1','Route-3','B-7','B-11','B-23'],         'landmark'=>'Near Dhaka Medical College',           'direction'=>'Both'],
    ['id'=>7,  'name'=>'Sadarghat Launch Terminal','area'=>'Old Dhaka',    'type'=>'Terminal',       'buses'=>['Route-2','Route-6','B-4','B-9'],                 'landmark'=>'Buriganga River Launch Ghat',          'direction'=>'Northbound'],
    ['id'=>8,  'name'=>'Gulshan-2 Circle Stop',    'area'=>'Gulshan',      'type'=>'Major Stop',     'buses'=>['Route-5','B-13','B-17','B-29'],                  'landmark'=>'Gulshan-2 Circle, Diplomatic Zone',    'direction'=>'Both'],
    ['id'=>9,  'name'=>'Kamlapur Railway Stop',    'area'=>'East Dhaka',   'type'=>'Terminal',       'buses'=>['Route-5','B-15','B-26'],                         'landmark'=>'Kamlapur Railway Station Entrance',    'direction'=>'Both'],
    ['id'=>10, 'name'=>'Motijheel Shapla Chattar', 'area'=>'Motijheel',    'type'=>'Major Stop',     'buses'=>['Route-1','Route-6','B-3','B-10','B-20'],         'landmark'=>'In front of Bangladesh Bank',          'direction'=>'Both'],
    ['id'=>11, 'name'=>'Dhanmondi-27 Stop',        'area'=>'Dhanmondi',    'type'=>'Local Stop',     'buses'=>['Route-4','B-18','B-33'],                         'landmark'=>'Near Dhanmondi Lake Park',             'direction'=>'Both'],
    ['id'=>12, 'name'=>'Banani Stop',              'area'=>'Banani',       'type'=>'Local Stop',     'buses'=>['Route-2','Route-4','B-21','B-35'],               'landmark'=>'Banani Kamal Ataturk Avenue',          'direction'=>'Both'],
    ['id'=>13, 'name'=>'Malibagh Chowrasta',       'area'=>'East Dhaka',   'type'=>'Major Stop',     'buses'=>['Route-5','Route-8','B-24','B-37'],               'landmark'=>'Malibagh DIT Road Crossing',           'direction'=>'Both'],
    ['id'=>14, 'name'=>'Jatrabari Stop',           'area'=>'South Dhaka',  'type'=>'Major Stop',     'buses'=>['Route-8','B-6','B-30','B-38'],                   'landmark'=>'Near Jatrabari Flyover',               'direction'=>'Both'],
    ['id'=>15, 'name'=>'Bashundhara Gate Stop',    'area'=>'Bashundhara',  'type'=>'Local Stop',     'buses'=>['Route-7','B-27','B-36'],                         'landmark'=>'Bashundhara City Mall Gate',           'direction'=>'Westbound'],
    ['id'=>16, 'name'=>'Agargaon Stop',            'area'=>'Mirpur',       'type'=>'Local Stop',     'buses'=>['Route-1','B-2','B-34'],                          'landmark'=>'Near NID Office, Agargaon',           'direction'=>'Both'],
];

// Apply filters
if ($filter_area || $filter_name) {
    $all_stops = array_filter($all_stops, function($s) use ($filter_area, $filter_name) {
        $match = true;
        if ($filter_area) $match = $match && (strtolower($s['area']) === strtolower($filter_area));
        if ($filter_name) $match = $match && (stripos($s['name'], $filter_name) !== false || stripos($s['landmark'], $filter_name) !== false || stripos(implode(' ',$s['buses']), $filter_name) !== false);
        return $match;
    });
}

// Unique areas for tabs
$areas_all = ['Mirpur','Farmgate','Mohammadpur','Old Dhaka','Uttara','Central','Gulshan','East Dhaka','Motijheel','Dhanmondi','Banani','South Dhaka','Bashundhara'];

$type_badge = [
    'Major Terminal' => 'badge-danger',
    'Terminal'       => 'badge-warning',
    'Major Stop'     => 'badge-primary',
    'Local Stop'     => 'badge-info',
];
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <span class="hero-icon">&#128205;</span>
        <h1>Bus Stop Finder</h1>
        <p>Find bus stops across Dhaka and see which routes and buses pass through them.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>&#8250;</span>
            <span>Bus Stop Finder</span>
        </div>
    </div>
</div>

<div class="main-content">
<div class="container">

    <!-- Search Bar -->
    <div class="stops-search-bar">
        <h3>&#128269; Search Bus Stops</h3>
        <form action="bus-stops.php" method="GET" class="stop-search-form">
            <div class="form-group">
                <label>Stop Name / Landmark</label>
                <input type="text" name="search" class="form-control" placeholder="e.g. Farmgate, Route-1, Shapla" value="<?php echo $filter_name; ?>">
            </div>
            <div class="form-group">
                <label>Filter by Area</label>
                <select name="area" class="form-control">
                    <option value="">All Areas</option>
                    <?php foreach($areas_all as $a): ?>
                    <option value="<?php echo $a; ?>" <?php echo ($filter_area == $a) ? 'selected' : ''; ?>><?php echo $a; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="align-self:flex-end;">
                <button type="submit" class="btn btn-primary">&#128269; Find Stops</button>
            </div>
            <div class="form-group" style="align-self:flex-end;">
                <a href="bus-stops.php" class="btn btn-outline">&#10006; Clear</a>
            </div>
        </form>
    </div>

    <!-- Area Tabs -->
    <div class="area-tabs">
        <a href="bus-stops.php" class="area-tab <?php echo (!$filter_area) ? 'active' : ''; ?>">All Areas</a>
        <?php foreach($areas_all as $a): ?>
        <a href="bus-stops.php?area=<?php echo urlencode($a); ?>" class="area-tab <?php echo ($filter_area == $a) ? 'active' : ''; ?>"><?php echo $a; ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Result Count -->
    <p style="font-size:0.87rem;color:var(--text-muted);margin-bottom:1.2rem;">
        Showing <strong><?php echo count($all_stops); ?></strong> stop(s)
        <?php if($filter_area): ?> in <strong><?php echo $filter_area; ?></strong><?php endif; ?>
        <?php if($filter_name): ?> matching "<strong><?php echo $filter_name; ?></strong>"<?php endif; ?>
    </p>

    <?php if(empty($all_stops)): ?>
    <div class="alert alert-warning">
        &#128205; No bus stops found for your search. <a href="bus-stops.php">View all stops</a>
    </div>
    <?php endif; ?>

    <!-- Stops Grid -->
    <div class="stops-grid">
        <?php foreach($all_stops as $stop): ?>
        <div class="bus-stop-card">
            <div class="bus-stop-header">
                <div class="stop-icon-wrap">&#128205;</div>
                <div class="stop-header-info">
                    <h3><?php echo $stop['name']; ?></h3>
                    <span><?php echo $stop['area']; ?> Area</span>
                </div>
            </div>
            <div class="bus-stop-body">
                <div class="stop-info-row">
                    <span class="info-icon">&#9729;</span>
                    <span class="info-label">Type:</span>
                    <span class="info-value"><span class="badge <?php echo $type_badge[$stop['type']] ?? 'badge-primary'; ?>"><?php echo $stop['type']; ?></span></span>
                </div>
                <div class="stop-info-row">
                    <span class="info-icon">&#127968;</span>
                    <span class="info-label">Landmark:</span>
                    <span class="info-value"><?php echo $stop['landmark']; ?></span>
                </div>
                <div class="stop-info-row">
                    <span class="info-icon">&#128204;</span>
                    <span class="info-label">Direction:</span>
                    <span class="info-value"><?php echo $stop['direction']; ?></span>
                </div>

                <div class="buses-at-stop">
                    <h5>Buses at this Stop</h5>
                    <div class="bus-chips">
                        <?php foreach($stop['buses'] as $bus): ?>
                        <span class="bus-chip">&#128652; <?php echo $bus; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="margin-top:1rem;">
                    <a href="routes.php" class="btn btn-outline btn-sm">View Route Details &#8594;</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="alert alert-info" style="margin-top:2rem;">
        &#8505; <strong>Tip:</strong> Can't find your stop? Try searching by a nearby landmark or bus number. You can also <a href="contact.php">contact us</a> to suggest missing stops.
    </div>

</div>
</div>

<?php require_once 'includes/footer.php'; ?>
