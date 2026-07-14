<?php
// $router disediakan oleh App::loadRoutes() lewat require (berbagi scope lokal),
// jadi TIDAK membuat instance Router baru di sini.

// ===== PUBLIC ROUTES =====
$router->get('/', ['Controllers\HomeController', 'index']);
$router->get('/about', ['Controllers\AboutController', 'index']);
$router->get('/contact', ['Controllers\ContactController', 'index']);

// ===== AUTH ROUTES =====
$router->get('/auth/login', ['Controllers\AuthController', 'login'], ['Middlewares\GuestMiddleware']);
$router->post('/auth/login', ['Controllers\AuthController', 'doLogin']);
$router->get('/auth/register', ['Controllers\AuthController', 'register'], ['Middlewares\GuestMiddleware']);
$router->post('/auth/register', ['Controllers\AuthController', 'doRegister']);
$router->get('/auth/logout', ['Controllers\AuthController', 'logout']);
$router->get('/auth/forgot-password', ['Controllers\AuthController', 'forgotPassword']);

// ===== PRODUCT ROUTES =====
$router->get('/products/catalog', ['Controllers\ProductController', 'catalog']);
$router->get('/products/detail/{id}', ['Controllers\ProductController', 'detail']);
$router->get('/products/search', ['Controllers\ProductController', 'search']);

// ===== CART ROUTES =====
$router->get('/cart', ['Controllers\CartController', 'index'], ['Middlewares\AuthMiddleware']);
$router->post('/cart/add', ['Controllers\CartController', 'add'], ['Middlewares\AuthMiddleware']);
$router->post('/cart/update', ['Controllers\CartController', 'update'], ['Middlewares\AuthMiddleware']);
$router->post('/cart/remove', ['Controllers\CartController', 'remove'], ['Middlewares\AuthMiddleware']);
$router->post('/cart/clear', ['Controllers\CartController', 'clear'], ['Middlewares\AuthMiddleware']);
$router->get('/cart/count', ['Controllers\CartController', 'count']);

// ===== PROFILE ROUTES =====
$router->get('/profile', ['Controllers\AuthController', 'profile'], ['Middlewares\AuthMiddleware']);
$router->post('/profile/update', ['Controllers\AuthController', 'updateProfile'], ['Middlewares\AuthMiddleware']);
$router->post('/profile/change-password', ['Controllers\AuthController', 'changePassword'], ['Middlewares\AuthMiddleware']);

// ===== ORDER ROUTES =====
$router->get('/orders', ['Controllers\OrderController', 'history'], ['Middlewares\AuthMiddleware']);
$router->get('/orders/{id}', ['Controllers\OrderController', 'detail'], ['Middlewares\AuthMiddleware']);
$router->post('/orders/{id}/cancel', ['Controllers\OrderController', 'cancel'], ['Middlewares\AuthMiddleware']);

// ===== WISHLIST ROUTES =====
$router->get('/wishlist', ['Controllers\WishlistController', 'index'], ['Middlewares\AuthMiddleware']);
$router->post('/wishlist/add', ['Controllers\WishlistController', 'add'], ['Middlewares\AuthMiddleware']);
$router->post('/wishlist/remove', ['Controllers\WishlistController', 'remove'], ['Middlewares\AuthMiddleware']);

// ===== CHECKOUT ROUTES =====
$router->get('/checkout', ['Controllers\CheckoutController', 'index'], ['Middlewares\AuthMiddleware']);
$router->post('/checkout', ['Controllers\CheckoutController', 'process'], ['Middlewares\AuthMiddleware']);

// ===== ADMIN ROUTES =====
$router->get('/admin/dashboard', ['Controllers\AdminController', 'dashboard'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/products', ['Controllers\AdminController', 'products'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/products/create', ['Controllers\AdminController', 'createProduct'], ['Middlewares\AdminMiddleware']);
$router->post('/admin/products', ['Controllers\AdminController', 'storeProduct'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/products/{id}/edit', ['Controllers\AdminController', 'editProduct'], ['Middlewares\AdminMiddleware']);
$router->post('/admin/products/{id}', ['Controllers\AdminController', 'updateProduct'], ['Middlewares\AdminMiddleware']);
$router->delete('/admin/products/{id}', ['Controllers\AdminController', 'deleteProduct'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/categories', ['Controllers\AdminController', 'categories'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/orders', ['Controllers\AdminController', 'orders'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/orders/{id}', ['Controllers\AdminController', 'orderDetail'], ['Middlewares\AdminMiddleware']);
$router->post('/admin/orders/{id}/status', ['Controllers\AdminController', 'updateOrderStatus'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/customers', ['Controllers\AdminController', 'customers'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/payments', ['Controllers\AdminController', 'payments'], ['Middlewares\AdminMiddleware']);
$router->post('/admin/payments/{id}/verify', ['Controllers\AdminController', 'verifyPayment'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/banners', ['Controllers\AdminController', 'banners'], ['Middlewares\AdminMiddleware']);
$router->get('/admin/banners/create', ['Controllers\AdminController', 'createBanner'], ['Middlewares\AdminMiddleware']);
$router->post('/admin/banners', ['Controllers\AdminController', 'storeBanner'], ['Middlewares\AdminMiddleware']);
$router->delete('/admin/banners/{id}', ['Controllers\AdminController', 'deleteBanner'], ['Middlewares\AdminMiddleware']);

// ===== POS ROUTES =====
$router->get('/pos/dashboard', ['Controllers\PosController', 'dashboard'], ['Middlewares\CashierMiddleware']);
$router->get('/pos/transaction', ['Controllers\PosController', 'transaction'], ['Middlewares\CashierMiddleware']);
$router->get('/pos/search-product', ['Controllers\PosController', 'searchProduct'], ['Middlewares\CashierMiddleware']);
$router->post('/pos/transaction', ['Controllers\PosController', 'createTransaction'], ['Middlewares\CashierMiddleware']);
$router->get('/pos/history', ['Controllers\PosController', 'history'], ['Middlewares\CashierMiddleware']);
$router->get('/pos/receipt/{id}', ['Controllers\PosController', 'receipt'], ['Middlewares\CashierMiddleware']);

// ===== OWNER ROUTES =====
$router->get('/owner/dashboard', ['Controllers\OwnerController', 'dashboard'], ['Middlewares\OwnerMiddleware']);
$router->get('/owner/analytics', ['Controllers\OwnerController', 'analytics'], ['Middlewares\OwnerMiddleware']);

return $router;