<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\User;
use Models\Product;
use Models\Category;
use Models\Order;
use Models\Cart;
use Models\Wishlist;
use Models\Review;
use Models\Banner;

class ApiController extends Controller
{
    protected $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();
    }

    /**
     * Authentication APIs
     */
    public function register($request, $response, $params)
    {
        $data = $request->all();

        // Validate
        if (empty($data['email']) || empty($data['password']) || empty($data['fullname'])) {
            return ['success' => false, 'message' => 'Required fields missing'];
        }

        // Check if email exists
        $user = new User();
        $existing = $user->getByEmail($data['email']);
        if ($existing) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        // Create user
        $userId = $user->create([
            'role_id' => ROLE_CUSTOMER,
            'fullname' => $data['fullname'],
            'username' => $data['username'] ?? strtolower(str_replace(' ', '_', $data['fullname'])),
            'email' => $data['email'],
            'phone' => $data['phone'] ?? '',
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'status' => USER_ACTIVE
        ]);

        if ($userId) {
            return ['success' => true, 'message' => 'Registration successful', 'user_id' => $userId];
        }

        return ['success' => false, 'message' => 'Registration failed'];
    }

    public function login($request, $response, $params)
    {
        $data = $request->all();

        if (empty($data['email']) || empty($data['password'])) {
            return ['success' => false, 'message' => 'Email and password required'];
        }

        if ($this->auth->login($data['email'], $data['password'])) {
            $user = $this->auth->user();
            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => $user,
                'token' => $this->generateToken($user)
            ];
        }

        return ['success' => false, 'message' => 'Invalid credentials'];
    }

    public function logout($request, $response, $params)
    {
        $this->auth->logout();
        return ['success' => true, 'message' => 'Logged out'];
    }

    public function profile($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        return ['success' => true, 'user' => $this->auth->user()];
    }

    /**
     * Product APIs
     */
    public function getProducts($request, $response, $params)
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 20);
        $categoryId = $request->get('category');
        $search = $request->get('search');

        $product = new Product();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON c.id = p.category_id 
                WHERE p.status = 'active'";
        $params = [];

        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
        if ($categoryId)
            $countSql .= " AND category_id = $categoryId";
        if ($search)
            $countSql .= " AND (name LIKE '%$search%' OR sku LIKE '%$search%')";
        $total = $this->db->query($countSql)->fetch()['total'];

        return [
            'success' => true,
            'data' => $products,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => (int) $total,
                'total_pages' => ceil($total / $perPage)
            ]
        ];
    }

    public function getProduct($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $product = new Product();
        $data = $product->find($id);

        if (!$data) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        // Get additional data
        $images = $product->getImages($id);
        $variants = $product->getVariants($id);
        $rating = $product->getRating($id);
        $reviews = $product->getReviews($id);

        return [
            'success' => true,
            'data' => array_merge($data, [
                'images' => $images,
                'variants' => $variants,
                'rating' => $rating,
                'reviews' => $reviews
            ])
        ];
    }

    public function searchProducts($request, $response, $params)
    {
        $keyword = $request->get('q');
        $product = new Product();
        $results = $product->search($keyword);

        return ['success' => true, 'data' => $results];
    }

    public function filterProducts($request, $response, $params)
    {
        $categoryId = $request->get('category');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $sort = $request->get('sort', 'newest');

        $product = new Product();
        $results = $product->search('', $categoryId, $minPrice, $maxPrice);

        // Apply sorting
        switch ($sort) {
            case 'price_low':
                usort($results, function ($a, $b) {
                    return $a['price'] <=> $b['price'];
                });
                break;
            case 'price_high':
                usort($results, function ($a, $b) {
                    return $b['price'] <=> $a['price'];
                });
                break;
            case 'popular':
                usort($results, function ($a, $b) {
                    return $b['stock'] <=> $a['stock'];
                });
                break;
            default: // newest
                usort($results, function ($a, $b) {
                    return strtotime($b['created_at']) <=> strtotime($a['created_at']);
                });
        }

        return ['success' => true, 'data' => $results];
    }

    /**
     * Category APIs
     */
    public function getCategories($request, $response, $params)
    {
        $categories = $this->db->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();
        return ['success' => true, 'data' => $categories];
    }

    public function getCategory($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $category = new Category();
        $data = $category->find($id);

        if (!$data) {
            return ['success' => false, 'message' => 'Category not found'];
        }

        $products = $category->getProducts($id);
        return [
            'success' => true,
            'data' => array_merge($data, ['products' => $products])
        ];
    }

    /**
     * Cart APIs
     */
    public function getCart($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $cart = new Cart();
        $cartData = $this->getCartData();

        if (!$cartData) {
            return ['success' => true, 'data' => [], 'total' => 0];
        }

        $items = $cart->getItems($cartData['id']);
        $total = $cart->getTotal($cartData['id']);

        return [
            'success' => true,
            'data' => $items,
            'total' => $total,
            'item_count' => count($items)
        ];
    }

    public function addToCart($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $data = $request->all();
        $productId = $data['product_id'] ?? 0;
        $quantity = (int) ($data['quantity'] ?? 1);
        $variantId = $data['variant_id'] ?? null;

        // Check product
        $product = new Product();
        $productData = $product->find($productId);

        if (!$productData || $productData['status'] != 'active') {
            return ['success' => false, 'message' => 'Product not available'];
        }

        // Get or create cart
        $cartData = $this->getCartData();
        if (!$cartData) {
            $cart = new Cart();
            $cartId = $cart->create(['user_id' => $this->auth->id()]);
            $cartData = $cart->find($cartId);
        }

        // Add to cart
        $existing = $this->db->prepare("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ? AND (variant_id = ? OR (variant_id IS NULL AND ? IS NULL))")
            ->execute([$cartData['id'], $productId, $variantId, $variantId])
            ->fetch();

        if ($existing) {
            $newQty = $existing['quantity'] + $quantity;
            $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?")
                ->execute([$newQty, $existing['id']]);
        } else {
            $this->db->prepare("INSERT INTO cart_items (cart_id, product_id, variant_id, quantity, price) VALUES (?, ?, ?, ?, ?)")
                ->execute([$cartData['id'], $productId, $variantId, $quantity, $productData['price']]);
        }

        return ['success' => true, 'message' => 'Added to cart'];
    }

    public function updateCart($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $id = $params[0] ?? 0;
        $quantity = (int) $request->get('quantity', 0);

        if ($quantity <= 0) {
            return $this->removeFromCart($request, $response, $params);
        }

        $result = $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?")
            ->execute([$quantity, $id]);

        return ['success' => true, 'message' => 'Cart updated'];
    }

    public function removeFromCart($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $id = $params[0] ?? $request->get('id');
        $this->db->prepare("DELETE FROM cart_items WHERE id = ?")->execute([$id]);

        return ['success' => true, 'message' => 'Removed from cart'];
    }

    public function clearCart($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $cartData = $this->getCartData();
        if ($cartData) {
            $this->db->prepare("DELETE FROM cart_items WHERE cart_id = ?")->execute([$cartData['id']]);
        }

        return ['success' => true, 'message' => 'Cart cleared'];
    }

    /**
     * Helper Methods
     */
    protected function getCartData()
    {
        $stmt = $this->db->prepare("SELECT * FROM carts WHERE user_id = ?");
        $stmt->execute([$this->auth->id()]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    protected function generateToken($user)
    {
        $payload = [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role_id'],
            'exp' => time() + (60 * 60 * 24) // 24 hours
        ];

        return base64_encode(json_encode($payload));
    }
    // ===== ORDER METHODS =====
    public function getOrders($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$this->auth->id()]);
        $orders = $stmt->fetchAll();

        return ['success' => true, 'data' => $orders];
    }

    public function getOrder($request, $response, $params)
    {
        $id = $params[0] ?? 0;

        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        $stmt = $this->db->prepare("SELECT oi.*, p.name, p.thumbnail FROM order_items oi 
                               JOIN products p ON p.id = oi.product_id 
                               WHERE oi.order_id = ?");
        $stmt->execute([$id]);
        $items = $stmt->fetchAll();

        return ['success' => true, 'data' => array_merge($order, ['items' => $items])];
    }

    public function createOrder($request, $response, $params)
    {
        // Implementasi di CheckoutController sudah ada
        return ['success' => false, 'message' => 'Use /checkout endpoint'];
    }

    public function updateOrderStatus($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $status = $request->post('status');

        $result = $this->db->prepare("UPDATE orders SET order_status = ? WHERE id = ?")
            ->execute([$status, $id]);

        return ['success' => $result, 'message' => $result ? 'Status updated' : 'Update failed'];
    }

    // ===== PAYMENT METHODS =====
    public function getPayments($request, $response, $params)
    {
        $stmt = $this->db->query("SELECT p.*, o.invoice_number FROM payments p 
                             JOIN orders o ON o.id = p.order_id 
                             ORDER BY p.created_at DESC");
        $payments = $stmt->fetchAll();

        return ['success' => true, 'data' => $payments];
    }

    public function createPayment($request, $response, $params)
    {
        $data = $request->all();
        $payment = new \Models\Payment();
        $id = $payment->create($data);

        return ['success' => (bool) $id, 'payment_id' => $id];
    }

    public function verifyPayment($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $status = $request->post('status');

        $payment = new \Models\Payment();
        $result = $payment->update($id, [
            'status' => $status,
            'verification_date' => date('Y-m-d H:i:s'),
            'verified_by' => $this->auth->id()
        ]);

        return ['success' => $result, 'message' => $result ? 'Payment verified' : 'Verification failed'];
    }

    // ===== WISHLIST METHODS =====
    public function getWishlist($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $stmt = $this->db->prepare("SELECT w.*, p.name, p.thumbnail, p.price 
                               FROM wishlists w 
                               JOIN products p ON p.id = w.product_id 
                               WHERE w.user_id = ?");
        $stmt->execute([$this->auth->id()]);
        $wishlist = $stmt->fetchAll();

        return ['success' => true, 'data' => $wishlist];
    }

    public function addWishlist($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $productId = $request->post('product_id');
        $wishlist = new \Models\Wishlist();
        $id = $wishlist->create([
            'user_id' => $this->auth->id(),
            'product_id' => $productId
        ]);

        return ['success' => (bool) $id];
    }

    public function removeWishlist($request, $response, $params)
    {
        $id = $params[0] ?? $request->post('id');
        $wishlist = new \Models\Wishlist();
        $result = $wishlist->delete($id);

        return ['success' => $result];
    }

    // ===== REVIEW METHODS =====
    public function getReviews($request, $response, $params)
    {
        $productId = $request->get('product_id');
        $stmt = $this->db->prepare("SELECT r.*, u.fullname, u.photo 
                               FROM reviews r 
                               JOIN users u ON u.id = r.user_id 
                               WHERE r.product_id = ? AND r.status = 'approved'");
        $stmt->execute([$productId]);
        $reviews = $stmt->fetchAll();

        return ['success' => true, 'data' => $reviews];
    }

    public function createReview($request, $response, $params)
    {
        if (!$this->auth->check()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $data = $request->all();
        $data['user_id'] = $this->auth->id();
        $data['status'] = 'pending';

        $review = new \Models\Review();
        $id = $review->create($data);

        return ['success' => (bool) $id];
    }

    // ===== BANNER METHODS =====
    public function getBanners($request, $response, $params)
    {
        $stmt = $this->db->query("SELECT * FROM banners WHERE status = 'active' ORDER BY created_at DESC");
        $banners = $stmt->fetchAll();

        return ['success' => true, 'data' => $banners];
    }

    // ===== DASHBOARD METHODS =====
    public function getDashboardStats($request, $response, $params)
    {
        if (!$this->auth->check() || !$this->auth->isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $stats = [
            'total_products' => $this->db->query("SELECT COUNT(*) as total FROM products")->fetch()['total'],
            'total_orders' => $this->db->query("SELECT COUNT(*) as total FROM orders")->fetch()['total'],
            'total_customers' => $this->db->query("SELECT COUNT(*) as total FROM users WHERE role_id = 4")->fetch()['total'],
            'total_revenue' => $this->db->query("SELECT SUM(grand_total) as total FROM orders WHERE order_status = 'completed'")->fetch()['total'] ?? 0,
            'pending_orders' => $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'")->fetch()['total']
        ];

        return ['success' => true, 'data' => $stats];
    }

    public function getDashboardChart($request, $response, $params)
    {
        if (!$this->auth->check() || !$this->auth->isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $chart = $this->db->query("
        SELECT DATE_FORMAT(created_at, '%M') as month, 
               SUM(grand_total) as revenue 
        FROM orders 
        WHERE YEAR(created_at) = YEAR(CURDATE()) 
        AND order_status = 'completed' 
        GROUP BY MONTH(created_at) 
        ORDER BY MONTH(created_at)
    ")->fetchAll();

        return ['success' => true, 'data' => $chart];
    }

    // ===== REPORT METHODS =====
    public function getSalesReport($request, $response, $params)
    {
        $period = $request->get('period', 'monthly');
        $sql = "SELECT DATE(created_at) as date, SUM(grand_total) as revenue, COUNT(*) as orders 
            FROM orders WHERE order_status = 'completed'";

        if ($period == 'daily') {
            $sql .= " AND DATE(created_at) = CURDATE()";
        } elseif ($period == 'weekly') {
            $sql .= " AND YEARWEEK(created_at) = YEARWEEK(CURDATE())";
        } elseif ($period == 'yearly') {
            $sql .= " AND YEAR(created_at) = YEAR(CURDATE())";
        }

        $sql .= " GROUP BY DATE(created_at) ORDER BY date DESC";
        $report = $this->db->query($sql)->fetchAll();

        return ['success' => true, 'data' => $report];
    }

    public function getProductReport($request, $response, $params)
    {
        $report = $this->db->query("
        SELECT p.name, p.sku, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
        FROM order_items oi
        JOIN products p ON p.id = oi.product_id
        JOIN orders o ON o.id = oi.order_id
        WHERE o.order_status = 'completed'
        GROUP BY oi.product_id
        ORDER BY revenue DESC
        LIMIT 10
    ")->fetchAll();

        return ['success' => true, 'data' => $report];
    }

    public function getCustomerReport($request, $response, $params)
    {
        $report = $this->db->query("
        SELECT u.fullname, u.email, COUNT(o.id) as orders, SUM(o.grand_total) as total_spent
        FROM users u
        JOIN orders o ON o.user_id = u.id
        WHERE o.order_status = 'completed'
        GROUP BY u.id
        ORDER BY total_spent DESC
        LIMIT 10
    ")->fetchAll();

        return ['success' => true, 'data' => $report];
    }
}