<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted sections:
 * - Minor guidance on secure logout handling.
 *
 * Independently developed:
 * - Implemented session termination and POST-only logout handling and verified that users were properly logged out.
 */
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $cart = $_SESSION['cart'] ?? [];      // keep their bag
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['cart'] = $cart;
    flash('success', "You're logged out. See you soon.");
}
redirect('');
