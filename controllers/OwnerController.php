<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;

class OwnerController extends Controller
{
    protected $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();

        if (!$this->auth->check() || !$this->auth->isOwner()) {
            $this->redirect('/auth/login');
        }
    }

    public function dashboard()
    {
        // Revenue stats
        $todayRevenue = $this->db->query("SELECT SUM(grand_total) as total FROM orders 
                                         WHERE DATE(created_at) = CURDATE() 
                                         AND order_status = 'completed'")->fetch()['total'] ?? 0;

        $weeklyRevenue = $this->db->query("SELECT SUM(grand_total) as total FROM orders 
                                          WHERE YEARWEEK(created_at) = YEARWEEK(CURDATE()) 
                                          AND order_status = 'completed'")->fetch()['total'] ?? 0;

        $monthlyRevenue = $this->db->query("SELECT SUM(grand_total) as total FROM orders 
                                           WHERE MONTH(created_at) = MONTH(CURDATE()) 
                                           AND YEAR(created_at) = YEAR(CURDATE()) 
                                           AND order_status = 'completed'")->fetch()['total'] ?? 0;

        $yearlyRevenue = $this->db->query("SELECT SUM(grand_total) as total FROM orders 
                                          WHERE YEAR(created_at) = YEAR(CURDATE()) 
                                          AND order_status = 'completed'")->fetch()['total'] ?? 0;

        // Order stats
        $totalOrders = $this->db->query("SELECT COUNT(*) as total FROM orders")->fetch()['total'];
        $completedOrders = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'completed'")->fetch()['total'];
        $cancelledOrders = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'cancelled'")->fetch()['total'];
        $pendingOrders = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'")->fetch()['total'];

        // Customer stats
        $totalCustomers = $this->db->query("SELECT COUNT(*) as total FROM users WHERE role_id = 4")->fetch()['total'];
        $newCustomers = $this->db->query("SELECT COUNT(*) as total FROM users WHERE role_id = 4 AND MONTH(created_at) = MONTH(CURDATE())")->fetch()['total'];

        // Product stats
        $totalProducts = $this->db->query("SELECT COUNT(*) as total FROM products WHERE status = 'active'")->fetch()['total'];
        $lowStock = $this->db->query("SELECT COUNT(*) as total FROM products WHERE stock < 10 AND status = 'active'")->fetch()['total'];
        $outOfStock = $this->db->query("SELECT COUNT(*) as total FROM products WHERE stock = 0 AND status = 'active'")->fetch()['total'];

        // Top products
        $topProducts = $this->db->query("SELECT p.name, SUM(oi.quantity) as sales, SUM(oi.subtotal) as revenue 
                                        FROM order_items oi 
                                        JOIN products p ON p.id = oi.product_id 
                                        JOIN orders o ON o.id = oi.order_id 
                                        WHERE o.order_status = 'completed' 
                                        GROUP BY oi.product_id 
                                        ORDER BY revenue DESC LIMIT 5")->fetchAll();

        // Monthly sales chart
        $monthlySales = $this->db->query("SELECT DATE_FORMAT(created_at, '%M') as month, 
                                         SUM(grand_total) as revenue 
                                         FROM orders 
                                         WHERE YEAR(created_at) = YEAR(CURDATE()) 
                                         AND order_status = 'completed' 
                                         GROUP BY MONTH(created_at) 
                                         ORDER BY MONTH(created_at)")->fetchAll();

        return $this->render('owner/dashboard', [
            'todayRevenue' => $todayRevenue,
            'weeklyRevenue' => $weeklyRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'yearlyRevenue' => $yearlyRevenue,
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,
            'pendingOrders' => $pendingOrders,
            'totalCustomers' => $totalCustomers,
            'newCustomers' => $newCustomers,
            'totalProducts' => $totalProducts,
            'lowStock' => $lowStock,
            'outOfStock' => $outOfStock,
            'topProducts' => $topProducts,
            'monthlySales' => $monthlySales
        ], ['layout' => 'owner']);
    }

    public function analytics()
    {
        // Category analytics
        $categoryAnalytics = $this->db->query("SELECT c.name, COUNT(p.id) as product_count, 
                                              SUM(oi.subtotal) as revenue 
                                              FROM categories c 
                                              LEFT JOIN products p ON p.category_id = c.id 
                                              LEFT JOIN order_items oi ON oi.product_id = p.id 
                                              LEFT JOIN orders o ON o.id = oi.order_id 
                                              WHERE o.order_status = 'completed' OR o.order_status IS NULL 
                                              GROUP BY c.id 
                                              ORDER BY revenue DESC")->fetchAll();

        // Payment analytics
        $paymentAnalytics = $this->db->query("SELECT payment_method, COUNT(*) as count, 
                                             SUM(o.grand_total) as total 
                                             FROM payments p 
                                             JOIN orders o ON o.id = p.order_id 
                                             WHERE p.status = 'verified' 
                                             GROUP BY payment_method")->fetchAll();

        // Customer analytics
        $customerAnalytics = $this->db->query("SELECT u.fullname, u.email, 
                                              COUNT(o.id) as order_count, 
                                              SUM(o.grand_total) as total_spent 
                                              FROM users u 
                                              JOIN orders o ON o.user_id = u.id 
                                              WHERE o.order_status = 'completed' 
                                              GROUP BY u.id 
                                              ORDER BY total_spent DESC LIMIT 10")->fetchAll();

        return $this->render('owner/analytics', [
            'categoryAnalytics' => $categoryAnalytics,
            'paymentAnalytics' => $paymentAnalytics,
            'customerAnalytics' => $customerAnalytics
        ], ['layout' => 'owner']);
    }
}