<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\User;
use Models\Product;
use Models\Category;
use Models\Order;
use Models\Payment;
use Models\Review;
use Models\Banner;
use Models\ActivityLog;

class AdminController extends Controller
{
    protected $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();

        if (!$this->auth->check() || !$this->auth->isAdmin()) {
            $this->redirect('/auth/login');
        }
    }

    public function dashboard()
    {
        // Statistics
        $totalProducts = $this->db->query("SELECT COUNT(*) as total FROM products")->fetch()['total'];
        $totalCategories = $this->db->query("SELECT COUNT(*) as total FROM categories")->fetch()['total'];
        $totalCustomers = $this->db->query("SELECT COUNT(*) as total FROM users WHERE role_id = 4")->fetch()['total'];
        $totalOrders = $this->db->query("SELECT COUNT(*) as total FROM orders")->fetch()['total'];

        $pendingOrders = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'")->fetch()['total'];
        $completedOrders = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'completed'")->fetch()['total'];
        $cancelledOrders = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'cancelled'")->fetch()['total'];

        // Today's Sales
        $todaySales = $this->db->query("SELECT SUM(grand_total) as total FROM orders WHERE DATE(created_at) = CURDATE() AND order_status = 'completed'")->fetch()['total'] ?? 0;

        // Monthly Revenue
        $monthlyRevenue = $this->db->query("SELECT SUM(grand_total) as total FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND order_status = 'completed'")->fetch()['total'] ?? 0;

        // Low Stock Products
        $lowStock = $this->db->query("SELECT * FROM products WHERE stock < 10 AND status = 'active' ORDER BY stock ASC LIMIT 5")->fetchAll();

        // Recent Orders
        $recentOrders = $this->db->query("SELECT o.*, u.fullname as customer_name FROM orders o 
                                         LEFT JOIN users u ON u.id = o.user_id 
                                         ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

        // Latest Customers
        $latestCustomers = $this->db->query("SELECT * FROM users WHERE role_id = 4 ORDER BY created_at DESC LIMIT 5")->fetchAll();

        // Chart Data - Sales per month
        $salesChart = $this->db->query("SELECT DATE_FORMAT(created_at, '%M') as month, SUM(grand_total) as total 
                                       FROM orders 
                                       WHERE YEAR(created_at) = YEAR(CURDATE()) AND order_status = 'completed'
                                       GROUP BY MONTH(created_at) 
                                       ORDER BY MONTH(created_at)")->fetchAll();

        return $this->render('admin/dashboard', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalCustomers' => $totalCustomers,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,
            'todaySales' => $todaySales,
            'monthlyRevenue' => $monthlyRevenue,
            'lowStock' => $lowStock,
            'recentOrders' => $recentOrders,
            'latestCustomers' => $latestCustomers,
            'salesChart' => $salesChart
        ], ['layout' => 'admin']);
    }

    public function products()
    {
        $page = (int) $this->request->get('page', 1);
        $perPage = 20;
        $search = $this->request->get('search');
        $categoryId = $this->request->get('category');
        $status = $this->request->get('status');

        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON c.id = p.category_id 
                WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        if ($status) {
            $sql .= " AND p.status = ?";
            $params[] = $status;
        }

        $offset = ($page - 1) * $perPage;
        $sql .= " ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
        if ($search)
            $countSql .= " AND (name LIKE '%$search%' OR sku LIKE '%$search%')";
        if ($categoryId)
            $countSql .= " AND category_id = $categoryId";
        if ($status)
            $countSql .= " AND status = '$status'";
        $total = $this->db->query($countSql)->fetch()['total'];

        // Categories for filter
        $categories = $this->db->query("SELECT * FROM categories")->fetchAll();

        return $this->render('admin/products/index', [
            'products' => $products,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => ceil($total / $perPage),
            'totalProducts' => $total,
            'search' => $search,
            'categoryId' => $categoryId,
            'status' => $status
        ], ['layout' => 'admin']);
    }

    public function createProduct()
    {
        $categories = $this->db->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();
        return $this->render('admin/products/create', [
            'categories' => $categories
        ], ['layout' => 'admin']);
    }

    public function storeProduct()
    {
        $validator = $this->validate($_POST, [
            'name' => 'required|min:3|max:255',
            'category_id' => 'required|numeric',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'required'
        ]);

        if (!$validator) {
            $this->session->flash('errors', $this->validator->errors());
            $this->redirect('/admin/products/create');
        }

        $product = new Product();
        $data = [
            'category_id' => $this->request->post('category_id'),
            'name' => $this->request->post('name'),
            'slug' => generateSlug($this->request->post('name')),
            'sku' => $this->request->post('sku') ?: 'SKU-' . strtoupper(uniqid()),
            'description' => $this->request->post('description'),
            'price' => $this->request->post('price'),
            'discount' => $this->request->post('discount', 0),
            'weight' => $this->request->post('weight', 0),
            'stock' => $this->request->post('stock'),
            'status' => $this->request->post('status', 'draft')
        ];

        $productId = $product->create($data);

        if ($productId) {
            // Handle image upload
            if (isset($_FILES['images'])) {
                $upload = new \Core\Upload();
                foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $_FILES['images']['name'][$key],
                            'tmp_name' => $tmpName,
                            'error' => $_FILES['images']['error'][$key],
                            'size' => $_FILES['images']['size'][$key]
                        ];
                        $result = $upload->upload($file, 'products');
                        if ($result) {
                            $this->db->prepare("INSERT INTO product_images (product_id, image, is_primary) VALUES (?, ?, ?)")
                                ->execute([$productId, $result['path'], $key === 0]);
                        }
                    }
                }
            }

            $this->session->flash('success', 'Product created successfully');
            $this->redirect('/admin/products');
        } else {
            $this->session->flash('error', 'Failed to create product');
            $this->redirect('/admin/products/create');
        }
    }

    public function editProduct($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $product = new Product();
        $data = $product->find($id);

        if (!$data) {
            $this->redirect('/admin/products');
        }

        $categories = $this->db->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();
        $images = $this->db->query("SELECT * FROM product_images WHERE product_id = ?", [$id])->fetchAll();
        $variants = $this->db->query("SELECT * FROM product_variants WHERE product_id = ?", [$id])->fetchAll();

        return $this->render('admin/products/edit', [
            'product' => $data,
            'categories' => $categories,
            'images' => $images,
            'variants' => $variants
        ], ['layout' => 'admin']);
    }

    public function updateProduct($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $product = new Product();

        $data = [
            'category_id' => $this->request->post('category_id'),
            'name' => $this->request->post('name'),
            'description' => $this->request->post('description'),
            'price' => $this->request->post('price'),
            'discount' => $this->request->post('discount', 0),
            'weight' => $this->request->post('weight', 0),
            'stock' => $this->request->post('stock'),
            'status' => $this->request->post('status')
        ];

        $result = $product->update($id, $data);

        if ($result) {
            $this->session->flash('success', 'Product updated successfully');
        } else {
            $this->session->flash('error', 'Failed to update product');
        }

        $this->redirect('/admin/products');
    }

    public function deleteProduct($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $product = new Product();
        $result = $product->delete($id);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Product deleted']);
        } else {
            $this->json(['success' => false, 'message' => 'Delete failed']);
        }
    }

    public function categories()
    {
        $categories = $this->db->query("SELECT c.*, COUNT(p.id) as product_count 
                                       FROM categories c 
                                       LEFT JOIN products p ON p.category_id = c.id 
                                       GROUP BY c.id 
                                       ORDER BY c.created_at DESC")->fetchAll();

        return $this->render('admin/categories/index', [
            'categories' => $categories
        ], ['layout' => 'admin']);
    }

    public function createCategory()
    {
        return $this->render('admin/categories/create', [], ['layout' => 'admin']);
    }

    public function storeCategory()
    {
        $category = new Category();
        $data = [
            'name' => $this->request->post('name'),
            'slug' => generateSlug($this->request->post('name')),
            'description' => $this->request->post('description'),
            'status' => $this->request->post('status', 'active')
        ];

        $categoryId = $category->create($data);

        if ($categoryId) {
            $this->session->flash('success', 'Category created successfully');
        } else {
            $this->session->flash('error', 'Failed to create category');
        }

        $this->redirect('/admin/categories');
    }

    public function orders()
    {
        $page = (int) $this->request->get('page', 1);
        $perPage = 20;
        $status = $this->request->get('status');
        $search = $this->request->get('search');

        $sql = "SELECT o.*, u.fullname as customer_name 
                FROM orders o 
                LEFT JOIN users u ON u.id = o.user_id 
                WHERE 1=1";
        $params = [];

        if ($status) {
            $sql .= " AND o.order_status = ?";
            $params[] = $status;
        }

        if ($search) {
            $sql .= " AND (o.invoice_number LIKE ? OR u.fullname LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $offset = ($page - 1) * $perPage;
        $sql .= " ORDER BY o.created_at DESC LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM orders o WHERE 1=1";
        if ($status)
            $countSql .= " AND order_status = '$status'";
        if ($search)
            $countSql .= " AND (invoice_number LIKE '%$search%')";
        $total = $this->db->query($countSql)->fetch()['total'];

        return $this->render('admin/orders/index', [
            'orders' => $orders,
            'currentPage' => $page,
            'totalPages' => ceil($total / $perPage),
            'totalOrders' => $total,
            'status' => $status,
            'search' => $search
        ], ['layout' => 'admin']);
    }

    public function orderDetail($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $order = new Order();
        $data = $order->find($id);

        if (!$data) {
            $this->redirect('/admin/orders');
        }

        $items = $order->getItems($id);
        $payment = $order->getPayment($id);
        $shipment = $order->getShipment($id);
        $customer = $order->getUser($id);

        return $this->render('admin/orders/detail', [
            'order' => $data,
            'items' => $items,
            'payment' => $payment,
            'shipment' => $shipment,
            'customer' => $customer
        ], ['layout' => 'admin']);
    }

    public function updateOrderStatus($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $status = $this->request->post('status');

        $order = new Order();
        $result = $order->update($id, ['order_status' => $status]);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Order status updated']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed']);
        }
    }

    public function customers()
    {
        $page = (int) $this->request->get('page', 1);
        $perPage = 20;
        $search = $this->request->get('search');
        $status = $this->request->get('status');

        $sql = "SELECT u.*, r.name as role_name 
                FROM users u 
                LEFT JOIN roles r ON r.id = u.role_id 
                WHERE u.role_id = 4";
        $params = [];

        if ($search) {
            $sql .= " AND (u.fullname LIKE ? OR u.email LIKE ? OR u.username LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($status) {
            $sql .= " AND u.status = ?";
            $params[] = $status;
        }

        $offset = ($page - 1) * $perPage;
        $sql .= " ORDER BY u.created_at DESC LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $customers = $stmt->fetchAll();

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM users WHERE role_id = 4";
        if ($search)
            $countSql .= " AND (fullname LIKE '%$search%' OR email LIKE '%$search%')";
        if ($status)
            $countSql .= " AND status = '$status'";
        $total = $this->db->query($countSql)->fetch()['total'];

        return $this->render('admin/customers/index', [
            'customers' => $customers,
            'currentPage' => $page,
            'totalPages' => ceil($total / $perPage),
            'totalCustomers' => $total,
            'search' => $search,
            'status' => $status
        ], ['layout' => 'admin']);
    }

    public function payments()
    {
        $payments = $this->db->query("SELECT p.*, o.invoice_number, u.fullname as customer_name 
                                     FROM payments p 
                                     JOIN orders o ON o.id = p.order_id 
                                     JOIN users u ON u.id = o.user_id 
                                     ORDER BY p.created_at DESC")->fetchAll();

        return $this->render('admin/payments/index', [
            'payments' => $payments
        ], ['layout' => 'admin']);
    }

    public function verifyPayment($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $status = $this->request->post('status');

        $payment = new Payment();
        $data = [
            'status' => $status,
            'verification_date' => date('Y-m-d H:i:s'),
            'verified_by' => $this->auth->id()
        ];

        $result = $payment->update($id, $data);

        if ($result) {
            // Update order payment status
            $paymentData = $payment->find($id);
            $this->db->prepare("UPDATE orders SET payment_status = ? WHERE id = ?")
                ->execute([$status, $paymentData['order_id']]);

            $this->json(['success' => true, 'message' => 'Payment verified']);
        } else {
            $this->json(['success' => false, 'message' => 'Verification failed']);
        }
    }

    public function banners()
    {
        $banners = $this->db->query("SELECT * FROM banners ORDER BY created_at DESC")->fetchAll();
        return $this->render('admin/banners/index', [
            'banners' => $banners
        ], ['layout' => 'admin']);
    }

    public function createBanner()
    {
        return $this->render('admin/banners/create', [], ['layout' => 'admin']);
    }

    public function storeBanner()
    {
        $upload = new \Core\Upload();
        $file = $_FILES['image'] ?? null;

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            $this->session->flash('error', 'Please upload an image');
            $this->redirect('/admin/banners/create');
        }

        $result = $upload->upload($file, 'banners');

        if ($result) {
            $banner = new Banner();
            $data = [
                'title' => $this->request->post('title'),
                'image' => $result['path'],
                'link' => $this->request->post('link'),
                'status' => $this->request->post('status', 'active')
            ];

            $bannerId = $banner->create($data);

            if ($bannerId) {
                $this->session->flash('success', 'Banner created successfully');
            } else {
                $this->session->flash('error', 'Failed to create banner');
            }
        } else {
            $this->session->flash('error', 'Failed to upload image');
        }

        $this->redirect('/admin/banners');
    }

    public function deleteBanner($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $banner = new Banner();
        $result = $banner->delete($id);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Banner deleted']);
        } else {
            $this->json(['success' => false, 'message' => 'Delete failed']);
        }
    }
}