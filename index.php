<?php
/**
 * ksf_FA_Woocommerce — single front controller for WooCommerce admin UI.
 *
 * Every module UI page is served through this controller, which routes to
 * SRP page classes. No pages/*.php scripts.
 *
 * URL shape
 * ---------
 *   index.php                        WooCommerce Admin (config) — default
 *   index.php?page=config            WooCommerce Admin (config)
 *
 * Phase A (global scope): $page_security must be set BEFORE session.inc because
 * session.inc / includes/ui.inc read $page_security and $path_to_root as
 * globals in the including scope. Phase B: build the SRP page class and run().
 *
 * Note: module hooks.php is included AFTER session.inc because FA core's
 * hooks.inc declares class hooks, and our hooks.php guards its own
 * `class hooks {}` declaration behind `!class_exists('hooks')`. Loading
 * hooks.php before session.inc causes a "class already declared" fatal.
 *
 * PHP 7.4 compatible.
 *
 * @package ksf_FA_Woocommerce
 * @since   1.1.0
 */

chdir(__DIR__);

$path_to_root = '../..';

require_once __DIR__ . '/vendor/autoload.php';

// Define security constants before session.inc so $page_security can be set
// in global scope for check_page_security() during session boot.
if (!defined('SS_WOOCOMMERCE_SYNC')) {
    define('SS_WOOCOMMERCE_SYNC', 116 << 8); // Stock area section
}
if (!defined('SA_WOOCOMMERCE_STAGING')) {
    define('SA_WOOCOMMERCE_STAGING', SS_WOOCOMMERCE_SYNC | 8);
}

$page_security = 'SA_WOOCOMMERCE_STAGING';

include_once($path_to_root . '/includes/session.inc');
add_access_extensions();
include_once($path_to_root . '/includes/ui.inc');

// Now safe to include module hooks: FA core already declared class hooks,
// so hooks.php's `if (!class_exists('hooks'))` guard skips its own declaration.
include_once($path_to_root . '/modules/ksf_FA_Woocommerce/hooks.php');

$hooks = new \hooks_ksf_FA_Woocommerce();

// Phase B: build the SRP page class and run it.
$services = $hooks->get_services();

$page = new \ksfraser\FrontAccounting\Woocommerce\UI\WooConfigPage(
    $hooks,
    $services['restClient'] ?? null,
    $services['logger'] ?? null
);

$page->run();
