<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Category;
use Models\Banner;

class HomeController extends Controller
{
    public function index()
    {
        $product = new Product();
        $category = new Category();
        $banner = new Banner();

        // Get active banners
        $banners = $banner->where(['status' => 'active']);

        // Get categories with products
        $categories = $category->all();
        foreach ($categories as &$cat) {
            $cat['product_count'] = $category->getProductCount($cat['id']);
        }

        // Get new arrivals (latest 8 products)
        $newArrivals = $this->db->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 8")->fetchAll();

        // Get best sellers (top 8 products by sales)
        $bestSellers = $this->db->query("
            SELECT p.*, COUNT(oi.id) as sales_count 
            FROM products p 
            LEFT JOIN order_items oi ON oi.product_id = p.id 
            WHERE p.status = 'active' 
            GROUP BY p.id 
            ORDER BY sales_count DESC 
            LIMIT 8
        ")->fetchAll();

        // Get flash sales (products with discount > 0)
        $flashSales = $this->db->query("
            SELECT * FROM products 
            WHERE status = 'active' AND discount > 0 
            ORDER BY discount DESC 
            LIMIT 6
        ")->fetchAll();

        return $this->render('home/index', [
            'banners' => $banners,
            'categories' => $categories,
            'newArrivals' => $newArrivals,
            'bestSellers' => $bestSellers,
            'flashSales' => $flashSales
        ]);
    }
}