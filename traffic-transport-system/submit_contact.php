<?php
/**
 * Contact & Feedback Form Handler
 * Traffic & Public Transport Tracking System
 * ==========================================
 * Handles both contact form and feedback form submissions.
 * Saves submissions to text log files (no database required).
 */

// ---- Security: Direct access check ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// ---- Sanitize helper function ----
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// ---- Determine which form was submitted ----
$form_type = isset($_POST['form_type']) ? sanitize($_POST['form_type']) : '';

if ($form_type === 'contact') {

    // --- Contact Form ---
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name  = sanitize($_POST['last_name']  ?? '');
    $email      = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone      = sanitize($_POST['phone']   ?? '');
    $subject    = sanitize($_POST['subject'] ?? '');
    $message    = sanitize($_POST['message'] ?? '');

    // Basic validation
    if (empty($first_name) || empty($email) || empty($subject) || empty($message)) {
        header('Location: contact.php?error=missing_fields');
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: contact.php?error=invalid_email');
        exit;
    }

    // Build log entry
    $timestamp = date('Y-m-d H:i:s');
    $log_entry  = "===========================================\n";
    $log_entry .= "Date     : {$timestamp}\n";
    $log_entry .= "Name     : {$first_name} {$last_name}\n";
    $log_entry .= "Email    : {$email}\n";
    $log_entry .= "Phone    : {$phone}\n";
    $log_entry .= "Subject  : {$subject}\n";
    $log_entry .= "Message  :\n{$message}\n";
    $log_entry .= "===========================================\n\n";

    // Save to file (creates file if doesn't exist)
    $log_dir = __DIR__ . '/logs';
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    file_put_contents($log_dir . '/contact_messages.txt', $log_entry, FILE_APPEND | LOCK_EX);

    // Redirect with success
    header('Location: contact.php?sent=contact');
    exit;

} elseif ($form_type === 'feedback') {

    // --- Feedback Form ---
    $fb_name     = sanitize($_POST['fb_name']     ?? 'Anonymous');
    $rating      = (int)($_POST['rating']          ?? 0);
    $most_useful = sanitize($_POST['most_useful']  ?? '');
    $suggestion  = sanitize($_POST['suggestion']   ?? '');

    // Validate rating
    if ($rating < 1 || $rating > 5) {
        header('Location: contact.php?error=no_rating');
        exit;
    }

    // Rating label map
    $rating_labels = [1=>'Poor', 2=>'Fair', 3=>'Good', 4=>'Great', 5=>'Excellent'];

    // Build log entry
    $timestamp = date('Y-m-d H:i:s');
    $log_entry  = "===========================================\n";
    $log_entry .= "Date        : {$timestamp}\n";
    $log_entry .= "Name        : {$fb_name}\n";
    $log_entry .= "Rating      : {$rating}/5 — " . ($rating_labels[$rating] ?? '') . "\n";
    $log_entry .= "Most Useful : {$most_useful}\n";
    $log_entry .= "Suggestion  :\n{$suggestion}\n";
    $log_entry .= "===========================================\n\n";

    // Save to file
    $log_dir = __DIR__ . '/logs';
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    file_put_contents($log_dir . '/feedback_submissions.txt', $log_entry, FILE_APPEND | LOCK_EX);

    // Redirect with success
    header('Location: contact.php?sent=feedback');
    exit;

} else {
    // Unknown form type
    header('Location: contact.php?error=unknown');
    exit;
}
?>
