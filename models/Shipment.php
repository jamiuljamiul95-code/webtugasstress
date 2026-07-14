<?php
namespace Models;

use Core\Model;

class Shipment extends Model
{
    protected $table = 'shipments';
    protected $primaryKey = 'id';
    protected $fillable = [
        'order_id',
        'courier',
        'tracking_number',
        'shipping_date',
        'received_date',
        'status',
        'created_at'
    ];

    public function getOrder()
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$this->order_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}