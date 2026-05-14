<?php
$page_title = "Contact & Feedback";
$page_css   = "contact.css";

// Handle form submission result
$msg_contact  = '';
$msg_feedback = '';

if (isset($_GET['sent']) && $_GET['sent'] === 'contact') {
    $msg_contact = '<div class="form-message success">&#9989; Your message has been sent successfully! We will get back to you within 24 hours.</div>';
}
if (isset($_GET['sent']) && $_GET['sent'] === 'feedback') {
    $msg_feedback = '<div class="form-message success">&#9989; Thank you for your feedback! We truly appreciate your response.</div>';
}
if (isset($_GET['error'])) {
    $msg_contact = '<div class="form-message error">&#10060; Something went wrong. Please try again.</div>';
}

require_once 'includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <span class="hero-icon">&#9993;</span>
        <h1>Contact &amp; Feedback</h1>
        <p>Have a question or suggestion? We'd love to hear from you.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>&#8250;</span>
            <span>Contact</span>
        </div>
    </div>
</div>

<div class="main-content">
<div class="container">

    <div class="contact-layout">

        <!-- LEFT COLUMN: Forms -->
        <div>
            <!-- Contact Form -->
            <div class="contact-form-card">
                <div class="contact-form-header">
                    <h3>&#128172; Send Us a Message</h3>
                    <p>For queries about routes, stops, schedules or any transport-related information.</p>
                </div>
                <div class="contact-form-body">
                    <?php echo $msg_contact; ?>
                    <form action="submit_contact.php" method="POST">
                        <input type="hidden" name="form_type" value="contact">
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="first_name">First Name <span style="color:var(--danger);">*</span></label>
                                <input type="text" id="first_name" name="first_name" class="form-control" placeholder="Your first name" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Your last name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span style="color:var(--danger);">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+880 XXXXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject <span style="color:var(--danger);">*</span></label>
                            <select id="subject" name="subject" class="form-control" required>
                                <option value="">Select a subject</option>
                                <option value="route_info">Route Information Query</option>
                                <option value="schedule">Schedule Inquiry</option>
                                <option value="bus_stop">Bus Stop Report</option>
                                <option value="traffic">Traffic Information</option>
                                <option value="suggestion">Suggestion / Improvement</option>
                                <option value="complaint">Complaint</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message <span style="color:var(--danger);">*</span></label>
                            <textarea id="message" name="message" class="form-control" placeholder="Write your message here..." rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
                            &#9993; Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Feedback Form -->
            <div class="feedback-card">
                <div class="feedback-card-header">
                    <h3>&#11088; Share Your Feedback</h3>
                    <p style="color:rgba(255,255,255,0.7);font-size:0.83rem;">Help us improve the system with your valuable feedback.</p>
                </div>
                <div class="feedback-card-body">
                    <?php echo $msg_feedback; ?>
                    <form action="submit_contact.php" method="POST">
                        <input type="hidden" name="form_type" value="feedback">
                        <div class="form-group">
                            <label for="fb_name">Your Name</label>
                            <input type="text" id="fb_name" name="fb_name" class="form-control" placeholder="Optional">
                        </div>
                        <div class="form-group">
                            <label>Overall Experience Rating <span style="color:var(--danger);">*</span></label>
                            <div class="rating-group">
                                <label class="rating-label">
                                    <input type="radio" name="rating" value="1" required>
                                    <div class="rating-star">&#128078;</div>
                                    <span class="rating-text">Poor</span>
                                </label>
                                <label class="rating-label">
                                    <input type="radio" name="rating" value="2">
                                    <div class="rating-star">&#128529;</div>
                                    <span class="rating-text">Fair</span>
                                </label>
                                <label class="rating-label">
                                    <input type="radio" name="rating" value="3">
                                    <div class="rating-star">&#128578;</div>
                                    <span class="rating-text">Good</span>
                                </label>
                                <label class="rating-label">
                                    <input type="radio" name="rating" value="4">
                                    <div class="rating-star">&#128512;</div>
                                    <span class="rating-text">Great</span>
                                </label>
                                <label class="rating-label">
                                    <input type="radio" name="rating" value="5">
                                    <div class="rating-star">&#129321;</div>
                                    <span class="rating-text">Excellent</span>
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="most_useful">Most Useful Feature</label>
                            <select id="most_useful" name="most_useful" class="form-control">
                                <option value="">Select feature</option>
                                <option value="routes">Bus Routes</option>
                                <option value="traffic">Traffic Status</option>
                                <option value="stops">Bus Stop Finder</option>
                                <option value="schedule">Schedule</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="suggestion">Your Suggestion</label>
                            <textarea id="suggestion" name="suggestion" class="form-control" placeholder="Tell us how we can improve..." rows="4"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">
                            &#11088; Submit Feedback
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Info -->
        <div>
            <div class="contact-info-card">
                <h3>&#128205; Contact Information</h3>
                <div class="contact-info-item">
                    <div class="contact-icon-wrap">&#128205;</div>
                    <div class="contact-detail">
                        <strong>Office Address</strong>
                        <span>Department of Computer Science<br>University Campus, Dhaka, Bangladesh</span>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon-wrap">&#9993;</div>
                    <div class="contact-detail">
                        <strong>Email Address</strong>
                        <span>info@dhakatransport.edu.bd<br>support@dhakatransport.edu.bd</span>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon-wrap">&#128222;</div>
                    <div class="contact-detail">
                        <strong>Phone</strong>
                        <span>+880 1700-000000<br>+880 1800-000000</span>
                    </div>
                </div>
                <div class="office-hours">
                    <h5>&#128336; Office Hours</h5>
                    <div class="office-hours-row"><strong>Saturday – Thursday</strong><span>8:00 AM – 8:00 PM</span></div>
                    <div class="office-hours-row"><strong>Friday</strong><span>10:00 AM – 4:00 PM</span></div>
                    <div class="office-hours-row"><strong>Public Holidays</strong><span>Closed</span></div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card mt-3" style="margin-top:1.5rem;">
                <h4 style="margin-bottom:1rem;">&#9889; Quick Help</h4>
                <ul style="padding:0;list-style:none;">
                    <li style="padding:0.6rem 0;border-bottom:1px solid var(--border);">
                        <a href="routes.php" style="color:var(--primary);font-size:0.88rem;font-weight:600;">&#128652; View All Bus Routes</a>
                    </li>
                    <li style="padding:0.6rem 0;border-bottom:1px solid var(--border);">
                        <a href="traffic.php" style="color:var(--primary);font-size:0.88rem;font-weight:600;">&#128165; Check Traffic Status</a>
                    </li>
                    <li style="padding:0.6rem 0;border-bottom:1px solid var(--border);">
                        <a href="bus-stops.php" style="color:var(--primary);font-size:0.88rem;font-weight:600;">&#128205; Find Bus Stops</a>
                    </li>
                    <li style="padding:0.6rem 0;border-bottom:1px solid var(--border);">
                        <a href="schedule.php" style="color:var(--primary);font-size:0.88rem;font-weight:600;">&#128337; Check Schedules</a>
                    </li>
                    <li style="padding:0.6rem 0;">
                        <a href="about.php" style="color:var(--primary);font-size:0.88rem;font-weight:600;">&#8505; About This Project</a>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>
</div>

<?php require_once 'includes/footer.php'; ?>
