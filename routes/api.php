<?php
return [
    // Auth APIs
    'POST /auth/register' => ['Controllers\ApiController', 'register'],
    'POST /auth/login' => ['Controllers\ApiController', 'login'],
    'POST /auth/logout' => ['Controllers\ApiController', 'logout'],
    'GET /auth/profile' => ['Controllers\ApiController', 'profile'],

    // Product APIs
    'GET /products' => ['Controllers\ApiController', 'getProducts'],
    'GET /products/{id}' => ['Controllers\ApiController', 'getProduct'],
    'GET /products/search' => ['Controllers\ApiController', 'searchProducts'],
    'GET /products/filter' => ['Controllers\ApiController', 'filterProducts'],

    // Category APIs
    'GET /categories' => ['Controllers\ApiController', 'getCategories'],
    'GET /categories/{id}' => ['Controllers\ApiController', 'getCategory'],

    // Cart APIs
    'GET /cart' => ['Controllers\ApiController', 'getCart'],
    'POST /cart/add' => ['Controllers\ApiController', 'addToCart'],
    'PUT /cart/{id}' => ['Controllers\ApiController', 'updateCart'],
    'DELETE /cart/{id}' => ['Controllers\ApiController', 'removeFromCart'],
    'DELETE /cart/clear' => ['Controllers\ApiController', 'clearCart'],

    // Order APIs
    'GET /orders' => ['Controllers\ApiController', 'getOrders'],
    'GET /orders/{id}' => ['Controllers\ApiController', 'getOrder'],
    'POST /orders' => ['Controllers\ApiController', 'createOrder'],
    'PUT /orders/{id}/status' => ['Controllers\ApiController', 'updateOrderStatus'],

    // Payment APIs
    'GET /payments' => ['Controllers\ApiController', 'getPayments'],
    'POST /payments' => ['Controllers\ApiController', 'createPayment'],
    'PUT /payments/{id}/verify' => ['Controllers\ApiController', 'verifyPayment'],

    // Wishlist APIs
    'GET /wishlist' => ['Controllers\ApiController', 'getWishlist'],
    'POST /wishlist' => ['Controllers\ApiController', 'addWishlist'],
    'DELETE /wishlist/{id}' => ['Controllers\ApiController', 'removeWishlist'],

    // Review APIs
    'GET /reviews' => ['Controllers\ApiController', 'getReviews'],
    'POST /reviews' => ['Controllers\ApiController', 'createReview'],

    // Banner APIs
    'GET /banners' => ['Controllers\ApiController', 'getBanners'],

    // Dashboard APIs
    'GET /dashboard/stats' => ['Controllers\ApiController', 'getDashboardStats'],
    'GET /dashboard/chart' => ['Controllers\ApiController', 'getDashboardChart'],

    // Report APIs
    'GET /reports/sales' => ['Controllers\ApiController', 'getSalesReport'],
    'GET /reports/products' => ['Controllers\ApiController', 'getProductReport'],
    'GET /reports/customers' => ['Controllers\ApiController', 'getCustomerReport']
];