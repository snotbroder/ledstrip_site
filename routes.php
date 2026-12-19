<?php

require_once __DIR__ . '/router.php';
define('ROOT', __DIR__);

//always set session alive
session_start();
date_default_timezone_set("Europe/Copenhagen");

// Views
get('/', 'views/page-index.php');
get('/styletile', 'views/page-styletile.php');
get('/opret-bruger', 'views/page-create-account.php');
get('/log-ind', 'views/page-login-account.php');
get('/konto', 'views/page-account.php');
get('/produkt/$type/$product_pk', 'views/page-product.php');
get('/kurv', 'views/page-cart.php');

// Dashboard Views
get('/dashboard', 'views/dashboard/page-dashboard-index.php');
get('/dashboard/katalog', 'views/dashboard/page-dashboard-catalogue.php');
get('/dashboard/katalog/opret-produkt', 'views/dashboard/page-dashboard-add-product.php');
get('/dashboard/katalog/rediger-produkt/$product_pk', 'views/dashboard/page-dashboard-edit-product.php');
get('/dashboard/brugere', 'views/dashboard/page-dashboard-users.php');

// API
get('/api/next-sku', 'controllers/dashboard/api-get-next-sku.php');
post('/api/search-products', 'controllers/api-search-products.php');
post('/api/search-products-header', 'controllers/api-search-products-header.php');
post('/api/create-product', 'controllers/dashboard/api-create-product.php');
get('/email-test', 'controllers/email-test.php');
post('/api/cvr-lookup', 'controllers/api-cvr-lookup.php');
post('/api/cvr-select', 'controllers/api-cvr-select.php');
post('/api/create-account-step-1', 'controllers/api-create-account-step-1.php');
post('/api/create-account-step-2', 'controllers/api-create-account-step-2.php');
post('/api/create-account-step-3', 'controllers/api-create-account-step-3.php');
post('/api/create-account-resend-code', 'controllers/api-create-account-resend-code.php');
post('/api/login-account-step-1', 'controllers/api-login-account-step-1.php');
post('/api/login-account-step-2', 'controllers/api-login-account-step-2.php');
post('/api/login-account-resend-code', 'controllers/api-login-account-resend-code.php');
post('/api/logout', 'controllers/api-logout.php');
post('/api/dev-login', 'controllers/api-dev-login.php');
post('/api/update-product/$product_pk', 'controllers/dashboard/api-update-product.php');
post('/api/update-storage', 'controllers/dashboard/api-update-storage.php');
delete('/api/delete-product/$product_pk', 'controllers/dashboard/api-delete-product.php');
post('/api/approve-user/$user_pk', 'controllers/dashboard/api-approve-user.php');
post('/api/approve-order/$order_pk', 'controllers/dashboard/api-approve-order.php');
post('/api/revert-order/$order_pk', 'controllers/dashboard/api-revert-order.php');
post('/api/search-orders', 'controllers/dashboard/api-search-orders.php');
delete('/api/delete-user/$user_pk', 'controllers/dashboard/api-delete-user.php');
post('/api/update-user-authority/$user_pk', 'controllers/dashboard/api-update-user-authority.php');
post('/api/reinstate-user/$user_pk', 'controllers/dashboard/api-reinstate-user.php');
post('/api/cart-add-item/$product_pk', 'controllers/api-cart-add-item.php');
delete('/api/cart-delete', 'controllers/api-cart-delete.php');
delete('/api/cart-remove-item/$product_pk', 'controllers/api-cart-remove-item.php');
post('/api/cart-update-item/$product_pk/$direction', 'controllers/api-cart-update-item.php');
post('/api/cart-step-1', 'controllers/api-cart-step-1.php');
post('/api/cart-step-2', 'controllers/api-cart-step-2.php');
post('/api/cart-delivery-method', 'controllers/api-cart-delivery-method.php');

// Test routes
get('/items/$category', 'pages/page-items.php');
get('/items/$category/size/$size', 'pages/page-items.php');

//404 error page
any('/404', 'views/page-error.php');
