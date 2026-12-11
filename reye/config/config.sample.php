<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted sections:
 * - Guidance on organising database credentials, application settings and payment configuration.
 *
 * Independently developed:
 * - Configured the database connection details, application environment, website URL, business WhatsApp contact and Paystack test credentials to suit the Reye application.
 */
// REYE - Private settings

// ---- Database ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'reye_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP on Mac: empty by default

// ---- Site ----
define('APP_ENV', 'local');     // change to 'production' on the Ashesi server
define('BASE_URL', '/E-commerce-Projects/reye');
define('WHATSAPP_NUMBER', '233536137600');   // 0536137600 in international format

// ---- Paystack (test keys from dashboard.paystack.com -> Settings -> API Keys) ----
define('PAYSTACK_PUBLIC_KEY', 'pk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
define('PAYSTACK_SECRET_KEY', 'sk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
