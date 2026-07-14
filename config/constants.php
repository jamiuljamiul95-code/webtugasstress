<?php
// Role Constants
define('ROLE_ADMIN', 1);
define('ROLE_CASHIER', 2);
define('ROLE_OWNER', 3);
define('ROLE_CUSTOMER', 4);

// Order Status
define('ORDER_PENDING', 'pending');
define('ORDER_WAITING_PAYMENT', 'waiting_payment');
define('ORDER_PAID', 'paid');
define('ORDER_PROCESSING', 'processing');
define('ORDER_PACKING', 'packing');
define('ORDER_SHIPPING', 'shipping');
define('ORDER_DELIVERED', 'delivered');
define('ORDER_COMPLETED', 'completed');
define('ORDER_CANCELLED', 'cancelled');

// Payment Status
define('PAYMENT_PENDING', 'pending');
define('PAYMENT_WAITING_VERIFICATION', 'waiting_verification');
define('PAYMENT_VERIFIED', 'verified');
define('PAYMENT_REJECTED', 'rejected');
define('PAYMENT_REFUND', 'refund');

// Product Status
define('PRODUCT_ACTIVE', 'active');
define('PRODUCT_INACTIVE', 'inactive');
define('PRODUCT_DRAFT', 'draft');

// User Status
define('USER_ACTIVE', 'active');
define('USER_INACTIVE', 'inactive');
define('USER_BLOCKED', 'blocked');

// Pagination
define('ITEMS_PER_PAGE', 20);
define('ADMIN_ITEMS_PER_PAGE', 25);

// File Upload
define('MAX_FILE_SIZE', 5242880);