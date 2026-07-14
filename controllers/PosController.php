<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\Product;
use Models\Category;
use Models\Order;
use Models\OrderItem;
use Models\Payment;

class PosController extends Controller
{
    protected $auth;

    public function __construct()
    {

        parent::__construct();
        $this->auth = new Auth();

        if (!$this->auth->check() || !$this->auth->isCashier()) {
            $this->redirect('/auth/login');
        }
    }

    public function dashboard()
    {
        // Today's stats
        $todayRevenue = $this->db->query("SELECT SUM(grand_total) as total FROM orders 
                                         WHERE DATE(created_at) = CURDATE() 
                                         AND order_status = 'completed'")->fetch()['total'] ?? 0;

        $todayTransactions = $this->db->query("SELECT COUNT(*) as total FROM orders 
                                              WHERE DATE(created_at) = CURDATE() 
                                              AND order_status = 'completed'")->fetch()['total'] ?? 0;

        $todayProductsSold = $this->db->query("SELECT SUM(quantity) as total FROM order_items oi 
                                              JOIN orders o ON o.id = oi.order_id 
                                              WHERE DATE(o.created_at) = CURDATE() 
                                              AND o.order_status = 'completed'")->fetch()['total'] ?? 0;

        // Low stock alert
        $lowStock = $this->db->query("SELECT * FROM products WHERE stock < 10 AND status = 'active' ORDER BY stock ASC LIMIT 5")->fetchAll();

        // Recent transactions
        $recentTransactions = $this->db->query("SELECT o.*, u.fullname as customer_name 
                                               FROM orders o 
                                               LEFT JOIN users u ON u.id = o.user_id 
                                               WHERE o.order_status = 'completed' 
                                               ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

        return $this->render('pos/dashboard', [
            'todayRevenue' => $todayRevenue,
            'todayTransactions' => $todayTransactions,
            'todayProductsSold' => $todayProductsSold,
            'lowStock' => $lowStock,
            'recentTransactions' => $recentTransactions
        ], ['layout' => 'pos']);
    }

    public function transaction()
    {
        $categories = $this->db->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();

        return $this->render('pos/transaction', [
            'categories' => $categories
        ], ['layout' => 'pos']);
    }

    public function searchProduct()
    {
        $keyword = $this->request->get('q');
        $categoryId = $this->request->get('category');

        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON c.id = p.category_id 
                WHERE p.status = 'active'";
        $params = [];

        if ($keyword) {
            $sql .= " AND (p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        $sql .= " ORDER BY p.name ASC LIMIT 20";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        $this->json(['success' => true, 'data' => $products]);
    }

    public function createTransaction()
    {
        $this->db->beginTransaction();

        try {
            $items = json_decode($this->request->post('items'), true);
            $customerId = $this->request->post('customer_id', 0);
            $paymentMethod = $this->request->post('payment_method', 'cash');
            $amountPaid = $this->request->post('amount_paid', 0);

            if (empty($items)) {
                throw new \Exception('No items in transaction');
            }

            // Calculate totals
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $discount = (int) $this->request->post('discount', 0);
            $grandTotal = $subtotal - $discount;
            $change = $amountPaid - $grandTotal;

            // Create order
            $order = new Order();
            $invoiceNumber = generateInvoiceNumber();

            $orderData = [
                'user_id' => $customerId ?: $this->auth->id(),
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_cost' => 0,
                'grand_total' => $grandTotal,
                'payment_status' => 'verified',
                'order_status' => 'completed',
                'note' => 'POS Transaction'
            ];

            $orderId = $order->create($orderData);

            if (!$orderId) {
                throw new \Exception('Failed to create order');
            }

            // Create order items
            $orderItem = new OrderItem();
            foreach ($items as $item) {
                $orderItem->create([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Update stock
                $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")
                    ->execute([$item['quantity'], $item['product_id']]);
            }

            // Create payment
            $payment = new Payment();
            $paymentData = [
                'order_id' => $orderId,
                'payment_method' => $paymentMethod,
                'status' => 'verified',
                'payment_date' => date('Y-m-d H:i:s')
            ];

            $payment->create($paymentData);

            $this->db->commit();

            $this->json([
                'success' => true,
                'message' => 'Transaction completed',
                'order_id' => $orderId,
                'invoice_number' => $invoiceNumber,
                'change' => $change
            ]);

        } catch (\Exception $e) {
            $this->db->rollback();
            $this->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function history()
    {
        $page = (int) $this->request->get('page', 1);
        $perPage = 20;

        $offset = ($page - 1) * $perPage;
        $transactions = $this->db->query("SELECT o.*, u.fullname as customer_name 
                                         FROM orders o 
                                         LEFT JOIN users u ON u.id = o.user_id 
                                         WHERE o.order_status = 'completed' 
                                         ORDER BY o.created_at DESC 
                                         LIMIT $perPage OFFSET $offset")->fetchAll();

        $total = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'completed'")->fetch()['total'];

        return $this->render('pos/history', [
            'transactions' => $transactions,
            'currentPage' => $page,
            'totalPages' => ceil($total / $perPage),
            'totalTransactions' => $total
        ], ['layout' => 'pos']);
    }

    public function receipt($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $order = new Order();
        $data = $order->find($id);

        if (!$data || $data['order_status'] != 'completed') {
            $this->redirect('/pos/history');
        }

        $items = $order->getItems($id);
        $payment = $order->getPayment($id);
        $customer = $order->getUser($id);

        return $this->render('pos/receipt', [
            'order' => $data,
            'items' => $items,
            'payment' => $payment,
            'customer' => $customer
        ]);
    }
}