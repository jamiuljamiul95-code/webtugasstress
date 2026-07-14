<?php
namespace Models;

use Core\Model;

class CartItem extends Model
{
    protected $table = 'cart_items';
    protected $primaryKey = 'id';
    protected $fillable = [
        'cart_id',
        'product_id',
        'variant_id',
        'quantity',
        'price',
        'created_at',
        'updated_at'
    ];

    public function getProduct()
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$this->product_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getVariant()
    {
        if (!$this->variant_id)
            return null;
        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE id = ?");
        $stmt->execute([$this->variant_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}