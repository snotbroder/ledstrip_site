<?php

require_once __DIR__ . '/router.php';
define('ROOT', __DIR__);

// Got help from Claude
// Reads .env, because only Docker does that by itself. Lines with # and empty lines are skipped
foreach (file(ROOT . "/.env", FILE_IGNORE_NEW_LINES) as $line) {
    if (str_starts_with($line, "#") || !str_contains($line, "=")) continue;
    [$key, $value] = explode("=", $line, 2);
    putenv(trim($key) . "=" . trim($value));
}

// Got help from Claude
// Errors are always saved in the server log, but only shown on the page when APP_ENV=development in .env
ini_set("log_errors", "1");
ini_set("display_errors", getenv("APP_ENV") === "development" ? "1" : "0");

// Got help from Claude
// Stop POST and DELETE requests sent from other websites, before the session starts
$own_origin = (isset($_SERVER["HTTPS"]) ? "https://" : "http://") . $_SERVER["HTTP_HOST"];
if ($_SERVER["REQUEST_METHOD"] !== "GET" && isset($_SERVER["HTTP_ORIGIN"]) && $_SERVER["HTTP_ORIGIN"] !== $own_origin) {
    http_response_code(403);
    exit;
}

// Got help from Claude
// The browser only sends the login cookie from our own site, and JavaScript can't read it
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax",
    "secure"   => isset($_SERVER["HTTPS"]),
]);

//always set session alive
session_start();
date_default_timezone_set("Europe/Copenhagen");

// COntent security policy
// Got help from Claude, the sha256 is for the onclick="mixhtml(); return false" that mixhtml sets
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-hashes' 'sha256-T5DuiniHIhRD/cYHSkjyTN5FBecBTQOJ28GMvgdiPi4='; style-src 'self' 'unsafe-inline'; img-src 'self'; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");

// webshop views
get('/', 'views/page-index.php');
get('/styletile', 'views/page-styletile.php');
get('/opret-bruger', 'views/page-create-account.php');
get('/log-ind', 'views/page-login-account.php');
get('/konto', 'views/page-account.php');
get('/produkt/$type/$product_pk', 'views/page-product.php');
get('/kurv', 'views/page-cart.php');
get('/kontakt-os', 'views/page-contact.php');

// Dashboard Views
get('/dashboard', 'views/dashboard/page-dashboard-index.php');
get('/dashboard/katalog', 'views/dashboard/page-dashboard-catalogue.php');
get('/dashboard/katalog/opret-produkt', 'views/dashboard/page-dashboard-add-product.php');
get('/dashboard/katalog/rediger-produkt/$product_pk', 'views/dashboard/page-dashboard-edit-product.php');
get('/dashboard/brugere', 'views/dashboard/page-dashboard-users.php');

// Search
post('/api/search-products', 'controllers/api-search-products.php');
post('/api/search-products-header', 'controllers/api-search-products-header.php');

// Create account
post('/api/cvr-lookup', 'controllers/api-cvr-lookup.php');
post('/api/create-account-step-1', 'controllers/api-create-account-step-1.php');
post('/api/create-account-step-2', 'controllers/api-create-account-step-2.php');
post('/api/create-account-step-3', 'controllers/api-create-account-step-3.php');
post('/api/create-account-resend-code', 'controllers/api-create-account-resend-code.php');

// Login
post('/api/login-account-step-1', 'controllers/api-login-account-step-1.php');
post('/api/login-account-step-2', 'controllers/api-login-account-step-2.php');
post('/api/login-account-resend-code', 'controllers/api-login-account-resend-code.php');
post('/api/logout', 'controllers/api-logout.php');

// Account
post('/api/update-avatar', 'controllers/api-update-avatar.php');

// Cart
post('/api/cart-add-item/$product_pk', 'controllers/api-cart-add-item.php');
post('/api/cart-update-item/$product_pk/$direction', 'controllers/api-cart-update-item.php');
delete('/api/cart-remove-item/$product_pk', 'controllers/api-cart-remove-item.php');
delete('/api/cart-delete', 'controllers/api-cart-delete.php');
post('/api/cart-delivery-method', 'controllers/api-cart-delivery-method.php');
post('/api/cart-step-1', 'controllers/api-cart-step-1.php');
post('/api/cart-step-2', 'controllers/api-cart-step-2.php');

// Dashboard products
get('/api/next-sku', 'controllers/dashboard/api-get-next-sku.php');
post('/api/create-product', 'controllers/dashboard/api-create-product.php');
post('/api/update-product/$product_pk', 'controllers/dashboard/api-update-product.php');
post('/api/update-storage', 'controllers/dashboard/api-update-storage.php');
delete('/api/delete-product/$product_pk', 'controllers/dashboard/api-delete-product.php');

// Dashboard orders
post('/api/search-orders', 'controllers/dashboard/api-search-orders.php');
post('/api/approve-order/$order_pk', 'controllers/dashboard/api-approve-order.php');
post('/api/revert-order/$order_pk', 'controllers/dashboard/api-revert-order.php');

// Dashboard users
post('/api/approve-user/$user_pk', 'controllers/dashboard/api-approve-user.php');
post('/api/update-user-authority/$user_pk', 'controllers/dashboard/api-update-user-authority.php');
post('/api/reinstate-user/$user_pk', 'controllers/dashboard/api-reinstate-user.php');
delete('/api/delete-user/$user_pk', 'controllers/dashboard/api-delete-user.php');

// Test routes
post('/api/dev-login', 'controllers/api-dev-login.php');

//404 error page
any('/404', 'views/page-error.php');
