<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Category;

class ProductController extends Controller
{
    public function catalog()
    {
        $product = new Product();
        $category = new Category();

        $page = (int) $this->request->get('page', 1);
        $perPage = 20;
        $categoryId = $this->request->get('category');
        $search = $this->request->get('search');
        $sort = $this->request->get('sort', 'newest');
        $minPrice = $this->request->get('min_price');
        $maxPrice = $this->request->get('max_price');

        // Build query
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

        if ($minPrice) {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
        }

        if ($maxPrice) {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
        }

        // Sorting
        switch ($sort) {
            case 'price_low':
                $sql .= " ORDER BY p.price ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY p.price DESC";
                break;
            case 'popular':
                $sql .= " ORDER BY p.stock DESC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY p.created_at DESC";
                break;
        }

        // Pagination
        $offset = ($page - 1) * $perPage;
        $sql .= " LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM products p WHERE p.status = 'active'";
        if ($categoryId)
            $countSql .= " AND p.category_id = $categoryId";
        if ($search)
            $countSql .= " AND (p.name LIKE '%$search%' OR p.sku LIKE '%$search%')";
        $countStmt = $this->db->query($countSql);
        $total = $countStmt->fetch()['total'];

        $categories = $category->all();

        return $this->render('products/catalog', [
            'products' => $products,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => ceil($total / $perPage),
            'totalProducts' => $total,
            'categoryId' => $categoryId,
            'search' => $search,
            'sort' => $sort,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice
        ]);
    }

    public function detail($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $product = new Product();
        $data = $product->find($id);

        if (!$data) {
            return $this->render('errors/404');
        }

        // Get product details
        $images = $product->getImages($id);
        $variants = $product->getVariants($id);
        $reviews = $product->getReviews($id);
        $rating = $product->getRating($id);

        // Related products (same category)
        $related = $this->db->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? AND status = 'active' LIMIT 4");
        $related->execute([$data['category_id'], $id]);
        $relatedProducts = $related->fetchAll();

        return $this->render('products/detail', [
            'product' => $data,
            'images' => $images,
            'variants' => $variants,
            'reviews' => $reviews,
            'rating' => $rating,
            'relatedProducts' => $relatedProducts
        ]);
    }

    public function search()
    {
        $keyword = $this->request->get('q');
        $product = new Product();
        $results = $product->search($keyword);

        return $this->json([
            'success' => true,
            'data' => $results
        ]);
    }
}