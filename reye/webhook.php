<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Guidance on Paystack webhook signature verification and event handling.
 *
 * Independently developed:
 * - Implemented the webhook handling structure, attempted the Paystack configuration and investigated the port 443 restriction that prevented the setup from being saved.
 */
// Paystack webhook: Paystack's servers call this URL directly
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/payments.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$body = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '';

// Only accept messages really signed by Paystack with our secret key
if (!hash_equals(hash_hmac('sha512', $body, PAYSTACK_SECRET_KEY), $signature)) {
    http_response_code(401);
    exit;
}

$event = json_decode($body, true);
if (($event['event'] ?? '') === 'charge.success') {
    fulfil_order($pdo, (string) ($event['data']['reference'] ?? ''), $event['data']);
}

http_response_code(200);
echo 'OK';
