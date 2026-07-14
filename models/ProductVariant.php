<?php
namespace Models;

use Core\Model;

class ProductVariant extends Model
{
    protected $table = 'product_variants';
    protected $primaryKey = 'id';
    protected $fillable = [
        'product_id',
        'size',
        'color',
        'stock',
        'additional_price',
        'created_at'
    ];

    public function getByProductId($productId)
    {
        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY size ASC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProduct()
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$this->product_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}