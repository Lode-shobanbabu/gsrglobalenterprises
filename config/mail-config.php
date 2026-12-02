<?php
/**
 * GSR GLOBAL ENTERPRISES - Mail & SMTP Configuration
 *
 * IMPORTANT: Replace the placeholder SMTP credentials below with your live
 * hosting SMTP details (or Gmail App Password) before uploading to production.
 */

if (!defined('GSR_MAIL_INTERNAL')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

return [
    // SMTP Server Settings
    // Option A (Gmail SMTP): smtp.gmail.com | Port: 587 | Encryption: tls (requires 16-char Google App Password)
    // Option B (cPanel / Webmail SMTP): mail.yourdomain.com | Port: 465 (ssl) or 587 (tls)
    'smtp_host'       => 'smtp.gmail.com',
    'smtp_port'       => 587,
    'smtp_encryption' => 'tls', // 'tls' (STARTTLS, port 587) or 'ssl' (SMTPS, port 465)
    'smtp_auth'       => true,

    // SMTP Account Credentials
    'smtp_username'   => 'gsrglobalenterprises@gmail.com',
    'smtp_password'   => 'YOUR_APP_PASSWORD_HERE', // <-- Replace with Gmail App Password or cPanel email password

    // Sender Identity (should match or be authorized by your SMTP username/domain)
    'from_email'      => 'gsrglobalenterprises@gmail.com',
    'from_name'       => 'GSR Global Enterprises',

    // Admin Recipient (receives all quote / contact enquiries)
    'admin_email'     => 'gsrglobalenterprises@gmail.com',
    'admin_name'      => 'GSR Global Enterprises Procurement Team',

    // Security & Anti-Spam Settings
    'min_submit_seconds' => 1.5, // Reject instant automated submissions faster than 1.5s
    'rate_limit_seconds' => 60,  // Prevent duplicate submissions from same client within 60s
    'smtp_timeout'       => 15,  // Seconds before SMTP connection times out
    'debug_mode'         => false, // Keep false in production so JSON responses stay clean
];
