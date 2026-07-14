<?php
namespace Models;

use Core\Model;

class Cart extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'created_at', 'updated_at'];

    public function getItems()
    {
        $stmt = $this->db->prepare("SELECT ci.*, p.name, p.thumbnail, p.price, 
                                   pv.size, pv.color, pv.stock as variant_stock
                                   FROM cart_items ci 
                                   JOIN products p ON p.id = ci.product_id 
                                   LEFT JOIN product_variants pv ON pv.id = ci.variant_id 
                                   WHERE ci.cart_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getTotal()
    {
        $items = $this->getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}