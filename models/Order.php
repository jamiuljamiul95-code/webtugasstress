<?php
namespace Models;

use Core\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'invoice_number',
        'subtotal',
        'discount',
        'shipping_cost',
        'grand_total',
        'payment_status',
        'order_status',
        'note'
    ];

    public function getItems()
    {
        $stmt = $this->db->prepare("SELECT oi.*, p.name, p.thumbnail, pv.size, pv.color 
                                   FROM order_items oi 
                                   JOIN products p ON p.id = oi.product_id 
                                   LEFT JOIN product_variants pv ON pv.id = oi.variant_id 
                                   WHERE oi.order_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPayment()
    {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE order_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getShipment()
    {
        $stmt = $this->db->prepare("SELECT * FROM shipments WHERE order_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getUser()
    {
        $stmt = $this->db->prepare("SELECT u.*, r.name as role_name FROM users u 
                                   LEFT JOIN roles r ON r.id = u.role_id 
                                   WHERE u.id = ?");
        $stmt->execute([$this->user_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}