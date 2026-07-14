<?php
namespace Models;

use Core\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'barcode',
        'description',
        'price',
        'discount',
        'weight',
        'stock',
        'thumbnail',
        'status'
    ];

    public function getCategory()
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$this->category_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getImages()
    {
        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getVariants()
    {
        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getReviews()
    {
        $stmt = $this->db->prepare("SELECT r.*, u.fullname, u.photo 
                                   FROM reviews r 
                                   JOIN users u ON u.id = r.user_id 
                                   WHERE r.product_id = ? AND r.status = 'approved'");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getRating()
    {
        $stmt = $this->db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total 
                                   FROM reviews 
                                   WHERE product_id = ? AND status = 'approved'");
        $stmt->execute([$this->id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function search($keyword, $categoryId = null, $minPrice = null, $maxPrice = null)
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p 
                LEFT JOIN categories c ON c.id = p.category_id 
                WHERE p.status = 'active'";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        if ($minPrice) {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
        }

        if ($maxPrice) {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}