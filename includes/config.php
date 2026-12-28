<?php
/**
 * Contact form settings. Edit the values below, nothing else needs changing.
 * Keep this file private: it holds the SMTP password and the reCAPTCHA secret.
 */
return [
    // ---- Who receives the enquiries ----
    'to'       => ['RECIPIENT@example.com'],            // main recipient(s)
    'cc'       => ['CC1@example.com', 'CC2@example.com'], // CC addresses (remove or leave [] for none)
    'bcc'      => [],                                   // optional BCC addresses

    // ---- Sender shown on the email ----
    'from_email' => 'no-reply@yourdomain.com',          // should be an address on your own domain
    'from_name'  => 'Calisto Technocast Website',
    'subject_prefix' => '[Website Enquiry] ',

    // ---- SMTP (PHPMailer) ----
    'smtp' => [
        'host'     => 'smtp.yourdomain.com',
        'port'     => 587,                  // 587 = TLS (STARTTLS), 465 = SSL
        'secure'   => 'tls',                // 'tls' or 'ssl'
        'username' => 'smtp-username@yourdomain.com',
        'password' => 'SMTP_PASSWORD',
        'debug'    => 0,                    // set to 2 only while troubleshooting
    ],

    // ---- Google reCAPTCHA v2 ("I'm not a robot") ----
    // Create keys at https://www.google.com/recaptcha/admin (type: reCAPTCHA v2 checkbox)
    'recaptcha' => [
        'site_key' => 'YOUR_RECAPTCHA_SITE_KEY',
        'secret'   => 'YOUR_RECAPTCHA_SECRET_KEY',
    ],
];
