<?php
namespace Models;

use Core\Model;

class ShippingAddress extends Model
{
    protected $table = 'shipping_addresses';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'receiver_name',
        'phone',
        'province',
        'city',
        'district',
        'postal_code',
        'address',
        'is_default',
        'created_at',
        'updated_at'
    ];

    public function getUser()
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$this->user_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getDefault($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM shipping_addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
        $stmt->execute([$userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}