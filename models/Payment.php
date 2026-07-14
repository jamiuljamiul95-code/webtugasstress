<?php
namespace Models;

use Core\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $fillable = [
        'order_id',
        'payment_method',
        'proof_image',
        'payment_date',
        'verification_date',
        'status',
        'verified_by'
    ];

    public function getOrder()
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$this->order_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}