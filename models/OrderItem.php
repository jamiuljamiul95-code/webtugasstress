<?php
namespace Models;

use Core\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'quantity',
        'price',
        'subtotal',
        'created_at'
    ];

    /**
     * Get product for this order item
     */
    public function getProduct()
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$this->product_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get variant for this order item
     */
    public function getVariant()
    {
        if (!$this->variant_id)
            return null;

        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE id = ?");
        $stmt->execute([$this->variant_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all items for an order
     */
    public function getByOrderId($orderId)
    {
        $stmt = $this->db->prepare("
            SELECT oi.*, 
                   p.name as product_name, 
                   p.thumbnail,
                   pv.size, 
                   pv.color,
                   pv.stock as variant_stock
            FROM order_items oi
            JOIN products p ON p.id = oi.product_id
            LEFT JOIN product_variants pv ON pv.id = oi.variant_id
            WHERE oi.order_id = ?
            ORDER BY oi.id ASC
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get total items count for an order
     */
    public function getTotalItems($orderId)
    {
        $stmt = $this->db->prepare("SELECT SUM(quantity) as total FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Get total revenue for a product
     */
    public function getProductRevenue($productId)
    {
        $stmt = $this->db->prepare("
            SELECT SUM(subtotal) as total 
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE oi.product_id = ? AND o.order_status = 'completed'
        ");
        $stmt->execute([$productId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
}