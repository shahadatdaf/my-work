<?php
// Get current page for active nav highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' — Dhaka Transport' : 'Dhaka Traffic & Transport Tracking System'; ?></title>
    <meta name="description" content="Real-time traffic updates, bus routes, schedules and transport information for Dhaka city.">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Base CSS (always loaded) -->
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>css/reset.css">
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>css/layout.css">

    <!-- Page-specific CSS -->
    <?php if(isset($page_css)): ?>
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>css/<?php echo $page_css; ?>">
    <?php endif; ?>
</head>
<body>
<div class="wrapper">

    <!-- Top Alert Bar -->
    <div class="top-alert-bar">
        &#9888; Traffic Update: Mirpur Road under construction — Expect delays. <a href="<?php echo isset($base_path) ? $base_path : ''; ?>traffic.php">View Traffic Status</a>
    </div>

    <!-- Site Header -->
    <header class="site-header">
        <div class="header-inner">
            <!-- Logo -->
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" class="logo">
                <div class="logo-icon">&#128652;</div>
                <div class="logo-text">
                    <strong>DhakaTransport</strong>
                    <span>Traffic &amp; Public Transport</span>
                </div>
            </a>

            <!-- Main Navigation -->
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php"
                           class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">&#127968; Home</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>routes.php"
                           class="<?php echo ($current_page == 'routes.php') ? 'active' : ''; ?>">&#128652; Routes</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>traffic.php"
                           class="<?php echo ($current_page == 'traffic.php') ? 'active' : ''; ?>">&#128165; Traffic</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>bus-stops.php"
                           class="<?php echo ($current_page == 'bus-stops.php') ? 'active' : ''; ?>">&#128205; Bus Stops</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>schedule.php"
                           class="<?php echo ($current_page == 'schedule.php') ? 'active' : ''; ?>">&#128337; Schedule</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>about.php"
                           class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">&#8505; About</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>contact.php"
                           class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">&#9993; Contact</a></li>
                    <li class="nav-admin-btn"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>admin/index.php">&#128274; Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <!-- /Header -->
