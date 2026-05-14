<?php
$page_title = "About";
$page_css   = "about.css";
require_once 'includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <span class="hero-icon">&#8505;</span>
        <h1>About This Project</h1>
        <p>Learn about the Traffic &amp; Public Transport Tracking System for Dhaka city.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>&#8250;</span>
            <span>About</span>
        </div>
    </div>
</div>

<div class="main-content">
<div class="container">

    <!-- Section 1: Project Overview -->
    <section class="section-sm">
        <div class="about-intro-grid">
            <!-- Visual Box -->
            <div class="about-visual">
                <span class="big-icon">&#128652;</span>
                <h2>DhakaTransport System</h2>
                <p>A smart, beginner-friendly web system to help Dhaka commuters navigate the city's complex transport network.</p>
                <div class="about-stats">
                    <div class="about-stat">
                        <strong>48+</strong>
                        <span>Bus Routes</span>
                    </div>
                    <div class="about-stat">
                        <strong>320+</strong>
                        <span>Bus Stops</span>
                    </div>
                    <div class="about-stat">
                        <strong>12</strong>
                        <span>Zones</span>
                    </div>
                </div>
            </div>

            <!-- Text -->
            <div>
                <div class="section-title" style="text-align:left;">
                    <h2>Project Overview</h2>
                    <div class="title-underline" style="margin:0.7rem 0 0;"></div>
                </div>
                <p style="margin-top:1rem;">
                    The <strong>Traffic &amp; Public Transport Tracking System</strong> is a university project designed to help the people of Dhaka access transport-related information easily and efficiently.
                </p>
                <p style="margin-top:0.8rem;">
                    Commuting in Dhaka is notoriously unpredictable due to severe traffic congestion, delayed buses, and a general lack of organized public transport information. This system aims to centralize all relevant data — including bus routes, traffic conditions, bus stop locations, and departure schedules — in a single, easy-to-use web platform.
                </p>
                <p style="margin-top:0.8rem;">
                    Built entirely with <strong>HTML, CSS, and PHP</strong> without any JavaScript frameworks or databases, this project demonstrates how meaningful and useful web applications can be developed with fundamental technologies.
                </p>
                <div style="margin-top:1.5rem;display:flex;gap:0.8rem;flex-wrap:wrap;">
                    <a href="routes.php" class="btn btn-primary">&#128652; View Routes</a>
                    <a href="contact.php" class="btn btn-outline">&#9993; Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    <!-- Section 2: Objectives -->
    <section class="section-sm">
        <div class="section-title">
            <h2>Project Objectives</h2>
            <p>What this system is designed to achieve for Dhaka commuters.</p>
            <div class="title-underline"></div>
        </div>
        <div class="grid-2">
            <div>
                <ul class="objectives-list">
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Provide easily accessible bus route information including starting and ending points, major stops, and fares.</span>
                    </li>
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Display real-time traffic status updates for major roads and areas across Dhaka city.</span>
                    </li>
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Help commuters locate nearby bus stops and identify which bus services are available at each stop.</span>
                    </li>
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Offer estimated bus departure schedules to help commuters plan their journeys in advance.</span>
                    </li>
                </ul>
            </div>
            <div>
                <ul class="objectives-list">
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Create a simple admin panel allowing administrators to add, update, and manage transport data manually.</span>
                    </li>
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Build a user-friendly contact and feedback system to collect suggestions and queries from the public.</span>
                    </li>
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Demonstrate a clean, professional web application built with beginner-level technologies (HTML, CSS, PHP).</span>
                    </li>
                    <li>
                        <div class="obj-icon">&#9989;</div>
                        <span>Create a responsive, mobile-friendly interface that works across different devices and screen sizes.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    <!-- Section 3: Technologies Used -->
    <section class="section-sm">
        <div class="section-title">
            <h2>Technologies Used</h2>
            <p>Tools and technologies powering this project.</p>
            <div class="title-underline"></div>
        </div>
        <div class="tech-stack-grid">
            <div class="tech-item">
                <span class="tech-icon">&#128196;</span>
                <h4>HTML5</h4>
                <span>Structure &amp; Markup</span>
            </div>
            <div class="tech-item">
                <span class="tech-icon">&#127912;</span>
                <h4>CSS3</h4>
                <span>Styling &amp; Layout</span>
            </div>
            <div class="tech-item">
                <span class="tech-icon">&#128736;</span>
                <h4>PHP 8</h4>
                <span>Server-side Logic</span>
            </div>
            <div class="tech-item">
                <span class="tech-icon">&#128421;</span>
                <h4>XAMPP</h4>
                <span>Dev Environment</span>
            </div>
            <div class="tech-item">
                <span class="tech-icon">&#128395;</span>
                <h4>VS Code</h4>
                <span>Code Editor</span>
            </div>
            <div class="tech-item">
                <span class="tech-icon">&#127760;</span>
                <h4>Google Fonts</h4>
                <span>Poppins Typeface</span>
            </div>
        </div>

        <!-- What's NOT used -->
        <div class="alert alert-info" style="margin-top:1.5rem;">
            &#8505; <strong>No JavaScript, no frameworks (React/Bootstrap/Laravel), no database (MySQL)</strong> were used in this project — as per university project requirements. All functionality is achieved purely with HTML, CSS, and PHP.
        </div>
    </section>

    <div class="divider"></div>

    <!-- Section 4: Features -->
    <section class="section-sm">
        <div class="section-title">
            <h2>Website Features</h2>
            <p>A complete overview of all pages and modules in this system.</p>
            <div class="title-underline"></div>
        </div>
        <div class="grid-3">
            <?php
            $features = [
                ['icon'=>'&#127968;', 'title'=>'Home Page',           'desc'=>'Introduction to the system, route search bar, quick access sections, and live traffic preview.'],
                ['icon'=>'&#128652;', 'title'=>'Route Information',   'desc'=>'Detailed bus routes with starting/ending points, all major stops, fare, and estimated duration.'],
                ['icon'=>'&#128165;', 'title'=>'Traffic Status',      'desc'=>'Area-by-area traffic condition updates with status indicators and delay estimates.'],
                ['icon'=>'&#128205;', 'title'=>'Bus Stop Finder',     'desc'=>'Search and locate bus stops by area or name. See which buses pass through each stop.'],
                ['icon'=>'&#128337;', 'title'=>'Bus Schedule',        'desc'=>'Estimated daily departure times for all major routes with peak/off-peak indicators.'],
                ['icon'=>'&#9993;',   'title'=>'Contact & Feedback',  'desc'=>'Contact form with PHP handler and a feedback form with emoji rating system.'],
                ['icon'=>'&#128274;', 'title'=>'Admin Panel',         'desc'=>'Secure admin dashboard to manage routes, traffic updates, bus stops, and schedules.'],
                ['icon'=>'&#8505;',   'title'=>'About Page',          'desc'=>'Project details, objectives, technology stack, team info, and development timeline.'],
            ];
            foreach($features as $f): ?>
            <div class="card" style="text-align:center;">
                <div style="font-size:2.2rem;margin-bottom:0.7rem;"><?php echo $f['icon']; ?></div>
                <h4><?php echo $f['title']; ?></h4>
                <p style="font-size:0.83rem;margin-top:0.4rem;"><?php echo $f['desc']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="divider"></div>

    <!-- Section 5: Team -->
    <section class="section-sm">
        <div class="section-title">
            <h2>Project Team</h2>
            <p>The people behind this project.</p>
            <div class="title-underline"></div>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar">S</div>
                <h4>Student Developer</h4>
                <div class="role">Lead Developer</div>
                <div class="dept">Dept. of Computer Science</div>
            </div>
            <div class="team-card">
                <div class="team-avatar">S</div>
                <h4>Supervisor</h4>
                <div class="role">Project Supervisor</div>
                <div class="dept">Faculty, CSE Department</div>
            </div>
            <div class="team-card">
                <div class="team-avatar">U</div>
                <h4>University</h4>
                <div class="role">Host Institution</div>
                <div class="dept">Bangladesh University</div>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    <!-- Section 6: Development Timeline -->
    <section class="section-sm">
        <div class="grid-2">
            <div>
                <div class="section-title" style="text-align:left;">
                    <h2>Development Timeline</h2>
                    <div class="title-underline" style="margin:0.7rem 0 0;"></div>
                </div>
                <div class="timeline" style="margin-top:1.5rem;">
                    <div class="timeline-item">
                        <div class="timeline-date">Phase 1 — Week 1–2</div>
                        <div class="timeline-content">
                            <h4>Planning &amp; Research</h4>
                            <p>Project proposal, requirement analysis, and design planning.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">Phase 2 — Week 3–4</div>
                        <div class="timeline-content">
                            <h4>UI Design</h4>
                            <p>Wireframes, color scheme, typography, and CSS design system.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">Phase 3 — Week 5–7</div>
                        <div class="timeline-content">
                            <h4>Frontend Development</h4>
                            <p>HTML structure and CSS styling for all pages.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">Phase 4 — Week 8–10</div>
                        <div class="timeline-content">
                            <h4>PHP Backend</h4>
                            <p>PHP logic, form handling, admin panel, and data management.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">Phase 5 — Week 11–12</div>
                        <div class="timeline-content">
                            <h4>Testing &amp; Submission</h4>
                            <p>Testing across browsers, fixing issues, and final documentation.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="section-title" style="text-align:left;">
                    <h2>Project Scope &amp; Limitations</h2>
                    <div class="title-underline" style="margin:0.7rem 0 0;"></div>
                </div>
                <div style="margin-top:1.5rem;">
                    <h4 style="color:var(--success);margin-bottom:0.8rem;">&#9989; What This System Does</h4>
                    <ul style="padding-left:1.3rem;font-size:0.88rem;color:var(--text-body);line-height:2;">
                        <li>Displays static bus route &amp; schedule information</li>
                        <li>Shows manually updated traffic conditions</li>
                        <li>Provides searchable bus stop directory</li>
                        <li>Handles contact forms with PHP file logging</li>
                        <li>Admin UI for data management</li>
                    </ul>

                    <h4 style="color:var(--warning);margin-bottom:0.8rem;margin-top:1.5rem;">&#9888; Current Limitations</h4>
                    <ul style="padding-left:1.3rem;font-size:0.88rem;color:var(--text-body);line-height:2;">
                        <li>No real-time GPS tracking (requires live API)</li>
                        <li>No database — data is static/PHP arrays</li>
                        <li>No user authentication system</li>
                        <li>No mobile app integration</li>
                        <li>Traffic data updated manually by admin</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <div style="background:linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);border-radius:var(--radius-lg);padding:2.5rem;text-align:center;margin-top:2rem;">
        <h2 style="color:#fff;margin-bottom:0.5rem;">Ready to Explore?</h2>
        <p style="color:rgba(255,255,255,0.8);margin-bottom:1.5rem;">Start navigating Dhaka's transport system with our easy-to-use tools.</p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="routes.php"    class="btn btn-accent btn-lg">&#128652; Bus Routes</a>
            <a href="traffic.php"   class="btn btn-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.5);">&#128165; Traffic Status</a>
            <a href="bus-stops.php" class="btn btn-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.5);">&#128205; Bus Stops</a>
        </div>
    </div>

</div>
</div>

<?php require_once 'includes/footer.php'; ?>
